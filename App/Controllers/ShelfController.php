<?php

namespace App\Controllers;

use App\Controllers\AppController;
use App\Models\Room;
use App\Models\Shelf;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Správa políc (CRUD). Police spravuje vlastník miestnosti a admin, zoznam je na stránke miestnosti.
 */
class ShelfController extends AppController
{
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('room.index'));
    }

    public function add(Request $request): Response
    {
        $shelf = new Shelf();
        $shelf->setRoomId($this->getManagedRoom((int)$request->value('roomId'))->getId());
        return $this->form($shelf);
    }

    public function edit(Request $request): Response
    {
        return $this->form($this->getManagedShelf((int)$request->value('id')));
    }

    public function save(Request $request): Response
    {
        $this->requirePost($request);

        $id = (int)$request->post('id');
        if ($id > 0) {
            $shelf = $this->getManagedShelf($id);
        } else {
            $shelf = new Shelf();
            $shelf->setRoomId($this->getManagedRoom((int)$request->post('roomId'))->getId());
        }
        $name = trim((string)$request->post('name'));
        $shelf->setName($name);

        $errors = [];
        if ($name === '' || mb_strlen($name) > 30) {
            $errors[] = 'Názov police musí mať 1 až 30 znakov.';
        } else {
            $same = Shelf::getAll('`roomId` = ? AND `name` = ?', [$shelf->getRoomId(), $name]);
            if (count($same) > 0 && $same[0]->getId() !== $shelf->getId()) {
                $errors[] = 'V tejto miestnosti už polica s takým názvom je.';
            }
        }
        if (count($errors) > 0) {
            return $this->form($shelf, $errors);
        }

        $shelf->save();
        return $this->backToRoom($shelf);
    }

    /** Knihy zo zmazanej police ostanú nezaradené (zabezpečí to cudzí kľúč) */
    public function delete(Request $request): Response
    {
        $this->requirePost($request);
        $shelf = $this->getManagedShelf((int)$request->post('id'));
        $shelf->delete();
        return $this->backToRoom($shelf);
    }

    private function getManagedRoom(int $id): Room
    {
        $room = $this->findOr404(Room::class, $id);
        if (!$this->user->canManageRoom($room)) {
            throw new HttpException(403);
        }
        return $room;
    }

    private function getManagedShelf(int $id): Shelf
    {
        $shelf = $this->findOr404(Shelf::class, $id);
        $this->getManagedRoom($shelf->getRoomId());
        return $shelf;
    }

    private function backToRoom(Shelf $shelf): Response
    {
        return $this->redirect($this->url('room.show', ['id' => $shelf->getRoomId()]));
    }

    private function form(Shelf $shelf, array $errors = []): Response
    {
        return $this->html(compact('shelf', 'errors'), 'form');
    }
}
