<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Používateľ aplikácie (tabuľka `users`).
 */
class User extends Model
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_USER = 'user';
    public const ROLES = [self::ROLE_USER => 'Používateľ', self::ROLE_ADMIN => 'Administrátor'];

    protected ?int $id = null;
    protected ?string $username = null;
    protected ?string $passwordHash = null;
    protected ?string $role = self::ROLE_USER;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function setPassword(string $password): void
    {
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, (string)$this->passwordHash);
    }
}
