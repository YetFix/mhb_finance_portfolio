<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Blog and library categories were fixed enums (the blog list came from the
     * template: politics, sports, religion…). They are now plain strings so the
     * lists in config/company.php can change without a migration.
     */
    public function up(): void
    {
        Schema::table('news', fn (Blueprint $t) => $t->string('category', 100)->default('news')->change());
        Schema::table('libraries', fn (Blueprint $t) => $t->string('category', 100)->default('General')->change());
    }

    public function down(): void
    {
        // Not reversible without losing categories outside the old enum lists.
    }
};
