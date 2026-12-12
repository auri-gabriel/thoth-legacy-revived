<?php

declare(strict_types=1);

interface DatabaseAvailabilityProbe
{
	public function isAvailable(): bool;
}
