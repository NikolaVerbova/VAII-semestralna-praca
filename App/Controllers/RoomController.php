<?php

namespace App\Controllers;

use App\Controllers\AppController;
use App\Models\Book;
use App\Models\Room;
use App\Models\Shelf;
use App\Models\User;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Správa miestností (CRUD): zoznam, pridanie, úprava a zmazanie.
 */
class RoomController extends AppController
{
    /** Zoznam miestností (Read) */
    public function index(Request $request): Response
    {
        $shelves = $this->allById(Shelf::class);
        $bookCounts = [];
        foreach (Book::getAll('`shelfId` IS NOT NULL') as $book) {
            $roomId = $shelves[$book->getShelfId()]->getRoomId();
            $bookCounts[$roomId] = ($bookCounts[$roomId] ?? 0) + 1;
        }

        $owners = array_map(fn(User $owner) => $owner->getUsername(), $this->allById(User::class));

        $rooms = $this->user->isAdmin()
            ? Room::getAll(orderBy: '`name` asc')
            : Room::getAll('`userId` = ?', [$this->user->getId()], '`name` asc');

        return $this->html([
            'rooms' => $rooms,
            'bookCounts' => $bookCounts,
            'owners' => $owners,
        ]);
    }

    /** Police miestnosti a knihy na nich, zoradené podľa políc */
    public function show(Request $request): Response
    {
        $room = $this->getRoomOr404((int)$request->value('id'));
        $shelves = Shelf::getAll('`roomId` = ?', [$room->getId()], '`name` asc');

        $books = [];
        foreach ($shelves as $shelf) {
            foreach (Book::getAll('`shelfId` = ?', [$shelf->getId()], '`title` asc') as $book) {
                $books[] = ['book' => $book, 'shelf' => $shelf->getName()];
            }
        }

        return $this->html(compact('room', 'shelves', 'books'));
    }

    /** Prázdny formulár (Create) */
    public function add(Request $request): Response
    {
        return $this->form(new Room());
    }

    /** Predvyplnený formulár (Update) */
    public function edit(Request $request): Response
    {
        $room = $this->getRoomOr404((int)$request->value('id'));
        return $this->form($room);
    }

    /** Uloženie nového alebo upraveného záznamu */
    public function save(Request $request): Response
    {
        $this->requirePost($request);

        // nová miestnosť, alebo úprava existujúcej?
        $id = (int)$request->post('id');
        $room = $id > 0 ? $this->getRoomOr404($id) : new Room();

        $description = trim((string)$request->post('description'));

        $room->setName(trim((string)$request->post('name')));
        $room->setDescription($description === '' ? null : $description);

        // vlastníka mení iba admin, nová miestnosť používateľa patrí jemu
        if ($this->user->isAdmin()) {
            $ownerId = (int)$request->post('userId');
            $room->setUserId($ownerId > 0 ? $ownerId : null);
        } elseif ($id <= 0) {
            $room->setUserId($this->user->getId());
        }

        $errors = $this->validate($room);
        if (count($errors) > 0) {
            return $this->form($room, $errors);
        }

        $room->save();
        return $this->redirect($this->url('room.index'));
    }

    /** Zmazanie záznamu (Delete) */
    public function delete(Request $request): Response
    {
        $this->requirePost($request);
        $room = $this->getRoomOr404((int)$request->post('id'));
        $room->delete();
        return $this->redirect($this->url('room.index'));
    }

    private function getRoomOr404(int $id): Room
    {
        $room = $this->findOr404(Room::class, $id);
        if (!$this->user->canManageRoom($room)) {
            throw new HttpException(403);
        }
        return $room;
    }

    private function form(Room $room, array $errors = []): Response
    {
        $users = $this->user->isAdmin() ? User::getAll(orderBy: '`username` asc') : [];
        return $this->html(compact('room', 'errors', 'users'), 'form');
    }

    private function validate(Room $room): array
    {
        $errors = [];
        if ($room->getName() === '') {
            $errors[] = 'Názov miestnosti nesmie byť prázdny.';
        } elseif (mb_strlen($room->getName()) > 100) {
            $errors[] = 'Názov miestnosti môže mať najviac 100 znakov.';
        }
        if ($room->getDescription() !== null && mb_strlen($room->getDescription()) > 255) {
            $errors[] = 'Popis môže mať najviac 255 znakov.';
        }
        if ($room->getUserId() !== null && User::getOne($room->getUserId()) === null) {
            $errors[] = 'Vybraný vlastník neexistuje.';
        }
        return $errors;
    }
}
