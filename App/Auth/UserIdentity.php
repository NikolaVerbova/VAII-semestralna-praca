<?php

namespace App\Auth;

use App\Models\Room;
use App\Models\User;
use Framework\Core\IIdentity;

/**
 * Identita prihláseného používateľa uložená v session (bez hashu hesla).
 */
class UserIdentity implements IIdentity
{
    private int $id;
    private string $name;
    private string $role;

    public function __construct(User $user)
    {
        $this->id = $user->getId();
        $this->name = $user->getUsername();
        $this->role = $user->getRole();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isAdmin(): bool
    {
        return $this->role === User::ROLE_ADMIN;
    }

    /** Admin spravuje všetky miestnosti, používateľ iba vlastné. Kniha bez miestnosti (null) patrí len adminovi. */
    public function canManageRoom(?Room $room): bool
    {
        return $this->isAdmin() || ($room !== null && $room->getUserId() === $this->id);
    }
}
