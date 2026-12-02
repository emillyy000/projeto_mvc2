<?php use App\Models\Wellness; ?>
<section class="rotina-page diario-page">
    <header class="rotina-hero">
        <div><span class="page-kicker"><?= nutri_icon('diary') ?> Minha rotina</span><h1>Diário alimentar</h1><p>Guarde suas refeições e encontre o que registrou em cada dia.</p></div>
        <?php if ($ready): ?><a class="rotina-button" href="#refeicao">+ Adicionar refeição</a><?php endif; ?>
    </header>
    <?php if (!$ready): require __DIR__ . '/../rotina/pending.php'; else: ?>
    <nav class="rotina-toolbar" aria-label="Navegar por datas">
        <a class="rotina-button secondary" href="<?= e(routine_url('diario', ['data' => $day->modify('-1 day')->format('Y-m-d')])) ?>">← Dia anterior</a>
        <form method="get" action="<?= e(url('diario')) ?>" class="rotina-inline">
            <label>Data <input type="date" name="data" value="<?= e($date) ?>" required></label>
            <button class="rotina-button secondary">Ver dia</button>
        </form>
        <?php if ($day < $today): ?>
            <a class="rotina-button secondary" href="<?= e(routine_url('diario', ['data' => $day->modify('+1 day')->format('Y-m-d')])) ?>">Dia seguinte →</a>
        <?php endif; ?>
    </nav>
    <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
    <div class="rotina-split">
        <div class="diario-timeline">
            <h2>Refeições de <?= e($day->format('d/m')) ?></h2>
            <?php foreach (Wellness::MEALS as $key => $label): ?>
                <section class="rotina-card">
                    <h3><span class="rotina-icon" aria-hidden="true"><?= nutri_icon(['cafe'=>'sun','lanche-manha'=>'leaf','almoco'=>'chef','lanche-tarde'=>'clock','jantar'=>'chef','ceia'=>'moon'][$key]) ?></span><?= e($label) ?></h3>
                    <?php foreach ($groups[$key] ?? [] as $entry): ?>
                        <div class="diario-entry">
                            <p><?= nl2br(e($entry['foods'])) ?></p>
                            <?php if ($entry['notes'] !== ''): ?><p class="rotina-muted"><?= nl2br(e($entry['notes'])) ?></p><?php endif; ?>
                            <div class="rotina-actions">
                                <a href="<?= e(routine_url('diario', ['data' => $date, 'editar' => $entry['id']])) ?>#refeicao" aria-label="<?= e('Editar refeição ' . $label . ' ' . $entry['id']) ?>">Editar</a>
                                <a href="<?= e(routine_url('diario', ['data' => $date, 'excluir' => $entry['id']])) ?>#confirmar" aria-label="<?= e('Excluir refeição ' . $label . ' ' . $entry['id']) ?>">Excluir</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($groups[$key])): ?><p class="rotina-muted">Nenhuma refeição registrada.</p><?php endif; ?>
                </section>
            <?php endforeach; ?>
        </div>
        <div class="rotina-stack">
            <?php if ($deleting): ?>
                <section class="rotina-card" id="confirmar">
                    <h2>Excluir refeição?</h2><p><?= e($deleting['foods']) ?></p>
                    <form method="post" action="<?= e(routine_url('diario', ['data' => $date])) ?>" class="rotina-actions">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $deleting['id'] ?>">
                        <button class="rotina-button" name="acao" value="excluir">Confirmar exclusão</button>
                        <a href="<?= e(routine_url('diario', ['data' => $date])) ?>">Cancelar</a>
                    </form>
                </section>
            <?php endif; ?>
            <section class="rotina-card" id="refeicao">
                <h2><?= $id ? 'Editar refeição' : 'Adicionar refeição' ?></h2>
                <?php if ($error !== ''): ?><p class="rotina-notice" role="alert"><?= e($error) ?></p><?php endif; ?>
                <?php require __DIR__ . '/../rotina/meal-form.php'; ?>
            </section>
        </div>
    </div>
    <?php endif; ?>
</section>
