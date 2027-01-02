<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Kniha (tabuľka `books`). Cudzí kľúč `shelfId` odkazuje na policu (`shelves.id`).
 */
class Book extends Model
{
    /** Najstarší povolený rok vydania (vynález kníhtlače) */
    public const MIN_YEAR = 1000;

    protected ?int $id = null;
    protected ?string $title = null;
    protected ?string $author = null;
    protected ?int $publishYear = null;
    protected ?int $shelfId = null;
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

    public function getShelfId(): ?int
    {
        return $this->shelfId;
    }

    public function setShelfId(?int $shelfId): void
    {
        $this->shelfId = $shelfId;
    }

    public function isAvailable(): bool
    {
        return $this->borrowedBy === null;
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
     * Vypožičia voľnú knihu. Podmienka `borrowedBy` IS NULL priamo v UPDATE zabráni tomu,
     * aby si tú istú knihu naraz vypožičali dvaja používatelia.
     */
    public static function borrow(int $bookId, int $userId): void
    {
        self::executeRawSQL(
            'UPDATE `books` SET `borrowedBy` = ?, `borrowedAt` = ? '
            . 'WHERE `id` = ? AND `borrowedBy` IS NULL',
            [$userId, date('Y-m-d H:i:s'), $bookId]
        );
    }

    /** Vráti knihu, bude opäť voľná pre všetkých */
    public function giveBack(): void
    {
        $this->borrowedBy = null;
        $this->borrowedAt = null;
        $this->save();
    }
}
