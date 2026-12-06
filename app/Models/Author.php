<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\AuthorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property string $slug
 * @property bool $is_active
 * @property string|null $position
 * @property string|null $twitter
 * @property int|null $discord_user_id
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Collection<int, Article> $articles
 * @property-read int|null $articles_count
 * @property-read string $avatar
 * @property-read MediaCollection<int, Media> $media
 * @property-read int|null $media_count
 * @property-read User|null $user
 *
 * @method static \Database\Factories\AuthorFactory factory($count = null, $state = [])
 * @method static Builder<static>|Author newModelQuery()
 * @method static Builder<static>|Author newQuery()
 * @method static Builder<static>|Author query()
 * @method static Builder<static>|Author whereCreatedAt($value)
 * @method static Builder<static>|Author whereDiscordUserId($value)
 * @method static Builder<static>|Author whereId($value)
 * @method static Builder<static>|Author whereIsActive($value)
 * @method static Builder<static>|Author whereName($value)
 * @method static Builder<static>|Author wherePosition($value)
 * @method static Builder<static>|Author whereSlug($value)
 * @method static Builder<static>|Author whereTwitter($value)
 * @method static Builder<static>|Author whereUpdatedAt($value)
 * @method static Builder<static>|Author whereUserId($value)
 *
 * @mixin Model
 */
#[UseFactory(AuthorFactory::class)]
#[Fillable([
    'user_id',
    'name',
    'slug',
    'is_active',
    'position',
    'twitter',
    'discord_user_id',
])]
#[RouteKey('slug')]
class Author extends Model implements HasMedia
{
    use HasFactory;
    use HasSlug;
    use InteractsWithMedia;

    protected $with = ['user'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function registerMediaCollections(): void
    {
        $hash = md5(str($this->user->email ?? 'admin@senshudo.tv')->trim()->lower());

        $this->addMediaCollection('avatar')
            ->useFallbackUrl(sprintf('https://www.gravatar.com/avatar/%s?s=256&d=mp', $hash))
            ->singleFile();
    }

    protected function avatar(): Attribute
    {
        return Attribute::make(fn (): string => $this->getFirstMediaUrl('avatar'));
    }

    /** @return HasMany<Article, $this> */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
