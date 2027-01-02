<?php

namespace App\Controllers;

use App\Controllers\AppController;
use App\Models\Book;
use App\Models\Room;
use App\Models\Shelf;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Katalóg kníh (CRUD): zoznam, pridanie, úprava (vrátane zmeny miestnosti) a zmazanie.
 */
class BookController extends AppController
{
    /** Katalóg je verejný, zmeny iba pre prihlásených */
    public function authorize(Request $request, string $action): bool
    {
        return in_array($action, ['index', 'search']) || parent::authorize($request, $action);
    }

    private const SORTS = [
        'title' => '`title` COLLATE utf8mb4_slovak_ci',
        'author' => '`author` COLLATE utf8mb4_slovak_ci, `title`',
        'year' => '`publishYear` IS NULL, `publishYear`, `title`',
    ];

    /** Stránka katalógu, samotné knihy si načíta JavaScript cez search() */
    public function index(Request $request): Response
    {
        return $this->html(['rooms' => Room::getAll(orderBy: '`name` asc')]);
    }

    /** Filtrované a zoradené knihy vo formáte JSON (Read) */
    public function search(Request $request): Response
    {
        $where = ['1 = 1'];
        $params = [];

        $room = (string)$request->get('room');
        if ($room === 'none') {
            $where[] = '`shelfId` IS NULL';
        } elseif ($room === 'mine' && $this->user->isLoggedIn()) {
            $where[] = '`shelfId` IN (SELECT s.`id` FROM `shelves` s '
                . 'JOIN `rooms` r ON r.`id` = s.`roomId` WHERE r.`userId` = ?)';
            $params[] = $this->user->getId();
        } elseif ((int)$room > 0) {
            $where[] = '`shelfId` IN (SELECT `id` FROM `shelves` WHERE `roomId` = ?)';
            $params[] = (int)$room;
        }

        // police ponúkame podľa vybranej miestnosti, ostatné filtre ich neobmedzujú
        $used = [];
        foreach (Book::getAll(implode(' AND ', $where), $params) as $book) {
            if ($book->getShelfId() !== null) {
                $used[$book->getShelfId()] = true;
            }
        }
        $rooms = $this->allById(Room::class);
        $allShelves = $this->allById(Shelf::class);
        $shelves = [];
        foreach (Shelf::getAll(orderBy: '`name` asc') as $item) {
            if (isset($used[$item->getId()])) {
                // bez vybranej miestnosti môžu mať dve police rovnaký názov
                $label = (int)$room > 0 ? $item->getName()
                    : $item->getName() . ' (' . $rooms[$item->getRoomId()]->getName() . ')';
                $shelves[] = ['id' => $item->getId(), 'label' => $label];
            }
        }

        $query = mb_substr(trim((string)$request->get('q')), 0, 150);
        if ($query !== '') {
            $like = '%' . addcslashes($query, '%_\\') . '%';
            $where[] = '(`title` LIKE ? OR `author` LIKE ?)';
            array_push($params, $like, $like);
        }
        $shelf = (int)$request->get('shelf');
        if ($shelf > 0) {
            $where[] = '`shelfId` = ?';
            $params[] = $shelf;
        }
        $availability = (string)$request->get('avail');
        if ($availability === 'available') {
            $where[] = '`borrowedBy` IS NULL';
        } elseif ($availability === 'borrowed') {
            $where[] = '`borrowedBy` IS NOT NULL';
        }

        $orderBy = self::SORTS[(string)$request->get('sort')] ?? self::SORTS['title'];
        $books = [];
        foreach (Book::getAll(implode(' AND ', $where), $params, $orderBy) as $book) {
            // nezaradená kniha nemá policu, null nesmie byť kľúčom poľa
            $item = $book->getShelfId() === null ? null : $allShelves[$book->getShelfId()];
            $books[] = $this->toArray($book, $item, $item === null ? null : $rooms[$item->getRoomId()]);
        }

        return $this->json(['books' => $books, 'shelves' => $shelves]);
    }

    /** Prázdny formulár (Create) */
    public function add(Request $request): Response
    {
        return $this->form($request, new Book());
    }

    /** Predvyplnený formulár (Update) */
    public function edit(Request $request): Response
    {
        $book = $this->getEditableBook((int)$request->value('id'));
        return $this->form($request, $book);
    }

    /** Uloženie novej alebo upravenej knihy */
    public function save(Request $request): Response
    {
        $this->requirePost($request);

        $id = (int)$request->post('id');
        $book = $id > 0 ? $this->getEditableBook($id) : new Book();

        $yearText = trim((string)$request->post('publishYear'));
        $year = $yearText === '' ? null : filter_var($yearText, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => Book::MIN_YEAR, 'max_range' => (int)date('Y')],
        ]);
        $shelfId = (int)$request->post('shelfId');

        $book->setTitle(trim((string)$request->post('title')));
        $book->setAuthor(trim((string)$request->post('author')));
        $book->setPublishYear($year === false ? null : $year);
        $book->setShelfId($shelfId > 0 ? $shelfId : null);

        $errors = $this->validate($book, $year !== false);
        if (count($errors) > 0) {
            return $this->form($request, $book, $errors);
        }

        $book->save();
        return $this->redirectBack($request);
    }

    /** Zmazanie knihy (Delete), nezaradenú knihu môže zmazať iba admin */
    public function delete(Request $request): Response
    {
        $this->requirePost($request);
        $book = $this->findOr404(Book::class, (int)$request->post('id'));
        $this->requireRoomAccess($this->roomOf($book));
        $book->delete();
        return $this->redirectBack($request);
    }

    /** Vyradí knihu z police a miestnosti, v knižnici ostane */
    public function unassign(Request $request): Response
    {
        $this->requirePost($request);
        $book = $this->findOr404(Book::class, (int)$request->post('id'));
        $this->requireRoomAccess($this->roomOf($book));
        $book->setShelfId(null);
        $book->save();
        return $this->redirectBack($request);
    }

    private function toArray(Book $book, ?Shelf $shelf, ?Room $room): array
    {
        $loggedIn = $this->user->isLoggedIn();
        return [
            'id' => $book->getId(),
            'title' => $book->getTitle(),
            'author' => $book->getAuthor(),
            'year' => $book->getPublishYear(),
            'room' => $room?->getName(),
            'shelf' => $shelf?->getName(),
            'available' => $book->isAvailable(),
            // nezaradenú knihu môže upraviť a zaradiť každý prihlásený
            'canEdit' => $loggedIn && ($room === null || $this->user->canManageRoom($room)),
            'canDelete' => $loggedIn && $this->user->canManageRoom($room),
            'editUrl' => $this->url('book.edit', ['id' => $book->getId()]),
        ];
    }

    private function roomOf(Book $book): ?Room
    {
        if ($book->getShelfId() === null) {
            return null;
        }
        return Room::getOne(Shelf::getOne($book->getShelfId())->getRoomId());
    }

    private function requireRoomAccess(?Room $room): void
    {
        if (!$this->user->canManageRoom($room)) {
            throw new HttpException(403);
        }
    }

    private function getEditableBook(int $id): Book
    {
        $book = $this->findOr404(Book::class, $id);
        $room = $this->roomOf($book);
        if ($room !== null) {
            $this->requireRoomAccess($room);
        }
        return $book;
    }

    /** Formulár ponúka iba police v miestnostiach, ktoré môže používateľ spravovať */
    private function form(Request $request, Book $book, array $errors = []): Response
    {
        $rooms = $this->user->isAdmin()
            ? Room::getAll(orderBy: '`name` asc')
            : Room::getAll('`userId` = ?', [$this->user->getId()], '`name` asc');
        $shelves = [];
        foreach (Shelf::getAll(orderBy: '`name` asc') as $shelf) {
            $shelves[$shelf->getRoomId()][] = $shelf;
        }
        $returnRoom = (int)$request->value('returnRoom');
        return $this->html(compact('book', 'rooms', 'shelves', 'errors', 'returnRoom'), 'form');
    }

    /** Po zmene knihy sa vráti do miestnosti, z ktorej používateľ prišiel, inak do katalógu */
    private function redirectBack(Request $request): Response
    {
        $returnRoom = (int)$request->value('returnRoom');
        return $this->redirect($returnRoom > 0
            ? $this->url('room.show', ['id' => $returnRoom])
            : $this->url('book.index'));
    }

    private function validate(Book $book, bool $yearIsValid): array
    {
        $errors = [];
        if ($book->getTitle() === '') {
            $errors[] = 'Názov knihy nesmie byť prázdny.';
        } elseif (mb_strlen($book->getTitle()) > 150) {
            $errors[] = 'Názov knihy môže mať najviac 150 znakov.';
        }
        if ($book->getAuthor() === '') {
            $errors[] = 'Autor nesmie byť prázdny.';
        } elseif (mb_strlen($book->getAuthor()) > 100) {
            $errors[] = 'Meno autora môže mať najviac 100 znakov.';
        }
        if (!$yearIsValid) {
            $errors[] = 'Rok vydania musí byť celé číslo od ' . Book::MIN_YEAR . ' do ' . date('Y') . '.';
        }
        if ($book->getShelfId() !== null) {
            $shelf = Shelf::getOne($book->getShelfId());
            if ($shelf === null) {
                $errors[] = 'Vybraná polica neexistuje.';
            } else {
                $this->requireRoomAccess(Room::getOne($shelf->getRoomId()));
            }
        }
        return $errors;
    }
}
