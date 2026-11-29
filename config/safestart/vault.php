<?php

/*
|--------------------------------------------------------------------------
| Evidence vault (module 3): its made-up data
|--------------------------------------------------------------------------
|
| The client is Sara, the made-up client of module 1 (case A), so the demo
| tells one story. Every sender, account and app name here is invented.
|
| The message text itself is in lang/{nl,en}/vault.php under
| "messages.<id>.text", so it shows in the chosen language. The SHA-256
| hash on the package screen is computed from these fields plus that text
| (App\Support\Vault\EvidenceHash).
|
*/

return [

    // The three messages on the first screen, in the order they arrived.
    // platform: a key of "platforms" below; sent_at: made-up, Y-m-d H:i.
    'messages' => [
        'm1' => [
            'platform' => 'sms',
            'sender' => '+32 4XX XX XX 12',
            'sent_at' => '2026-11-03 22:47',
        ],
        'm2' => [
            'platform' => 'chat',
            'sender' => '@dries_v_fake',
            'sent_at' => '2026-11-05 07:12',
        ],
        'm3' => [
            'platform' => 'social',
            'sender' => 'pixelplein.fake/dries.v',
            'sent_at' => '2026-11-08 19:30',
        ],
    ],

    // Where a message came from. Labels in lang/{nl,en}/vault.php "platforms".
    'platforms' => ['sms', 'chat', 'social'],

    // The ready-made notes a caseworker can add to a message. Fixed choices
    // instead of free text, so no participant can type real client details.
    // Labels in lang/{nl,en}/vault.php "notes".
    'notes' => ['location', 'threat', 'pressure', 'third_party'],

];
