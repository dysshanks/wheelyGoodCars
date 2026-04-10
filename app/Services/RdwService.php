<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RdwService
{
    private const BASE_URL = 'https://opendata.rdw.nl/resource/m9d7-ebf2.json';

    public function lookup(string $licensePlate): ?array
    {
        $plate = strtoupper(str_replace('-', '', $licensePlate));

        try {
            $response = Http::timeout(5)->get(self::BASE_URL, [
                '$where' => "kenteken='{$plate}'",
                '$limit' => 1,
            ]);

            if ($response->failed() || empty($response->json())) {
                return null;
            }

            $data = $response->json()[0];

            return [
                'license_plate'   => $plate,
                'make'            => ucfirst(strtolower($data['merk'] ?? '')),
                'model'           => ucfirst(strtolower($data['handelsbenaming'] ?? '')),
                'production_year' => isset($data['datum_eerste_toelating'])
                    ? (int) substr($data['datum_eerste_toelating'], 0, 4)
                    : null,
                'color'           => isset($data['eerste_kleur'])
                    ? ucfirst(strtolower($data['eerste_kleur']))
                    : null,
                'seats'           => isset($data['aantal_zitplaatsen'])
                    ? (int) $data['aantal_zitplaatsen']
                    : null,
                'doors'           => isset($data['aantal_deuren'])
                    ? (int) $data['aantal_deuren']
                    : null,
                'weight'          => isset($data['massa_ledig_voertuig'])
                    ? (int) $data['massa_ledig_voertuig']
                    : null,
            ];
        } catch (\Exception $e) {
            Log::error('RDW lookup failed', ['plate' => $plate, 'error' => $e->getMessage()]);
            return null;
        }
    }
}
