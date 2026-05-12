<?php

namespace App\Console\Commands;

use App\Models\SeatLock;
use Illuminate\Console\Command;

class CleanExpiredSeatLocks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seats:clean-locks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove expired seat locks from the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = SeatLock::where('expires_at', '<', now())->delete();
        
        $this->info("Cleaned up {$count} expired seat locks.");
        
        return Command::SUCCESS;
    }
}
