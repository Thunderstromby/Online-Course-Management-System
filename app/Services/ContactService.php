<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ContactService
{
    /**
     * SQLite serializes this single INSERT ... SELECT statement, so concurrent
     * identical submissions cannot both pass the duplicate check.
     */
    public function submit(array $fields): bool
    {
        $digest = hash('sha256', json_encode([
            $fields['name'], $fields['email'], $fields['subject'], $fields['message'],
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));

        $now = now()->utc();
        $timestamp = $now->format('Y-m-d H:i:s.u');
        $cutoff = $now->copy()->subSeconds(60)->format('Y-m-d H:i:s.u');

        return DB::affectingStatement(
            'INSERT INTO contact_messages (sender_name, sender_email, subject, message, submission_digest, created_at, updated_at)
             SELECT ?, ?, ?, ?, ?, ?, ?
             WHERE NOT EXISTS (SELECT 1 FROM contact_messages WHERE submission_digest = ? AND created_at > ?)',
            [$fields['name'], $fields['email'], $fields['subject'], $fields['message'], $digest, $timestamp, $timestamp, $digest, $cutoff],
        ) === 1;
    }
}
