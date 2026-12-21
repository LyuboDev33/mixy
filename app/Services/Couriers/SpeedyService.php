<?php

namespace App\Services\Couriers;

use App\Contracts\CourierInterface;
use App\Models\Courier;
use App\Models\CourierOffice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SpeedyService implements CourierInterface
{
    /**
     * Fetch all Speedy offices from the API.
     */
    private function offices(): array
    {
        $response = Http::timeout(30)
            ->connectTimeout(5)
            ->post(
                rtrim(env('SPEEDY_API_BASE_URL'), '/') . '/location/office/',
                [
                    'userName'  => env('SPEEDY_API_USERNAME'),
                    'password'  => env('SPEEDY_API_PASSWORD'),
                    'language'  => 'BG',
                    'countryId' => 100,
                ]
            );

        if ($response->failed() || $response->json('error')) {
            throw new RuntimeException(
                'Неуспешно зареждане на офисите на Спиди.'
            );
        }

        return $response->json('offices') ?? [];
    }

    /**
     * Synchronize all Speedy offices.
     */
    public function syncOffices(): void
    {
        $courier = Courier::query()
            ->where('slug', 'speedy')
            ->firstOrFail();

        $offices = $this->offices();

        if (empty($offices)) {
            throw new RuntimeException(
                'Спиди не върна офиси. Синхронизацията е прекратена.'
            );
        }

        $records = [];
        $now = now();

        foreach ($offices as $office) {

            if (!isset($office['id'], $office['name'])) {
                continue;
            }

            $records[] = [
                'courier_id'  => $courier->id,
                'external_id' => (string) $office['id'],
                'name'        => $office['name'],
                'city'        => $office['address']['siteName'] ?? null,
                'address'     => $office['address']['fullAddressString'] ?? null,
                'is_active'   => true,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        if (empty($records)) {
            throw new RuntimeException(
                'Не бяха намерени валидни офиси на Спиди.'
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
