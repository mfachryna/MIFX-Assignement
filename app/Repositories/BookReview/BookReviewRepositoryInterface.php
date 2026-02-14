<?php

namespace App\Repositories\BookReview;

use App\BookReview;

interface BookReviewRepositoryInterface
{
    public function store(
        int $bookId,
        int $userId,
        array $data
    ): BookReview;

    public function destroy(
        int $bookId,
        int $reviewId
    ): void;
}
