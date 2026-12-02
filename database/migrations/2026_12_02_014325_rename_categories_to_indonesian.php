<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private array $categories = [
        'Football Merchandise' => 'Jaket',
        'Beauty' => 'Cosmetic',
        'Footwear' => 'Sendal',
        'Bags' => 'Tas',
        'Drinkware' => 'Tumbler',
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
        foreach ($this->categories as $oldName => $newName) {
            DB::table('categories')
                ->where('name', $newName)
                ->update(['name' => $oldName]);
        }
    }
};
