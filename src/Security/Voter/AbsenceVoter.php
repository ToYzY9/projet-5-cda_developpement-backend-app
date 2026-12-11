<?php

namespace App\Security\Voter;

use App\Entity\Absence;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class AbsenceVoter extends Voter
{
    public const VIEW = 'ABSENCE_VIEW';

    public function __construct(
        private readonly AccessDecisionManagerInterface $accessDecisionManager
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::VIEW && $subject instanceof Absence;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (! $user instanceof User) {
            return false;
        }

        // Le propriétaire de la demande
        if ($subject->getUser() === $user) {
            return true;
        }
        // Le manager direct du demandeur
        if ($subject->getUser()->getManager() === $user) {
            return true;
        }
        // Les RH voient tout
        return $this->accessDecisionManager->decide($token, ['ROLE_HR']);
    }
}
