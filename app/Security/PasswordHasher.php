<?php

namespace App\Security;

use InvalidArgumentException;
use RuntimeException;

/** Versioned bcrypt over a keyed prehash; never use this without a local pepper. */
final class PasswordHasher
{
    private const PREFIX = '$nexora-bcrypt-hmac-sha384$v1$';

    public function __construct(
        #[\SensitiveParameter] private readonly string $pepper,
        private readonly int $cost = 12,
    ) {
        if (strlen($pepper) < 32) {
            throw new InvalidArgumentException('A password pepper of at least 32 bytes is required.');
        }

        if ($cost < 4 || $cost > 31) {
            throw new InvalidArgumentException('The bcrypt cost is invalid.');
        }
    }

    public function make(#[\SensitiveParameter] string $password): string
    {
        $hash = password_hash($this->prehash($password), PASSWORD_BCRYPT, ['cost' => $this->cost]);

        if (! is_string($hash)) {
            throw new RuntimeException('Password hashing failed.');
        }

        return self::PREFIX.$hash;
    }

    public function check(#[\SensitiveParameter] string $password, string $stored): bool
    {
        if (! str_starts_with($stored, self::PREFIX)) {
            return false;
        }

        $hash = substr($stored, strlen(self::PREFIX));

        return password_verify($this->prehash($password), $hash);
    }

    public function needsRehash(string $stored): bool
    {
        if (! str_starts_with($stored, self::PREFIX)) {
            return true;
        }

        return password_needs_rehash(substr($stored, strlen(self::PREFIX)), PASSWORD_BCRYPT, ['cost' => $this->cost]);
    }

    private function prehash(#[\SensitiveParameter] string $password): string
    {
        return base64_encode(hash_hmac('sha384', $password, $this->pepper, true));
    }
}
