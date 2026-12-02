<?php
$chartRoute = $chartRoute ?? 'profile';
$activePeriod = get_text($_GET, 'periodo') === '30' ? 30 : 7;
$activeMetric = get_text($_GET, 'metrica');
$activeMetric = isset($progress[$activeMetric]) ? $activeMetric : array_key_first($progress);
?>
<section class="pf-surface pf-activity" id="progresso" data-activity-chart data-period="<?= $activePeriod ?>" data-metric="<?= e($activeMetric) ?>" aria-labelledby="pf-activity-title">
    <header class="pf-section-head">
        <div>
            <h2 id="pf-activity-title">Minha atividade</h2>
            <p>Acompanhe seus registros ao longo do tempo.</p>
        </div>
        <nav class="pf-periods" aria-label="Período do gráfico">
            <?php foreach ([7, 30] as $period): ?>
                <a data-pf-period="<?= $period ?>" href="<?= e(routine_url($chartRoute, ['periodo' => $period, 'metrica' => $activeMetric])) ?>#progresso"
                    <?= $activePeriod === $period ? 'aria-current="true"' : '' ?>><?= $period ?> dias</a>
            <?php endforeach; ?>
        </nav>
    </header>
    <nav class="pf-metrics" aria-label="Dados do gráfico">
        <?php foreach ($progress as $key => $metric): ?>
            <a data-pf-metric="<?= e($key) ?>" href="<?= e(routine_url($chartRoute, ['periodo' => $activePeriod, 'metrica' => $key])) ?>#progresso"
                <?= $activeMetric === $key ? 'aria-current="true"' : '' ?>><?= nutri_icon($metric['icon']) ?> <?= e($metric['label']) ?></a>
        <?php endforeach; ?>
    </nav>
    <p class="sr-only" data-pf-chart-status aria-live="polite"></p>

    <?php foreach ($progress as $key => $metric): foreach ([7, 30] as $period):
        $points = array_slice($metric['days'], -$period);
        $values = array_column($points, 'value');
        $total = array_sum($values);
        $max = max($values);
        $step = max(1, (int) ceil($max / 4));
        $ceiling = 4 * $step;
        $panel = $key . '-' . $period;
        $visible = $activeMetric === $key && $activePeriod === $period;
        $range = $points[0]['date']->format('d/m/Y') . ' a ' . $points[$period - 1]['date']->format('d/m/Y');
        $unit = mb_strtolower($metric['unit'], 'UTF-8');
        $singular = ['agua' => 'copo de água', 'habitos' => 'hábito concluído', 'refeicoes' => 'refeição'][$key];
        $coordinates = [];
        foreach ($values as $index => $value) {
            $coordinates[] = round(600 * $index / ($period - 1), 2) . ',' . round(200 * (1 - $value / $ceiling), 2);
        }
        ?>
        <div class="pf-chart-panel pf-<?= e($key) ?>" data-pf-panel="<?= e($panel) ?>" data-summary="<?= e($metric['label'] . ', ' . $range . '. Total no período: ' . $total . '.') ?>"
            <?= $visible ? '' : 'hidden' ?>>
            <?php if ($total > 0): ?>
                <div class="pf-chart-layout">
                    <div class="pf-chart-main">
                        <p class="pf-unit"><?= e($metric['unit']) ?> por dia</p>
                        <div class="pf-graph" aria-hidden="true">
                            <div class="pf-axis-y">
                                <?php for ($tick = $ceiling; $tick >= 0; $tick -= $step): ?><span><?= $tick ?></span><?php endfor; ?>
                            </div>
                            <div class="pf-plot" data-pf-plot>
                                <svg viewBox="0 0 600 200" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="pf-fill-<?= e($panel) ?>" x1="0" x2="0" y1="0" y2="1">
                                            <stop offset="0"/><stop offset="1"/>
                                        </linearGradient>
                                    </defs>
                                    <?php foreach ([0, 50, 100, 150, 200] as $grid): ?>
                                        <line class="pf-gridline" x1="0" x2="600" y1="<?= $grid ?>" y2="<?= $grid ?>" />
                                    <?php endforeach; ?>
                                    <polygon points="0,200 <?= e(implode(' ', $coordinates)) ?> 600,200" fill="url(#pf-fill-<?= e($panel) ?>)"/>
                                    <polyline class="pf-line" points="<?= e(implode(' ', $coordinates)) ?>"/>
                                </svg>
                                <span class="pf-chart-dot" data-pf-dot hidden></span>
                                <span class="pf-tooltip" data-pf-tooltip hidden></span>
                            </div>
                            <div class="pf-axis-x">
                                <?php foreach ($points as $index => $point):
                                    if ($period === 7 || in_array($index, [0, 7, 15, 22, 29], true)): ?>
                                        <span class="<?= $index % 2 && $period === 7 ? 'pf-axis-secondary' : '' ?>"><?= e($point['date']->format('d/m')) ?></span>
                                    <?php endif; endforeach; ?>
                            </div>
                        </div>
                        <div class="pf-inspect" hidden>
                            <label for="pf-day-<?= e($panel) ?>">Consultar um dia</label>
                            <input id="pf-day-<?= e($panel) ?>" type="range" min="0" max="<?= $period - 1 ?>" value="<?= $period - 1 ?>" data-pf-slider
                                aria-valuetext="<?= e($points[$period - 1]['date']->format('d/m/Y') . ', ' . $values[$period - 1]) ?>">
                            <output for="pf-day-<?= e($panel) ?>" data-pf-output></output>
                        </div>
                    </div>
                    <aside class="pf-chart-summary" aria-label="Resumo do período">
                        <span class="pf-icon"><?= nutri_icon($metric['icon']) ?></span>
                        <strong><?= $total ?></strong>
                        <p><?= e($total === 1 ? $singular : $unit) ?> no período</p>
                        <small><?= e($range) ?></small>
                    </aside>
                </div>
                <details class="pf-data-table">
                    <summary>Ver registros por dia</summary>
                    <table>
                        <caption class="sr-only"><?= e($metric['unit']) ?> por dia</caption>
                        <thead><tr><th scope="col">Data</th><th scope="col">Quantidade</th></tr></thead>
                        <tbody data-pf-days data-scale="<?= $ceiling ?>" data-unit="<?= e($unit) ?>" data-singular="<?= e($singular) ?>">
                        <?php foreach ($points as $point): ?>
                            <tr><th scope="row"><?= e($point['date']->format('d/m/Y')) ?></th><td><?= $point['value'] ?></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </details>
            <?php else: ?>
                <div class="pf-chart-empty">
                    <div class="pf-empty-art"><img src="<?= e(asset('img/perfil/' . $key . '.jpg')) ?>" alt="" width="460" height="259" loading="lazy"></div>
                    <div>
                        <h3>Ainda sem registros neste período</h3>
                        <p>Seus registros de <?= e(mb_strtolower($metric['label'], 'UTF-8')) ?> aparecerão aqui.</p>
                        <a class="pf-button pf-outline" href="<?= e(url($metric['link'])) ?>">Fazer um registro</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; endforeach; ?>
</section>
<script src="<?= e(asset('js/activity-chart.js')) ?>" defer></script>
