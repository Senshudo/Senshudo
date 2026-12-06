<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ScheduledArticleJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Article $article)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->article->update([
            'status' => ArticleStatus::PUBLISHED,
            'scheduled_for' => null,
        ]);

        dispatch(new DiscordPostJob($this->article));
    }
}
