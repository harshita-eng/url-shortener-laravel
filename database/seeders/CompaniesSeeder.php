<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Companies;

class CompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            ['name'=>'company A'],
            ['name'=>'company B'],
            ['name'=>'company C'],
            ['name'=>'company D'],
            ['name'=>'company E'],
        ];
        foreach($companies as $company) {
            Companies::create($company);
        }
    }
}
