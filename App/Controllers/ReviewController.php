<?php

namespace App\Controllers;

use App\Models\Book;
use App\Models\Review;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Moje hodnotenia: každý prihlásený pracuje iba so svojimi hodnoteniami (platí aj pre admina).
 */
class ReviewController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        $books = [];
        foreach (Book::getAll() as $book) {
            $books[$book->getId()] = $book;
        }
        return $this->html(['reviews' => $this->myReviews(), 'books' => $books]);
    }

    public function add(Request $request): Response
    {
        return $this->form(new Review());
    }

    public function edit(Request $request): Response
    {
        return $this->form($this->getOwnReview((int)$request->value('id')));
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $errors = [];
        if ($id > 0) {
            // pri úprave sa kniha ani vlastník nemenia
            $review = $this->getOwnReview($id);
        } else {
            $review = new Review();
            $review->setUserId($this->user->getId());
            $review->setCreatedAt(date('Y-m-d H:i:s'));
            $bookId = (int)$request->post('bookId');
            $review->setBookId($bookId);
            if (Book::getOne($bookId) === null) {
                $errors[] = 'Vyberte knihu.';
            } elseif (Review::getCount('`userId` = ? AND `bookId` = ?', [$this->user->getId(), $bookId]) > 0) {
                $errors[] = 'Túto knihu ste už ohodnotili.';
            }
        }

        $rating = (int)$request->post('rating');
        $comment = trim((string)$request->post('comment'));
        if ($rating < 1 || $rating > 5) {
            $errors[] = 'Hodnotenie musí byť od 1 do 5.';
            $rating = null;
        }
        if (mb_strlen($comment) > 1000) {
            $errors[] = 'Text môže mať najviac 1000 znakov.';
        }
        $review->setRating($rating);
        $review->setComment($comment === '' ? null : $comment);

        if (count($errors) > 0) {
            return $this->form($review, $errors);
        }
        $review->save();
        return $this->redirect($this->url('review.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $this->getOwnReview((int)$request->post('id'))->delete();
        return $this->redirect($this->url('review.index'));
    }

    /** @return Review[] */
    private function myReviews(): array
    {
        return Review::getAll('`userId` = ?', [$this->user->getId()], '`createdAt` desc');
    }

    private function getOwnReview(int $id): Review
    {
        $review = Review::getOne($id);
        if ($review === null) {
            throw new HttpException(404);
        }
        if ($review->getUserId() !== $this->user->getId()) {
            throw new HttpException(403);
        }
        return $review;
    }

    /** Pri novom hodnotení ponúka iba knihy, ktoré používateľ ešte nehodnotil */
    private function form(Review $review, array $errors = []): Response
    {
        $rated = array_map(fn(Review $r) => $r->getBookId(), $this->myReviews());
        $books = array_filter(
            Book::getAll(orderBy: '`title` asc'),
            fn(Book $b) => $review->getId() ? $b->getId() === $review->getBookId() : !in_array($b->getId(), $rated)
        );
        return $this->html(compact('review', 'books', 'errors'), 'form');
    }
}
