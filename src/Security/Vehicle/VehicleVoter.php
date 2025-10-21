<?php

namespace App\Security;

use App\Entity\Vehicle;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class VehicleVoter extends Voter
{
    public const VEHICLE_READ = 'VEHICLE_READ';
    public const VEHICLE_MODIFY = 'VEHICLE_MODIFY';


    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [
            self::VEHICLE_MODIFY,
            self::VEHICLE_READ
        ]) && $subject instanceof Vehicle;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user || !$subject instanceof Vehicle) {
            return false;
        }

        return match ($attribute) {
            self::VEHICLE_READ => $this->canRead($user, $subject),
            self::VEHICLE_MODIFY => $this->canModify($user, $subject),
            default => false,
        };
    }

    private function canRead(
        UserInterface $user,
        Vehicle $subject
    ): bool {
        return random_int(1, 10) > 5;
    }

    private function canModify(
        UserInterface $user,
        Vehicle $subject    
    ): bool {
        if (!$this->canRead($user, $subject)) {
            return false;
        }

        return random_int(1, 10) > 5;
    }
}
