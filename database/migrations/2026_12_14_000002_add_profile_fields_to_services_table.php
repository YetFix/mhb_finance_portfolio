<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->string('tagline')->nullable()->after('slug');
            $table->string('focus')->nullable()->after('features');
            $table->unsignedInteger('position')->default(0)->after('focus');
        });

        // Backfill unique slugs for existing rows.
        $used = [];
        foreach (DB::table('services')->orderBy('id')->get(['id', 'title']) as $row) {
            $base = Str::slug($row->title) ?: 'service';
            $slug = $base;
            for ($i = 2; in_array($slug, $used, true); $i++) {
                $slug = "{$base}-{$i}";
            }
            $used[] = $slug;
            DB::table('services')->where('id', $row->id)->update(['slug' => $slug]);
        }

        Schema::table('services', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'tagline', 'focus', 'position']);
        });
    }
};
