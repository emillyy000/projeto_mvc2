<?php
use App\Models\Wellness;

$hero = [
    'icon' => 'calendar', 'label' => 'Minha rotina', 'title' => 'Calendário de hábitos',
    'description' => 'Escolha um dia para registrar seus hábitos e acompanhar a hidratação.',
    'image' => 'habitos', 'action' => [url('evolucao'), 'Ver minha evolução', 'chart'],
];
$month = Wellness::MONTHS[(int) $first->format('n') - 1];
$stats = [
    'habitDays' => ['Frequência', $habitDays, 'Dias com hábitos concluídos', 'calendar', 'habitos'],
    'habitTotal' => ['Hábitos', $habitTotal, 'Total de hábitos concluídos', 'check', 'frutas'],
    ['Hidratação', count(array_filter($water)), 'Dias com hidratação registrada', 'water', 'agua'],
];
?>
<section class="rotina-page calendario-page wellness-redesign">
    <?php require __DIR__ . '/../components/wellness-hero.php'; ?>
    <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="rotina-notice" role="alert"><?= e($error) ?></p><?php endif; ?>
    <section class="wellness-overview" aria-labelledby="calendario-resumo">
        <h2 id="calendario-resumo">Resumo de <?= e(mb_strtolower($month, 'UTF-8')) ?></h2>
        <?php require __DIR__ . '/../components/wellness-stats.php'; ?>
    </section>
    <div class="rotina-split">
        <section class="rotina-card wellness-calendar" aria-labelledby="calendar-month">
            <header class="rotina-toolbar">
                <a class="rotina-button secondary" href="<?= e(routine_url('calendario', ['data' => $first->modify('-1 month')->format('Y-m-d')])) ?>" aria-label="Mês anterior">←</a>
                <h2 id="calendar-month"><?= e($month . ' de ' . $first->format('Y')) ?></h2>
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
                        <?php if ($count || $cups): ?>
                            <span class="calendar-marks" aria-hidden="true"><?php if ($count): ?><?= nutri_icon('check') ?><?php endif; ?><?php if ($cups): ?><?= nutri_icon('water') ?><?php endif; ?></span>
                        <?php endif; ?>
                    </a>
                <?php endfor; ?>
            </div>
            <div class="calendar-legend"><span><?= nutri_icon('check') ?> Hábitos concluídos</span><span><?= nutri_icon('water') ?> Hidratação registrada</span></div>
        </section>
        <section class="rotina-card rotina-stack wellness-day" id="dia" aria-labelledby="calendar-day">
            <div class="wellness-panel-heading">
                <span class="wellness-icon"><?= nutri_icon('calendar') ?></span>
                <div><h2 id="calendar-day">Registros do dia</h2><time datetime="<?= e($date) ?>"><?= e($day->format('d/m/Y')) ?></time></div>
            </div>
            <?php if ($day > $today): ?>
                <p class="rotina-muted">Você poderá registrar hábitos quando este dia chegar.</p>
            <?php else: ?>
                <?php if (!$habits): ?><p>Ainda não há hábitos ativos.</p><?php endif; ?>
                <p class="sr-only" role="status" data-habit-status></p>
                <p class="rotina-notice" data-error data-habit-error hidden></p>
                <template data-calendar-icons><?= nutri_icon('check') ?><?= nutri_icon('water') ?></template>
                <?php foreach ($habits as $habit): $done = in_array((int) $habit['id'], $selectedHabits, true); ?>
                    <form class="calendario-habit" action="<?= e(routine_url('calendario', ['data' => $date])) ?>" method="post">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="habito" value="<?= (int) $habit['id'] ?>">
                        <input type="hidden" name="concluido" value="<?= $done ? '0' : '1' ?>">
                        <button class="rotina-button secondary" name="acao" value="habito" aria-pressed="<?= $done ? 'true' : 'false' ?>">
                            <span class="calendar-habit-mark" aria-hidden="true"><?= $done ? nutri_icon('check') : '' ?></span> <?= e($habit['name']) ?>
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
            <a class="wellness-text-link" href="<?= e(url('ferramentas/agua')) ?>"><?= nutri_icon('water') ?> Abrir ferramenta de hidratação</a>
        </section>
    </div>
</section>
<script src="<?= e(asset('js/calendario.js')) ?>" defer></script>
