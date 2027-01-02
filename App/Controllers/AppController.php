<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Core\Model;
use Framework\Http\HttpException;
use Framework\Http\Request;

/**
 * Spoločný základ controllerov – veci, ktoré by sa inak v každom opakovali.
 */
abstract class AppController extends BaseController
{
    /** Predvolene je obsah dostupný iba prihláseným */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    protected function requirePost(Request $request): void
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
    }

    /**
     * @param class-string<Model> $model
     */
    protected function findOr404(string $model, int $id): Model
    {
        return $model::getOne($id) ?? throw new HttpException(404);
    }

    /**
     * @param class-string<Model> $model
     * @return Model[] všetky záznamy indexované podľa id
     */
    protected function allById(string $model): array
    {
        $result = [];
        foreach ($model::getAll() as $item) {
            $result[$item->getId()] = $item;
        }
        return $result;
    }
}
