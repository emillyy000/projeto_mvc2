<section class="rotina-page evolucao-page">
    <header class="rotina-hero">
        <div><span class="page-kicker"><?= nutri_icon('chart') ?> Minha rotina</span><h1>Minha evolução</h1><p>Acompanhe a frequência dos seus registros de refeições, água e hábitos.</p></div>
        <a class="rotina-button secondary" href="<?= e(url('calendario')) ?>">Ver calendário <?= nutri_icon('arrow') ?></a>
    </header>
    <div class="progress-summaries">
        <?php foreach ($progress as $metric): ?>
            <article class="rotina-card progress-summary">
                <span class="icon-tile"><?= nutri_icon($metric['icon']) ?></span>
                <div><h2><?= e($metric['label']) ?></h2><strong><?= count(array_filter(array_column($metric['days'], 'value'))) ?></strong><p>Dias com registros nos últimos 30 dias</p></div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php require __DIR__ . '/../components/progress.php'; ?>
</section>
