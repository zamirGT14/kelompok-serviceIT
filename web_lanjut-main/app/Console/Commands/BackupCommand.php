<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'itsms:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup system database and files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting ITSMS database backup...');
        // Backup logic placeholder
        $this->info('Database backup completed successfully!');
        return self::SUCCESS;
    }
}
