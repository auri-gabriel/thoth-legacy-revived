<?php

declare(strict_types=1);

/**
 * Evaluates project membership and role permissions without framework state.
 */
final class ProjectAuthorization
{
    /**
     * @param int|null $level The member level, or null when the project is not accessible.
     * @param int[] $allowedLevels
     * @return array{authorized: bool, reason: string}
     */
    public static function decide(?int $level, array $allowedLevels): array
    {
        if ($level === null) {
            return array('authorized' => false, 'reason' => 'membership_required');
        }

        if (in_array($level, $allowedLevels, true)) {
            return array('authorized' => true, 'reason' => 'authorized');
        }

        return array('authorized' => false, 'reason' => 'role_not_allowed');
    }
}
