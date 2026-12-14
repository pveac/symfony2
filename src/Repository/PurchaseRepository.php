<?php

namespace App\Repository;

use App\Entity\Purchase;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Purchase>
 */
class PurchaseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Purchase::class);
    }

    /**
     * @return list<Purchase>
     */
    public function findAllWithDetails(): array
    {
        /** @var list<Purchase> $result */
        $result = $this->createQueryBuilder('p')
            ->leftJoin('p.client', 'c')
            ->addSelect('c')
            ->leftJoin('p.books', 'b')
            ->addSelect('b')
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();

        return $result;
    }

    /**
     * @return list<array{id: int|null, clientName: string, books: list<string>, total: float}>
     */
    public function findAllWithTotal(): array
    {
        $purchases = $this->findAllWithDetails();
        $result = [];

        foreach ($purchases as $purchase) {
            $books = [];
            $total = 0.0;

            foreach ($purchase->getBooks() as $book) {
                $books[] = (string) $book->getTitle();
                $total += (float) $book->getPrice();
            }

            $client = $purchase->getClient();

            $result[] = [
                'id' => $purchase->getId(),
                'clientName' => $client !== null ? (string) $client->getName() : '',
                'books' => $books,
                'total' => round($total, 2),
            ];
        }

        return $result;
    }

    public function getAverageTotal(): float
    {
        /** @var array{totalSum: string|null, purchaseCount: int|string} $row */
        $row = $this->createQueryBuilder('p')
            ->select('SUM(b.price) AS totalSum, COUNT(DISTINCT p.id) AS purchaseCount')
            ->leftJoin('p.books', 'b')
            ->getQuery()
            ->getSingleResult();

        $count = (int) $row['purchaseCount'];

        if ($count === 0) {
            return 0.0;
        }

        return round((float) $row['totalSum'] / $count, 2);
    }
//    /**
//     * @return Purchase[] Returns an array of Purchase objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Purchase
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
