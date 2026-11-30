<?php

return [
    'title' => 'SafeStart – Organisation side',

    'intro' => [
        'title' => 'Organisation side',
        'lead' => 'You manage a fictional social work team. You are reviewing this year’s package budget and planning next year’s costs.',
        'how' => [
            'Find out what the subscription includes.',
            'Estimate next year’s costs.',
            'Find where to request a pilot.',
        ],
    ],

    'progress' => ['steps_label' => 'Steps in this module'],

    'steps' => [
        'subscription' => 'Subscription',
        'calculator' => 'Cost calculator',
        'pilot' => 'Pilot',
    ],

    'tasks' => [
        'subscription' => 'Find what the subscription includes',
        'calculator' => 'Estimate next year’s cost',
        'pilot' => 'Find where to request a pilot',
    ],

    'subscription' => [
        'title' => 'Subscription and budget',
        'organisation' => ':name · :count caseworkers',
        'organisation_name' => 'Team Linde',
        'fixed_price' => ':price per year',
        'includes' => 'The annual subscription includes the scan tool, the caseworker checklist and remote support.',
        'package_price' => ':price per phone package',
        'package_includes' => 'Each package includes a refurbished phone, help setting up new accounts, and guidance on moving data.',
        'budget' => 'This year’s phone package budget',
        'usage' => 'Packages used',
        'total' => 'Package budget',
        'spent' => 'Spent on packages',
        'remaining' => 'Package budget remaining',
        'next' => 'Go to cost calculator',
    ],

    'calculator' => [
        'title' => 'Estimate next year’s cost',
        'lead' => 'Enter the number of SafeStart cases you expect to support and the share that would need a phone package. Use fictional figures.',
        'cases' => 'Cases per year',
        'share' => 'Cases needing a phone package (%)',
        'cases_error' => 'Enter a whole number of cases from 0 to :max.',
        'share_error' => 'Enter a whole percentage from 0 to 100.',
        'recalculate_error' => 'Calculate the estimate again to use your updated numbers.',
        'calculate' => 'Calculate estimate',
        'recalculate' => 'Recalculate',
        'estimate' => 'Your yearly estimate',
        'inputs' => ':cases cases per year · :share% need a package',
        'packages' => 'Estimated phone packages',
        'fixed_cost' => 'Annual subscription',
        'package_cost' => 'Cost of phone packages',
        'annual_cost' => 'Total annual cost',
        'cost_per_client' => 'Average cost per client helped',
        'no_client_cost' => 'Unavailable with zero cases',
        'assumptions' => 'Package counts round up for budgeting. The average assumes one client per case and includes all entered cases.',
        'funding' => 'Flanders subsidises CAWs. A welfare project subsidy may be a funding option. Check which costs the relevant funding programme covers.',
        'next' => 'Continue to pilot',
        'result_detail' => ':cases cases at :share%, :packages packages, :total per year',
    ],

    'pilot' => [
        'title' => 'SafeStart pilot',
        'lead' => 'SafeStart proposes a pilot of 3 to 6 months at a reduced price, subject to subsidy funding. Find where your organisation could request a pilot.',
        'request' => 'Request a pilot (demo)',
        'confirmed' => 'You found the pilot request. This is a demo. Nothing was sent.',
        'finish' => 'See results',
    ],

    'outcomes' => [
        'reviewed' => 'subscription reviewed',
        'calculated' => 'estimate calculated',
        'pilot_found' => 'pilot action found',
    ],
];
