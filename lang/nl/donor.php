<?php

// Module 5, gsm-donor en refurbpartner: alle Nederlandse tekst (Vlaams,
// informeel "je"). Zelfde sleutels als lang/en/donor.php. Namen en
// getallen: config/safestart/donor.php.

return [

    'title' => 'SafeStart – gsm-donor en refurbpartner',

    'intro' => [
        'title' => 'Gsm-donor en refurbpartner',
        'lead' => 'Je beheert de werk-gsm\'s van een verzonnen bedrijf. Bekijk hoe het schenken van gebruikte gsm\'s aan SafeStart werkt en wat er met de toestellen gebeurt.',
        'how' => [
            'Zoek uit hoe schenken werkt.',
            'Zoek wat er met de gegevens op de gsm\'s gebeurt.',
            'Zoek de status van een geschonken partij.',
        ],
    ],

    'tasks' => [
        'how' => 'Zoek uit hoe schenken werkt',
        'data' => 'Zoek wat er met de gegevens gebeurt',
        'status' => 'Zoek de status van een geschonken partij',
    ],

    'progress' => [
        'steps_label' => 'Stappen in deze module',
    ],

    'steps' => [
        'how' => 'Zo werkt het',
        'impact' => 'Jouw impact',
        'status' => 'Status partij',
    ],

    'how' => [
        'title' => 'Zo werkt schenken',
        'situation' => 'Je beheert de werk-gsm\'s bij :company, een verzonnen logistiek bedrijf. Er liggen twintig oude werk-gsm\'s in een kast. Zoek uit hoe je ze kunt schenken, en wat er met de gegevens erop gebeurt.',
        'steps_label' => 'Van jouw kast naar een CAW-kantoor',
        'steps' => [
            'pickup' => [
                'title' => 'Gratis ophaling op kantoor',
                'text' => 'Een koerier haalt de gsm\'s op bij jullie kantoor. Het ophalen is gratis.',
            ],
            'wiping' => [
                'title' => 'Gecertificeerd wissen van gegevens',
                'text' => 'Elke gsm wordt gewist volgens de norm NIST SP 800-88. Je krijgt per toestel een wiscertificaat met het serienummer en IMEI, voor je eigen administratie.',
            ],
            'refurb' => [
                'title' => 'Getest en opgeknapt',
                'text' => 'Onze refurbpartner, :partner, test elke gsm en knapt de toestellen op die nog bruikbaar zijn. Gsm\'s die niet meer bruikbaar zijn, worden verantwoord gerecycleerd.',
            ],
            'delivery' => [
                'title' => 'Geleverd als SafeStart-pakket',
                'text' => 'De opgeknapte gsm gaat als deel van een SafeStart-pakket naar een CAW-kantoor.',
            ],
        ],
        'next' => 'Bekijk je impact',
    ],

    'impact' => [
        'title' => 'Jouw impact',
        'lead' => 'Wat er gebeurde met de gsm\'s die je bedrijf schonk. Alle getallen zijn verzonnen.',
        'company' => 'Bedrijf',
        'sector' => 'Sector',
        'sector_value' => 'Logistiek',
        'employees' => 'Werknemers',
        'donation_title' => 'Jullie schenking',
        'donated' => 'Geschonken gsm\'s',
        'certificates' => 'Uitgereikte wiscertificaten',
        'certificates_value' => ':n van :total',
        'packages' => 'Werden SafeStart-pakketten',
        'recycled' => 'Verantwoord gerecycleerd',
        'assumption_title' => 'Een opbrengst van 7 op 10 bruikbare gsm\'s is een aanname',
        'assumption_text' => 'Het echte aandeel hangt af van de leeftijd en de staat van de toestellen.',
        'certificate_title' => 'Voorbeeld van een wiscertificaat',
        'certificate_heading' => 'Certificaat gegevenswissing',
        'certificate_index' => 'Certificaat :n van :total',
        'fields' => [
            'number' => 'Certificaatnr.',
            'device' => 'Toestel',
            'serial' => 'Serienummer',
            'imei' => 'IMEI',
            'standard' => 'Norm',
            'result' => 'Resultaat',
            'wiped_on' => 'Gewist op',
            'wiped_by' => 'Gewist door',
            'batch' => 'Partij',
        ],
        'device_value' => 'Gsm-model A',
        'result_value' => 'Gewist en gecontroleerd',
        'certificate_note' => 'Verzonnen voorbeeld. Je bedrijf krijgt een certificaat voor elk van de :total gsm\'s.',
        'next' => 'Bekijk de status van de partij',
    ],

    'status' => [
        'tab' => 'Zicht van de refurbpartner',
        'title' => 'Status partij',
        'lead' => 'Geschonken partijen bij :partner deze week, zoals de refurbpartner ze ziet. Elke partij hoort binnen 5 werkdagen na de ophaling bij een CAW-kantoor te zijn.',
        'in_progress' => 'Bezig',
        'delivered' => 'Geleverd',
        'meta' => ':company · :phones gsm\'s · opgehaald :date',
        'now' => 'nu: :status',
        'done' => ':n van :total statussen klaar',
        'names' => [
            'picked_up' => 'Opgehaald',
            'wiped' => 'Gewist, certificaat uitgereikt',
            'tested' => 'Getest',
            'refurbished' => 'Opgeknapt',
            'ready' => 'Klaar',
            'delivered' => 'Geleverd bij een CAW-kantoor',
        ],
        'details' => [
            'picked_up' => ':phones gsm\'s',
            'wiped' => ':phones van :phones certificaten',
            'tested' => ':usable bruikbaar, :recycled te recycleren',
            'refurbished' => ':usable gsm\'s',
            'ready' => ':usable SafeStart-pakketten',
            'delivered' => ':usable SafeStart-pakketten',
        ],
        'result_note' => ':batch: van ophaling tot CAW-kantoor in :days werkdagen, binnen het doel van 5 werkdagen.',
        'finish' => 'Rond de module af',
    ],

    'outcomes' => [
        'done' => 'klaar',
    ],

];
