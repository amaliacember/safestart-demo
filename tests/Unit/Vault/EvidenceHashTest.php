<?php

use App\Support\Vault\EvidenceHash;

function vaultMessage(array $overrides = []): array
{
    return array_merge([
        'id' => 'm1',
        'platform' => 'sms',
        'sender' => '+32 4XX XX XX 12',
        'sent_at' => '2026-11-03 22:47',
        'text' => 'Een verzonnen bericht.',
    ], $overrides);
}

it('gives a SHA-256 hash as 64 hex characters', function () {
    expect(EvidenceHash::of(vaultMessage()))->toMatch('/^[0-9a-f]{64}$/');
});

it('hashes the fields in a fixed order', function () {
    $expected = hash('sha256', '{"id":"m1","platform":"sms","sender":"+32 4XX XX XX 12","sent_at":"2026-11-03 22:47","text":"Een verzonnen bericht."}');

    expect(EvidenceHash::of(array_reverse(vaultMessage(), preserve_keys: true)))->toBe($expected);
});

it('changes when the message changes', function () {
    expect(EvidenceHash::of(vaultMessage(['text' => 'Een verzonnen bericht!'])))
        ->not->toBe(EvidenceHash::of(vaultMessage()));
});

it('ignores fields that are not part of the message, such as the note', function () {
    expect(EvidenceHash::of(vaultMessage(['note' => 'threat', 'date' => '03/11/2026'])))
        ->toBe(EvidenceHash::of(vaultMessage()));
});
