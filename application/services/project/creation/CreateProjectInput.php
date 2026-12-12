<?php

declare(strict_types=1);

require_once __DIR__ . '/../../shared/ApplicationError.php';

/**
 * Validated input for project creation.
 */
final class CreateProjectInput
{
    public readonly string $title;
    public readonly string $description;
    public readonly string $objectives;
    public readonly ?int $protocolProjectId;

    public function __construct(
        string $title,
        string $description,
        string $objectives,
        ?int $protocolProjectId = null
    ) {
        $this->title = $this->validateText($title, 'Title');
        $this->description = $this->validateText($description, 'Description');
        $this->objectives = $this->validateText($objectives, 'Objectives');

        if ($protocolProjectId !== null && $protocolProjectId < 1) {
            throw ApplicationError::validation('Protocol project ID must be positive.');
        }

        $this->protocolProjectId = $protocolProjectId;
    }

    private function validateText(string $value, string $label): string
    {
        $value = trim($value);

        if ($value === '') {
            throw ApplicationError::validation($label . ' is required.');
        }

        if (strlen($value) > 255) {
            throw ApplicationError::validation($label . ' must not exceed 255 characters.');
        }

        return $value;
    }
}
