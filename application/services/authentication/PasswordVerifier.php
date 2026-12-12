<?php

declare(strict_types=1);

/**
 * Verifies modern password hashes and narrowly supports the legacy MD5 format.
 */
final class PasswordVerifier
{
    public static function hash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * @return array{verified: bool, upgradedHash: string|null, needsUpgrade: bool}
     */
    public function verify(string $password, string $storedHash): array
    {
        if (password_verify($password, $storedHash)) {
            return array(
                'verified' => true,
                'upgradedHash' => null,
                'needsUpgrade' => password_needs_rehash($storedHash, PASSWORD_DEFAULT),
            );
        }

        if (
            preg_match('/^[a-f0-9]{32}$/i', $storedHash) === 1
            && hash_equals(strtolower($storedHash), md5($password))
        ) {
            return array(
                'verified' => true,
                'upgradedHash' => self::hash($password),
                'needsUpgrade' => true,
            );
        }

        return array(
            'verified' => false,
            'upgradedHash' => null,
            'needsUpgrade' => false,
        );
    }
}
