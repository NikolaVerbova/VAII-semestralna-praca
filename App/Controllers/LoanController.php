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
 * Výpožičky: zoznam mojich vypožičaných kníh, vypožičanie a vrátenie.
 */
class LoanController extends AppController
{
    /** Knihy, ktoré má aktuálny používateľ vypožičané (z ľubovoľnej miestnosti) */
    public function index(Request $request): Response
    {
                $rooms = $this->allById(Room::class);
        // názov miestnosti pre každú policu
        $roomNames = array_map(
            fn(Shelf $shelf) => $rooms[$shelf->getRoomId()]->getName(),
            $this->allById(Shelf::class)
        );

        return $this->html([
            'books' => Book::getAll('`borrowedBy` = ?', [$this->user->getId()], '`borrowedAt` asc'),
            'roomNames' => $roomNames,
        ]);
    }

    public function borrow(Request $request): Response
    {
        $book = $this->getPostedBook($request);
        Book::borrow($book->getId(), $this->user->getId());

        // knihu mohol medzitým vypožičať niekto iný
        $borrowed = Book::getOne($book->getId())->getBorrowedBy() === $this->user->getId();
        return $this->done($request, $borrowed ? 'Kniha je vypožičaná.' : 'Kniha už nie je dostupná.', $borrowed);
    }

    /** Knihu môže vrátiť iba ten, kto ju má vypožičanú */
    public function giveBack(Request $request): Response
    {
        $book = $this->getPostedBook($request);
        if ($book->getBorrowedBy() !== $this->user->getId()) {
            throw new HttpException(403);
        }
        $book->giveBack();
        return $this->done($request, 'Kniha je vrátená.');
    }

    private function getPostedBook(Request $request): Book
    {
        $this->requirePost($request);
        return $this->findOr404(Book::class, (int)$request->post('id'));
    }

    /** AJAX požiadavka dostane JSON, formulár bez JavaScriptu presmerovanie */
    private function done(Request $request, string $message, bool $success = true): Response
    {
        if (!$request->isAjax()) {
            return $this->redirect($this->url('loan.index'));
        }
        return $this->json(['success' => $success, 'message' => $message]);
    }
}
