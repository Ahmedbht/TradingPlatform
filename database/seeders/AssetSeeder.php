<?php

namespace Database\Seeders;

use App\Models\Asset;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    /**
     * Financial assets followed by the platform:
     * Casablanca Stock Exchange shares and Binance cryptocurrencies.
     * Prices are not seeded: crypto prices come from `php artisan market:sync-binance`.
     */
    public function run(): void
    {
        $assets = [
            ['symbol' => 'IAM', 'name' => 'Maroc Telecom', 'exchange' => 'Casablanca', 'sector' => 'Télécommunications'],
            ['symbol' => 'ATW', 'name' => 'Attijariwafa Bank', 'exchange' => 'Casablanca', 'sector' => 'Banques'],
            ['symbol' => 'BCP', 'name' => 'Banque Centrale Populaire', 'exchange' => 'Casablanca', 'sector' => 'Banques'],
            ['symbol' => 'CIH', 'name' => 'CIH Bank', 'exchange' => 'Casablanca', 'sector' => 'Banques'],
            ['symbol' => 'CDM', 'name' => 'Crédit du Maroc', 'exchange' => 'Casablanca', 'sector' => 'Banques'],
            ['symbol' => 'CMA', 'name' => 'Ciments du Maroc', 'exchange' => 'Casablanca', 'sector' => 'Bâtiment et matériaux de construction'],
            ['symbol' => 'BTCUSDT', 'name' => 'Bitcoin', 'exchange' => 'Binance', 'sector' => 'Cryptocurrency'],
            ['symbol' => 'ETHUSDT', 'name' => 'Ethereum', 'exchange' => 'Binance', 'sector' => 'Cryptocurrency'],
            ['symbol' => 'BNBUSDT', 'name' => 'BNB', 'exchange' => 'Binance', 'sector' => 'Cryptocurrency'],
            ['symbol' => 'SOLUSDT', 'name' => 'Solana', 'exchange' => 'Binance', 'sector' => 'Cryptocurrency'],
        ];

        foreach ($assets as $asset) {
            Asset::updateOrCreate(
                ['symbol' => $asset['symbol']],
                $asset + ['is_active' => true]
            );
        }
    }
}
