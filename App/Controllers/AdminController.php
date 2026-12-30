<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Správa používateľských účtov – prístupná iba administrátorovi.
 */
class AdminController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }

    public function index(Request $request): Response
    {
        return $this->html(['users' => User::getAll(orderBy: '`username` asc')]);
    }

    public function add(Request $request): Response
    {
        return $this->html(['account' => new User(), 'errors' => []], 'form');
    }

    public function edit(Request $request): Response
    {
        return $this->html(['account' => $this->getUserOr404((int)$request->value('id')), 'errors' => []], 'form');
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $account = $id > 0 ? $this->getUserOr404($id) : new User();
        $username = trim((string)$request->post('username'));
        $password = (string)$request->post('password');
        $role = (string)$request->post('role');

        $errors = [];
        if ($username === '' || mb_strlen($username) > 50) {
            $errors[] = 'Prihlasovacie meno musí mať 1 až 50 znakov.';
        } else {
            $same = User::getAll('`username` = ?', [$username]);
            if (count($same) > 0 && $same[0]->getId() !== $account->getId()) {
                $errors[] = 'Toto prihlasovacie meno už existuje.';
            }
        }
        // pri úprave účtu znamená prázdne heslo "nemeniť"
        if (($id <= 0 || $password !== '') && mb_strlen($password) < 8) {
            $errors[] = 'Heslo musí mať aspoň 8 znakov.';
        }
        if (!array_key_exists($role, User::ROLES)) {
            $errors[] = 'Neplatná rola.';
        } elseif ($account->getId() === $this->user->getId() && $role !== User::ROLE_ADMIN) {
            $errors[] = 'Sami sebe nemôžete odobrať rolu administrátora.';
        }

        $account->setUsername($username);
        if (array_key_exists($role, User::ROLES)) {
            $account->setRole($role);
        }
        if (count($errors) > 0) {
            return $this->html(['account' => $account, 'errors' => $errors], 'form');
        }

        if ($password !== '') {
            $account->setPassword($password);
        }
        $account->save();
        return $this->redirect($this->url('admin.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $account = $this->getUserOr404((int)$request->post('id'));
        if ($account->getId() === $this->user->getId()) {
            throw new HttpException(403);
        }
        $account->delete();
        return $this->redirect($this->url('admin.index'));
    }

    private function getUserOr404(int $id): User
    {
        $user = User::getOne($id);
        if ($user === null) {
            throw new HttpException(404);
        }
        return $user;
    }
}
