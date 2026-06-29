<?php

namespace App\Services;

use App\Models\FuzzyVariable;
use App\Models\FuzzyRule;

class FuzzyTsukamoto
{
    private $log = [];

    public function hitungKurvaTurun($nilai, $min, $max)
    {
        if ($max == $min) return ($nilai <= $min) ? 1 : 0;
        if ($nilai <= $min) return 1;
        if ($nilai >= $max) return 0;
        return ($max - $nilai) / ($max - $min);
    }

    public function hitungKurvaNaik($nilai, $min, $max)
    {
        if ($max == $min) return ($nilai >= $max) ? 1 : 0;
        if ($nilai <= $min) return 0;
        if ($nilai >= $max) return 1;
        return ($nilai - $min) / ($max - $min);
    }

    public function hitungZBerkurang($alpha, $min, $max)
    {
        // $Z = q - (\alpha \times (q - p))  ===> max - (alpha * (max - min))
        return $max - ($alpha * ($max - $min));
    }

    public function hitungZBertambah($alpha, $min, $max)
    {
        // $Z = p + (\alpha \times (q - p))  ===> min + (alpha * (max - min))
        return $min + ($alpha * ($max - $min));
    }

    public function proses($penjualanValue, $stokValue)
    {
        $this->log = [];
        $this->log['input'] = [
            'penjualan' => $penjualanValue,
            'stok' => $stokValue
        ];

        // 1. Ambil Batas Variabel dari DB
        $varPenjualan = FuzzyVariable::where('nama_variabel', 'Penjualan')->get()->keyBy('himpunan');
        $varStok = FuzzyVariable::where('nama_variabel', 'Stok')->get()->keyBy('himpunan');
        $varPengadaan = FuzzyVariable::where('nama_variabel', 'Pengadaan')->get()->keyBy('himpunan');

        if ($varPenjualan->isEmpty() || $varStok->isEmpty() || $varPengadaan->isEmpty()) {
            throw new \Exception("Data Variabel Fuzzy belum dikonfigurasi di database.");
        }

        // TAHAP 1: FUZZIFIKASI
        // Penjualan
        $muPenjualanTurun = $this->hitungKurvaTurun(
            $penjualanValue, 
            $varPenjualan['Turun']->batas_bawah, 
            $varPenjualan['Turun']->batas_atas
        );
        $muPenjualanNaik = $this->hitungKurvaNaik(
            $penjualanValue, 
            $varPenjualan['Naik']->batas_bawah, 
            $varPenjualan['Naik']->batas_atas
        );

        // Stok
        $muStokSedikit = $this->hitungKurvaTurun(
            $stokValue, 
            $varStok['Sedikit']->batas_bawah, 
            $varStok['Sedikit']->batas_atas
        );
        $muStokBanyak = $this->hitungKurvaNaik(
            $stokValue, 
            $varStok['Banyak']->batas_bawah, 
            $varStok['Banyak']->batas_atas
        );

        $this->log['fuzzifikasi'] = [
            'penjualan' => ['Turun' => round($muPenjualanTurun, 4), 'Naik' => round($muPenjualanNaik, 4)],
            'stok' => ['Sedikit' => round($muStokSedikit, 4), 'Banyak' => round($muStokBanyak, 4)]
        ];

        // TAHAP 2: INFERENSI (EVALUASI RULE)
        $rules = FuzzyRule::all();
        if ($rules->isEmpty()) {
            throw new \Exception("Data Rule Fuzzy belum dikonfigurasi di database.");
        }

        $alphaZ = [];
        $ruleLog = [];

        foreach ($rules as $index => $rule) {
            // Dapatkan nilai mu untuk Penjualan
            $muP = ($rule->penjualan == 'Turun') ? $muPenjualanTurun : $muPenjualanNaik;
            // Dapatkan nilai mu untuk Stok
            $muS = ($rule->stok == 'Sedikit') ? $muStokSedikit : $muStokBanyak;

            // Alpha Predikat (MIN)
            $alpha = min($muP, $muS);

            // Hitung Z
            $z = 0;
            $pengadaanMin = $varPengadaan[$rule->pengadaan]->batas_bawah ?? 0;
            $pengadaanMax = $varPengadaan[$rule->pengadaan]->batas_atas ?? 0;

            if ($rule->pengadaan == 'Berkurang') {
                $z = $this->hitungZBerkurang($alpha, $pengadaanMin, $pengadaanMax);
            } else if ($rule->pengadaan == 'Bertambah') {
                $z = $this->hitungZBertambah($alpha, $pengadaanMin, $pengadaanMax);
            }

            $alphaZ[] = ['alpha' => $alpha, 'z' => $z];
            
            $ruleLog[] = [
                'rule_id' => $rule->id,
                'if' => "Penjualan {$rule->penjualan} AND Stok {$rule->stok}",
                'then' => "Pengadaan {$rule->pengadaan}",
                'alpha' => round($alpha, 4),
                'z' => round($z, 4)
            ];
        }

        $this->log['inferensi'] = $ruleLog;

        // TAHAP 3: DEFUZZIFIKASI (WEIGHTED AVERAGE)
        $totalAlphaZ = 0;
        $totalAlpha = 0;

        foreach ($alphaZ as $item) {
            $totalAlphaZ += ($item['alpha'] * $item['z']);
            $totalAlpha += $item['alpha'];
        }

        if ($totalAlpha == 0) {
            $hasilDefuzzifikasi = 0;
        } else {
            $hasilDefuzzifikasi = $totalAlphaZ / $totalAlpha;
        }

        $hasilAkhir = max(0, round($hasilDefuzzifikasi));

        $this->log['defuzzifikasi'] = [
            'total_alpha_z' => round($totalAlphaZ, 4),
            'total_alpha' => round($totalAlpha, 4),
            'hasil_asli' => round($hasilDefuzzifikasi, 4),
            'hasil_bulat' => $hasilAkhir
        ];

        return [
            'rekomendasi' => $hasilAkhir,
            'log' => $this->log
        ];
    }
}
