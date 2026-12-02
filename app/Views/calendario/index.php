<?php use App\Models\Wellness; ?>
<section class="rotina-page calendario-page">
    <header class="rotina-hero">
        <div><span class="page-kicker"><?= nutri_icon('calendar') ?> Minha rotina</span><h1>Calendário de hábitos</h1><p>Escolha um dia para registrar seus hábitos e acompanhar a hidratação.</p></div>
        <a class="rotina-button secondary" href="<?= e(url('evolucao')) ?>">Ver minha evolução →</a>
    </header>
    <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="rotina-notice" role="alert"><?= e($error) ?></p><?php endif; ?>
    <div class="rotina-metrics" aria-label="Consistência no mês">
        <div class="rotina-card"><b><?= count($completed) ?></b><span>Dias com hábitos concluídos</span></div>
        <div class="rotina-card"><b><?= array_sum($completed) ?></b><span>Total de hábitos concluídos</span></div>
        <div class="rotina-card"><b><?= count(array_filter($water)) ?></b><span>Dias com hidratação registrada</span></div>
    </div>
    <div class="rotina-split">
        <section class="rotina-card">
            <header class="rotina-toolbar">
                <a class="rotina-button secondary" href="<?= e(routine_url('calendario', ['data' => $first->modify('-1 month')->format('Y-m-d')])) ?>" aria-label="Mês anterior">←</a>
                <h2><?= e(Wellness::MONTHS[(int) $first->format('n') - 1] . ' de ' . $first->format('Y')) ?></h2>
                <a class="rotina-button secondary" href="<?= e(routine_url('calendario', ['data' => $first->modify('+1 month')->format('Y-m-d')])) ?>" aria-label="Próximo mês">→</a>
            </header>
            <div class="calendario-grid">
                <?php foreach (Wellness::DAYS as $weekday): ?><span class="calendario-weekday"><?= e($weekday) ?></span><?php endforeach; ?>
                <?php for ($blank = 1; $blank < (int) $first->format('N'); $blank++): ?><span aria-hidden="true"></span><?php endfor; ?>
                <?php for ($item = $first; $item <= $last; $item = $item->modify('+1 day')):
                    $key = $item->format('Y-m-d');
                    $count = (int) ($completed[$key] ?? 0);
                    $cups = (int) ($water[$key] ?? 0);
                ?>
                    <a class="calendario-day<?= $key === $date ? ' selected' : '' ?><?= $item == $today ? ' today' : '' ?>"
                       <?= $item == $today ? 'aria-current="date"' : '' ?>
                       href="<?= e(routine_url('calendario', ['data' => $key])) ?>#dia"
                       aria-label="<?= e($item->format('d/m/Y') . ', ' . $count . ' hábitos concluídos, ' . $cups . ' copos' . ($key === $date ? ', selecionado' : '')) ?>">
                        <?= (int) $item->format('j') ?>
                        <?php if ($count || $cups): ?><small aria-hidden="true"><?= $count ? '✓' : '•' ?></small><?php endif; ?>
                    </a>
                <?php endfor; ?>
            </div>
        </section>
        <section class="rotina-card rotina-stack" id="dia">
            <h2><?= e($day->format('d/m/Y')) ?></h2>
            <?php if ($day > $today): ?>
                <p class="rotina-muted">Você poderá registrar hábitos quando este dia chegar.</p>
            <?php else: ?>
                <?php if (!$habits): ?><p>Ainda não há hábitos ativos.</p><?php endif; ?>
                <?php foreach ($habits as $habit): $done = in_array($habit['id'], $selectedHabits, true); ?>
                    <form class="calendario-habit" action="<?= e(routine_url('calendario', ['data' => $date])) ?>" method="post">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="habito" value="<?= (int) $habit['id'] ?>">
                        <input type="hidden" name="concluido" value="<?= $done ? '0' : '1' ?>">
                        <button class="rotina-button secondary" name="acao" value="habito" aria-pressed="<?= $done ? 'true' : 'false' ?>">
                            <span aria-hidden="true"><?= $done ? '✓' : '○' ?></span> <?= e($habit['name']) ?>
                        </button>
                        <?php if ($habit['description']): ?><small><?= e($habit['description']) ?></small><?php endif; ?>
                    </form>
                <?php endforeach; ?>
                <form class="rotina-form" action="<?= e(routine_url('calendario', ['data' => $date])) ?>" method="post">
                    <label>Copos de água registrados <input name="copos" type="number" min="0" max="99" required value="<?= (int) ($water[$date] ?? 0) ?>"></label>
                    <button class="rotina-button" name="acao" value="agua">Salvar hidratação</button>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                </form>
            <?php endif; ?>
            <a href="<?= e(url('ferramentas/agua')) ?>">Abrir ferramenta de hidratação →</a>
        </section>
    </div>
</section>
