<?php

declare(strict_types=1);

/**
 * Supported project membership levels.
 */
enum ProjectMemberLevel: string
{
	case ADMINISTRATOR = 'Administrator';
	case VIEWER = 'Viewer';
	case RESEARCHER = 'Researcher';
	case REVISER = 'Reviser';
}
