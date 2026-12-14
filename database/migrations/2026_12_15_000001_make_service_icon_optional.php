<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Service icons are no longer shown or edited. The column stays (nullable)
     * so existing data is untouched and new services can be saved without one.
     */
    public function up(): void
    {
        Schema::table('services', fn (Blueprint $t) => $t->string('icon')->nullable()->change());
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $t) => $t->string('icon')->nullable(false)->change());
    }
};
