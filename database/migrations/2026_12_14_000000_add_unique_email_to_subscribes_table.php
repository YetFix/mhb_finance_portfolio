<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove duplicate subscriptions, keeping the earliest row for each email.
        $keep = DB::table('subscribes')->selectRaw('MIN(id)')->groupBy('email');
        DB::table('subscribes')->whereNotIn('id', $keep)->delete();

        Schema::table('subscribes', function (Blueprint $table) {
            $table->unique('email');
        });
    }

    public function down(): void
    {
        Schema::table('subscribes', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });
    }
};
