<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL CHECK(length(trim(name)) BETWEEN 2 AND 100),
                email TEXT NOT NULL COLLATE NOCASE UNIQUE
                    CHECK(length(email) BETWEEN 3 AND 254 AND email = lower(trim(email))),
                password TEXT NOT NULL
                    CHECK(length(password) = 90
                        AND substr(password, 1, 30) = '$nexora-bcrypt-hmac-sha384$v1$'
                        AND substr(password, 31, 4) = '$2y$'),
                role TEXT NOT NULL DEFAULT 'student' CHECK(role IN ('student', 'administrator')),
                deactivated_at TEXT NULL,
                deactivated_by INTEGER NULL REFERENCES users(id) ON DELETE RESTRICT,
                session_version INTEGER NOT NULL DEFAULT 0 CHECK(session_version >= 0),
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL,
                CHECK((deactivated_at IS NULL) = (deactivated_by IS NULL)),
                CHECK(role = 'student' OR deactivated_at IS NULL)
            )
        SQL);

        DB::statement('CREATE INDEX users_role_deactivated_idx ON users (role, deactivated_at)');
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS users');
    }
};
