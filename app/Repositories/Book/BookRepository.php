<?php

namespace App\Repositories\Book;

use App\Book;
use App\Jobs\RetreiveBookContentsJob;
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

    public function store(
        array $data,
        array $authors
    ): Book {

        $book = Book::create($data);
        $book->authors()->attach($authors);

        RetreiveBookContentsJob::dispatch($book);

        return $book;
    }
}
