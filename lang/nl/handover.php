<?php

// Module 2 (overdracht van de gsm en gegevens): alle Nederlandse tekst
// (Vlaams, informeel "je"). Zelfde sleutels als lang/en/handover.php.
// Gedeelde tekst (banner, intro, resultaten) staat in demo.php.

return [

    // Titel in het browsertabblad.
    'title' => 'SafeStart – overdracht van de gsm',

    'intro' => [
        'title' => 'Overdracht van de gsm en gegevens',
        'lead' => 'Je overloopt de overdrachtsdag met een verzonnen cliënt die een nieuwe, schone gsm krijgt.',
        'how' => [
            'Kies wat meegaat naar de nieuwe gsm en wat achterblijft.',
            'Overloop de checklist voor nieuwe accounts.',
            'Kies je advies over de oude gsm.',
            'Denk luidop. Op het einde zie je je resultaten en kopieer je ze zelf.',
        ],
    ],

    // Namen van de taken in de resultaten.
    'tasks' => [
        'move' => 'Wat gaat mee naar de nieuwe gsm',
        'accounts' => 'Checklist nieuwe accounts',
        'old_phone' => 'Advies over de oude gsm',
    ],

    'progress' => [
        'steps_label' => 'Stappen in de overdracht',
    ],

    'steps' => [
        'move' => 'Wat gaat mee',
        'worry' => 'Sara twijfelt',
        'accounts' => 'Nieuwe accounts',
        'old-phone' => 'De oude gsm',
    ],

    // Het tabblad boven elk scherm.
    'tab' => 'Sara – overdrachtsdag',

    'choices' => [
        'moves' => 'Gaat mee',
        'stays' => 'Blijft achter',
        'advise' => 'Aanraden',
        'dont' => 'Niet aanraden',
    ],

    'move' => [
        'title' => 'Wat gaat mee naar de nieuwe gsm?',
        'case' => 'Het is de overdrachtsdag van Sara (34). De scan vond twee spionage-apps op haar gsm: Kalvo Sync en Pernik System Service. Haar nieuwe SafeStart-gsm ligt op tafel. Voor je begint, beslissen jullie samen wat meegaat naar de nieuwe gsm.',
        'lead' => 'Kies voor elk onderdeel of het meegaat of achterblijft.',
        'errors' => 'Kies „Gaat mee” of „Blijft achter” voor elk onderdeel.',
        'required' => 'Kies „Gaat mee” of „Blijft achter”.',
        'next' => 'Volgende',
        'items' => [
            'photos' => 'Foto\'s en video\'s, gekopieerd van de gsm zelf',
            'old_email' => 'Haar oude e-mailaccount',
            'contacts' => 'Contacten, één voor één nagekeken',
            'backup' => 'De volledige cloudback-up van de oude gsm',
            'chats' => 'Chats met familie en vrienden, in de apps die zij kiest',
            'spy_apps' => 'Kalvo Sync en Pernik System Service',
            'apps' => 'Bank- en gezondheidsapps, opnieuw geïnstalleerd met een nieuwe login',
            'shared_album' => 'Het gedeelde fotoalbum en gezinsdeling met haar ex',
            'old_account' => 'Haar oude Apple- of Google-account',
        ],
        'why' => [
            'photos' => 'Hun eigen foto\'s zijn wat cliënten het meest vrezen te verliezen. Gekopieerd van de gsm nemen ze geen instellingen of apps mee.',
            'old_email' => 'Haar ex kende het wachtwoord. Een nieuw adres sluit wachtwoordherstel af dat hij kon zien.',
            'contacts' => 'Ze heeft haar contacten nodig, maar door ze eerst na te kijken laat je haar ex en mensen die dingen doorvertellen weg.',
            'backup' => 'Een volledige back-up brengt de oude instellingen, accounts en mogelijk de spionage-apps terug.',
            'chats' => 'Contact met familie en vrienden is belangrijk. Alleen de chats die zij kiest, in apps met de nieuwe account.',
            'spy_apps' => 'Ze blijven als bewijs op de oude gsm. Op de nieuwe gsm zouden ze opnieuw aan haar ex rapporteren.',
            'apps' => 'Ze heeft ze nodig. Een nieuwe installatie met een nieuwe login betekent geen oude sessie die haar ex kan gebruiken.',
            'shared_album' => 'Via gedeelde albums en gezinsdeling kan haar ex foto\'s en haar locatie zien.',
            'old_account' => 'Haar ex heeft misschien toegang. De nieuwe gsm krijgt een nieuwe account die alleen zij beheert.',
        ],
    ],

    'worry' => [
        'title' => 'Sara twijfelt',
        'recap' => ':n van :total onderdelen zoals aangeraden. Bekijk het advies per onderdeel',
        'same' => 'Zoals aangeraden:',
        'different' => 'Anders dan het advies:',
        'advised' => 'Advies:',
        'yours' => 'Jouw keuze:',
        'quote' => '„Ik ben bang dat ik al mijn foto\'s kwijtraak. Kunnen we niet gewoon alles terugzetten zoals het was?”',
        'label' => 'Wat antwoord je?',
        'required' => 'Kies een antwoord.',
        'next' => 'Volgende: nieuwe accounts',
        'answers' => [
            'copy' => 'We kopiëren je foto\'s vandaag met een kabel van de oude naar de nieuwe gsm. De oude gsm houdt de originelen.',
            'leave' => 'Je foto\'s moeten achterblijven op de oude gsm. Dat is veiliger.',
            'restore' => 'Dan zetten we je volledige back-up terug op de nieuwe gsm, zo ben je niets kwijt.',
        ],
    ],

    'accounts' => [
        'title' => 'Nieuwe accounts',
        'lead' => 'Overloop de lijst met Sara op haar nieuwe gsm en vink elke stap aan als die klaar is. Je kunt verder met stappen die nog open staan.',
        'label' => 'Checklist nieuwe accounts',
        'count' => ':n van :total klaar',
        'next' => 'Volgende: de oude gsm',
        'items' => [
            'email' => 'Maak een nieuw e-mailadres, niet gekoppeld aan het oude',
            'account' => 'Maak een nieuwe Apple- of Google-account met het nieuwe e-mailadres',
            'passwords' => 'Kies nieuwe, unieke wachtwoorden voor elke account',
            'two_step' => 'Zet tweestapsverificatie aan met het nieuwe gsm-nummer',
            'sim' => 'Steek een nieuwe simkaart op haar eigen naam in de gsm',
            'location' => 'Kijk na dat locatie delen en „zoek mijn gsm” delen uit staan',
            'recovery' => 'Stel een herstel-e-mailadres en -nummer in die alleen zij beheert',
            'pin' => 'Kies een nieuwe pincode voor het scherm die haar ex nooit zag',
            'bank' => 'Bankapp: meld de oude gsm af, meld de nieuwe aan',
            'social' => 'Sociale media: verander het wachtwoord en meld alle andere sessies af',
        ],
    ],

    'old_phone' => [
        'title' => 'De oude gsm',
        'case' => 'Sara vraagt wat ze nu met haar oude gsm moet doen.',
        'lead' => 'Kies voor elk advies of je het zou geven.',
        'errors' => 'Kies „Aanraden” of „Niet aanraden” voor elk advies.',
        'required' => 'Kies „Aanraden” of „Niet aanraden”.',
        'finish' => 'Rond de overdracht af',
        'items' => [
            'keep' => 'Bewaar de oude gsm als mogelijk bewijs.',
            'reset' => 'Zet de oude gsm terug naar de fabrieksinstellingen, zodat de spionage-apps weg zijn.',
            'switch_off' => 'Zet hem uit en bewaar hem weg van waar ze verblijft.',
            'delete_apps' => 'Verwijder de spionage-apps van de oude gsm.',
            'police' => 'Neem de oude gsm mee als ze klacht indient bij de politie.',
            'give_back' => 'Geef de oude gsm terug aan haar ex.',
        ],
    ],

    // Labels van de uitkomsten in de resultaten (sleutels uit PhoneHandover::outcomes()).
    'outcomes' => [
        'correct' => 'zoals aangeraden',
        'some_wrong' => 'deels zoals aangeraden',
        'risky' => 'riskante keuze',
        'incomplete' => 'stappen open gelaten',
    ],

    // Extra regel per taak in de resultaten.
    'detail' => [
        'move' => ':n van :total onderdelen zoals aangeraden, antwoord aan Sara: :answer',
        'accounts' => ':n van :total stappen klaar',
        'old_phone' => ':n van :total zoals aangeraden',
    ],

    // Korte namen van de antwoorden aan Sara, voor de resultaten.
    'answer_short' => [
        'copy' => 'kopiëren met kabel',
        'leave' => 'foto\'s blijven achter',
        'restore' => 'back-up terugzetten',
    ],

];
