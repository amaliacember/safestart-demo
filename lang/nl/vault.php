<?php

// Bewijskluis (module 3): alle Nederlandse tekst (Vlaams, informeel "je").
// Zelfde sleutels als lang/en/vault.php. Elke tekst op de schermen komt
// hier, nooit in de Blade-views.

return [

    // Titel in het browsertabblad.
    'title' => 'SafeStart – bewijskluis',

    // De gedeelde intro toont deze tekst, boven het veld voor de sessiecode.
    'intro' => [
        'title' => 'Bewijskluis',
        'lead' => 'Bewaar verzonnen intimiderende berichten in de bewijskluis, voeg bij elk een notitie toe en controleer het bewijspakket dat je naar de politie of een advocaat zou kunnen meenemen.',
        'how' => [
            'Kies welke van drie berichten je in de kluis bewaart.',
            'Voeg bij elk bewaard bericht een kant-en-klare notitie toe.',
            'Controleer het bewijspakket en rond af.',
        ],
    ],

    // Namen van de taken in de resultaten.
    'tasks' => [
        'save' => 'Berichten in de kluis bewaren',
        'note' => 'Notities toevoegen',
        'export' => 'Het bewijspakket controleren',
    ],

    'progress' => [
        'steps_label' => 'Stappen in deze module',
    ],

    'steps' => [
        'messages' => 'Berichten',
        'notes' => 'Notities',
        'package' => 'Pakket',
    ],

    // Het tabblad boven elk scherm.
    'tab' => 'Cliënt: Sara (fictief)',

    // De labels bij een bericht, op elk scherm.
    'fields' => [
        'date' => 'Datum',
        'time' => 'Uur',
        'platform' => 'Via',
        'sender' => 'Account afzender',
        'message' => 'Bericht',
        'note' => 'Notitie',
        'hash' => 'SHA-256-vingerafdruk',
    ],

    'item' => 'Bericht :n',

    'platforms' => [
        'sms' => 'Sms',
        'chat' => 'Chatapp Kwebbel (fictief)',
        'social' => 'Sociale media Pixelplein (fictief)',
    ],

    // De verzonnen berichten. Afzender, datum en app staan in config/safestart/vault.php.
    'messages' => [
        'm1' => ['text' => 'Mooie rode jas had je vanochtend aan bij de bakker op de markt. Dacht je echt dat ik niet zou weten waar je bent?'],
        'm2' => ['text' => 'Antwoord me. Ik blijf schrijven tot je dat doet. Je weet dat ik je altijd vind.'],
        'm3' => ['text' => 'Zag je aan de schoolpoort met je zus. Zeg maar dat ze zich er beter niet mee moeit.'],
    ],

    'messages_screen' => [
        'title' => 'Bewaar de berichten in de kluis',
        'situation' => 'Sara (34), de fictieve cliënt uit de check door de hulpverlener, toont je berichten die ze kreeg nadat ze haar ex-partner Dries verliet. Bewaar de berichten die je als bewijs zou houden voor een klacht bij de politie.',
        'label' => 'Berichten op Sara\'s gsm',
        'save' => 'Bewaren in de kluis',
        'required' => 'Bewaar minstens één bericht in de kluis.',
        'next' => 'Volgende',
    ],

    // De kant-en-klare notities (sleutels in config/safestart/vault.php "notes").
    'notes' => [
        'location' => 'Toont dat de afzender weet waar de cliënt was',
        'threat' => 'Bevat een bedreiging',
        'pressure' => 'Druk om te antwoorden of contact op te nemen',
        'third_party' => 'Betrekt iemand uit de omgeving van de cliënt',
    ],

    'notes_screen' => [
        'title' => 'Voeg bij elk bericht een notitie toe',
        'lead' => 'Kies de notitie die het best past. Ze komt in het bewijspakket naast het bericht.',
        'label' => 'Notitie bij bericht :n',
        'required' => 'Kies een notitie voor dit bericht.',
        'next' => 'Maak het pakket',
    ],

    'package' => [
        'title' => 'Bewijspakket',
        'lead' => 'Dit is het pakket dat je aan de politie of een advocaat zou kunnen geven. Controleer of alles erin staat.',
        'client' => 'Cliënt',
        'client_value' => 'Sara (fictief)',
        'count' => 'Berichten',
        'hash_explain' => 'De SHA-256-vingerafdruk wordt berekend uit het bericht en de gegevens erbij. Als iemand het bericht achteraf wijzigt, klopt de vingerafdruk niet meer.',
        'print_hint' => 'Wil je dit pakket als pdf bewaren? Gebruik de afdrukfunctie van je browser (Ctrl+P, of Cmd+P op een Mac). Dit is een demo: er wordt geen bestand gemaakt of bewaard.',
        'finish' => 'Rond de module af',
    ],

    // Labels van de uitkomsten in de resultaten (sleutels uit EvidenceVault::outcomes()).
    'outcomes' => [
        'all' => 'alles bewaard',
        'some' => 'niet alles bewaard',
        'done' => 'klaar',
    ],

    'results' => [
        'saved' => ':n van de :total berichten bewaard',
    ],

];
