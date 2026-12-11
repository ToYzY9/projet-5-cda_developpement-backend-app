<?php

// src/Service/AbsenceService.php

namespace App\Service;

use App\Dto\CreateAbsenceRequest;
use App\Entity\Absence;
use App\Entity\User;
use App\Exception\BusinessRuleException;
use App\Repository\AbsenceRepository;
use App\Repository\AbsenceTypeRepository;
use Doctrine\ORM\EntityManagerInterface;

class AbsenceService
{
    public function __construct(
        private readonly AbsenceRepository $absenceRepository,
        private readonly AbsenceTypeRepository $absenceTypeRepository,
        private readonly WorkingDaysCalculator $workingDaysCalculator,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function create(User $user, CreateAbsenceRequest $request): Absence
    {
        $start = new \DateTimeImmutable($request->startDate);
        $end = new \DateTimeImmutable($request->endDate);

        // RG-TYP-04 : type existant et actif
        $absenceType = $this->absenceTypeRepository->find($request->absenceTypeId);
        if ($absenceType === null || ! $absenceType->isActive()) {
            throw new BusinessRuleException('Invalid absence type.');
        }

        // RG-DEM-03 : date de début non passée
        $startOfToday = new \DateTimeImmutable('today');
        if ($start < $startOfToday) {
            throw new BusinessRuleException('Start date cannot be in the past.');
        }

        // RG-DEM-04 / RG-DEM-05 : au moins un jour ouvré
        $workingDays = $this->workingDaysCalculator->calculate($start, $end);
        if ($workingDays <= 0) {
            throw new BusinessRuleException('The absence period must include at least one working day.');
        }

        // RG-DEM-06 : pas de chevauchement
        $overlappingAbsences = $this->absenceRepository->findOverlapping($user, $start, $end);
        if (! empty($overlappingAbsences)) {
            throw new BusinessRuleException('The absence period overlaps with an existing absence.', 409);
        }
        // RG-DEM-10 (soldes, complémentaire) : à ajouter plus tard

        // RG-DEM-08 : création en PENDING
        $absence = new Absence($user, $absenceType, $start, $end, $request->comment);
        $absence->setWorkingDays($workingDays);
        $this->entityManager->persist($absence);
        $this->entityManager->flush();

        return $absence;
    }

    /**
     * @return Absence[]
     */
    public function listAllForUser(User $user): array
    {
        return $this->entityManager
            ->createQuery(
                'SELECT a FROM App\Entity\Absence a
             WHERE a.user = :user
             ORDER BY a.id DESC'
            )
            ->setParameter('user', $user)
            ->getResult();
    }
}
