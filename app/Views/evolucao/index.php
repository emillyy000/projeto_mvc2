<?php
$hero = [
    'icon' => 'chart', 'label' => 'Minha rotina', 'title' => 'Minha evolução',
    'description' => 'Acompanhe a frequência dos seus registros de refeições, água e hábitos.',
    'image' => 'agua', 'action' => [url('calendario'), 'Ver calendário', 'calendar'],
];
$stats = [];
foreach ($progress as $key => $metric) {
    $stats[] = [
        $metric['label'], count(array_filter(array_column($metric['days'], 'value'))),
        'Dias com registros', $metric['icon'], $key,
    ];
}
?>
<section class="rotina-page evolucao-page wellness-redesign">
    <?php require __DIR__ . '/../components/wellness-hero.php'; ?>
    <section class="wellness-overview" aria-labelledby="evolucao-resumo">
        <h2 id="evolucao-resumo">Seus últimos 30 dias</h2>
        <?php require __DIR__ . '/../components/wellness-stats.php'; ?>
    </section>
    <?php require __DIR__ . '/../components/activity-chart.php'; ?>
</section>
