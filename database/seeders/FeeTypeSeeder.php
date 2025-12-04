<?php

namespace Database\Seeders;

use App\Models\FeeType;
use Illuminate\Database\Seeder;

class FeeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FeeType::create([
            'name' => 'Admission Fee',
            'amount' => 0,
            'description' => 'One-time admission fee',
            'is_recurring' => false,
        ]);

        FeeType::create([
            'name' => 'Monthly Fee',
            'amount' => 0,
            'description' => 'Monthly tuition fee',
            'is_recurring' => true,
        ]);

        FeeType::create([
            'name' => 'Annual Charges',
            'amount' => 0,
            'description' => 'Annual charges',
            'is_recurring' => false,
        ]);
    }
}
