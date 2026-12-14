<?php

namespace App\Repository;

use App\Entity\Client;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Client>
 */
class ClientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }

    /**
     * @return array<int, array{id: int, name: string, email: string, purchaseCount: int}>
     */
    public function findAllWithPurchaseCount(): array
    {
        /** @var array<int, array{id: int, name: string, email: string, purchaseCount: int}> $result */
        $result = $this->createQueryBuilder('c')
            ->select('c.id, c.name, c.email, COUNT(p.id) AS purchaseCount')
            ->leftJoin('c.purchases', 'p')
            ->groupBy('c.id, c.name, c.email')
            ->orderBy('purchaseCount', 'DESC')
            ->getQuery()
            ->getArrayResult();

        return $result;
    }

    /**
     * @return array<int, array{id: int, name: string, email: string, totalSpent: string}>
     */
    public function findTopSpenders(int $limit = 3): array
    {
        /** @var array<int, array{id: int, name: string, email: string, totalSpent: string}> $result */
        $result = $this->createQueryBuilder('c')
            ->select('c.id, c.name, c.email, COALESCE(SUM(b.price), 0) AS totalSpent')
            ->join('c.purchases', 'p')
            ->join('p.books', 'b')
            ->groupBy('c.id, c.name, c.email')
            ->orderBy('totalSpent', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getArrayResult();

        return $result;
    }


//    /**
//     * @return Client[] Returns an array of Client objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Client
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
