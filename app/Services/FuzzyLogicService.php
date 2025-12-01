<?php

namespace App\Services;

class FuzzyLogicService
{
    /**
     * Calculate fuzzy output based on input parameters
     *
     * @param array $data
     * @param float $rulePrice
     * @return array
     */
    public function calculate(array $data, float $rulePrice): array
    {
        // Calculate fuzzy membership values
        $kerumitanFuzzy = $this->calculateKerumitanFuzzy($data['kerumitan']);
        $jumlahWarnaFuzzy = $this->calculateJumlahWarnaFuzzy($data['jumlah_warna']);
        $lamaPengerjaanFuzzy = $this->calculateLamaPengerjaanFuzzy($data['lama_pengerjaan']);
        
        // Determine fuzzy category based on rules
        $fuzzyCategory = $this->determineFuzzyCategory($kerumitanFuzzy, $jumlahWarnaFuzzy, $lamaPengerjaanFuzzy);
        
        // Calculate final price based on fuzzy category
        $multiplier = $this->getMultiplierForCategory($fuzzyCategory);
        $finalPrice = $rulePrice * $multiplier;
        
        return [
            'fuzzy_category' => $fuzzyCategory,
            'multiplier' => $multiplier,
            'final_price' => $finalPrice,
            'membership_values' => [
                'kerumitan' => $kerumitanFuzzy,
                'jumlah_warna' => $jumlahWarnaFuzzy,
                'lama_pengerjaan' => $lamaPengerjaanFuzzy,
            ]
        ];
    }
    
    /**
     * Calculate fuzzy value for kerumitan
     */
    private function calculateKerumitanFuzzy(string $kerumitan): string
    {
        if ($kerumitan === 'sederhana') {
            return 'low';
        } elseif ($kerumitan === 'sedang') {
            return 'medium';
        } else { // rumit
            return 'high';
        }
    }
    
    /**
     * Calculate fuzzy value for jumlah warna
     */
    private function calculateJumlahWarnaFuzzy(int $jumlahWarna): string
    {
        if ($jumlahWarna <= 3) {
            return 'few';
        } elseif ($jumlahWarna <= 6) {
            return 'medium';
        } else {
            return 'many';
        }
    }
    
    /**
     * Calculate fuzzy value for lama pengerjaan
     */
    private function calculateLamaPengerjaanFuzzy(int $lamaPengerjaan): string
    {
        if ($lamaPengerjaan <= 3) {
            return 'short';
        } elseif ($lamaPengerjaan <= 7) {
            return 'medium';
        } else {
            return 'long';
        }
    }
    
    /**
     * Determine fuzzy category based on input values
     */
    private function determineFuzzyCategory(string $kerumitan, string $jumlahWarna, string $lamaPengerjaan): string
    {
        // Define fuzzy rules
        // High complexity + many colors + long time = very high price
        if ($kerumitan === 'high' && $jumlahWarna === 'many' && $lamaPengerjaan === 'long') {
            return 'very_high';
        }
        
        // High complexity + many colors OR long time = high price
        if ($kerumitan === 'high' && $jumlahWarna === 'many') {
            return 'high';
        }
        
        if ($kerumitan === 'high' && $lamaPengerjaan === 'long') {
            return 'high';
        }
        
        if ($jumlahWarna === 'many' && $lamaPengerjaan === 'long') {
            return 'high';
        }
        
        // Medium complexity + medium colors + medium time = medium price
        if ($kerumitan === 'medium' && $jumlahWarna === 'medium' && $lamaPengerjaan === 'medium') {
            return 'medium';
        }
        
        // Medium complexity + medium colors OR medium time = medium price
        if ($kerumitan === 'medium' && $jumlahWarna === 'medium') {
            return 'medium';
        }
        
        if ($kerumitan === 'medium' && $lamaPengerjaan === 'medium') {
            return 'medium';
        }
        
        if ($jumlahWarna === 'medium' && $lamaPengerjaan === 'medium') {
            return 'medium';
        }
        
        // Low complexity, few colors, short time = low price
        if ($kerumitan === 'low' && $jumlahWarna === 'few' && $lamaPengerjaan === 'short') {
            return 'low';
        }
        
        // Default to medium for mixed conditions
        return 'medium';
    }
    
    /**
     * Get multiplier for fuzzy category
     */
    private function getMultiplierForCategory(string $category): float
    {
        switch ($category) {
            case 'low':
                return 0.9;
            case 'medium':
                return 1.0;
            case 'high':
                return 1.2;
            case 'very_high':
                return 1.4;
            default:
                return 1.0; // default to medium
        }
    }
}