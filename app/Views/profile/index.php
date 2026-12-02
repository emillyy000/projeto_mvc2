<?php
$name = trim($user['name'] . ' ' . $user['last_name']);
$details = [
    'Nome completo' => $name, 'E-mail' => $user['email'],
    'Data de nascimento' => format_date($user['birth_date']), 'Sexo' => $user['gender'] ?: 'Não informado',
];
if ((float) $user['weight'] > 0) { $details['Peso'] = number_format((float) $user['weight'], 2, ',', '.') . ' kg'; }
if ((int) $user['height'] > 0) { $details['Altura'] = $user['height'] . ' cm'; }
?>
<section class="rotina-page profile-page">
    <header class="profile-hero">
        <span class="profile-avatar" aria-hidden="true"><?= e(nutri_initials($user)) ?></span>
        <div><span class="page-kicker">Meu perfil</span><h1>Olá, <?= e($user['name']) ?>!</h1><p><?= e($name) ?> · <?= e($user['email']) ?></p></div>
        <a class="rotina-button secondary" href="<?= e(url('meuPainel')) ?>">Meu painel <?= nutri_icon('arrow') ?></a>
    </header>

    <div class="progress-summaries" aria-label="Seus últimos sete dias">
        <?php foreach ($progress as $metric): ?>
            <article class="rotina-card progress-summary">
                <span class="icon-tile"><?= nutri_icon($metric['icon']) ?></span>
                <div><h2><?= e($metric['label']) ?></h2><strong><?= array_sum(array_column(array_slice($metric['days'], -7), 'value')) ?></strong><p><?= e($metric['unit']) ?> nos últimos 7 dias</p></div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php require __DIR__ . '/../components/progress.php'; ?>

    <div class="profile-details">
        <section class="rotina-card">
            <h2>Meus dados</h2>
            <dl class="profile-facts">
                <?php foreach ($details as $label => $value): ?><div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div><?php endforeach; ?>
            </dl>
        </section>
        <section class="rotina-card profile-recent">
            <h2>Registros recentes</h2>
            <?php $recent = []; foreach ($progress as $metric) {
                foreach (array_reverse($metric['days']) as $point) {
                    if (!$point['value']) { continue; }
                    $recent[$point['date']->format('Y-m-d')][] = $point['value'] . ' · ' . $metric['unit'];
                }
            } krsort($recent); ?>
            <?php if (!$recent): ?><p class="rotina-muted">Seus registros dos últimos 30 dias aparecerão aqui.</p><?php endif; ?>
            <?php foreach (array_slice($recent, 0, 3, true) as $day => $entries): ?>
                <div><strong><?= e(format_date($day)) ?></strong><p><?= e(implode(' / ', $entries)) ?></p></div>
            <?php endforeach; ?>
            <div class="rotina-actions">
                <a href="<?= e(url('diario')) ?>">Abrir diário</a>
                <a href="<?= e(url('calendario')) ?>">Ver calendário</a>
            </div>
        </section>
    </div>
</section>
