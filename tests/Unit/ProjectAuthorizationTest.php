<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ProjectAuthorizationTest extends TestCase
{
    public function testOwnerCanUseOwnerRoute(): void
    {
        self::assertSame(
            array('authorized' => true, 'reason' => 'authorized'),
            ProjectAuthorization::decide(1, array(1))
        );
    }

    public function testMemberCanUseSharedProjectRoute(): void
    {
        self::assertTrue(ProjectAuthorization::decide(3, array(1, 3, 4))['authorized']);
    }

    public function testVisitorCanUseReadOnlyProjectRoute(): void
    {
        self::assertTrue(ProjectAuthorization::decide(2, array(1, 2, 3, 4))['authorized']);
    }

    public function testVisitorCannotUseOwnerRoute(): void
    {
        self::assertSame('role_not_allowed', ProjectAuthorization::decide(2, array(1))['reason']);
    }

    public function testMissingProjectMembershipIsDenied(): void
    {
        self::assertSame('membership_required', ProjectAuthorization::decide(null, array(1, 2, 3, 4))['reason']);
    }

    public function testProjectAccessServiceReturnsMembershipLevelForAuthorizedUser(): void
    {
		$reader = new class implements ProjectMembershipReader {
			public function getLevel(string $email, int $projectId): ?int
			{
				return 3;
			}
		};

		$decision = (new ProjectAccessService($reader))->decide(
			'researcher@example.test',
			7,
			array(1, 3, 4)
		);

		self::assertSame(
			array('level' => 3, 'authorized' => true, 'reason' => 'authorized'),
			$decision
		);
    }

    public function testProjectAccessServiceDeniesMissingMembership(): void
    {
		$reader = new class implements ProjectMembershipReader {
			public function getLevel(string $email, int $projectId): ?int
			{
				return null;
			}
		};

		$decision = (new ProjectAccessService($reader))->decide(
			'visitor@example.test',
			7,
			array(1, 2, 3, 4)
		);

		self::assertSame(
			array('level' => null, 'authorized' => false, 'reason' => 'membership_required'),
			$decision
		);
    }

    public function testProjectAccessServiceDeniesDisallowedMembership(): void
    {
		$reader = new class implements ProjectMembershipReader {
			public function getLevel(string $email, int $projectId): ?int
			{
				return 2;
			}
		};

		$decision = (new ProjectAccessService($reader))->decide(
			'visitor@example.test',
			7,
			array(1)
		);

		self::assertSame(
			array('level' => 2, 'authorized' => false, 'reason' => 'role_not_allowed'),
			$decision
		);
    }
}
