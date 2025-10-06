<?php

namespace App\Console\Commands;

use App\Events\ChangeProgressValue;
use Illuminate\Console\Command;

class ChangeProgress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'change:progress {--progress=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle() : void
    {
        broadcast(new ChangeProgressValue($this->option('progress')));
    }
}
