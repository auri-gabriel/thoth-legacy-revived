<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ApplicationErrorTest extends TestCase
{
    public function testValidationErrorExposesOnlySafeApplicationData(): void
    {
        $error = ApplicationError::validation('Title is required.', array('field' => 'title'));

        self::assertSame(ApplicationError::VALIDATION, $error->category());
        self::assertSame('Title is required.', $error->getMessage());
        self::assertSame(array('field' => 'title'), $error->context());
    }

    public function testCreateProjectInputTrimsValidText(): void
    {
        $input = new CreateProjectInput(' Title ', ' Description ', ' Objectives ', 4);

        self::assertSame('Title', $input->title);
        self::assertSame('Description', $input->description);
        self::assertSame('Objectives', $input->objectives);
        self::assertSame(4, $input->protocolProjectId);
    }

    /**
     * @dataProvider invalidProjectInputProvider
     */
    public function testCreateProjectInputRejectsInvalidText(string $title, string $description, string $objectives): void
    {
        $this->expectException(ApplicationError::class);
        $this->expectExceptionMessageMatches('/is required|must not exceed/');

        new CreateProjectInput($title, $description, $objectives);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function invalidProjectInputProvider(): array
    {
        return array(
            'missing title' => array('', 'Description', 'Objectives'),
            'missing description' => array('Title', '', 'Objectives'),
            'missing objectives' => array('Title', 'Description', ''),
            'title too long' => array(str_repeat('x', 256), 'Description', 'Objectives'),
        );
    }

    public function testCreateProjectInputRejectsInvalidProtocolProjectId(): void
    {
        $this->expectException(ApplicationError::class);
        $this->expectExceptionMessage('Protocol project ID must be positive.');

        new CreateProjectInput('Title', 'Description', 'Objectives', 0);
    }
}
