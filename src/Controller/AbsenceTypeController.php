<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/absence-types')]
class AbsenceTypeController extends AbstractController
{
    #[Route('', methods: ['POST'])]
    #[IsGranted('ROLE_HR')]
    public function create(Request $request): JsonResponse
    {
        return $this->json([
            'message' => 'Absence type created',
        ], 201);
    }
}
