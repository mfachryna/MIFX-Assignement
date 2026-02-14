<?php

namespace App\Repositories;

use App\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BookRepository implements BookRepositoryInterface
{
    public function index(
        ?string $title,
        ?string $authors,
        ?string $sortColumn,
        string $sortDirection = 'ASC',
        int $perPage = 15
    ): LengthAwarePaginator {
        return Book::index()
            ->filterByTitle($title)
            ->filterByAuthors($authors)
            ->sortBy($sortColumn, $sortDirection)
            ->paginate($perPage);
    }
}
