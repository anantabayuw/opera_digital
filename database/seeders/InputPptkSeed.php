<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InputPptkSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pptks')->insert([
            ['nama' => 'EKO SISTYAWAN, S.Kep., Ns, MM', 'nip' => ''],
            ['nama' => 'IMAM SAFII, S.Kep., Ns., MH.', 'nip' => ''],
            ['nama' => 'NUR HANIFAH, ST., Msi', 'nip' => ''],
            ['nama' => 'SRI HADIYANTO, SH.', 'nip' => ''],
            ['nama' => 'WASITO KRISTANTO, ST, M.Si', 'nip' => ''],
            ['nama' => 'dr. NURBAITI, Sp.THT-KL', 'nip' => ''],
            ['nama' => 'dr. Ananta Bayu, Sp.Kejiwaan', 'nip' => ''],
        ]);
    }
}
