<?php

return [
    'title' => 'SafeStart – Kant van de organisatie',

    'intro' => [
        'title' => 'Kant van de organisatie',
        'lead' => 'Je leidt een fictief welzijnsteam. Je bekijkt het pakketbudget van dit jaar en plant de kosten voor volgend jaar.',
        'how' => [
            'Zoek op wat er in het abonnement zit.',
            'Schat de kosten voor volgend jaar.',
            'Zoek waar je een pilootproject kunt aanvragen.',
        ],
    ],

    'progress' => ['steps_label' => 'Stappen in deze module'],

    'steps' => [
        'subscription' => 'Abonnement',
        'calculator' => 'Kostenraming',
        'pilot' => 'Pilootproject',
    ],

    'tasks' => [
        'subscription' => 'Zoek op wat er in het abonnement zit',
        'calculator' => 'Schat de kosten voor volgend jaar',
        'pilot' => 'Zoek waar je een pilootproject kunt aanvragen',
    ],

    'subscription' => [
        'title' => 'Abonnement en budget',
        'organisation' => ':name · :count hulpverleners',
        'organisation_name' => 'Team Linde',
        'fixed_price' => ':price per jaar',
        'includes' => 'Het jaarabonnement omvat de scantool, de checklist voor hulpverleners en ondersteuning op afstand.',
        'package_price' => ':price per gsm-pakket',
        'package_includes' => 'Elk pakket bevat een refurbished gsm, hulp bij het aanmaken van nieuwe accounts en begeleiding bij de overdracht van gegevens.',
        'budget' => 'Budget voor gsm-pakketten dit jaar',
        'usage' => 'Gebruikte pakketten',
        'total' => 'Pakketbudget',
        'spent' => 'Uitgegeven aan pakketten',
        'remaining' => 'Resterend pakketbudget',
        'next' => 'Naar de kostenraming',
    ],

    'calculator' => [
        'title' => 'Schat de kosten voor volgend jaar',
        'lead' => 'Vul in hoeveel dossiers je met SafeStart verwacht te begeleiden en welk aandeel een gsm-pakket nodig heeft. Gebruik fictieve cijfers.',
        'cases' => 'Dossiers per jaar',
        'share' => 'Dossiers die een gsm-pakket nodig hebben (%)',
        'cases_error' => 'Vul een geheel aantal dossiers in tussen 0 en :max.',
        'share_error' => 'Vul een geheel percentage in tussen 0 en 100.',
        'recalculate_error' => 'Bereken de raming opnieuw om je aangepaste cijfers te gebruiken.',
        'calculate' => 'Bereken de kosten',
        'recalculate' => 'Bereken opnieuw',
        'estimate' => 'Je jaarlijkse kostenraming',
        'inputs' => ':cases dossiers per jaar · :share% heeft een pakket nodig',
        'packages' => 'Geschat aantal gsm-pakketten',
        'fixed_cost' => 'Jaarlijks abonnement',
        'package_cost' => 'Kosten voor gsm-pakketten',
        'annual_cost' => 'Totale jaarlijkse kosten',
        'cost_per_client' => 'Gemiddelde kosten per geholpen cliënt',
        'no_client_cost' => 'Niet beschikbaar bij nul dossiers',
        'assumptions' => 'Voor de begroting ronden we het aantal pakketten naar boven af. Het gemiddelde telt alle ingevulde dossiers mee, met één cliënt per dossier.',
        'funding' => 'Vlaanderen subsidieert de CAW’s. Een projectsubsidie voor welzijnswerk kan een optie zijn. Controleer welke kosten onder de subsidievoorwaarden vallen.',
        'next' => 'Verder naar het pilootproject',
        'result_detail' => ':cases dossiers bij :share%, :packages pakketten, :total per jaar',
    ],

    'pilot' => [
        'title' => 'SafeStart-pilootproject',
        'lead' => 'SafeStart stelt een pilootproject van 3 tot 6 maanden voor tegen een verlaagd tarief, afhankelijk van subsidies. Zoek waar je organisatie een pilootproject kan aanvragen.',
        'request' => 'Vraag een pilootproject aan (demo)',
        'confirmed' => 'Je hebt de aanvraag gevonden. Dit is een demo. Er is niets verstuurd.',
        'finish' => 'Bekijk de resultaten',
    ],

    'outcomes' => [
        'reviewed' => 'abonnement bekeken',
        'calculated' => 'kosten geraamd',
        'pilot_found' => 'aanvraagknop gevonden',
    ],
];
