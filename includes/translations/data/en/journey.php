<?php
/** English text for includes/data/journey.php (same list lengths as the base file). */
return [
    'stages' => [
        [
            'short' => 'Survey',
            'label' => 'Site survey',
            'title' => 'Site survey and initial condition',
            'text'  => 'Our team visits the site to look at the roof, the structure of the building and its surroundings. From the existing electricity use, we work out the energy needed.',
            'sheet' => [
                'title' => 'Survey sheet',
                'items' => [
                    'Roof structure condition and strength',
                    'Roof direction and tilt',
                    'Shade from nearby buildings and trees',
                    'Access, cable routes and work safety',
                    'Electricity use pattern and bills',
                ],
            ],
        ],
        [
            'short' => 'Planning',
            'label' => 'Engineering & planning',
            'title' => 'From survey results to a design',
            'text'  => 'The field data becomes a technical design: panel layout, system capacity, cable routes, and the inverter and protection that suit the building.',
            'sheet' => [
                'title'  => 'Panel layout',
                'note'   => 'Illustration',
                'legend' => ['Panel array', 'Walkway', 'Inverter', 'DC cable'],
                'alt'    => 'Drawing of the solar panel layout on a roof: two panel arrays, a walkway between them, a DC cable to the inverter, and dimension lines for the length and width of the roof.',
            ],
        ],
        [
            'short' => 'Preparation',
            'label' => 'Installation preparation',
            'title' => 'Materials and crew ready to go on the roof',
            'text'  => 'Materials, mounting rails and tools are prepared. The roof structure is checked again, and the whole crew wears safety equipment before starting work at height.',
            'sheet' => [
                'title' => 'Preparation checklist',
                'items' => [
                    'Safety equipment and lifelines',
                    'Structure and mounting points checked',
                    'Mounting rails and materials on site',
                    'Work-safety (K3) briefing for every team',
                ],
            ],
        ],
        [
            'short' => 'Installation',
            'label' => 'Solar panel installation',
            'title' => 'Panels go up step by step across the roof',
            'text'  => 'Panels are fixed onto the rails, starting from one part of the roof and continuing until the whole array is done. Each row is checked for alignment and tightness.',
            'sheet' => [
                'title' => 'Installation progress',
                'steps' => ['Installation begins', 'Part of the roof covered', 'All panels installed'],
            ],
        ],
        [
            'short' => 'Electrical',
            'label' => 'Electrical installation',
            'title' => 'Cables, inverter and protection connected',
            'text'  => 'DC and AC cables are pulled, the inverter and distribution panel go in with their protection, and every connection is checked and tested before the system is switched on.',
            'sheet' => [
                'title' => 'Electrical checks',
                'items' => [
                    'DC cables and connectors of every string',
                    'Inverter and distribution panel',
                    'Protection and earthing (grounding)',
                    'Insulation and polarity tests',
                ],
            ],
        ],
        [
            'short' => 'Commissioning',
            'label' => 'Commissioning & activation',
            'title' => 'The system is tested, then starts producing power',
            'text'  => 'Technicians test the system end to end. Once the protection and the synchronisation with the grid pass the checks, the system is switched on and starts producing energy.',
            'sheet' => [
                'title' => 'Commissioning checklist',
                'items' => [
                    'Final check of all connections',
                    'Inverter synchronised with the grid',
                    'Protection function test',
                    'System live and handed over',
                ],
            ],
        ],
        [
            'short' => 'Monitoring',
            'label' => 'Real-time monitoring',
            'title' => 'Power production visible at any time',
            'text'  => 'Once running, production is followed on a dashboard: power generated, daily energy, system performance and the CO₂ reduction.',
            'sheet' => [
                'title'  => 'Monitoring dashboard',
                'notice' => 'Simulated data for demonstration, not actual production data.',
                'kpi'    => [
                    'power'  => ['Power Generation', 'kW'],
                    'energy' => ['Energy Production today', 'kWh'],
                    'perf'   => ['System Performance', '%'],
                    'yield'  => ['Daily Energy Yield', 'kWh/kWp'],
                    'co2'    => ['CO₂ Reduction', 'kg'],
                ],
                'clock'  => 'Time',
            ],
        ],
    ],

    'frames' => [
        ['alt' => 'Aerial photo of the PT Pei Hai factory complex in Jombang with its wide roofs'],
        ['alt' => 'Two members of the survey team standing on the still-empty metal roof of a factory under a blue sky', 'credit' => 'PT Hexa Multi Energi documentation'],
        ['alt' => 'The survey team walking between factory buildings with a measuring wheel', 'credit' => 'PT Hexa Multi Energi documentation'],
        ['alt' => 'A tape measure held against a steel column of the building to check the structure', 'credit' => 'PT Hexa Multi Energi documentation'],
        ['alt' => 'HME crew in helmets and safety harnesses standing on a roof between rails and panels'],
        ['alt' => 'A worker carrying a solar panel across a factory roof, with a crane behind him', 'credit' => 'PT Hexa Multi Energi documentation'],
        ['alt' => 'Two harnessed workers fitting the first solar panels onto a metal roof', 'credit' => 'PT Hexa Multi Energi documentation'],
        ['alt' => 'Workers fitting rows of solar panels on a factory roof that is already partly covered', 'credit' => 'PT Hexa Multi Energi documentation'],
        ['alt' => 'Aerial photo of a factory roof with solar panels on most of the roof'],
        ['alt' => 'Aerial photo of the factory complex with solar panels across the whole roof'],
        ['alt' => 'Cables and a cable tray between rows of solar panels on a factory roof'],
        ['alt' => 'Huawei inverter mounted on a wall with the DC cables connected'],
        ['alt' => 'An open factory breaker panel showing the cables and circuit breakers', 'credit' => 'PT Hexa Multi Energi documentation'],
        ['alt' => 'Two HME technicians checking a control panel with a laptop during commissioning'],
        ['alt' => 'Aerial photo of a factory with the rooftop solar PV finished and running'],
        ['alt' => 'Aerial photo of the rooftop solar PV of PT Mitra Saruta Indonesia in operation'],
    ],

    'end' => [
        'eyebrow'   => 'From an empty roof to power flowing',
        'title'     => "Let's Build a Sustainable Future",
        'text'      => 'Tell us what your building needs. The HME team will survey, design, install and monitor the system.',
        'primary'   => ['Free consultation', 'contact/'],
        'secondary' => ['View the portfolio', 'portfolio/'],
    ],
];
