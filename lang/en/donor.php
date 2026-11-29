<?php

// Module 5, phone donor and refurb partner: all English text.
// Same keys as lang/nl/donor.php. Names and numbers: config/safestart/donor.php.

return [

    'title' => 'SafeStart – phone donor and refurb partner',

    'intro' => [
        'title' => 'Phone donor and refurb partner',
        'lead' => 'You manage the work phones of a made-up company. See how donating used phones to SafeStart works and what happens to them.',
        'how' => [
            'Find out how donating works.',
            'Find what happens to the data on the phones.',
            'Find the status of a donated batch.',
        ],
    ],

    'tasks' => [
        'how' => 'Find out how donating works',
        'data' => 'Find what happens to the data',
        'status' => 'Find the status of a donated batch',
    ],

    'progress' => [
        'steps_label' => 'Steps in this module',
    ],

    'steps' => [
        'how' => 'How it works',
        'impact' => 'Your impact',
        'status' => 'Batch status',
    ],

    'how' => [
        'title' => 'How donating works',
        'situation' => 'You manage the work phones at :company, a made-up logistics company. Twenty old work phones are in a cupboard. Find out how donating them works, and what happens to the data on them.',
        'steps_label' => 'From your cupboard to a CAW office',
        'steps' => [
            'pickup' => [
                'title' => 'Free pick-up at your office',
                'text' => 'A courier collects the phones at your office. Pick-up is free.',
            ],
            'wiping' => [
                'title' => 'Certified data wiping',
                'text' => 'Every phone is wiped following the NIST SP 800-88 standard. You get one wiping certificate per device, with its serial number and IMEI, for your records.',
            ],
            'refurb' => [
                'title' => 'Tested and refurbished',
                'text' => 'Our refurb partner, :partner, tests each phone and refurbishes the ones that are still usable. Phones that cannot be used are recycled responsibly.',
            ],
            'delivery' => [
                'title' => 'Delivered as a SafeStart package',
                'text' => 'The refurbished phone goes to a CAW office as part of a SafeStart package.',
            ],
        ],
        'next' => 'See your impact',
    ],

    'impact' => [
        'title' => 'Your impact',
        'lead' => 'What happened to the phones your company donated. All numbers are made up.',
        'company' => 'Company',
        'sector' => 'Sector',
        'sector_value' => 'Logistics',
        'employees' => 'Employees',
        'donation_title' => 'Your donation',
        'donated' => 'Phones donated',
        'certificates' => 'Wiping certificates issued',
        'certificates_value' => ':n of :total',
        'packages' => 'Became SafeStart packages',
        'recycled' => 'Recycled responsibly',
        'assumption_title' => 'Yield of 7 out of 10 usable phones is an assumption',
        'assumption_text' => 'The real share depends on the age and condition of the phones.',
        'certificate_title' => 'Sample wiping certificate',
        'certificate_heading' => 'Data wiping certificate',
        'certificate_index' => 'Certificate :n of :total',
        'fields' => [
            'number' => 'Certificate no.',
            'device' => 'Device',
            'serial' => 'Serial number',
            'imei' => 'IMEI',
            'standard' => 'Standard',
            'result' => 'Result',
            'wiped_on' => 'Wiped on',
            'wiped_by' => 'Wiped by',
            'batch' => 'Batch',
        ],
        'device_value' => 'Phone model A',
        'result_value' => 'Wiped and verified',
        'certificate_note' => 'Made-up example. Your company gets one certificate for each of the :total phones.',
        'next' => 'See the batch status',
    ],

    'status' => [
        'tab' => 'Refurb partner view',
        'title' => 'Batch status',
        'lead' => 'Donated batches at :partner this week, as the refurb partner sees them. Each batch should reach a CAW office within 5 working days of pick-up.',
        'in_progress' => 'In progress',
        'delivered' => 'Delivered',
        'meta' => ':company · :phones phones · picked up :date',
        'now' => 'now: :status',
        'done' => ':n of :total statuses done',
        'names' => [
            'picked_up' => 'Picked up',
            'wiped' => 'Wiped, certificate issued',
            'tested' => 'Tested',
            'refurbished' => 'Refurbished',
            'ready' => 'Ready',
            'delivered' => 'Delivered to a CAW office',
        ],
        'details' => [
            'picked_up' => ':phones phones',
            'wiped' => ':phones of :phones certificates',
            'tested' => ':usable usable, :recycled to be recycled',
            'refurbished' => ':usable phones',
            'ready' => ':usable SafeStart packages',
            'delivered' => ':usable SafeStart packages',
        ],
        'result_note' => ':batch: pick-up to CAW office in :days working days, within the target of 5 working days.',
        'finish' => 'Finish the module',
    ],

    'outcomes' => [
        'done' => 'done',
    ],

];
