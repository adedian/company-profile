<?php
/**
 * Body of one stage "sheet" of the journey (checklist | layout drawing | installation progress | demo dashboard).
 * Used twice by components/journey.php: beside the sticky photo (scroll mode) and inside the stage cards (phones, reduced motion).
 * In: $st (stage), $i (index), $d (journey data), $snap (demo numbers at the static moment), $spark (sparkline path)
 */
$sh = $st['sheet'];
?>
<header class="jr-sheet-head">
    <h3><?= e($sh['title']) ?></h3>
    <?php if (!empty($sh['note'])): ?><em><?= e($sh['note']) ?></em><?php endif; ?>
    <?php if (!empty($sh['badge'])): ?><em class="jr-badge"><?= e($sh['badge']) ?></em><?php endif; ?>
</header>

<?php if ($sh['kind'] === 'list'): ?>
    <ul class="jr-checks" data-checks>
        <?php foreach ($sh['items'] as $it): ?>
            <li><span class="jr-tick" aria-hidden="true"></span><span><?= e($it) ?></span></li>
        <?php endforeach; ?>
    </ul>

<?php elseif ($sh['kind'] === 'plan'): ?>
    <svg class="jr-plan" viewBox="0 0 372 232" role="img" aria-label="<?= e($sh['alt']) ?>">
        <g class="pl-draw" fill="none">
            <path class="pl-o pl-d" pathLength="1" d="M24 36H336V196H24Z"/>
            <path class="pl-ridge pl-d" pathLength="1" d="M24 105H336"/>
            <path class="pl-dim pl-d" pathLength="1" d="M24 208V218M336 208V218M24 213H336"/>
            <path class="pl-dim pl-d" pathLength="1" d="M348 36H358M348 196H358M353 36V196"/>
            <path class="pl-cable pl-d" pathLength="1" d="M313 54H328V177H326M313 138H328"/>
        </g>
        <g class="pl-fade">
            <rect class="pl-w" x="24" y="98" width="312" height="14"/>
            <?php foreach ([46, 60, 130, 144] as $ry): for ($c = 0; $c < 12; $c++): ?>
                <rect class="pl-m" x="<?= 34 + $c * 23.5 ?>" y="<?= $ry ?>" width="21" height="11.5" rx="1"/>
            <?php endfor; endforeach; ?>
            <rect class="pl-inv" x="296" y="168" width="30" height="18" rx="2"/>
            <text class="pl-t" x="311" y="180.5" text-anchor="middle">INV</text>
            <text class="pl-t" x="180" y="229" text-anchor="middle">L</text>
            <text class="pl-t" x="365" y="120" text-anchor="start">W</text>
            <text class="pl-t pl-t-a" x="34" y="30">A</text>
            <text class="pl-t pl-t-a" x="34" y="172">B</text>
        </g>
    </svg>
    <ul class="jr-legend">
        <?php foreach ($sh['legend'] as $n => $lg): ?><li class="lg-<?= $n + 1 ?>"><i aria-hidden="true"></i><?= e($lg) ?></li><?php endforeach; ?>
    </ul>

<?php elseif ($sh['kind'] === 'progress'): ?>
    <div class="jr-meter" aria-hidden="true"><i></i></div>
    <ol class="jr-steps" data-steps>
        <?php foreach ($sh['steps'] as $n => $s): ?>
            <li><span class="jr-tick" aria-hidden="true"></span><span><?= e($s) ?></span></li>
        <?php endforeach; ?>
    </ol>

<?php elseif ($sh['kind'] === 'dash'): ?>
    <div class="jr-dash" data-dash data-kwp="<?= (float) $d['demo']['kwp'] ?>" data-peak="<?= (float) $d['demo']['peak'] ?>" data-pr="<?= (float) $d['demo']['pr'] ?>" data-co2="<?= (float) $d['demo']['co2'] ?>" data-sr="<?= (int) $d['demo']['sunrise'] ?>" data-ss="<?= (int) $d['demo']['sunset'] ?>">
        <p class="jr-dash-clock"><?= e($sh['clock']) ?> <b data-k="clock"><?= e($snap['clock']) ?></b></p>
        <dl class="jr-kpis">
            <?php foreach ($sh['kpi'] as $key => [$label, $unit]): ?>
                <div class="k k-<?= e($key) ?>">
                    <dt><?= e($label) ?></dt>
                    <dd><b data-k="<?= e($key) ?>"><?= e($snap[$key]) ?></b> <small><?= e($unit) ?></small></dd>
                </div>
            <?php endforeach; ?>
        </dl>
        <svg class="jr-spark" viewBox="0 0 300 80" aria-hidden="true" preserveAspectRatio="none">
            <path class="area" d="<?= e($spark['area']) ?>"/>
            <path class="line" pathLength="1" d="<?= e($spark['line']) ?>"/>
        </svg>
        <p class="jr-dash-note"><?= e($sh['notice']) ?></p>
    </div>
<?php endif; ?>
