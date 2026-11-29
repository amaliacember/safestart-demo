<?php

namespace App\Support\Vault;

/**
 * The SHA-256 fingerprint of one saved message, as shown in the evidence
 * package. It is computed from the message and its details (not from the
 * caseworker's note), so the note can change without changing the proof
 * that the message itself did not.
 *
 * The fields are put in a fixed order before hashing, so the same message
 * always gives the same hash, whatever order the array came in.
 */
final class EvidenceHash
{
    /** The fields that make up a message, in the order they are hashed. */
    private const FIELDS = ['id', 'platform', 'sender', 'sent_at', 'text'];

    /**
     * @param  array{id: string, platform: string, sender: string, sent_at: string, text: string}  $message
     */
    public static function of(array $message): string
    {
        $canonical = [];
        foreach (self::FIELDS as $field) {
            $canonical[$field] = (string) ($message[$field] ?? '');
        }

        return hash('sha256', json_encode($canonical, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }
}
