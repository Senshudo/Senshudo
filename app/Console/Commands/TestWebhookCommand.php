<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Events\LiveStreamUpdated;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description('Command description')]
#[Signature('app:test-webhook-command')]
class TestWebhookCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        event(new LiveStreamUpdated('senshudo', true));
    }
}
