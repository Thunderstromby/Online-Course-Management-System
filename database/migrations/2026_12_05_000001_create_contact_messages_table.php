<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE contact_messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                sender_name TEXT NOT NULL CHECK(length(trim(sender_name)) BETWEEN 2 AND 100),
                sender_email TEXT NOT NULL CHECK(length(trim(sender_email)) BETWEEN 3 AND 254),
                subject TEXT NOT NULL CHECK(length(trim(subject)) BETWEEN 3 AND 150),
                message TEXT NOT NULL CHECK(length(trim(message)) BETWEEN 10 AND 2000),
                submission_digest TEXT NOT NULL CHECK(length(submission_digest) = 64),
                read_at TEXT NULL,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )
        SQL);

        DB::statement('CREATE INDEX contact_messages_digest_created_idx ON contact_messages (submission_digest, created_at)');
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS contact_messages');
    }
};
