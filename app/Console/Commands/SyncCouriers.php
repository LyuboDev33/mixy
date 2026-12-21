<?php

namespace App\Console\Commands;

use App\Models\Courier;
use App\Services\Couriers\CourierManager;
use Illuminate\Console\Command;
use Throwable;

class SyncCouriers extends Command
{
    protected $signature = 'couriers:sync';

    protected $description = 'Synchronize all registered courier offices';

    public function handle(CourierManager $manager): int
    {
        $failed = false;

        foreach ($manager->all() as $slug) {

            $this->info("Synchronizing {$slug}...");

            try {
                // Ensure the courier exists in the database.
                Courier::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => ucfirst($slug),
                        'is_active' => true,
                    ]
                );

                // Call the registered courier service.
                $manager->get($slug)->syncOffices();

                $this->info("{$slug} synchronized successfully.");

            } catch (Throwable $exception) {

                $failed = true;

                $this->error(
                    "{$slug}: {$exception->getMessage()}"
                );
            }
        }

        return $failed
            ? self::FAILURE
            : self::SUCCESS;
    }
}
