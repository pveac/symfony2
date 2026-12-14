<?php

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{
    #[Route('/books', name: 'book_index', methods: ['GET'])]
    public function index(BookRepository $bookRepository): Response
    {
        return $this->render('book/index.html.twig', [
            'books' => $bookRepository->findAll(),
        ]);
    }

    #[Route('/books/new', name: 'book_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $error = null;

        if ($request->isMethod('POST')) {
            $title = trim($request->request->getString('title'));
            $price = trim($request->request->getString('price'));

            if ($title === '' || !is_numeric($price) || (float) $price <= 0) {
                $error = 'Некорректные данные';
            } else {
                $book = new Book();
                $book->setTitle($title);
                $book->setPrice($price);

                $em->persist($book);
                $em->flush();

                return $this->redirectToRoute('book_index');
            }
        }

        return $this->render('book/new.html.twig', [
            'error' => $error,
        ]);
    }
}
