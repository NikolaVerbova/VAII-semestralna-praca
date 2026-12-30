<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Miestnosť v domácej knižnici (tabuľka `rooms`).
 */
class Room extends Model
{
    protected ?int $id = null;
    protected ?string $name = null;
    protected ?string $description = null;

    protected ?int $userId = null; // vlastník miestnosti

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): void
    {
        $this->userId = $userId;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

}
