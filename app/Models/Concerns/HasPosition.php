<?php

namespace App\Models\Concerns;

use App\Enums\Direction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Manual ordering inside a game: new records go to the end
 * and can then be moved up or down one step at a time.
 */
trait HasPosition
{
    public static function bootHasPosition(): void
    {
        static::creating(function (self $model) {
            $model->position ??= (int) $model->siblings()->max('position') + 1;
        });
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    /**
     * Swap places with the nearest record in the given direction.
     * Does nothing when the record is already first or last.
     */
    public function move(Direction $direction): void
    {
        $neighbour = $this->siblings()
            ->whereKeyNot($this->getKey())
            ->where('position', $direction === Direction::Up ? '<' : '>', $this->position)
            ->orderBy('position', $direction === Direction::Up ? 'desc' : 'asc')
            ->first();

        if ($neighbour === null) {
            return;
        }

        DB::transaction(function () use ($neighbour) {
            [$this->position, $neighbour->position] = [$neighbour->position, $this->position];

            $this->save();
            $neighbour->save();
        });
    }

    protected function siblings(): Builder
    {
        return static::query()->where('game_id', $this->game_id);
    }
}
