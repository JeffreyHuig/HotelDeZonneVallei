<?php

namespace App\Console\Commands;

use App\Models\Boeking;
use App\Models\HotelKamer;
use Illuminate\Console\Command;

class ReconcileHotelRoomAvailability extends Command
{
    protected $signature = 'rooms:reconcile-availability';

    protected $description = 'Updates room availability based on active and future bookings';

    public function handle(): int
    {
        $today = now()->toDateString();

        // Start from an available state. The bookings below will mark rooms that
        // still have a stay ending today or later as unavailable.
        HotelKamer::query()->update(['beschikbaarheid' => true]);

        $roomIdsWithCurrentOrFutureBooking = Boeking::query()
            ->whereDate('vertrekdatum', '>=', $today)
            ->pluck('kamernummer')
            ->unique();

        if ($roomIdsWithCurrentOrFutureBooking->isNotEmpty()) {
            HotelKamer::query()
                ->whereKey($roomIdsWithCurrentOrFutureBooking->all())
                ->update(['beschikbaarheid' => false]);
        }

        $this->info('Hotel room availability has been updated.');

        return self::SUCCESS;
    }
}
