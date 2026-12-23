<?php
/**
 * Home opening "live factory" hero (includes/components/energy-hero.php, assets/js/energy.js, assets/css/energy.css).
 * English text: includes/translations/data/en/energy.php.
 *
 * SCENARIOS  One per weather button. The system shown is HYBRID and follows the rules of the Company Profile simulator
 *            (assets/company-profile/presentation/scene.js): panels first, then battery, then PLN.
 *            load / pv in kW. bat in kW: + charging, - discharging. soc = battery %. outage = PLN is down.
 *            The PLN power is not stored: grid = load - pv + bat (+ taken from PLN, - sent to PLN).
 *            All numbers are SIMULATED and labelled so on screen.
 *
 * PICTURE    assets/hero/energy-factory.webp (1405 x 662). The cable routes in the component are drawn on this picture:
 *            a replacement picture needs the same framing.
 */
return [
    'scenarios' => [
        'sun'    => ['load' => 150, 'pv' => 190, 'bat' => 25,   'soc' => 80, 'outage' => false],
        'rain'   => ['load' => 150, 'pv' => 25,  'bat' => 0,    'soc' => 5,  'outage' => false],
        'night'  => ['load' => 150, 'pv' => 0,   'bat' => -150, 'soc' => 60, 'outage' => false],
        'outage' => ['load' => 150, 'pv' => 90,  'bat' => -60,  'soc' => 70, 'outage' => true],
    ],
    'modes' => [
        'sun'    => ['label' => 'Siang',     'story' => 'Panel mencukupi pabrik. Kelebihannya mengisi baterai dan dikirim ke PLN sesuai ketentuan ekspor.'],
        'rain'   => ['label' => 'Hujan',     'story' => 'Panel tetap bekerja. Baterai di batas cadangan, jadi kekurangannya otomatis ditutup dari PLN.'],
        'night'  => ['label' => 'Malam',     'story' => 'Panel berhenti. Baterai menyuplai pabrik sehingga PLN tidak dipakai.'],
        'outage' => ['label' => 'PLN Padam', 'story' => 'Sistem hybrid beralih ke panel dan baterai, pabrik tetap menyala.'],
    ],
    'ui' => [
        'label'    => 'Simulasi aliran listrik PLTS di sebuah pabrik',
        'alt'      => 'Ilustrasi pabrik dengan panel surya di atap, inverter, baterai, dan sambungan ke jaringan PLN',
        'switch'   => 'Pilih kondisi cuaca',
        'note'     => 'Ilustrasi sistem hybrid · angka simulasi',
        'pv'       => 'Panel surya',
        'pv_on'    => '{n} kW dihasilkan',
        'pv_off'   => 'Tidak ada sinar matahari',
        'load'     => 'Pabrik',
        'load_on'  => '{n} kW dipakai',
        'inv'      => 'Inverter & baterai',
        'inv_chg'  => 'Mengisi {n} kW',
        'inv_dis'  => 'Baterai menyuplai {n} kW',
        'inv_run'  => 'Menyalurkan · cadangan',
        'meter'    => 'kWh meter PLN',
        'm_imp'    => '{n} kW dari PLN',
        'm_exp'    => '{n} kW dikirim ke PLN',
        'm_idle'   => 'Siaga, tidak dipakai',
        'm_out'    => 'PLN padam',
        'k_pv'     => 'Dari panel',
        'k_ac'     => 'Ke pabrik',
        'k_dis'    => 'Dari baterai',
        'k_imp'    => 'Dari PLN',
        'k_exp'    => 'Isi baterai / ke PLN',
    ],
];
