<?php

/*
|--------------------------------------------------------------------------
| Module 2: phone handover and data transfer
|--------------------------------------------------------------------------
|
| The made-up handover day with Sara (case A from module 1). Everything a
| teammate may want to change lives here: the items, the advised answers
| and which mistakes count as risky. All visible text lives in
| lang/nl/handover.php and lang/en/handover.php, under the same keys.
|
| Nothing in this file is real. The app names are the invented ones from
| module 1's scripted scan.
|
*/

return [

    /*
    | Task 1, screen "move": for each item the caseworker picks whether it
    | moves to the new phone or stays behind. The value is the SafeStart
    | advice. Shown in this order, mixed on purpose so the answers are not
    | grouped.
    */
    'move_choices' => ['moves', 'stays'],

    'move_items' => [
        'photos' => 'moves',
        'old_email' => 'stays',
        'contacts' => 'moves',
        'backup' => 'stays',
        'chats' => 'moves',
        'spy_apps' => 'stays',
        'apps' => 'moves',
        'shared_album' => 'stays',
        'old_account' => 'stays',
    ],

    // Moving one of these could bring the ex's access to the new phone.
    'move_risky' => ['backup', 'spy_apps'],

    /*
    | Task 1, screen "worry": Sara hesitates and the caseworker picks an
    | answer. This tests the barrier from our interviews (fear of losing
    | photos). Restoring the full backup is risky: it can bring back the
    | old settings and apps.
    */
    'worry_answers' => ['copy', 'leave', 'restore'],
    'worry_best' => 'copy',
    'worry_risky' => ['restore'],

    /*
    | Task 2, screen "accounts": the new-accounts checklist. The caseworker
    | ticks what is done; continuing with open items is allowed and shows up
    | in the results.
    */
    'account_items' => [
        'email',
        'account',
        'passwords',
        'two_step',
        'sim',
        'location',
        'recovery',
        'pin',
        'bank',
        'social',
    ],

    /*
    | Task 3, screen "old-phone": for each piece of advice the caseworker
    | picks whether they would give it. The value is the SafeStart advice.
    */
    'old_phone_choices' => ['advise', 'dont'],

    'old_phone_items' => [
        'keep' => 'advise',
        'reset' => 'dont',
        'switch_off' => 'advise',
        'delete_apps' => 'dont',
        'police' => 'advise',
        'give_back' => 'dont',
    ],

    // Getting one of these wrong destroys evidence or alerts the ex.
    'old_phone_risky' => ['reset', 'delete_apps', 'give_back'],

];
