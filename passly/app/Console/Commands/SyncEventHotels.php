<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Services\HotelFinder;
use Illuminate\Console\Command;

class SyncEventHotels extends Command
{
    protected $signature = 'hotels:sync {slug? : Slug event (kosongkan untuk semua event)}';

    protected $description = 'Cari hotel terdekat (radius 3 km) untuk event lewat API';

    public function handle(HotelFinder $finder): int
    {
        $events = Event::query()
            ->when($this->argument('slug'), fn ($q, $s) => $q->where('slug', $s))
            ->get();

        foreach ($events as $event) {
            try {
                $n = $finder->syncEvent($event);
                $this->info("{$event->title}: {$n} hotel");
            } catch (\Throwable $e) {
                $this->error("{$event->title}: gagal ({$e->getMessage()})");
            }

            sleep(1); // sopan terhadap server publik
        }

        return self::SUCCESS;
    }
}