<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Hodnotenie knihy používateľom (tabuľka `reviews`).
 */
class Review extends Model
{
    protected ?int $id = null;
    protected ?int $userId = null;
    protected ?int $bookId = null;
    protected ?int $rating = null;
    protected ?string $comment = null;
    protected ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getUserId(): ?int
    {
        return $this->userId;
    }
    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }
    public function getBookId(): ?int
    {
        return $this->bookId;
    }
    public function setBookId(int $bookId): void
    {
        $this->bookId = $bookId;
    }
    public function getRating(): ?int
    {
        return $this->rating;
    }
    public function setRating(?int $rating): void
    {
        $this->rating = $rating;
    }
    public function getComment(): ?string
    {
        return $this->comment;
    }
    public function setComment(?string $comment): void
    {
        $this->comment = $comment;
    }
    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
}
