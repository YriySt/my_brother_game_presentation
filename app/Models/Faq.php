<?php

namespace App\Models;

use App\Models\Concerns\HasPosition;
use App\Models\Concerns\HasTranslations;
use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['question', 'answer', 'position'])]
class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory, HasPosition, HasTranslations;

    protected function casts(): array
    {
        return [
            'question' => 'array',
            'answer' => 'array',
            'position' => 'integer',
        ];
    }

    /** @return BelongsTo<Game, $this> */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Plain text; blank lines separate paragraphs.
     *
     * @return list<string>
     */
    public function answerParagraphs(): array
    {
        $text = trim($this->translate('answer'));

        return $text === '' ? [] : preg_split('/\R\s*\R/u', $text);
    }
}
