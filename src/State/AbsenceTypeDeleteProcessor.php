<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Absence;
use App\Entity\AbsenceType;
use App\Entity\Balance;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/**
 * Refuse la suppression d'un type d'absence déjà utilisé (absences ou soldes)
 * au lieu de laisser la base lever une erreur de clé étrangère (500).
 *
 * @implements ProcessorInterface<AbsenceType, void>
 */
final readonly class AbsenceTypeDeleteProcessor implements ProcessorInterface
{
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.remove_processor')]
        private ProcessorInterface $removeProcessor,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param AbsenceType $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): void
    {
        if ($this->isUsed($data)) {
            throw new ConflictHttpException('Ce type d\'absence est utilisé par des absences ou des soldes : désactivez-le (isActive = false) plutôt que de le supprimer.');
        }

        $this->removeProcessor->process($data, $operation, $uriVariables, $context);
    }

    private function isUsed(AbsenceType $absenceType): bool
    {
        foreach ([Absence::class, Balance::class] as $entityClass) {
            $count = (int) $this->entityManager->createQueryBuilder()
                ->select('COUNT(e.id)')
                ->from($entityClass, 'e')
                ->where('e.absenceType = :type')
                ->setParameter('type', $absenceType)
                ->getQuery()
                ->getSingleScalarResult();

            if ($count > 0) {
                return true;
            }
        }

        return false;
    }
}
