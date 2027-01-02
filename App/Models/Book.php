<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Kniha (tabuľka `books`). Cudzí kľúč `roomId` odkazuje na miestnosť (`rooms.id`).
 */
class Book extends Model
{
    protected ?int $id = null;
    protected ?string $title = null;
    protected ?string $author = null;
    protected ?int $publishYear = null;
    protected ?string $shelf = null;
    protected ?int $isAvailable = 1;
    protected ?int $roomId = null;
    protected ?int $borrowedBy = null;
    protected ?string $borrowedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(?string $author): void
    {
        $this->author = $author;
    }

    public function getPublishYear(): ?int
    {
        return $this->publishYear;
    }

    public function setPublishYear(?int $publishYear): void
    {
        $this->publishYear = $publishYear;
    }

    public function getShelf(): ?string
    {
        return $this->shelf;
    }

    public function setShelf(?string $shelf): void
    {
        $this->shelf = $shelf;
    }

    public function isAvailable(): bool
    {
        return (int)$this->isAvailable === 1;
    }

    public function getBorrowedBy(): ?int
    {
        return $this->borrowedBy;
    }

    public function getBorrowedAt(): ?string
    {
        return $this->borrowedAt;
    }

    /**
     * Vypožičia voľnú knihu. Podmienka `isAvailable` = 1 priamo v UPDATE zabráni tomu,
     * aby si tú istú knihu naraz vypožičali dvaja používatelia.
     */
    public static function borrow(int $bookId, int $userId): void
    {
        self::executeRawSQL(
            'UPDATE `books` SET `isAvailable` = 0, `borrowedBy` = ?, `borrowedAt` = ? '
            . 'WHERE `id` = ? AND `isAvailable` = 1',
            [$userId, date('Y-m-d H:i:s'), $bookId]
        );
    }

    /** Vráti knihu, bude opäť voľná pre všetkých */
    public function giveBack(): void
    {
        $this->isAvailable = 1;
        $this->borrowedBy = null;
        $this->borrowedAt = null;
        $this->save();
    }

    public function getRoomId(): ?int
    {
        return $this->roomId;
    }

    public function setRoomId(?int $roomId): void
    {
        $this->roomId = $roomId;
    }
}
