<?php

namespace App\Console\Commands;

use App\Services\Demo\DemoWorkspace;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:demo')]
#[Description('Pripraví ukážkovú firmu a zmaže staré účty návštevníkov')]
class RefreshDemo extends Command
{
    public function handle(DemoWorkspace $demo): int
    {
        if (! config('cysa.demo')) {
            $this->info('Ukážka je vypnutá.');

            return self::SUCCESS;
        }

        $demo->ensure();
        $this->info('Zmazané účty návštevníkov: '.$demo->prune());

        return self::SUCCESS;
    }
}
