<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Estimation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Services\ExpertSystemService;
use App\Services\FuzzyLogicService;

class EstimationSeeder extends Seeder
{
    protected $expertSystemService;
    protected $fuzzyLogicService;

    public function __construct(ExpertSystemService $expertSystemService, FuzzyLogicService $fuzzyLogicService)
    {
        $this->expertSystemService = $expertSystemService;
        $this->fuzzyLogicService = $fuzzyLogicService;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample users
        $user1 = User::create([
            'name' => 'Budi Santoso',
            'umkm_name' => 'Batik Nusantara',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::create([
            'name' => 'Siti Aminah',
            'umkm_name' => 'Batik Tradisi',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create sample estimations for user 1
        $estimationData1 = [
            'jenis_kain' => 'primisima',
            'ukuran_kain' => 'besar',
            'kerumitan' => 'rumit',
            'jumlah_warna' => 8,
            'jenis_pewarna' => 'alami',
            'lama_pengerjaan' => 14,
            'reputasi_pengrajin' => 'master',
            'kondisi_pasar' => 'tinggi'
        ];

        $rulePrice1 = $this->expertSystemService->generateRulePrice($estimationData1);
        $fuzzyResult1 = $this->fuzzyLogicService->calculate($estimationData1, $rulePrice1);

        Estimation::create(array_merge($estimationData1, [
            'user_id' => $user1->id,
            'harga_rule' => $rulePrice1,
            'kategori_fuzzy' => $fuzzyResult1['fuzzy_category'],
            'harga_final' => $fuzzyResult1['final_price'],
        ]));

        $estimationData2 = [
            'jenis_kain' => 'katun',
            'ukuran_kain' => 'sedang',
            'kerumitan' => 'sedang',
            'jumlah_warna' => 5,
            'jenis_pewarna' => 'sintetis',
            'lama_pengerjaan' => 7,
            'reputasi_pengrajin' => 'ahli',
            'kondisi_pasar' => 'sedang'
        ];

        $rulePrice2 = $this->expertSystemService->generateRulePrice($estimationData2);
        $fuzzyResult2 = $this->fuzzyLogicService->calculate($estimationData2, $rulePrice2);

        Estimation::create(array_merge($estimationData2, [
            'user_id' => $user1->id,
            'harga_rule' => $rulePrice2,
            'kategori_fuzzy' => $fuzzyResult2['fuzzy_category'],
            'harga_final' => $fuzzyResult2['final_price'],
        ]));

        // Create sample estimations for user 2
        $estimationData3 = [
            'jenis_kain' => 'sutra',
            'ukuran_kain' => 'kecil',
            'kerumitan' => 'sederhana',
            'jumlah_warna' => 3,
            'jenis_pewarna' => 'campuran',
            'lama_pengerjaan' => 5,
            'reputasi_pengrajin' => 'pemula',
            'kondisi_pasar' => 'rendah'
        ];

        $rulePrice3 = $this->expertSystemService->generateRulePrice($estimationData3);
        $fuzzyResult3 = $this->fuzzyLogicService->calculate($estimationData3, $rulePrice3);

        Estimation::create(array_merge($estimationData3, [
            'user_id' => $user2->id,
            'harga_rule' => $rulePrice3,
            'kategori_fuzzy' => $fuzzyResult3['fuzzy_category'],
            'harga_final' => $fuzzyResult3['final_price'],
        ]));
    }
}