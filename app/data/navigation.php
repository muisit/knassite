<?php
// Hoofdmenu, footer en contactgegevens. De links onder 'nieuws' vult navigation() zelf.
declare(strict_types=1);

return [
    'main' => [
        [
            'id' => 'nieuws',
            'label' => 'Nieuws',
            'href' => '/nieuws',
            'intro' => 'Het laatste nieuws uit de schermwereld.',
            'overviewLabel' => 'Al het nieuws',
            'groups' => [['title' => 'Onderwerpen', 'links' => []]],
            'accent' => true,
            'footerLinks' => [
                ['label' => 'Uitslagen', 'href' => '/nieuws?onderwerp=alle-uitslagen'],
                ['label' => 'Bond en verenigingen', 'href' => '/nieuws?onderwerp=bond'],
                ['label' => 'Media', 'href' => '/nieuws?onderwerp=media'],
            ],
        ],
        [
            'id' => 'beginnen',
            'label' => 'Beginnen',
            'href' => '/beginnen',
            'intro' => 'Nieuw in schermen? Hier vind je alles om te starten.',
            'overviewLabel' => 'Wat is schermen en hoe begin je?',
            'groups' => [
                [
                    'title' => 'Beginnen met schermen',
                    'links' => [
                        ['label' => 'De drie wapens', 'href' => '/beginnen/wapens'],
                        ['label' => 'Proefles en eerste stappen', 'href' => '/beginnen/eerste-stappen'],
                        ['label' => 'Veelgestelde vragen', 'href' => '/beginnen/veelgestelde-vragen'],
                    ],
                ],
                [
                    'title' => 'Club en lid worden',
                    'links' => [['label' => 'Vind een club', 'href' => '/clubs'], ['label' => 'Lidmaatschap en kosten', 'href' => '/beginnen/lid-worden']],
                ],
                [
                    'title' => 'Jeugd en ouders',
                    'links' => [
                        ['label' => 'Leeftijdscategorieën', 'href' => '/wedstrijden/leeftijdscategorieen'],
                        ['label' => 'Soorten wedstrijden', 'href' => '/wedstrijden/soorten'],
                        ['label' => 'Materiaaleisen', 'href' => '/wedstrijden/materiaaleisen'],
                        ['label' => 'Talentprogramma', 'href' => '/topsport/talentprogramma'],
                    ],
                ],
            ],
            'promo' => [
                'label' => 'Vind een club bij jou in de buurt',
                'href' => '/clubs',
                'description' => 'Zoek op plaats of postcode en vraag een proefles aan bij de club.',
            ],
        ],
        [
            'id' => 'wedstrijden',
            'label' => 'Wedstrijden',
            'overviewLabel' => 'Alles over wedstrijden',
            'href' => '/wedstrijden',
            'intro' => 'Wedstrijden vinden, je goed voorbereiden en de regels kennen.',
            'groups' => [
                [
                    'title' => 'Wedstrijden zoeken',
                    'links' => [
                        ['label' => 'Wedstrijdkalender', 'href' => '/wedstrijden/kalender'],
                        ['label' => 'Nederlandse kampioenschappen', 'href' => '/wedstrijden/nk'],
                        ['label' => 'Ranglijsten', 'href' => '/wedstrijden/ranglijsten'],
                    ],
                ],
                [
                    'title' => 'Voorbereiding en regels',
                    'links' => [
                        ['label' => 'Voorbereiden op een wedstrijd', 'href' => '/wedstrijden/voorbereiden'],
                        ['label' => 'Wedstrijdreglement', 'href' => '/wedstrijden/reglementen'],
                        ['label' => 'Scheidsrechters', 'href' => '/wedstrijden/scheidsrechters'],
                    ],
                ],
            ],
            'promo' => ['label' => 'Komende wedstrijden', 'href' => '/wedstrijden/kalender', 'description' => 'Zoek op wapen, maand en plaats.'],
        ],
        [
            'id' => 'voor-clubs',
            'label' => 'Voor clubs',
            'overviewLabel' => 'Alles voor clubs',
            'href' => '/voor-clubs',
            'intro' => 'Voor bestuurders, trainers en vrijwilligers van verenigingen.',
            'groups' => [
                [
                    'title' => 'Je vereniging',
                    'links' => [
                        ['label' => 'Ledenadministratie', 'href' => '/voor-clubs/ledenadministratie'],
                        ['label' => 'Een club oprichten', 'href' => '/voor-clubs/club-oprichten'],
                        ['label' => 'Documenten en formulieren', 'href' => '/voor-clubs/documenten'],
                    ],
                ],
                [
                    'title' => 'Mensen in je club',
                    'links' => [
                        ['label' => 'Trainer worden', 'href' => '/voor-clubs/trainersopleidingen'],
                        ['label' => 'Scheidsrechter worden', 'href' => '/wedstrijden/scheidsrechters'],
                        ['label' => 'Vrijwilligers, veiligheid en inclusie', 'href' => '/voor-clubs/veilig-sportklimaat'],
                    ],
                ],
            ],
            'promo' => [
                'label' => 'Trainer worden',
                'href' => '/voor-clubs/trainersopleidingen',
                'description' => 'Van assistent op de club tot topsportcoach: TCS1 tot en met TCS5.',
            ],
        ],
        [
            'id' => 'topsport',
            'label' => 'Topsport',
            'overviewLabel' => 'Alles over topsport',
            'href' => '/topsport',
            'intro' => 'De weg van talent naar de internationale top.',
            'groups' => [
                [
                    'title' => 'Talent, selectie en internationaal',
                    'links' => [
                        ['label' => 'Talentprogramma', 'href' => '/topsport/talentprogramma'],
                        ['label' => 'Titeltoernooien en selectie', 'href' => '/topsport/titeltoernooien'],
                        ['label' => 'Internationaal aanmelden', 'href' => '/topsport/internationaal-aanmelden'],
                    ],
                ],
            ],
            'promo' => [
                'label' => 'Titeltoernooien 2026-2027',
                'href' => '/topsport/titeltoernooien',
                'description' => 'EJK Rome, WJK Tallinn, EK U23 Podgorica, EK Istanbul en WK Tasjkent.',
            ],
        ],
        [
            'id' => 'over',
            'label' => 'Over de KNAS',
            'overviewLabel' => 'Meer over de KNAS',
            'href' => '/over-de-knas',
            'intro' => 'Wie we zijn, hoe we werken en hoe je ons bereikt.',
            'groups' => [
                [
                    'title' => 'De bond',
                    'links' => [
                        ['label' => 'Wie we zijn', 'href' => '/over-de-knas'],
                        ['label' => 'Bestuur en commissies', 'href' => '/over-de-knas/bestuur'],
                        ['label' => 'Ereleden', 'href' => '/over-de-knas/ereleden'],
                        ['label' => 'Documenten', 'href' => '/over-de-knas/documenten'],
                    ],
                ],
                [
                    'title' => 'Lid zijn en contact',
                    'links' => [
                        ['label' => 'Lidmaatschap en tarieven', 'href' => '/over-de-knas/lidmaatschap'],
                        ['label' => 'Contact', 'href' => '/contact'],
                        ['label' => 'Meldpunt Veilige Sport', 'href' => '/meldpunt'],
                    ],
                ],
            ],
        ],
    ],
    'legal' => [
        ['label' => 'Privacy op deze website', 'href' => '/privacy'],
        ['label' => 'Privacyverklaring KNAS', 'href' => 'docs/policy/privacyverklaring.pdf', 'external' => true],
    ],
    'contact' => [
        'name' => 'Koninklijke Nederlandse Algemene Schermbond',
        'street' => 'Kelvinbaan 48',
        'city' => '3439 MT Nieuwegein',
        'email' => 'info@knas.nl',
    ],
    'social' => [
        ['id' => 'facebook', 'label' => 'Facebook', 'href' => 'https://www.facebook.com/Schermbond/'],
        ['id' => 'instagram', 'label' => 'Instagram', 'href' => 'https://www.instagram.com/schermbond/'],
        ['id' => 'youtube', 'label' => 'YouTube', 'href' => 'https://www.youtube.com/@knas-nederlandseschermbond4978'],
    ],
];
