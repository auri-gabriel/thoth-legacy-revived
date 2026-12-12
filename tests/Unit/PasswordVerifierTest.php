<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class PasswordVerifierTest extends TestCase
{
    public function testModernHashVerifiesWithoutUpgrade(): void
    {
        $storedHash = PasswordVerifier::hash('correct-password');
        $result = (new PasswordVerifier())->verify('correct-password', $storedHash);

        self::assertTrue($result['verified']);
        self::assertNull($result['upgradedHash']);
        self::assertFalse($result['needsUpgrade']);
    }

    public function testLegacyMd5VerifiesWithModernReplacement(): void
    {
        $result = (new PasswordVerifier())->verify('legacy-password', md5('legacy-password'));

        self::assertTrue($result['verified']);
        self::assertNotNull($result['upgradedHash']);
        self::assertTrue($result['needsUpgrade']);
        self::assertTrue(password_verify('legacy-password', $result['upgradedHash']));
    }

    public function testInvalidPasswordDoesNotRequestUpgrade(): void
    {
        $result = (new PasswordVerifier())->verify(
            'wrong-password',
            PasswordVerifier::hash('correct-password')
        );

        self::assertFalse($result['verified']);
        self::assertNull($result['upgradedHash']);
        self::assertFalse($result['needsUpgrade']);
    }

    public function testMalformedLegacyHashDoesNotVerify(): void
    {
        $result = (new PasswordVerifier())->verify('legacy-password', 'not-a-password-hash');

        self::assertFalse($result['verified']);
        self::assertNull($result['upgradedHash']);
    }
}
