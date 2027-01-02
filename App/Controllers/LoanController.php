<?php

namespace App\Controllers;

use App\Models\Book;
use App\Models\Room;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Výpožičky: zoznam mojich vypožičaných kníh, vypožičanie a vrátenie.
 */
class LoanController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /** Knihy, ktoré má aktuálny používateľ vypožičané (z ľubovoľnej miestnosti) */
    public function index(Request $request): Response
    {
        $rooms = [];
        foreach (Room::getAll() as $room) {
            $rooms[$room->getId()] = $room->getName();
        }

        return $this->html([
            'books' => Book::getAll('`borrowedBy` = ?', [$this->user->getId()], '`borrowedAt` asc'),
            'rooms' => $rooms,
        ]);
    }

    public function borrow(Request $request): Response
    {
        $book = $this->getPostedBook($request);
        Book::borrow($book->getId(), $this->user->getId());
        return $this->redirect($this->url('loan.index'));
    }

    /** Knihu môže vrátiť iba ten, kto ju má vypožičanú */
    public function giveBack(Request $request): Response
    {
        $book = $this->getPostedBook($request);
        if ($book->getBorrowedBy() !== $this->user->getId()) {
            throw new HttpException(403);
        }
        $book->giveBack();
        return $this->redirect($this->url('loan.index'));
    }

    private function getPostedBook(Request $request): Book
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $book = Book::getOne((int)$request->post('id'));
        if ($book === null) {
            throw new HttpException(404);
        }
        return $book;
    }
}
