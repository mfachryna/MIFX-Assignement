<?php

namespace App\Http\Controllers;

use App\Book;
use App\Http\Requests\PostBookRequest;
use App\Http\Resources\BookResource;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    public function __construct()
    {

    }

    public function index(Request $request)
    {
        // @TODO implement
        $books = Book::query()
            ->index()
            ->filterByTitle($request->input('title'))
            ->filterByAuthors($request->input('authors'))
            ->sortBy($request->input('sortColumn'), $request->input('sortDirection', 'ASC'))
            ->paginate($request->input('per_page', 15));

        return BookResource::collection($books);
    }

    public function store(PostBookRequest $request)
    {
        // @TODO implement
        $book = new Book();

        return new BookResource($book);
    }
}
