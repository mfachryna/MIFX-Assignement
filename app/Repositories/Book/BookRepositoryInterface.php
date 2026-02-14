<?php

namespace App\Repositories\Book;

use App\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BookRepositoryInterface
{
    public function index(
        ?string $title,
        ?string $authors,
        ?string $sortColumn,
        string $sortDirection = 'ASC',
        int $perPage = 15
    ): LengthAwarePaginator;

    public function store(
        array $data,
        array $authors
    ): Book;
}
