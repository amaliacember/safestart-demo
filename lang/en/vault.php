<?php

// Evidence vault (module 3): all English text. Same keys as lang/nl/vault.php.
// Every text on the screens goes here, never in the Blade views.

return [

    // Browser tab title.
    'title' => 'SafeStart – evidence vault',

    // The shared intro shows these, above the session code field.
    'intro' => [
        'title' => 'Evidence vault',
        'lead' => 'Save made-up harassing messages to the evidence vault, add a note to each, and check the evidence package you could take to the police or a lawyer.',
        'how' => [
            'Choose which of three messages to save to the vault.',
            'Add a ready-made note to each saved message.',
            'Check the evidence package and finish.',
        ],
    ],

    // Task names in the results.
    'tasks' => [
        'save' => 'Save messages to the vault',
        'note' => 'Add notes',
        'export' => 'Check the evidence package',
    ],

    'progress' => [
        'steps_label' => 'Steps in this module',
    ],

    'steps' => [
        'messages' => 'Messages',
        'notes' => 'Notes',
        'package' => 'Package',
    ],

    // The file tab above every screen.
    'tab' => 'Client: Sara (made-up)',

    // The labels used for a message, on every screen.
    'fields' => [
        'date' => 'Date',
        'time' => 'Time',
        'platform' => 'Via',
        'sender' => 'Sender account',
        'message' => 'Message',
        'note' => 'Note',
        'hash' => 'SHA-256 fingerprint',
    ],

    'item' => 'Message :n',

    'platforms' => [
        'sms' => 'Text message (SMS)',
        'chat' => 'Kwebbel chat app (made-up)',
        'social' => 'Pixelplein social media (made-up)',
    ],

    // The made-up messages. Sender, date and app are in config/safestart/vault.php.
    'messages' => [
        'm1' => ['text' => 'Nice red coat you had on at the bakery on the market square this morning. Did you really think I wouldn\'t know where you are?'],
        'm2' => ['text' => 'Answer me. I\'ll keep writing until you do. You know I always find you.'],
        'm3' => ['text' => 'Saw you at the school gate with your sister. Tell her she\'d better stay out of this.'],
    ],

    'messages_screen' => [
        'title' => 'Save the messages to the vault',
        'situation' => 'Sara (34), the made-up client from the caseworker check, shows you messages she received after she left her ex-partner Dries. Save the messages you would keep as evidence for a police report.',
        'label' => 'Messages on Sara\'s phone',
        'save' => 'Save to vault',
        'required' => 'Save at least one message to the vault.',
        'next' => 'Next',
    ],

    // The ready-made notes (keys in config/safestart/vault.php "notes").
    'notes' => [
        'location' => 'Shows the sender knows where the client was',
        'threat' => 'Contains a threat',
        'pressure' => 'Pressure to reply or make contact',
        'third_party' => 'Involves someone close to the client',
    ],

    'notes_screen' => [
        'title' => 'Add a note to each message',
        'lead' => 'Choose the note that fits best. It goes into the evidence package next to the message.',
        'label' => 'Note for message :n',
        'required' => 'Choose a note for this message.',
        'next' => 'Make the package',
    ],

    'package' => [
        'title' => 'Evidence package',
        'lead' => 'This is the package you could give to the police or a lawyer. Check that everything is there.',
        'client' => 'Client',
        'client_value' => 'Sara (made-up)',
        'count' => 'Messages',
        'hash_explain' => 'The SHA-256 fingerprint is calculated from the message and its details. If anyone changes the message afterwards, the fingerprint no longer matches.',
        'print_hint' => 'To save this package as a PDF, use your browser\'s print function (Ctrl+P, or Cmd+P on a Mac). This is a demo: no file is created or kept.',
        'finish' => 'Finish the module',
    ],

    // Outcome labels in the results (keys from EvidenceVault::outcomes()).
    'outcomes' => [
        'all' => 'all saved',
        'some' => 'some left out',
        'done' => 'done',
    ],

    'results' => [
        'saved' => ':n of :total messages saved',
    ],

];
