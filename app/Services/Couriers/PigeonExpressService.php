<?php

namespace App\Services\Couriers;

use App\Contracts\CourierInterface;
use App\Models\Courier;
use App\Models\CourierOffice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PigeonExpressService implements CourierInterface
{
    /**
     * Retrieve all offices from the Pigeon Express API.
     */
    private function offices(): array
    {
        $allOffices = [];
        $page = 1;
        $lastPage = 1;

        do {
            $response = Http::connectTimeout(10)
                ->timeout(30)
                ->withHeaders([
                    'X-API-Key' => env('PIGEON_EXPRESS_PK'),
                    'X-API-Secret' => env('PIGEON_SECRET_KEY'),
                ])
                ->get('https://api.pigeonexpress.com/v1/offices', [
                    'per_page' => 100,
                    'page' => $page,
                ]);

            $result = $response->json();

            if (
                $response->failed() ||
                !is_array($result) ||
                !($result['success'] ?? false) ||
                !isset($result['data'], $result['meta']['last_page']) ||
                !is_array($result['data'])
            ) {
                throw new RuntimeException(
                    'Неуспешно извличане на офисите от Pigeon Express.'
                );
            }

            $allOffices = array_merge(
                $allOffices,
                $result['data']
            );

            $lastPage = (int) $result['meta']['last_page'];
            $page++;

        } while ($page <= $lastPage);

        return $allOffices;
    }

    /**
     * Synchronize all Pigeon Express offices.
     */
    public function syncOffices(): void
    {
        $courier = Courier::query()
            ->where('slug', 'pigeon')
            ->firstOrFail();

        $offices = $this->offices();

        if (empty($offices)) {
            throw new RuntimeException(
                'Pigeon Express не върна офиси. Синхронизацията е прекратена.'
            );
        }

        $records = [];
        $now = now();

        foreach ($offices as $office) {

            if (!isset($office['code'], $office['address'])) {
                continue;
            }

            $records[] = [
                'courier_id'  => $courier->id,
                'external_id' => (string) $office['code'],
                'name'        => $office['name'] ?? $office['address'],
                'city'        => null,
                'address'     => $office['address'],
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        if (empty($records)) {
            throw new RuntimeException(
                'Не бяха намерени валидни офиси на Pigeon Express.'
            );
        }

        DB::transaction(function () use ($courier, $records) {

            CourierOffice::query()
                ->where('courier_id', $courier->id)
                ->update(['is_active' => false]);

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
