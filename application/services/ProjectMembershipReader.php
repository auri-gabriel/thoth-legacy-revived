<?php

declare(strict_types=1);

/**
 * Reads a user's membership level for a project.
 *
 * Implementations may use a framework model, but callers do not depend on
 * that framework or its request state.
 */
interface ProjectMembershipReader
{
    public function getLevel(string $email, int $projectId): ?int;
}
