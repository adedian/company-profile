<?php
/**
 * Home opening: scroll-driven "Solar PV installation journey" (survey -> planning -> preparation -> panel installation ->
 * electrical -> commissioning -> monitoring). Data: includes/data/journey.php. Styles: assets/css/journey.css. Behaviour: assets/js/journey.js
 *
 * Wide screens: one big sticky photo; scrolling crossfades the real project photos (CSS reads --a / --t that the script writes),
 * swaps the stage text and fills the progress rail. Phones and reduced motion: the same stages as a plain vertical list of cards
 * (no sticky, no scroll effects). Without JS the list layout is used too. Scroll is never locked.
 */
// everything runs in its own scope: the page template ($h, $s, $t ...) must not see these variables
(static function () {
$t = data('hero-tour');       // headline / buttons shared with the photo tour
$d = data('journey');
$stages = $d['stages'];
$frames = $d['frames'];
$total = count($stages);
$intro = 0.05;                // share of the scroll track used by the headline before stage 1 starts

// ---- demo dashboard (stage 7): the same formula as assets/js/journey.js; numbers are SIMULATED
$dm = $d['demo'];
$sr = (float) $dm['sunrise']; $ss = (float) $dm['sunset'];
$bell = static fn(float $h): float => ($h <= $sr || $h >= $ss) ? 0.0 : sin(M_PI * ($h - $sr) / ($ss - $sr)) ** 1.5;
$nf = static fn(float $v, int $dec = 0): string => number_format($v, $dec, current_lang() === 'en' ? '.' : ',', current_lang() === 'en' ? ',' : '.');
$hourNow = 13.0;
$cum = 0.0;
for ($x = $sr; $x < $hourNow; $x += 0.05) { $cum += $bell(min($x + 0.025, $hourNow)) * 0.05; }
$kwh = $dm['kwp'] * $dm['peak'] * $cum;
$snap = [
    'clock'  => sprintf('%02d:%02d', (int) $hourNow, (int) round(($hourNow - (int) $hourNow) * 60)),
    'power'  => $nf($dm['kwp'] * $dm['peak'] * $bell($hourNow)),
    'energy' => $nf($kwh),
    'perf'   => $nf((float) $dm['pr'], 1),
    'yield'  => $nf($kwh / $dm['kwp'], 2),
    'co2'    => $nf($kwh * $dm['co2']),
];
$line = ''; $area = '';
for ($k = 0; $k <= 48; $k++) {
    $h = $sr + ($ss - $sr) * $k / 48;
    $px = round(300 * $k / 48, 1); $py = round(76 - $bell($h) * 68, 1);
    $line .= ($k === 0 ? 'M' : 'L') . $px . ' ' . $py . ' ';
}
$spark = ['line' => trim($line), 'area' => trim($line) . ' L300 80 L0 80 Z'];

// photos of every stage for the list layout (a photo belongs to the stage in which it first appears)
$byStage = array_fill(0, $total, []);
foreach ($frames as $fi => $f) { $byStage[min($total - 1, (int) floor($f['from'] + 0.001))][] = $fi; }
?>
<section class="jr" id="journey" aria-label="<?= e(t('journey.label')) ?>" data-journey data-intro="<?= $intro ?>"
    style="--jr-vh-desktop: 700vh; --jr-vh-tablet: 620vh">
    <div class="jr-stage" data-stage>
        <div class="jr-frames" aria-hidden="true">
            <?php foreach ($frames as $i => $f): ?>
                <figure class="jr-frame<?= ($f['fit'] ?? '') === 'contain' ? ' jr-frame--portrait' : '' ?>" data-frame data-from="<?= e((string) $f['from']) ?>" data-to="<?= e((string) $f['to']) ?>" data-by="<?= e($f['credit']) ?>"
                    style="--zoom: <?= e((string) $f['zoom']) ?>; --dx: <?= (int) $f['dx'] ?>; --pos-d: <?= e($f['pos_d']) ?>; --pos-m: <?= e($f['pos_m']) ?>">
                    <?php if (($f['fit'] ?? '') === 'contain'): /* portrait photo: whole, over a blurred copy of itself */ ?>
                        <?= img($f['image'], '', ['defer' => true, 'loading' => 'eager', 'sizes' => '56vh', 'class' => 'jr-bg']) ?>
                        <?= img($f['image'], '', ['defer' => true, 'loading' => 'eager', 'sizes' => '56vh', 'class' => 'jr-fg']) ?>
                    <?php else: ?>
                        <?= img($f['image'], '', $i === 0
                            ? ['priority' => true, 'loading' => 'eager', 'sizes' => '100vw']
                            : ['defer' => true, 'loading' => 'eager', 'sizes' => '100vw']) ?>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </div>
        <div class="jr-dim" aria-hidden="true"></div>
        <div class="jr-shade" aria-hidden="true"></div>

        <!-- opening copy: stays until the visitor starts to scroll -->
        <div class="jr-intro" data-intro-copy>
            <div class="wrap jr-intro-in">
                <p class="tour-eyebrow"><?= e($t['eyebrow']) ?></p>
                <h1 class="tour-title">
                    <?php foreach ($t['headline'] as $line_): ?><span class="tour-line"><span><?= e($line_) ?></span></span><?php endforeach; ?>
                </h1>
                <p class="tour-sub"><?= e($t['sub']) ?></p>
                <div class="tour-cta">
                    <a class="btn btn-amber btn-lg" href="<?= e(url($t['cta_primary']['path'])) ?>"><?= e($t['cta_primary']['label']) ?></a>
                    <a class="btn btn-ghost btn-lg" href="<?= e(url($t['cta_secondary']['path'])) ?>"><?= e($t['cta_secondary']['label']) ?></a>
                </div>
                <ul class="jr-cats" aria-label="<?= e(t('cat.label')) ?>">
                    <li><a href="<?= e(url('products/#residential')) ?>"><?= e(t('cat.residential')) ?></a></li>
                    <li><a href="<?= e(url('products/#commercial')) ?>"><?= e(t('cat.commercial')) ?></a></li>
                    <li><a href="<?= e(url('products/#industrial')) ?>"><?= e(t('cat.industrial')) ?></a></li>
                </ul>
            </div>
        </div>

        <!-- stage text (scroll mode) -->
        <div class="jr-chapters" data-chapters>
            <?php foreach ($stages as $i => $st): ?>
                <article class="jr-chapter" data-chapter="<?= $i ?>" aria-hidden="true">
                    <p class="jr-count"><b><?= sprintf('%02d', $i + 1) ?></b><span> / <?= sprintf('%02d', $total) ?></span><em><?= e($st['label']) ?></em></p>
                    <h2 class="jr-title"><?= e($st['title']) ?></h2>
                    <p class="jr-text"><?= e($st['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- sheet beside the photo (scroll mode) -->
        <div class="jr-sheets" data-sheets>
            <?php foreach ($stages as $i => $st): $flow = false; ?>
                <div class="jr-sheet jr-sheet--<?= e($st['sheet']['kind']) ?>" data-sheet="<?= $i ?>">
                    <?php require INC . '/components/journey-sheet.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- progress rail 01-07 -->
        <ol class="jr-rail" aria-label="<?= e(t('journey.rail')) ?>" data-rail>
            <?php foreach ($stages as $i => $st): ?>
                <li>
                    <button type="button" data-goto="<?= $i ?>" aria-label="<?= e(t('journey.stage_label', ['n' => $i + 1, 'total' => $total, 'label' => $st['label']])) ?>">
                        <span class="bar"><i></i></span>
                        <span class="lab"><svg class="ck" viewBox="0 0 12 12" width="12" height="12" aria-hidden="true"><path d="M2 6.4l2.6 2.6L10 3.4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><b><?= sprintf('%02d', $i + 1) ?></b><span class="lab-t"><?= e($st['short']) ?></span></span>
                    </button>
                </li>
            <?php endforeach; ?>
        </ol>

        <p class="jr-credit" data-credit data-label="<?= e(t('journey.photo')) ?>" aria-hidden="true"></p>

        <a class="jr-skip" href="#about" data-skip><?= e(t('journey.skip')) ?> <svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>

        <a class="jr-cue" href="#journey-flow-start" data-cue aria-label="<?= e($t['scroll_label']) ?>">
            <span><?= e($t['scroll_label']) ?></span>
            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 5v14M5 13l7 7 7-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </div>

    <!-- phones, reduced motion and no-JS: the same stages as a vertical list -->
    <div class="jr-flow" id="journey-flow-start">
        <ol class="jr-mrail" aria-label="<?= e(t('journey.rail')) ?>" data-mrail>
            <?php foreach ($stages as $i => $st): ?>
                <li><a href="#jr-s<?= $i + 1 ?>" aria-label="<?= e(t('journey.stage_label', ['n' => $i + 1, 'total' => $total, 'label' => $st['label']])) ?>"><svg class="ck" viewBox="0 0 12 12" width="11" height="11" aria-hidden="true"><path d="M2 6.4l2.6 2.6L10 3.4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><b><?= sprintf('%02d', $i + 1) ?></b></a></li>
            <?php endforeach; ?>
        </ol>
        <ol class="jr-cards">
            <?php foreach ($stages as $i => $st): $flow = true; $ids = $byStage[$i]; ?>
                <li class="jr-card" id="jr-s<?= $i + 1 ?>" data-card="<?= $i ?>">
                    <div class="jr-pics" data-n="<?= count($ids) ?>">
                        <?php $prevCredit = null; foreach ($ids as $fi): $f = $frames[$fi]; ?>
                            <figure style="--fp: <?= e($f['pos_m']) ?>">
                                <?= img($f['image'], $f['alt'], ['sizes' => count($ids) === 1 || $fi === $ids[0] && count($ids) === 3 ? '(min-width: 600px) 80vw, 94vw' : '(min-width: 600px) 40vw, 46vw', 'loading' => 'lazy']) ?>
                                <?php if ($f['credit'] !== $prevCredit): ?><figcaption><?= e(t('journey.photo')) ?>: <?= e($f['credit']) ?></figcaption><?php endif; ?>
                            </figure>
                        <?php $prevCredit = $f['credit']; endforeach; ?>
                    </div>
                    <div class="jr-card-body">
                        <p class="jr-count"><b><?= sprintf('%02d', $i + 1) ?></b><span> / <?= sprintf('%02d', $total) ?></span><em><?= e($st['label']) ?></em></p>
                        <h2 class="jr-title"><?= e($st['title']) ?></h2>
                        <p class="jr-text"><?= e($st['text']) ?></p>
                        <div class="jr-sheet jr-sheet--<?= e($st['sheet']['kind']) ?> is-static">
                            <?php require INC . '/components/journey-sheet.php'; ?>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- closing call to action -->
<section class="jr-end" id="journey-end" aria-labelledby="jr-end-title">
    <div class="wrap jr-end-in">
        <p class="jr-end-eyebrow"><?= e($d['end']['eyebrow']) ?></p>
        <h2 id="jr-end-title"><?= e($d['end']['title']) ?></h2>
        <p class="jr-end-text"><?= e($d['end']['text']) ?></p>
        <div class="tour-cta">
            <a class="btn btn-amber btn-lg" href="<?= e(url($d['end']['primary'][1])) ?>"><?= e($d['end']['primary'][0]) ?></a>
            <a class="btn btn-ghost btn-lg" href="<?= e(url($d['end']['secondary'][1])) ?>"><?= e($d['end']['secondary'][0]) ?></a>
        </div>
    </div>
</section>
<?php })(); ?>
