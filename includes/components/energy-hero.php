<?php
/**
 * Home opening: one-screen "live factory" hero. A factory picture with the power flows of a hybrid solar system drawn
 * over it; the four buttons (day, rain, night, PLN outage) change the weather on the picture and the flows.
 * Data: includes/data/energy.php. Styles: assets/css/energy.css. Behaviour: assets/js/energy.js
 */
(static function () {
$t = data('hero-tour');   // headline and buttons
$d = data('energy');
$u = $d['ui'];

// Cable routes on the picture (viewBox 1405 x 662), each written in the normal direction of flow.
$routes = [
    'pv' => [
        'M550 99L567 113L600 139L652 133L687 126L705 127L737 146L783 179L782 193',
        'M667 80L682 90L713 113L757 111L800 107L817 111L850 134L885 155L927 151L970 150L1003 171L1062 204',
        'M789 62L832 90V96L820 103L808 110',
        'M917 95L940 106L975 127L973 140L966 149',
        'M653 163L687 183L705 196L740 194L783 193L817 211L842 229L883 260L889 268L866 278',
        'M1140 137L1187 164L1183 170L1113 192L1062 206L983 235L903 260L863 275L840 284L835 296V425L840 433L862 446',
    ],
    'ac'   => ['M908 435L870 416L866 410V272'],
    'bat'  => ['M924 504L961 524'],
    'grid' => [
        'M1330 442L1275 478L1225 508L1188 535L1209 547L1205 554L1182 570L1171 574L1145 562L1112 545L1108 530',
        'M1188 535L1180 539L1163 533L1145 520L1144 514',
        'M1171 472L1112 444L1085 434L1066 442',
    ],
];
$icons = [
    'sun'    => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/>',
    'rain'   => '<path d="M6.5 15a4 4 0 0 1 .6-7.96A5.5 5.5 0 0 1 17.7 8.6 3.3 3.3 0 0 1 17.5 15z"/><path d="M8 18l-1 2.5M13 18l-1 2.5M18 18l-1 2.5"/>',
    'night'  => '<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/>',
    'outage' => '<path d="M13 2L4 14h6l-1 8 9-12h-6z"/>',
];
$pos = static fn(float $x, float $y): string => 'left:' . round($x / 1405 * 100, 2) . '%;top:' . round($y / 662 * 100, 2) . '%';
$json = json_encode(['scenarios' => $d['scenarios'], 'modes' => $d['modes'], 'ui' => $u], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
?>
<section class="en" id="energy" aria-label="<?= e($u['label']) ?>" data-energy data-mode="sun">
    <div class="en-scene">
        <div class="en-box">
            <img class="en-photo" src="<?= e(asset('hero/energy-factory.webp')) ?>" alt="<?= e($u['alt']) ?>" width="1405" height="662" fetchpriority="high" decoding="async">
            <div class="en-fx en-fx--sun" aria-hidden="true"></div>
            <div class="en-fx en-fx--night" aria-hidden="true"></div>
            <div class="en-fx en-fx--lights" aria-hidden="true"></div>
            <div class="en-fx en-fx--outage" aria-hidden="true"></div>

            <svg class="en-flows" viewBox="0 0 1405 662" aria-hidden="true">
                <defs>
                    <clipPath id="en-roofs">
                        <path d="M432 74L560 55L603 100L478 118zM566 126L640 112L686 148L612 166zM655 105L760 87L815 132L712 150zM775 75L870 62L920 97L830 112zM735 137L815 120L862 155L785 173zM852 103L962 85L1010 122L902 142zM822 200L880 186L952 240L885 262zM752 218L812 205L866 250L800 272zM896 176L985 160L1035 203L950 228zM1028 148L1120 134L1170 165L1070 190zM1140 110L1200 100L1250 135L1195 150z"/>
                    </clipPath>
                    <linearGradient id="en-glint" x1="0" x2="1">
                        <stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff5d8" stop-opacity=".55"/><stop offset="1" stop-color="#fff" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <g class="en-glints" clip-path="url(#en-roofs)"><rect x="0" y="0" width="190" height="330" fill="url(#en-glint)"/></g>
                <path class="en-stem" d="M1018 190V120"/><circle class="en-pin" cx="1018" cy="120" r="7"/>
                <?php foreach ($routes as $id => $paths): ?>
                    <g class="en-flow" data-flow="<?= e($id) ?>">
                        <?php foreach ($paths as $p): ?>
                            <path class="en-cable" d="<?= $p ?>"/><path class="en-glow" d="<?= $p ?>"/><path class="en-core" d="<?= $p ?>"/><path class="en-dots" d="<?= $p ?>"/>
                        <?php endforeach; ?>
                    </g>
                <?php endforeach; ?>
            </svg>

            <canvas class="en-rain" data-rain aria-hidden="true"></canvas>
            <div class="en-flash" data-flash aria-hidden="true"></div>

            <div class="en-tags" aria-hidden="true">
                <p class="en-tag en-tag--pv" style="<?= $pos(1031, 101) ?>"><b><?= e($u['pv']) ?></b><span data-v="pv"></span></p>
                <p class="en-tag en-tag--load" style="<?= $pos(873, 308) ?>"><b><?= e($u['load']) ?></b><span data-v="load"></span></p>
                <p class="en-tag en-tag--inv" style="<?= $pos(792, 487) ?>"><b><?= e($u['inv']) ?></b><em><i class="en-bat"><i data-socbar></i></i><span data-v="soc"></span></em><span data-v="inv"></span></p>
                <p class="en-tag en-tag--meter" style="<?= $pos(1172, 505) ?>"><b><?= e($u['meter']) ?></b><span data-v="meter"></span></p>
                <p class="en-pole" style="<?= $pos(1322, 368) ?>"><?= e($u['m_out']) ?></p>
            </div>
        </div>
    </div>
    <div class="en-shade" aria-hidden="true"></div>

    <div class="en-copy">
        <div class="wrap en-copy-in">
            <p class="tour-eyebrow"><?= e($t['eyebrow']) ?></p>
            <h1 class="tour-title">
                <?php foreach ($t['headline'] as $line): ?><span class="tour-line"><span><?= e($line) ?></span></span><?php endforeach; ?>
            </h1>
            <p class="tour-sub"><?= e($t['sub']) ?></p>
            <div class="tour-cta">
                <a class="btn btn-amber btn-lg" href="<?= e(url($t['cta_primary']['path'])) ?>"><?= e($t['cta_primary']['label']) ?></a>
                <a class="btn btn-ghost btn-lg" href="<?= e(url($t['cta_secondary']['path'])) ?>"><?= e($t['cta_secondary']['label']) ?></a>
            </div>
            <ul class="en-cats" aria-label="<?= e(t('cat.label')) ?>">
                <li><a href="<?= e(url('products/#residential')) ?>"><?= e(t('cat.residential')) ?></a></li>
                <li><a href="<?= e(url('products/#commercial')) ?>"><?= e(t('cat.commercial')) ?></a></li>
                <li><a href="<?= e(url('products/#industrial')) ?>"><?= e(t('cat.industrial')) ?></a></li>
            </ul>
        </div>
    </div>

    <div class="en-panel">
        <div class="wrap en-panel-in">
            <div class="en-control">
                <p class="en-story" data-story aria-live="polite"><?= e($d['modes']['sun']['story']) ?></p>
                <div class="en-switch" role="group" aria-label="<?= e($u['switch']) ?>">
                    <?php foreach ($d['modes'] as $k => $m): ?>
                        <button type="button" data-set="<?= e($k) ?>" aria-pressed="<?= $k === 'sun' ? 'true' : 'false' ?>"><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons[$k] ?></svg><span><?= e($m['label']) ?></span></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="en-meta">
                <ul class="en-key">
                    <?php foreach (['pv', 'ac', 'dis', 'imp', 'exp'] as $k): ?>
                        <li class="en-key--<?= $k ?>" data-key="<?= $k ?>"><?= e($u['k_' . $k]) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="en-note"><?= e($u['note']) ?></p>
            </div>
        </div>
    </div>

    <a class="en-skip" href="#about"><?= e(t('journey.skip')) ?> <?= arrow_icon() ?></a>
    <a class="en-cue" href="#about"><span><?= e($t['scroll_label']) ?></span>
        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M12 5v14M5 13l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    <script type="application/json" data-energy-json><?= $json ?></script>
</section>
<?php })(); ?>
