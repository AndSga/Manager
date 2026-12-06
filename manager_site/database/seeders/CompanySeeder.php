<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Game;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the global database seeds (companies not tied to a specific game).
     */
    public function run(): void
    {
        self::seedCompanies(null);
    }

    /**
     * Populate the 30 companies for a newly created/started game.
     */
    public static function seedForGame(int|Game $game): void
    {
        $gameId = $game instanceof Game ? (int) $game->id : (int) $game;

        if ($gameId > 0) {
            self::seedCompanies($gameId);
        }
    }

    /**
     * Base definitions of the 30 companies.
     *
     * @return list<array{name: string, ticker: string, description: string, shares_value: int|float, rent: int|float, risk: int, inactive_penalty: float}>
     */
    public static function companyDefinitions(): array
    {
        return [
            [
                'name' => 'Apple',
                'ticker' => 'AAPL',
                'description' => 'Colosso tech globale: iPhone, Mac, iPad e servizi digitali.',
                'shares_value' => 2490,
                'rent' => 15000,
                'risk' => 55,
                'inactive_penalty' => 1.0,
            ],
            [
                'name' => 'Microsoft',
                'ticker' => 'MSFT',
                'description' => 'Leader in software, produttività, cloud Azure e AI.',
                'shares_value' => 2250,
                'rent' => 14000,
                'risk' => 40,
                'inactive_penalty' => 0.8,
            ],
            [
                'name' => 'Google',
                'ticker' => 'GOOGL',
                'description' => 'Ricerca online, advertising digitale, YouTube, Android e cloud.',
                'shares_value' => 2150,
                'rent' => 13000,
                'risk' => 45,
                'inactive_penalty' => 0.9,
            ],
            [
                'name' => 'Amazon',
                'ticker' => 'AMZN',
                'description' => 'E-commerce, logistica e infrastrutture cloud AWS.',
                'shares_value' => 2050,
                'rent' => 12000,
                'risk' => 55,
                'inactive_penalty' => 1.0,
            ],
            [
                'name' => 'NVIDIA',
                'ticker' => 'NVDA',
                'description' => 'GPU, semiconduttori e infrastruttura per l\'intelligenza artificiale.',
                'shares_value' => 1950,
                'rent' => 12500,
                'risk' => 90,
                'inactive_penalty' => 1.3,
            ],
            [
                'name' => 'Visa',
                'ticker' => 'V',
                'description' => 'Rete globale di pagamenti digitali e carte.',
                'shares_value' => 1850,
                'rent' => 11000,
                'risk' => 30,
                'inactive_penalty' => 0.5,
            ],
            [
                'name' => 'Mastercard',
                'ticker' => 'MA',
                'description' => 'Rete globale di pagamenti e servizi finanziari.',
                'shares_value' => 1780,
                'rent' => 10800,
                'risk' => 30,
                'inactive_penalty' => 0.5,
            ],
            [
                'name' => 'Meta',
                'ticker' => 'META',
                'description' => 'Social network, messaggistica, advertising e realtà virtuale.',
                'shares_value' => 1700,
                'rent' => 9000,
                'risk' => 65,
                'inactive_penalty' => 1.2,
            ],
            [
                'name' => 'Samsung Electronics',
                'ticker' => '005930.KS',
                'description' => 'Elettronica, smartphone, memorie e display.',
                'shares_value' => 1650,
                'rent' => 9500,
                'risk' => 60,
                'inactive_penalty' => 1.1,
            ],
            [
                'name' => 'Toyota Motor',
                'ticker' => 'TM',
                'description' => 'Grande costruttore automobilistico, riferimento nell\'ibrido.',
                'shares_value' => 1500,
                'rent' => 10000,
                'risk' => 35,
                'inactive_penalty' => 0.6,
            ],
            [
                'name' => 'Johnson & Johnson',
                'ticker' => 'JNJ',
                'description' => 'Farmaceutica e dispositivi medicali.',
                'shares_value' => 1450,
                'rent' => 11500,
                'risk' => 35,
                'inactive_penalty' => 0.5,
            ],
            [
                'name' => 'Sony Group',
                'ticker' => 'SONY',
                'description' => 'Intrattenimento, PlayStation, musica, cinema e sensori.',
                'shares_value' => 1400,
                'rent' => 8000,
                'risk' => 55,
                'inactive_penalty' => 1.0,
            ],
            [
                'name' => 'American Express',
                'ticker' => 'AXP',
                'description' => 'Carte di pagamento premium e servizi business/viaggi.',
                'shares_value' => 1350,
                'rent' => 9500,
                'risk' => 40,
                'inactive_penalty' => 0.7,
            ],
            [
                'name' => 'The Coca-Cola Company',
                'ticker' => 'KO',
                'description' => 'Bevande analcoliche e marchi globali di largo consumo.',
                'shares_value' => 1300,
                'rent' => 12000,
                'risk' => 20,
                'inactive_penalty' => 0.5,
            ],
            [
                'name' => 'McDonald\'s',
                'ticker' => 'MCD',
                'description' => 'Ristorazione veloce globale e franchising.',
                'shares_value' => 1250,
                'rent' => 11500,
                'risk' => 30,
                'inactive_penalty' => 0.6,
            ],
            [
                'name' => 'PepsiCo',
                'ticker' => 'PEP',
                'description' => 'Bevande e alimentare: Pepsi, Lay\'s, Doritos, Quaker.',
                'shares_value' => 1200,
                'rent' => 10500,
                'risk' => 25,
                'inactive_penalty' => 0.6,
            ],
            [
                'name' => 'Cisco Systems',
                'ticker' => 'CSCO',
                'description' => 'Infrastrutture di rete, networking e cybersecurity.',
                'shares_value' => 1150,
                'rent' => 7500,
                'risk' => 40,
                'inactive_penalty' => 0.7,
            ],
            [
                'name' => 'Qualcomm',
                'ticker' => 'QCOM',
                'description' => 'Chip e tecnologie wireless per dispositivi mobili.',
                'shares_value' => 1120,
                'rent' => 7200,
                'risk' => 65,
                'inactive_penalty' => 1.1,
            ],
            [
                'name' => 'Nike',
                'ticker' => 'NKE',
                'description' => 'Calzature, abbigliamento e prodotti sportivi.',
                'shares_value' => 1080,
                'rent' => 8800,
                'risk' => 50,
                'inactive_penalty' => 0.9,
            ],
            [
                'name' => 'The Walt Disney Company',
                'ticker' => 'DIS',
                'description' => 'Parchi, cinema, TV, streaming e intrattenimento.',
                'shares_value' => 1050,
                'rent' => 7800,
                'risk' => 65,
                'inactive_penalty' => 1.2,
            ],
            [
                'name' => 'Netflix',
                'ticker' => 'NFLX',
                'description' => 'Streaming globale di film, serie e contenuti originali.',
                'shares_value' => 1000,
                'rent' => 6500,
                'risk' => 75,
                'inactive_penalty' => 1.4,
            ],
            [
                'name' => 'AMD',
                'ticker' => 'AMD',
                'description' => 'CPU e GPU per PC, console e data center.',
                'shares_value' => 980,
                'rent' => 6800,
                'risk' => 85,
                'inactive_penalty' => 1.4,
            ],
            [
                'name' => 'Intel',
                'ticker' => 'INTC',
                'description' => 'Storico produttore di processori e semiconduttori.',
                'shares_value' => 900,
                'rent' => 7000,
                'risk' => 70,
                'inactive_penalty' => 1.2,
            ],
            [
                'name' => 'Hermès International',
                'ticker' => 'RMS.PA',
                'description' => 'Alta moda e lusso, con forte peso di pelletteria e accessori.',
                'shares_value' => 880,
                'rent' => 9800,
                'risk' => 45,
                'inactive_penalty' => 0.7,
            ],
            [
                'name' => 'Starbucks',
                'ticker' => 'SBUX',
                'description' => 'Catena globale di caffetterie e prodotti beverage.',
                'shares_value' => 850,
                'rent' => 7800,
                'risk' => 45,
                'inactive_penalty' => 0.8,
            ],
            [
                'name' => 'PayPal',
                'ticker' => 'PYPL',
                'description' => 'Pagamenti digitali, trasferimenti e servizi per e-commerce.',
                'shares_value' => 800,
                'rent' => 6200,
                'risk' => 65,
                'inactive_penalty' => 1.2,
            ],
            [
                'name' => 'Tesla',
                'ticker' => 'TSLA',
                'description' => 'Veicoli elettrici, batterie e sistemi di accumulo energetico.',
                'shares_value' => 780,
                'rent' => 6500,
                'risk' => 90,
                'inactive_penalty' => 1.5,
            ],
            [
                'name' => 'Spotify',
                'ticker' => 'SPOT',
                'description' => 'Streaming globale di musica e podcast.',
                'shares_value' => 750,
                'rent' => 5800,
                'risk' => 80,
                'inactive_penalty' => 1.5,
            ],
            [
                'name' => 'Bayer',
                'ticker' => 'BAYN.DE',
                'description' => 'Gruppo tedesco attivo in farmaceutica, salute e agricoltura.',
                'shares_value' => 700,
                'rent' => 9200,
                'risk' => 60,
                'inactive_penalty' => 0.8,
            ],
            [
                'name' => 'Pfizer',
                'ticker' => 'PFE',
                'description' => 'Biofarmaceutica, vaccini, oncologia e cure primarie.',
                'shares_value' => 680,
                'rent' => 10200,
                'risk' => 55,
                'inactive_penalty' => 1.0,
            ],
        ];
    }

    /**
     * Insert/update the company rows for the given game.
     *
     * A null game id targets the legacy/global rows. For a specific game the
     * rows are only created once, so restarting a game does not reset the
     * market state.
     */
    protected static function seedCompanies(?int $gameId): void
    {
        foreach (self::companyDefinitions() as $data) {
            $values = [
                'name' => $data['name'],
                'description' => $data['description'],
                'total_shares' => 1000,
                'shares_value' => $data['shares_value'],
                'rent' => $data['rent'],
                'inactive_penalty' => $data['inactive_penalty'],
                'risk' => $data['risk'],
                'owner_id' => null,
                'owner_type' => null,
                'available_system_shares' => 1000,
            ];

            if ($gameId === null) {
                Company::updateOrCreate(
                    ['game_id' => null, 'ticker' => $data['ticker']],
                    $values
                );

                continue;
            }

            Company::firstOrCreate(
                ['game_id' => $gameId, 'ticker' => $data['ticker']],
                $values
            );
        }
    }
}
