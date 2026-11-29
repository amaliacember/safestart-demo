<?php

// Module 2 (phone handover and data transfer): all English text. Same keys
// as lang/nl/handover.php. Shared text (banner, intro, results) is in demo.php.

return [

    // Browser tab title.
    'title' => 'SafeStart – phone handover',

    'intro' => [
        'title' => 'Phone handover and data transfer',
        'lead' => 'You go through handover day with a made-up client who gets a new, clean phone.',
        'how' => [
            'Choose what moves to the new phone and what stays behind.',
            'Go through the new-accounts checklist.',
            'Choose your advice about the old phone.',
            'Think out loud. At the end you see your results and copy them yourself.',
        ],
    ],

    // Task names in the results.
    'tasks' => [
        'move' => 'What moves to the new phone',
        'accounts' => 'New-accounts checklist',
        'old_phone' => 'Advice about the old phone',
    ],

    'progress' => [
        'steps_label' => 'Steps in the handover',
    ],

    'steps' => [
        'move' => 'What moves',
        'worry' => 'Sara hesitates',
        'accounts' => 'New accounts',
        'old-phone' => 'The old phone',
    ],

    // The file tab above every screen.
    'tab' => 'Sara – handover day',

    'choices' => [
        'moves' => 'Moves',
        'stays' => 'Stays behind',
        'advise' => 'Advise',
        'dont' => 'Don’t advise',
    ],

    'move' => [
        'title' => 'What moves to the new phone?',
        'case' => 'It is handover day for Sara (34). The scan found two spy apps on her phone: Kalvo Sync and Pernik System Service. Her new SafeStart phone is on the table. Before you start, you decide together what moves to the new phone.',
        'lead' => 'For each item, choose whether it moves or stays behind.',
        'errors' => 'Choose “Moves” or “Stays behind” for every item.',
        'required' => 'Choose “Moves” or “Stays behind”.',
        'next' => 'Next',
        'items' => [
            'photos' => 'Photos and videos, copied from the phone itself',
            'old_email' => 'Her old email account',
            'contacts' => 'Contacts, checked one by one',
            'backup' => 'The full cloud backup of the old phone',
            'chats' => 'Chats with family and friends, in the apps she chooses',
            'spy_apps' => 'Kalvo Sync and Pernik System Service',
            'apps' => 'Bank and health apps, installed fresh with a new login',
            'shared_album' => 'The shared photo album and family sharing with her ex',
            'old_account' => 'Her old Apple or Google account',
        ],
        'why' => [
            'photos' => 'Her own photos are what clients fear losing most. Copied from the phone, they carry no settings or apps.',
            'old_email' => 'Her ex knew the password. A new address cuts off password resets he could see.',
            'contacts' => 'She needs her contacts, but checking them first leaves out her ex and people who pass things on.',
            'backup' => 'A full backup brings back the old settings, accounts and possibly the spy apps.',
            'chats' => 'Contact with family and friends matters. Only the chats she chooses, in apps logged in with the new account.',
            'spy_apps' => 'They stay on the old phone as evidence. On the new phone they would report to her ex again.',
            'apps' => 'She needs them. A fresh install with a new login means no old session her ex can use.',
            'shared_album' => 'Through shared albums and family sharing, her ex can see photos and her location.',
            'old_account' => 'Her ex may have access. The new phone gets a new account that only she controls.',
        ],
    ],

    'worry' => [
        'title' => 'Sara hesitates',
        'recap' => ':n of :total items as advised. See the advice per item',
        'same' => 'As advised:',
        'different' => 'Different from the advice:',
        'advised' => 'Advice:',
        'yours' => 'Your choice:',
        'quote' => '“I’m scared I’ll lose all my photos. Can’t we just put everything back the way it was?”',
        'label' => 'What do you answer?',
        'required' => 'Choose an answer.',
        'next' => 'Next: new accounts',
        'answers' => [
            'copy' => 'We copy your photos from the old phone to the new one by cable today. The old phone keeps the originals.',
            'leave' => 'Your photos have to stay behind on the old phone. That is safer.',
            'restore' => 'Then we restore your full backup on the new phone, so nothing is lost.',
        ],
    ],

    'accounts' => [
        'title' => 'New accounts',
        'lead' => 'Go through the list with Sara on her new phone and tick each step when it is done. You can continue with steps still open.',
        'label' => 'New-accounts checklist',
        'count' => ':n of :total done',
        'next' => 'Next: the old phone',
        'items' => [
            'email' => 'Make a new email address, not linked to the old one',
            'account' => 'Make a new Apple or Google account with the new email address',
            'passwords' => 'Set new, unique passwords for every account',
            'two_step' => 'Turn on two-step verification with the new phone number',
            'sim' => 'Put in a new SIM card in her own name',
            'location' => 'Check that location sharing and “find my phone” sharing are off',
            'recovery' => 'Set a recovery email and phone number that only she controls',
            'pin' => 'Set a new screen lock PIN that her ex never saw',
            'bank' => 'Bank app: sign out the old phone, sign in on the new one',
            'social' => 'Social media: change the password and log out all other sessions',
        ],
    ],

    'old_phone' => [
        'title' => 'The old phone',
        'case' => 'Sara asks what she should do with her old phone now.',
        'lead' => 'For each piece of advice, choose whether you would give it.',
        'errors' => 'Choose “Advise” or “Don’t advise” for every piece of advice.',
        'required' => 'Choose “Advise” or “Don’t advise”.',
        'finish' => 'Finish the handover',
        'items' => [
            'keep' => 'Keep the old phone as possible evidence.',
            'reset' => 'Factory-reset the old phone, so the spy apps are gone.',
            'switch_off' => 'Switch it off and keep it away from where she stays.',
            'delete_apps' => 'Delete the spy apps from the old phone.',
            'police' => 'Bring the old phone along if she files a police report.',
            'give_back' => 'Give the old phone back to her ex.',
        ],
    ],

    // Outcome labels in the results (keys from PhoneHandover::outcomes()).
    'outcomes' => [
        'correct' => 'as advised',
        'some_wrong' => 'partly as advised',
        'risky' => 'risky choice',
        'incomplete' => 'steps left open',
    ],

    // Extra line per task in the results.
    'detail' => [
        'move' => ':n of :total items as advised, answer to Sara: :answer',
        'accounts' => ':n of :total steps done',
        'old_phone' => ':n of :total as advised',
    ],

    // Short names of Sara's answers, for the results.
    'answer_short' => [
        'copy' => 'copy by cable',
        'leave' => 'photos stay behind',
        'restore' => 'restore backup',
    ],

];
