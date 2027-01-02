<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Polica (tabuľka `shelves`), patrí jednej miestnosti.
 */
class Shelf extends Model
{
    // predvolená konvencia by z názvu triedy urobila `shelfs`
    protected static ?string $tableName = 'shelves';

    protected ?int $id = null;
    protected ?int $roomId = null;
    protected ?string $name = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRoomId(): ?int
    {
        return $this->roomId;
    }

    public function setRoomId(int $roomId): void
    {
        $this->roomId = $roomId;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }
}
