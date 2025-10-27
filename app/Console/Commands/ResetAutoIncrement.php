<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetAutoIncrement extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:reset-auto-increment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset AUTO_INCREMENT untuk tabel category, brand, and products.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::statement('ALTER TABLE category AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE brand AUTO_INCREMENT = 1');
        DB::statement('ALTER TABLE products AUTO_INCREMENT = 1');

        $this->info('AUTO_INCREMENT telah berhasil direset!');
    }
}
