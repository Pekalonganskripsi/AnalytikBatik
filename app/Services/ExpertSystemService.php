<?php

namespace App\Services;

class ExpertSystemService
{
    /**
     * Generate base price based on rule-based system
     *
     * @param array $data
     * @return float
     */
    public function generateRulePrice(array $data): float
    {
        $basePrice = 0;

        // Rule: IF jenis_kain = primisima THEN base_price = 250000
        if ($data['jenis_kain'] === 'primisima') {
            $basePrice += 250000;
        } elseif ($data['jenis_kain'] === 'katun') {
            $basePrice += 100000;
        } elseif ($data['jenis_kain'] === 'sutra') {
            $basePrice += 300000;
        } elseif ($data['jenis_kain'] === 'linen') {
            $basePrice += 150000;
        } else {
            $basePrice += 125000; // default
        }

        // Rule: IF ukuran = besar THEN +150000
        if ($data['ukuran_kain'] === 'besar') {
            $basePrice += 150000;
        } elseif ($data['ukuran_kain'] === 'sedang') {
            $basePrice += 100000;
        } else { // kecil
            $basePrice += 50000;
        }

        // Rule: IF kerumitan = rumit THEN +200000
        if ($data['kerumitan'] === 'rumit') {
            $basePrice += 200000;
        } elseif ($data['kerumitan'] === 'sedang') {
            $basePrice += 100000;
        } else { // sederhana
            $basePrice += 50000;
        }

        // Rule: IF jumlah_warna > 5 THEN +200000
        if ($data['jumlah_warna'] > 5) {
            $basePrice += 200000;
        } elseif ($data['jumlah_warna'] > 3) {
            $basePrice += 100000;
        } else {
            $basePrice += 50000;
        }

        // Rule: IF pewarna = alami THEN +150000
        if ($data['jenis_pewarna'] === 'alami') {
            $basePrice += 150000;
        } elseif ($data['jenis_pewarna'] === 'sintetis') {
            $basePrice += 75000;
        } else {
            $basePrice += 100000; // campuran
        }

        // Rule: IF lama > 7 hari THEN +200000
        if ($data['lama_pengerjaan'] > 7) {
            $basePrice += 200000;
        } else {
            $basePrice += 100000;
        }

        // Rule: IF reputasi = master THEN +300000
        if ($data['reputasi_pengrajin'] === 'master') {
            $basePrice += 300000;
        } elseif ($data['reputasi_pengrajin'] === 'ahli') {
            $basePrice += 200000;
        } else { // pemula
            $basePrice += 100000;
        }

        // Rule: IF pasar = tinggi THEN +100000
        if ($data['kondisi_pasar'] === 'tinggi') {
            $basePrice += 100000;
        } elseif ($data['kondisi_pasar'] === 'sedang') {
            $basePrice += 50000;
        } else { // rendah
            $basePrice += 25000;
        }

        return $basePrice;
    }
}