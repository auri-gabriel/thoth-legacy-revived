<?php

declare(strict_types=1);

interface ProjectProtocolCopier
{
    public function copy(int $sourceId, int $targetId): void;
}
