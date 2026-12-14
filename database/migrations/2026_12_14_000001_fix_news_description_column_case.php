<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The original migration created `Description` (capital D) while the model,
     * Filament form and views use `description`, so blog bodies read back as null.
     * Rename via a temp name so case-insensitive databases accept it.
     */
    public function up(): void
    {
        $this->rename('Description', 'description');
    }

    public function down(): void
    {
        $this->rename('description', 'Description');
    }

    private function rename(string $from, string $to): void
    {
        Schema::table('news', fn (Blueprint $t) => $t->renameColumn($from, 'description_tmp'));
        Schema::table('news', fn (Blueprint $t) => $t->renameColumn('description_tmp', $to));
    }
};
