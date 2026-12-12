<?php

declare(strict_types=1);

interface ActivityLogWriter
{
    public function record(string $activity, int $module, ?int $projectId): void;
}
