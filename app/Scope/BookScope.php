<?php

namespace App\Scope;

use Illuminate\Database\Eloquent\Builder;

trait BookScope
{
    public function scopeIndex(Builder $query): Builder
    {
        return $query->with([
            'authors',
            'bookContents'
        ])
            ->withAvg('reviews', 'review')
            ->withCount('reviews');
    }
    public function scopeFilterByTitle(
        Builder $query,
        ?string $title
    ): Builder {
        return $query->when(
            $title,
            fn(Builder $query) => $query->where('title', 'LIKE', "%{$title}%")
        );
    }

    public function scopeFilterByAuthors(
        Builder $query,
        ?string $authors
    ): Builder {
        return $query->when($authors, function (Builder $query) use ($authors) {
            $authorIds = explode(',', $authors);
            $query->whereHas(
                'authors',
                fn(Builder $sub) => $sub->whereIn('authors.id', $authorIds)
            );
        });
    }

    public function scopeSortBy(
        Builder $query,
        ?string $column,
        string $direction = 'ASC'
    ): Builder {
        return $query->when($column, function (Builder $query) use ($column, $direction) {
            $sortColumn = $column === 'avg_review' ? 'reviews_avg_review' : $column;
            $query->orderBy(
                $sortColumn,
                $direction
            );
        });
    }
}