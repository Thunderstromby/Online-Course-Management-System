<?php

namespace Tests\Feature;

use App\Models\User;
use App\Security\PasswordHasher;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UserSchemaTest extends TestCase
{
    use RefreshDatabase;

    private function account(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Example User',
            'email' => 'user@example.test',
            'password' => (new PasswordHasher(str_repeat('k', 32), 4))->make('test-password'),
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides);
    }

    public function test_student_and_administrator_records_are_supported(): void
    {
        DB::table('users')->insert($this->account());
        DB::table('users')->insert($this->account(['email' => 'admin@example.test', 'role' => 'administrator']));

        $this->assertDatabaseCount('users', 2);
        $this->assertSame(0, (int) DB::table('users')->where('email', 'user@example.test')->value('session_version'));
    }

    public function test_email_must_be_normalized_and_unique(): void
    {
        DB::table('users')->insert($this->account());

        try {
            DB::table('users')->insert($this->account(['email' => 'USER@example.test']));
            $this->fail('Unnormalized duplicate email was accepted.');
        } catch (QueryException) {
            $this->assertDatabaseCount('users', 1);
        }
    }

    public function test_invalid_role_and_unversioned_hash_are_rejected(): void
    {
        foreach ([['role' => 'instructor'], ['password' => password_hash('example', PASSWORD_BCRYPT)]] as $invalid) {
            try {
                DB::table('users')->insert($this->account($invalid));
                $this->fail('Invalid account data was accepted.');
            } catch (QueryException) {
                $this->assertDatabaseCount('users', 0);
            }
        }
    }

    public function test_user_model_hides_password_and_rejects_mass_assignment(): void
    {
        $user = new User;
        $user->password = 'private';

        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertTrue($user->isGuarded('role'));
        $this->assertTrue($user->isGuarded('session_version'));
    }
}
