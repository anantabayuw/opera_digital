<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            ['name' => 'EMILDA YON SOFIYANTI', 'password' => '123456', 'role' => 'operator', 'email' => 'emilda@opera.digital
'],
            ['name' => 'BAHTIAR MULYA N, S.Kom', 'password' => '123456', 'role' => 'operator', 'email' => 'bahtiar@opera.digital
'],
            ['name' => 'NUR AISYAH SRI W', 'password' => '123456', 'role' => 'operator', 'email' => 'nuraisyah@opera.digital
'],
            ['name' => 'DARNAWI, Amd', 'password' => '123456', 'role' => 'operator', 'email' => 'darnawi@opera.digital
'],
            ['name' => 'RIZQA AULIA FANANI, S.Kom', 'password' => '123456', 'role' => 'operator', 'email' => 'rizqa@opera.digital
'],
            ['name' => 'IRFAN KARYONO', 'password' => '123456', 'role' => 'operator', 'email' => 'irfan@opera.digital
'],
            ['name' => 'TAUFAN TEGUH AFIANTO,S.H', 'password' => '123456', 'role' => 'operator', 'email' => 'taufan@opera.digital
'],
            ['name' => 'AMLIK REZA P.N. A.Md', 'password' => '123456', 'role' => 'operator', 'email' => 'amlik@opera.digital
'],
            ['name' => 'ADEK PRASETYANI W.,S.Pd', 'password' => '123456', 'role' => 'operator', 'email' => 'adek@opera.digital
'],
            ['name' => 'EGGY INAIDI S.Kom', 'password' => '123456', 'role' => 'operator', 'email' => 'eggy@opera.digital'],

        ]);
    }
}
