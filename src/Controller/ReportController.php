<?php

namespace App\Controller;

use App\Repository\BookRepository;
use App\Repository\ClientRepository;
use App\Repository\PurchaseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReportController extends AbstractController
{
    #[Route('/reports', name: 'report_index', methods: ['GET'])]
    public function index(
        Request $request,
        ClientRepository $clientRepository,
        PurchaseRepository $purchaseRepository,
        BookRepository $bookRepository,
    ): Response {
        $type = $request->query->getString('type', '');

        $clients = [];
        $purchases = [];
        $topClients = [];
        $averageTotal = null;
        $mostExpensiveBook = null;

        if ($type === 'clients') {
            $clients = $clientRepository->findAllWithPurchaseCount();
        } elseif ($type === 'purchases') {
            $purchases = $purchaseRepository->findAllWithTotal();
        } elseif ($type === 'top') {
            $topClients = $clientRepository->findTopSpenders(3);
        } elseif ($type === 'average') {
            $averageTotal = $purchaseRepository->getAverageTotal();
        } elseif ($type === 'expensive') {
            $mostExpensiveBook = $bookRepository->findMostExpensive();
        }

        return $this->render('report/index.html.twig', [
            'type' => $type,
            'clients' => $clients,
            'purchases' => $purchases,
            'topClients' => $topClients,
            'averageTotal' => $averageTotal,
            'mostExpensiveBook' => $mostExpensiveBook,
        ]);
    }
}
