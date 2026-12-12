<?php

declare(strict_types=1);

require_once __DIR__ . '/ProjectMembershipReader.php';

/**
 * Adapts the existing CodeIgniter project model to the application contract.
 */
final class CodeIgniterProjectMembershipReader implements ProjectMembershipReader
{
    public function __construct(private object $projectModel)
    {
    }

    public function getLevel(string $email, int $projectId): ?int
    {
        $level = $this->projectModel->get_level($email, $projectId);

        return $level === null ? null : (int) $level;
    }
}
