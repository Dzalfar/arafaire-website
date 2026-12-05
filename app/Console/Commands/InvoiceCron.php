<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InvoiceCron extends Command
{
    protected $signature = 'invoice:cron';
    protected $description = 'Background cron command';

    public function handle()
    {
        return Command::SUCCESS;
    }
}
