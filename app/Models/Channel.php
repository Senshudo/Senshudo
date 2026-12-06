<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ChannelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $twitch_id
 * @property string $channel_name
 * @property bool $is_online
 * @property string|null $online_webhook_id
 * @property string|null $offline_webhook_id
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 *
 * @method static \Database\Factories\ChannelFactory factory($count = null, $state = [])
 * @method static Builder<static>|Channel newModelQuery()
 * @method static Builder<static>|Channel newQuery()
 * @method static Builder<static>|Channel query()
 * @method static Builder<static>|Channel whereChannelName($value)
 * @method static Builder<static>|Channel whereCreatedAt($value)
 * @method static Builder<static>|Channel whereId($value)
 * @method static Builder<static>|Channel whereIsOnline($value)
 * @method static Builder<static>|Channel whereOfflineWebhookId($value)
 * @method static Builder<static>|Channel whereOnlineWebhookId($value)
 * @method static Builder<static>|Channel whereTwitchId($value)
 * @method static Builder<static>|Channel whereUpdatedAt($value)
 *
 * @mixin Model
 */
#[UseFactory(ChannelFactory::class)]
#[Fillable([
    'twitch_id',
    'channel_name',
    'is_online',
    'online_webhook_id',
    'offline_webhook_id',
])]
class Channel extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_online' => 'boolean',
        ];
    }
}
