<?php

namespace App\Controller;

use App\Entity\Purchase;
use App\Repository\BookRepository;
use App\Repository\ClientRepository;
use App\Repository\PurchaseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PurchaseController extends AbstractController
{
    #[Route('/purchases', name: 'purchase_index', methods: ['GET'])]
    public function index(PurchaseRepository $purchaseRepository): Response
    {
        return $this->render('purchase/index.html.twig', [
            'purchases' => $purchaseRepository->findAllWithDetails(),
        ]);
    }

    #[Route('/purchases/new', name: 'purchase_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        ClientRepository $clientRepository,
        BookRepository $bookRepository,
    ): Response {
        $error = null;

        if ($request->isMethod('POST')) {
            $clientId = $request->request->getInt('client_id');
            $rawBookIds = $request->request->all('book_ids');

            $client = $clientRepository->find($clientId);
            $books = [];

            foreach ($rawBookIds as $rawId) {
                if (is_numeric($rawId)) {
                    $book = $bookRepository->find((int) $rawId);
                    if ($book !== null) {
                        $books[] = $book;
                    }
                }
            }

            if ($client === null) {
                $error = 'Клиент не найден';
            } elseif ($books === []) {
                $error = 'Выберите как минимум одну книгу';
            } else {
                $purchase = new Purchase();
                $purchase->setClient($client);

                foreach ($books as $book) {
                    $purchase->addBook($book);
                }

                $em->persist($purchase);
                $em->flush();

                return $this->redirectToRoute('purchase_index');
            }
        }

        return $this->render('purchase/new.html.twig', [
            'clients' => $clientRepository->findAll(),
            'books' => $bookRepository->findAll(),
            'error' => $error,
        ]);
    }
}
