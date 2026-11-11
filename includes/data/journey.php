<?php
/**
 * Home opening: "Solar PV installation journey" (scroll storytelling, assets/js/journey.js).
 * One large sticky photo; the scroll position moves through seven project stages while the photo changes,
 * the stage text changes and a progress rail fills. Texts are Indonesian here, English in
 * includes/translations/data/en/journey.php (same list lengths).
 *
 * PHOTOS   Every photo is a real HME photo (credit shown on screen). The survey, measuring, panel carrying and first
 *          installation photos come from the HME Company Profile (credited "Dokumentasi PT Hexa Multi Energi", the project
 *          is not named in the source); the aerial, crew, cable, inverter and commissioning photos are named project photos.
 *          No single project was photographed from the empty roof to the finished plant, so the photos are not one location.
 *          To change a photo: put the file in assets/images/wp, run tools/make-variants.php and replace the 'image' key below.
 *   fit      'contain' for portrait phone photos: shown whole over a blurred copy of themselves.
 *   from/to  where the photo is on screen, in stage units (0 = start of stage 1, 7 = end of stage 7); a photo that spans
 *            two stages simply keeps its slow camera move across both.
 *   zoom     how far the slow push-in goes (0.06 = 6 %), dx = -1 | 0 | 1 a very small sideways drift
 *
 * SHEETS   The panel beside the photo: a checklist (list), the layout drawing (plan), the installation progress
 *          (progress) or the demo monitoring dashboard (dash). The dashboard numbers are SIMULATED (see 'demo');
 *          they are labelled as a demo on screen and are not production data of any HME plant.
 */
return [
    // Simulated plant used by the demo dashboard in stage 7 (a round, fictional size on purpose)
    'demo' => [
        'kwp'    => 1000,     // installed capacity of the fictional plant, kWp
        'peak'   => 0.82,     // peak AC output as a share of kWp
        'pr'     => 83.4,     // performance ratio shown, %
        'co2'    => 0.87,     // kg CO2 avoided per kWh (grid emission factor used for the illustration)
        'sunrise' => 6, 'sunset' => 18,
    ],

    'stages' => [
        [
            'short' => 'Survei',
            'label' => 'Survei lokasi',
            'title' => 'Survei lokasi dan kondisi awal',
            'text'  => 'Tim kami datang ke lokasi untuk melihat kondisi atap, struktur bangunan, dan lingkungan sekitarnya. Dari pemakaian listrik yang ada, kami menghitung kebutuhan energinya.',
            'sheet' => [
                'kind'  => 'list',
                'title' => 'Lembar survei',
                'items' => [
                    'Kondisi dan kekuatan struktur atap',
                    'Arah dan kemiringan atap',
                    'Bayangan dari bangunan dan pohon sekitar',
                    'Akses, jalur kabel, dan keselamatan kerja',
                    'Pola pemakaian listrik dan tagihan',
                ],
            ],
        ],
        [
            'short' => 'Perencanaan',
            'label' => 'Rekayasa dan perencanaan',
            'title' => 'Dari hasil survei menjadi desain',
            'text'  => 'Data lapangan diolah menjadi desain teknis: tata letak panel, kapasitas sistem, rute kabel, serta pemilihan inverter dan proteksi yang sesuai dengan bangunan.',
            'sheet' => [
                'kind'   => 'plan',
                'title'  => 'Tata letak panel',
                'note'   => 'Ilustrasi',
                'legend' => ['Susunan panel', 'Jalur pejalan kaki', 'Inverter', 'Kabel DC'],
                'alt'    => 'Gambar tata letak panel surya di atap: dua susunan panel, jalur pejalan kaki di antaranya, kabel DC menuju inverter, dan garis ukuran panjang dan lebar atap.',
            ],
        ],
        [
            'short' => 'Persiapan',
            'label' => 'Persiapan instalasi',
            'title' => 'Material dan tim siap naik ke atap',
            'text'  => 'Material, rel mounting, dan alat kerja disiapkan. Struktur atap diperiksa ulang, dan seluruh tim memakai perlengkapan keselamatan sebelum mulai bekerja di ketinggian.',
            'sheet' => [
                'kind'  => 'list',
                'title' => 'Daftar periksa persiapan',
                'items' => [
                    'Perlengkapan keselamatan dan tali pengaman',
                    'Pemeriksaan struktur dan titik pemasangan',
                    'Rel mounting dan material tiba di lokasi',
                    'Arahan keselamatan kerja (K3) untuk semua tim',
                ],
            ],
        ],
        [
            'short' => 'Pemasangan',
            'label' => 'Pemasangan panel surya',
            'title' => 'Panel dipasang bertahap hingga seluruh atap',
            'text'  => 'Panel dipasang di atas rel, dimulai dari satu bagian atap lalu berlanjut sampai seluruh susunan selesai. Setiap barisnya diperiksa kelurusan dan pengencangannya.',
            'sheet' => [
                'kind'  => 'progress',
                'title' => 'Kemajuan pemasangan',
                'steps' => ['Pemasangan dimulai', 'Sebagian atap terpasang', 'Seluruh panel terpasang'],
            ],
        ],
        [
            'short' => 'Elektrikal',
            'label' => 'Instalasi elektrikal',
            'title' => 'Kabel, inverter, dan proteksi tersambung',
            'text'  => 'Kabel DC dan AC ditarik, inverter dan panel distribusi dipasang bersama proteksinya, lalu setiap sambungan diperiksa dan diuji sebelum sistem dinyalakan.',
            'sheet' => [
                'kind'  => 'list',
                'title' => 'Pemeriksaan elektrikal',
                'items' => [
                    'Kabel DC dan konektor setiap string',
                    'Inverter dan panel distribusi',
                    'Proteksi dan pentanahan (grounding)',
                    'Uji isolasi dan polaritas',
                ],
            ],
        ],
        [
            'short' => 'Commissioning',
            'label' => 'Commissioning dan aktivasi',
            'title' => 'Sistem diuji, lalu mulai menghasilkan listrik',
            'text'  => 'Teknisi menguji sistem dari ujung ke ujung. Setelah proteksi dan sinkronisasi dengan jaringan listrik lolos pemeriksaan, sistem diaktifkan dan mulai menghasilkan energi.',
            'sheet' => [
                'kind'  => 'list',
                'title' => 'Daftar periksa commissioning',
                'items' => [
                    'Pemeriksaan akhir seluruh sambungan',
                    'Sinkronisasi inverter dengan jaringan',
                    'Uji fungsi proteksi',
                    'Sistem aktif dan serah terima',
                ],
            ],
        ],
        [
            'short' => 'Monitoring',
            'label' => 'Pemantauan real-time',
            'title' => 'Produksi listrik terpantau setiap saat',
            'text'  => 'Setelah beroperasi, produksi listrik dipantau lewat dasbor: daya yang dihasilkan, energi harian, performa sistem, dan pengurangan emisi CO₂.',
            'sheet' => [
                'kind'   => 'dash',
                'title'  => 'Dasbor pemantauan',
                'badge'  => 'DEMO',
                'notice' => 'Data simulasi untuk demonstrasi, bukan data produksi aktual.',
                'kpi'    => [
                    'power'  => ['Daya yang dihasilkan', 'kW'],
                    'energy' => ['Produksi energi hari ini', 'kWh'],
                    'perf'   => ['Performa sistem', '%'],
                    'yield'  => ['Hasil energi harian', 'kWh/kWp'],
                    'co2'    => ['Pengurangan CO₂', 'kg'],
                ],
                'clock'  => 'Pukul',
            ],
        ],
    ],

    'frames' => [
        ['image' => 'hme-peihai-03', 'alt' => 'Foto udara kompleks pabrik PT Pei Hai di Jombang dengan atap-atap lebar',
            'from' => 0, 'to' => 0.5, 'zoom' => 0.1, 'dx' => -1, 'pos_d' => '50% 50%', 'pos_m' => '38% 50%',
            'credit' => 'PT Pei Hai International Wiratama Indonesia, Jombang'],
        ['image' => 'hme-survey-roof', 'alt' => 'Dua orang tim survei berdiri di atap seng pabrik yang masih kosong di bawah langit biru',
            'from' => 0.5, 'to' => 1, 'zoom' => 0.05, 'dx' => 0, 'pos_d' => '50% 50%', 'pos_m' => '50% 55%', 'fit' => 'contain',
            'credit' => 'Dokumentasi PT Hexa Multi Energi'],
        ['image' => 'hme-survey-walk', 'alt' => 'Tim survei berjalan di sela bangunan pabrik sambil membawa roda ukur',
            'from' => 1, 'to' => 1.5, 'zoom' => 0.05, 'dx' => 0, 'pos_d' => '50% 50%', 'pos_m' => '50% 55%', 'fit' => 'contain',
            'credit' => 'Dokumentasi PT Hexa Multi Energi'],
        ['image' => 'hme-survey-measure', 'alt' => 'Pita ukur dipasang pada tiang baja bangunan untuk memeriksa struktur',
            'from' => 1.5, 'to' => 2, 'zoom' => 0.05, 'dx' => 0, 'pos_d' => '50% 50%', 'pos_m' => '50% 45%', 'fit' => 'contain',
            'credit' => 'Dokumentasi PT Hexa Multi Energi'],
        ['image' => 'hme-inkasa-05', 'alt' => 'Tim HME dengan helm dan tali pengaman berdiri di atap di antara rel dan panel',
            'from' => 2, 'to' => 2.5, 'zoom' => 0.07, 'dx' => 1, 'pos_d' => '50% 55%', 'pos_m' => '50% 50%',
            'credit' => 'PT Inkasa Jaya Aluminium, Pasuruan'],
        ['image' => 'hme-install-carry', 'alt' => 'Pekerja membawa panel surya melintasi atap pabrik, dengan derek di belakangnya',
            'from' => 2.5, 'to' => 3, 'zoom' => 0.06, 'dx' => 0, 'pos_d' => '50% 55%', 'pos_m' => '55% 50%',
            'credit' => 'Dokumentasi PT Hexa Multi Energi'],
        ['image' => 'hme-team-install', 'alt' => 'Dua pekerja bertali pengaman memasang panel surya pertama di atas atap seng',
            'from' => 3, 'to' => 3.25, 'zoom' => 0.06, 'dx' => 0, 'pos_d' => '50% 60%', 'pos_m' => '40% 50%',
            'credit' => 'Dokumentasi PT Hexa Multi Energi'],
        ['image' => 'hme-install-clamp', 'alt' => 'Pekerja memasang barisan panel surya di atap pabrik yang sudah terisi sebagian',
            'from' => 3.25, 'to' => 3.5, 'zoom' => 0.05, 'dx' => 1, 'pos_d' => '50% 55%', 'pos_m' => '35% 50%',
            'credit' => 'Dokumentasi PT Hexa Multi Energi'],
        ['image' => 'hme-peihai-04', 'alt' => 'Foto udara atap pabrik dengan panel surya terpasang di sebagian besar atap',
            'from' => 3.5, 'to' => 3.75, 'zoom' => 0.06, 'dx' => 0, 'pos_d' => '50% 50%', 'pos_m' => '70% 50%',
            'credit' => 'PT Pei Hai International Wiratama Indonesia, Jombang'],
        ['image' => 'hme-peihai-06', 'alt' => 'Foto udara kompleks pabrik dengan seluruh atapnya sudah terpasang panel surya',
            'from' => 3.75, 'to' => 4, 'zoom' => 0.06, 'dx' => 0, 'pos_d' => '50% 50%', 'pos_m' => '45% 50%',
            'credit' => 'PT Pei Hai International Wiratama Indonesia, Jombang'],
        ['image' => 'hme-setia-04', 'alt' => 'Kabel dan jalur kabel di antara barisan panel surya di atap pabrik',
            'from' => 4, 'to' => 4.34, 'zoom' => 0.06, 'dx' => 1, 'pos_d' => '50% 60%', 'pos_m' => '40% 50%',
            'credit' => 'PT Setia Kawan Makmur Sejahtera, Tulungagung'],
        ['image' => 'hme-azana-05', 'alt' => 'Inverter Huawei terpasang di dinding dengan kabel DC tersambung',
            'from' => 4.34, 'to' => 4.67, 'zoom' => 0.05, 'dx' => 0, 'pos_d' => '50% 50%', 'pos_m' => '50% 50%',
            'credit' => 'Hotel Azana Style, Tulungagung'],
        ['image' => 'hme-survey-breaker', 'alt' => 'Panel breaker pabrik terbuka, memperlihatkan kabel dan pemutus arus',
            'from' => 4.67, 'to' => 5, 'zoom' => 0.05, 'dx' => 0, 'pos_d' => '50% 50%', 'pos_m' => '50% 50%', 'fit' => 'contain',
            'credit' => 'Dokumentasi PT Hexa Multi Energi'],
        ['image' => 'hme-setia-08', 'alt' => 'Dua teknisi HME memeriksa panel kontrol dengan laptop saat commissioning',
            'from' => 5, 'to' => 5.5, 'zoom' => 0.05, 'dx' => 0, 'pos_d' => '50% 45%', 'pos_m' => '50% 50%',
            'credit' => 'PT Setia Kawan Makmur Sejahtera, Tulungagung'],
        ['image' => 'hme-setia-01', 'alt' => 'Foto udara pabrik dengan PLTS atap yang sudah selesai dan beroperasi',
            'from' => 5.5, 'to' => 6, 'zoom' => 0.06, 'dx' => -1, 'pos_d' => '50% 50%', 'pos_m' => '40% 50%',
            'credit' => 'PT Setia Kawan Makmur Sejahtera, Tulungagung'],
        ['image' => 'hme-mitra-saruta', 'alt' => 'Foto udara PLTS atap PT Mitra Saruta Indonesia yang sedang beroperasi',
            'from' => 6, 'to' => 7, 'zoom' => 0.07, 'dx' => 1, 'pos_d' => '50% 50%', 'pos_m' => '55% 50%',
            'credit' => 'PT Mitra Saruta Indonesia'],
    ],

    // closing call to action
    'end' => [
        'eyebrow' => 'Dari atap kosong sampai listrik mengalir',
        'title'   => 'Mari Membangun Masa Depan yang Berkelanjutan',
        'text'    => 'Ceritakan kebutuhan listrik bangunan Anda. Tim HME akan survei, merancang, memasang, dan memantau sistemnya.',
        'primary' => ['Konsultasi gratis', 'contact/'],
        'secondary' => ['Lihat portofolio', 'portfolio/'],
    ],
];
