<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ReviewFactory;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Kisame76\FilamentAdvancedRichEditor\Forms\Components\AdvancedRichEditor;

/**
 * @property int $id
 * @property int $article_id
 * @property string|null $oneliner
 * @property string|null $quote
 * @property float|null $overall
 * @property float|null $graphics
 * @property float|null $story
 * @property float|null $gameplay
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read Article $article
 *
 * @method static \Database\Factories\ReviewFactory factory($count = null, $state = [])
 * @method static Builder<static>|Review newModelQuery()
 * @method static Builder<static>|Review newQuery()
 * @method static Builder<static>|Review query()
 * @method static Builder<static>|Review whereArticleId($value)
 * @method static Builder<static>|Review whereCreatedAt($value)
 * @method static Builder<static>|Review whereGameplay($value)
 * @method static Builder<static>|Review whereGraphics($value)
 * @method static Builder<static>|Review whereId($value)
 * @method static Builder<static>|Review whereOneliner($value)
 * @method static Builder<static>|Review whereOverall($value)
 * @method static Builder<static>|Review whereQuote($value)
 * @method static Builder<static>|Review whereStory($value)
 * @method static Builder<static>|Review whereUpdatedAt($value)
 *
 * @mixin Model
 */
#[UseFactory(ReviewFactory::class)]
#[Fillable([
    'article_id',
    'oneliner',
    'quote',
    'overall',
    'graphics',
    'story',
    'gameplay',
])]
class Review extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'overall' => 'float',
            'graphics' => 'float',
            'story' => 'float',
            'gameplay' => 'float',
        ];
    }

    /** @return BelongsTo<Article, $this> */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public static function getForm(?Review $model): array
    {
        return [
            TextInput::make('oneliner')
                ->maxLength(255)
                ->default(fn () => $model?->oneliner),

            AdvancedRichEditor::make('quote')
                ->columnSpanFull(),

            TextInput::make('overall')
                ->numeric()
                ->step('.1')
                ->hint('Minimum: 0, Maximum: 10')
                ->rules(['min:0', 'max:10']),

            TextInput::make('graphics')
                ->numeric()
                ->step('.1')
                ->hint('Minimum: 0, Maximum: 10')
                ->rules(['min:0', 'max:10']),

            TextInput::make('story')
                ->numeric()
                ->step('.1')
                ->hint('Minimum: 0, Maximum: 10')
                ->rules(['min:0', 'max:10']),

            TextInput::make('gameplay')
                ->numeric()
                ->step('.1')
                ->hint('Minimum: 0, Maximum: 10')
                ->rules(['min:0', 'max:10']),
        ];
    }
}
