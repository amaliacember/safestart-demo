<?php

/*
|--------------------------------------------------------------------------
| Module 5, phone donor and refurb partner: its made-up data
|--------------------------------------------------------------------------
|
| Every company, phone and number here is invented. The wording that goes
| with it is in lang/{nl,en}/donor.php.
|
*/

return [

    // The donor company the participant works for.
    'company' => [
        'name' => 'Veldmans Logistiek',
        'employees' => 420,
    ],

    'partner' => 'Tweede Ronde Refurb',

    // Assumption: 7 out of 10 donated phones are usable (see the lang note).
    'donated' => 20,
    'usable' => 14,

    // The sample wiping certificate on the impact screen.
    'certificate' => [
        'index' => 7,
        'number' => 'DEMO-WC-031-07',
        'serial' => 'DEMO-SN-7Q4K-2291',
        'imei' => 'DEMO-IMEI-0000-0731',
        'standard' => 'NIST SP 800-88, purge',
        'wiped_on' => '2026-11-10',
        'batch' => 'VLG-2026-031',
    ],

    // The refurb flow, in order.
    'statuses' => ['picked_up', 'wiped', 'tested', 'refurbished', 'ready', 'delivered'],

    // Batches on the refurb partner view. One date per status reached so far;
    // a batch with every status done is shown with its full timeline.
    'batches' => [
        [
            'id' => 'KWB-2026-044',
            'company' => 'Kwelder Bouw',
            'phones' => 12,
            'usable' => null,
            'dates' => ['2026-11-11', '2026-11-12', '2026-11-12'],
        ],
        [
            'id' => 'VLG-2026-031',
            'company' => 'Veldmans Logistiek',
            'phones' => 20,
            'usable' => 14,
            'dates' => ['2026-11-09', '2026-11-10', '2026-11-10', '2026-11-11', '2026-11-12', '2026-11-13'],
        ],
    ],

];
