<?php

namespace Tests\Unit;

use App\Security\PasswordHasher;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PasswordHasherTest extends TestCase
{
    public function test_prehash_matches_rfc_4231_case_6(): void
    {
        $pepper = str_repeat("\xaa", 131);
        $password = 'Test Using Larger Than Block-Size Key - Hash Key First';
        $digest = hex2bin('4ece084485813e9088d2c63a041bc5b44f9ef1012a2b588f3cd11f05033ac4c60c2ef6ab4030fe8296248df163f44952');
        $bcrypt = password_hash(base64_encode($digest), PASSWORD_BCRYPT, ['cost' => 4]);
        $stored = '$nexora-bcrypt-hmac-sha384$v1$'.$bcrypt;

        $this->assertTrue((new PasswordHasher($pepper, 4))->check($password, $stored));
    }

    public function test_long_passwords_differing_after_72_bytes_do_not_match(): void
    {
        $hasher = new PasswordHasher(str_repeat('k', 32), 4);
        $prefix = str_repeat('a', 72);
        $hash = $hasher->make($prefix.'x');

        $this->assertTrue($hasher->check($prefix.'x', $hash));
        $this->assertFalse($hasher->check($prefix.'y', $hash));
        $this->assertFalse($hasher->needsRehash($hash));
    }

    public function test_multibyte_password_and_different_pepper(): void
    {
        $hasher = new PasswordHasher(str_repeat('k', 32), 4);
        $password = str_repeat('é', 100);
        $hash = $hasher->make($password);

        $this->assertTrue($hasher->check($password, $hash));
        $this->assertFalse($hasher->check($password.'x', $hash));
        $this->assertFalse((new PasswordHasher(str_repeat('z', 32), 4))->check($password, $hash));
        $this->assertFalse($hasher->check($password, password_hash($password, PASSWORD_BCRYPT)));
        $this->assertTrue($hasher->needsRehash('unknown-format'));
    }

    public function test_short_pepper_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PasswordHasher('short', 4);
    }
}
