<?php

declare(strict_types=1);

// src/Controller/AbsenceController.php

namespace App\Controller;

use App\Dto\CreateAbsenceRequest;
use App\Entity\User;
use App\Service\AbsenceService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/absences')]
class AbsenceController extends AbstractController
{
    public function __construct(
        private readonly AbsenceService $absenceService,
    ) {
    }

    #[Route('', name: 'absence_create', methods: ['POST'])]
    #[IsGranted('ROLE_EMPLOYEE')]
    public function create(
        #[CurrentUser]
        User $user,
        #[MapRequestPayload]
        CreateAbsenceRequest $request,
    ): JsonResponse {
        $absence = $this->absenceService->create($user, $request);

        return $this->json(
            [
                'id' => $absence->getId(),
                'type' => $absence->getAbsenceType()->getLabel(),
                'startDate' => $absence->getStartDate()->format('Y-m-d'),
                'endDate' => $absence->getEndDate()->format('Y-m-d'),
                'workingDays' => $absence->getWorkingDays(),
                'status' => $absence->getStatus(),
            ],
            Response::HTTP_CREATED
        );
    }
}
