<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectAuthorization.php';
require_once __DIR__ . '/ProjectMembershipReader.php';

/**
 * Evaluates access to a project through an explicit membership dependency.
 */
final class ProjectAccessService
{
    public function __construct(private ProjectMembershipReader $membershipReader)
    {
    }

    /**
     * @param int[] $allowedLevels
     * @return array{level: int|null, authorized: bool, reason: string}
     */
    public function decide(string $email, int $projectId, array $allowedLevels): array
    {
        $level = $this->membershipReader->getLevel($email, $projectId);
        $decision = ProjectAuthorization::decide($level, $allowedLevels);

        return array(
            'level' => $level,
            'authorized' => $decision['authorized'],
            'reason' => $decision['reason'],
        );
    }
}
