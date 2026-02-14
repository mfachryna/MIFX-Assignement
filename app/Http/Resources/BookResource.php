<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            // @TODO implement
            "id" => $this->id,
            "title" => $this->title,
            "isbn" => $this->isbn,
            "description" => $this->description,
            "price" => $this->price,
            "published_year" => $this->published_year,
            "authors" => $this->authors,
            "review" => [
                "avg" => round($this->reviews_avg_review ?? 0),
                "count" => $this->reviews_count ?? 0,
            ],
            "book_contents" => $this->bookContents,
            "price_rupiah" => usd_to_rupiah_format($this->price)
        ];
    }
}
