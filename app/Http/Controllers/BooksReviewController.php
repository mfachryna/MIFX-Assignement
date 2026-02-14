<?php

namespace App\Http\Controllers;

use App\BookReview;
use App\Http\Requests\PostBookReviewRequest;
use App\Http\Resources\BookReviewResource;
use App\Repositories\BookReview\BookReviewRepositoryInterface;
use Illuminate\Http\Request;

class BooksReviewController extends Controller
{
    private BookReviewRepositoryInterface $bookReviewRepository;

    public function __construct(BookReviewRepositoryInterface $bookReviewRepository)
    {
        $this->bookReviewRepository = $bookReviewRepository;
    }

    public function store(int $bookId, PostBookReviewRequest $request)
    {
        // @TODO implement
        $bookReview = $this->bookReviewRepository->store(
            $bookId,
            $request->user()->id,
            $request->validated()
        );

        return new BookReviewResource($bookReview);
    }

    public function destroy(int $bookId, int $reviewId, Request $request)
    {
        // @TODO implement
        $this->bookReviewRepository->destroy(
            $bookId,
            $reviewId
        );

        return response()->noContent();
    }
}
