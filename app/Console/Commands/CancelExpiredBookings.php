<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('booking:cancel-expired {--hours=24 : Batas jam pending}')]
#[Description('Batalkan booking pending yang melewati batas waktu')]
class CancelExpiredBookings extends Command
{
    public function handle(): int
    {
        $hours = (int) $this->option('hours');

        if ($hours < 1) {
            $this->error('Batas jam harus lebih dari 0.');

            return self::FAILURE;
        }

        $count = Booking::query()
            ->where('status', Booking::STATUS_PENDING)
            ->where('created_at', '<', now()->subHours($hours))
            ->update(['status' => Booking::STATUS_CANCELLED]);

        $this->info("$count booking dibatalkan.");

        return self::SUCCESS;
    }
}
