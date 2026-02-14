<?php

namespace App\Repositories\BookReview;

use App\Book;
use App\BookReview;

class BookReviewRepository implements BookReviewRepositoryInterface
{
    public function store(
        int $bookId,
        int $userId,
        array $data
    ): BookReview {
        $book = Book::findOrFail($bookId);

        $review = new BookReview($data);
        $review->book_id = $book->id;
        $review->user_id = $userId;

        $book->reviews()->save($review);

        return $review;
    }

    public function destroy(
        int $bookId,
        int $reviewId,
    ): void {
        $book = Book::findOrFail($bookId);
        $book->reviews()->findOrFail($reviewId)->delete();
    }
}
