<?php

use App\Models\News;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Blog posts get readable web addresses (/blogs/vat-changes-2026) instead of /blogs/3. */
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
        });

        News::query()->whereNull('slug')->orderBy('id')->each(function (News $news) {
            $news->slug = News::uniqueSlug($news->title, $news->id);
            $news->saveQuietly();
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
