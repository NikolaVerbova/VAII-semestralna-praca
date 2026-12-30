<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\AppUser;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Overenie používateľa voči tabuľke `users`.
 */
class DatabaseAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $users = User::getAll('`username` = ?', [$username]);
        $user = $users[0] ?? null;
        return $user !== null && $user->verifyPassword($password) ? new UserIdentity($user) : null;
    }

    public function login(string $username, string $password): bool
    {
        $logged = parent::login($username, $password);
        if ($logged) {
            session_regenerate_id(true); // ochrana proti session fixation
        }
        return $logged;
    }

    /**
     * Údaje sa pri každej požiadavke načítajú z databázy, takže zmazanie účtu alebo zmena roly platí okamžite.
     */
    public function getUser(): AppUser
    {
        $identity = parent::getUser()->getIdentity();
        if (!$identity instanceof UserIdentity) {
            return new AppUser();
        }
        $user = User::getOne($identity->getId());
        return new AppUser($user === null ? null : new UserIdentity($user));
    }
}
