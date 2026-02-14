<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostBookRequest;
use App\Http\Resources\BookResource;
use App\Repositories\Book\BookRepositoryInterface;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    private BookRepositoryInterface $bookRepository;

    public function __construct(BookRepositoryInterface $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    public function index(Request $request)
    {
        // @TODO implement
        $books = $this->bookRepository->index(
            $request->input('title'),
            $request->input('authors'),
            $request->input('sortColumn'),
            $request->input('sortDirection', 'ASC'),
            $request->input('per_page', 15)
        );

        return BookResource::collection($books);
    }

    public function store(PostBookRequest $request)
    {
        // @TODO implement
        $data = $request->only([
            'isbn',
            'title',
            'description',
            'published_year',
            'price'
        ]);

        $book = $this->bookRepository->store(
            $data,
            $request->input('authors')
        );

        return (new BookResource($book))->response()->setStatusCode(201);
    }
}
