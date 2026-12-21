<?php

namespace App\Services\Couriers;

use App\Contracts\CourierInterface;
use App\Models\Courier;
use App\Models\CourierOffice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class EkontService implements CourierInterface
{
    /**
     * Fetch all offices from the Econt API.
     */
    private function offices(): array
    {
        $response = Http::timeout(30)->get(
            'https://ee.econt.com/services/Nomenclatures/NomenclaturesService.getOffices.json'
        );

        if ($response->failed()) {
            throw new RuntimeException(
                'Неуспешно зареждане на офисите на Еконт.'
            );
        }

        $data = $response->json();

        return $data['offices'] ?? [];
    }

    /**
     * Synchronize Econt offices with the shared courier_offices table.
     */
    public function syncOffices(): void
    {
        $courier = Courier::query()
            ->where('slug', 'ekont')
            ->firstOrFail();

        // Fetch the API data before modifying the database.
        $offices = $this->offices();

        if (empty($offices)) {
            throw new RuntimeException(
                'Еконт не върна офиси. Синхронизацията е прекратена.'
            );
        }

        $records = [];

        foreach ($offices as $office) {
            if (!isset($office['id'], $office['name'])) {
                continue;
            }

            $records[] = [
                'courier_id' => $courier->id,
                'external_id' => (string) $office['id'],
                'name' => $office['name'],
                'city' => $office['address']['city']['name'] ?? null,
                'address' => $office['address']['fullAddress'] ?? null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (empty($records)) {
            throw new RuntimeException(
                'Не бяха намерени валидни офиси на Еконт.'
            );
        }

        DB::transaction(function () use ($courier, $records) {

            // Temporarily deactivate existing Econt offices.
            CourierOffice::query()
                ->where('courier_id', $courier->id)
                ->update(['is_active' => false]);

            // Insert new offices or update existing ones.
            foreach (array_chunk($records, 500) as $chunk) {
                CourierOffice::query()->upsert(
                    $chunk,
                    ['courier_id', 'external_id'],
                    [
                        'name',
                        'city',
                        'address',
                        'is_active',
                        'updated_at',
                    ]
                );
            }
        });
    }


}
