<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private array $categories = [
        'Jaket' => 'Jackets',
        'Cosmetic' => 'Cosmetics',
        'Sendal' => 'Sandals',
        'Tas' => 'Bags',
        'Tumbler' => 'Tumblers',
    ];

    public function up(): void
    {
        foreach ($this->categories as $oldName => $newName) {
            DB::table('categories')
                ->where('name', $oldName)
                ->update(['name' => $newName]);
        }
    }

    public function down(): void
    {
        foreach ($this->categories as $newName => $oldName) {
            DB::table('categories')
                ->where('name', $newName)
                ->update(['name' => $oldName]);
        }
    }
};
