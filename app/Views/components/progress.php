<?php
$activePeriod = get_text($_GET, 'periodo') === '30' ? 30 : 7;
$activeMetric = get_text($_GET, 'metrica');
$activeMetric = isset($progress[$activeMetric]) ? $activeMetric : array_key_first($progress);
?>
<section class="progress-card" id="progresso" data-progress data-period="<?= $activePeriod ?>" data-metric="<?= e($activeMetric) ?>" aria-labelledby="progress-title">
    <header class="progress-header">
        <div><h2 id="progress-title">Atividade ao longo do tempo</h2><p>Compare seus registros por dia.</p></div>
        <nav class="segmented" aria-label="Período do gráfico">
            <?php foreach ([7, 30] as $period): ?>
                <a data-chart-period="<?= $period ?>" href="<?= e(routine_url($chartRoute, ['periodo' => $period, 'metrica' => $activeMetric])) ?>#progresso" <?= $activePeriod === $period ? 'aria-current="true"' : '' ?>><?= $period ?> dias</a>
            <?php endforeach; ?>
        </nav>
    </header>
    <nav class="chart-metrics" aria-label="Dados do gráfico">
        <?php foreach ($progress as $key => $metric): ?>
            <a data-chart-metric="<?= e($key) ?>" href="<?= e(routine_url($chartRoute, ['periodo' => $activePeriod, 'metrica' => $key])) ?>#progresso" <?= $activeMetric === $key ? 'aria-current="true"' : '' ?>>
                <?= nutri_icon($metric['icon']) ?><?= e($metric['label']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <?php foreach ($progress as $key => $metric): foreach ([7, 30] as $period):
        $points = array_slice($metric['days'], -$period);
        $values = array_column($points, 'value');
        $total = array_sum($values);
        $step = max(1, (int) ceil(max($values) / 4));
        $ceiling = $step * 4;
        $visible = $activeMetric === $key && $activePeriod === $period;
        $initialPoint = end($points);
        ?>
        <div class="chart-panel" data-chart-panel="<?= e($key . '-' . $period) ?>" <?= $visible ? '' : 'hidden' ?>>
            <div class="chart-overview">
                <p><strong><?= $total ?></strong> <?= e(mb_strtolower($metric['unit'])) ?> no período</p>
                <p><?= e($points[0]['date']->format('d/m/Y') . ' a ' . $initialPoint['date']->format('d/m/Y')) ?></p>
            </div>
            <?php if ($total > 0): ?>
                <p class="chart-unit"><?= e($metric['unit']) ?> por dia</p>
                <div class="chart-canvas" aria-hidden="true">
                    <div class="chart-y-labels"><?php for ($tick = $ceiling; $tick >= 0; $tick -= $step): ?><span><?= $tick ?></span><?php endfor; ?></div>
                    <div class="chart-columns">
                        <?php foreach ($points as $i => $point): ?>
                            <div data-chart-point="<?= $i ?>" data-date="<?= e($point['date']->format('d/m/Y')) ?>" data-value="<?= $point['value'] ?>"
                                 title="<?= e($point['date']->format('d/m/Y') . ' · ' . $point['value'] . ' ' . mb_strtolower($metric['unit'])) ?>">
                                <meter min="0" max="<?= $ceiling ?>" value="<?= $point['value'] ?>"></meter>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <span></span>
                    <div class="chart-x-labels"><span><?= e($points[0]['date']->format('d/m')) ?></span><span>Data</span><span><?= e($initialPoint['date']->format('d/m')) ?></span></div>
                </div>
                <div class="chart-inspect" hidden>
                    <label>Consultar um dia <input type="range" min="0" max="<?= $period - 1 ?>" value="<?= $period - 1 ?>" data-chart-slider></label>
                    <output data-chart-output data-unit="<?= e($metric['unit']) ?>" aria-live="polite"></output>
                </div>
                <details class="evolucao-table">
                    <summary>Ver tabela com registros diários</summary>
                    <table><caption><?= e($metric['unit']) ?> por dia</caption><thead><tr><th scope="col">Data</th><th scope="col">Quantidade</th></tr></thead><tbody>
                        <?php foreach ($points as $point): ?><tr><th scope="row"><?= e($point['date']->format('d/m/Y')) ?></th><td><?= $point['value'] ?></td></tr><?php endforeach; ?>
                    </tbody></table>
                </details>
            <?php else: ?>
                <div class="chart-empty">
                    <span class="icon-tile"><?= nutri_icon($metric['icon']) ?></span>
                    <div><h3>Ainda sem registros neste período</h3><p>Os dados aparecem aqui quando você fizer um registro.</p></div>
                    <a class="rotina-button secondary" href="<?= e(url($metric['link'])) ?>">Fazer um registro <?= nutri_icon('arrow') ?></a>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; endforeach; ?>
</section>
