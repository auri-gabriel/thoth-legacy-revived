<?php

declare(strict_types=1);

$serviceDirectory = __DIR__ . '/../../application/services';
$forbiddenPatterns = array(
	'/\bget_instance\s*\(/',
	'/\bbase_url\s*\(/',
	'/\$this->(?:load|input|session|db)\b/',
	'/\bCI_[A-Za-z_]+\b/',
);

$violations = array();
$files = new RecursiveIteratorIterator(
	new RecursiveDirectoryIterator($serviceDirectory, FilesystemIterator::SKIP_DOTS)
);

foreach ($files as $file) {
	if (!$file->isFile() || $file->getExtension() !== 'php') {
		continue;
	}

	if (str_starts_with($file->getFilename(), 'CodeIgniter')) {
		continue;
	}

	$contents = file_get_contents($file->getPathname());
	foreach ($forbiddenPatterns as $pattern) {
		if (preg_match($pattern, $contents) === 1) {
			$violations[] = $file->getPathname() . ' matches ' . $pattern;
		}
	}
}

if ($violations !== array()) {
	fwrite(STDERR, "Application service boundary violations detected:\n");
	fwrite(STDERR, implode("\n", $violations) . "\n");
	exit(1);
}

fwrite(STDOUT, "Application service boundary check passed.\n");
