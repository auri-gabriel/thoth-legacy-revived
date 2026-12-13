<?php

declare(strict_types=1);

interface ProjectCreationGateway
{
    public function createProject(string $title, string $description, string $objectives, string $email): int;
}
