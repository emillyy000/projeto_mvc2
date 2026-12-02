<?php
use App\Models\Wellness;

$hero = [
    'icon' => 'bell', 'label' => 'Minha rotina', 'title' => 'Meus lembretes',
    'description' => 'Escolha os dias e horários que combinam com a sua rotina.', 'image' => 'habitos',
];
if ($ready) {
    $hero['action'] = ['#lembrete', 'Criar lembrete', 'plus'];
}
?>
<section class="rotina-page lembretes-page wellness-redesign">
    <?php require __DIR__ . '/../components/wellness-hero.php'; ?>
    <?php if (!$ready): require __DIR__ . '/../rotina/pending.php'; else:
        $activeQuery = $activeOnly ? ['estado' => 'ativos'] : [];
        $icons = ['agua' => 'water', 'refeicao' => 'chef', 'habitos' => 'check', 'personalizado' => 'clock'];
    ?>
        <div class="rotina-card lembretes-notifications">
            <span class="wellness-icon"><?= nutri_icon('bell') ?></span>
            <div><h2>Alertas no navegador</h2><p>Os lembretes usam o horário de Brasília e funcionam enquanto uma aba do NutriUp estiver aberta. Em segundo plano, o navegador pode atrasar ou suspender os alertas.</p></div>
            <div><button type="button" class="rotina-button secondary" id="enable-notifications" hidden>Ativar notificações</button>
                <p role="status" id="notification-status"></p></div>
        </div>
        <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
        <div class="rotina-split">
            <div class="rotina-stack">
                <div class="wellness-collection-heading">
                    <h2>Seus horários</h2>
                    <nav class="rotina-tabs" aria-label="Filtrar lembretes">
                        <a href="<?= e(url('lembretes')) ?>" <?= !$activeOnly ? 'aria-current="page"' : '' ?>>Todos</a>
                        <a href="<?= e(routine_url('lembretes', ['estado' => 'ativos'])) ?>" <?= $activeOnly ? 'aria-current="page"' : '' ?>>Ativos</a>
                    </nav>
                </div>
                <?php if (!$reminders): ?>
                    <div class="rotina-card wellness-empty">
                        <div class="wellness-empty-art">
                            <img src="<?= e(asset('img/perfil/habitos.jpg')) ?>" alt="" width="460" height="259" loading="lazy">
                            <span class="wellness-icon"><?= nutri_icon('clock') ?></span>
                        </div>
                        <div>
                            <h3><?= $activeOnly ? 'Nenhum lembrete ativo' : 'Nenhum lembrete criado' ?></h3>
                            <p><?= $activeOnly ? 'Veja todos os lembretes para reativar um horário.' : 'Escolha um horário para lembrar de um hábito da sua rotina.' ?></p>
                            <a class="rotina-button secondary" href="<?= $activeOnly ? e(url('lembretes')) : '#lembrete' ?>"><?= $activeOnly ? 'Ver todos os lembretes' : 'Criar lembrete' ?></a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php foreach ($reminders as $reminder):
                    $enabled = (bool) $reminder['enabled'];
                    $weekdays = array_filter(Wellness::DAYS, static fn (int $day): bool => (bool) ($reminder['weekdays'] & (1 << $day)), ARRAY_FILTER_USE_KEY);
                ?>
                    <article class="rotina-card lembrete-card">
                        <header class="wellness-reminder-heading">
                            <span class="wellness-icon"><?= nutri_icon($icons[$reminder['category']]) ?></span>
                            <div>
                                <h3><?= e($reminder['title']) ?></h3>
                                <p><?= e(Wellness::REMINDERS[$reminder['category']]) ?></p>
                            </div>
                            <span class="rotina-tag" data-enabled="<?= $enabled ? 'true' : 'false' ?>"><?= $enabled ? 'Ativo' : 'Pausado' ?></span>
                        </header>
                        <div class="wellness-reminder-schedule">
                            <time datetime="<?= e(substr($reminder['reminder_time'], 0, 5)) ?>"><?= e(substr($reminder['reminder_time'], 0, 5)) ?></time>
                            <ul aria-label="Dias da semana">
                                <?php foreach ($weekdays as $weekday): ?><li><?= e($weekday) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="rotina-actions">
                            <form method="post" action="<?= e(routine_url('lembretes', $activeQuery)) ?>">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $reminder['id'] ?>">
                                <button class="rotina-button secondary lembrete-switch" aria-pressed="<?= $enabled ? 'true' : 'false' ?>"
                                    name="acao" value="<?= $enabled ? 'pausar' : 'ativar' ?>"><?= $enabled ? 'Pausar' : 'Ativar' ?></button>
                            </form>
                            <a href="<?= e(routine_url('lembretes', $activeQuery + ['editar' => $reminder['id']])) ?>#lembrete">Editar</a>
                            <a href="<?= e(routine_url('lembretes', $activeQuery + ['excluir' => $reminder['id']])) ?>#confirmar">Excluir</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="rotina-stack">
                <?php if ($deleting): ?>
                    <section class="rotina-card" id="confirmar">
                        <h2>Excluir lembrete?</h2><p><?= e($deleting['title']) ?></p>
                        <form method="post" action="<?= e(routine_url('lembretes', $activeQuery)) ?>" class="rotina-actions">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $deleting['id'] ?>">
                            <button class="rotina-button" name="acao" value="excluir">Confirmar exclusão</button>
                            <a href="<?= e(routine_url('lembretes', $activeQuery)) ?>">Cancelar</a>
                        </form>
                    </section>
                <?php endif; ?>
                <section class="rotina-card wellness-reminder-form" id="lembrete" aria-labelledby="reminder-form-title">
                    <div class="wellness-panel-heading">
                        <span class="wellness-icon"><?= nutri_icon($id ? 'edit' : 'plus') ?></span>
                        <h2 id="reminder-form-title"><?= $id ? 'Editar lembrete' : 'Novo lembrete' ?></h2>
                    </div>
                    <?php if ($error !== ''): ?><p role="alert" class="rotina-notice"><?= e($error) ?></p><?php endif; ?>
                    <form class="rotina-form" method="post" action="<?= e(routine_url('lembretes', $activeQuery)) ?>#lembrete">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $id ?>">
                        <label>Nome <input name="title" maxlength="120" required value="<?= e($form['title']) ?>"></label>
                        <label>Categoria <select name="category">
                            <?php foreach (Wellness::REMINDERS as $key => $label): ?>
                                <option value="<?= e($key) ?>" <?= $form['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select></label>
                        <label>Horário <input type="time" name="reminder_time" required value="<?= e(substr($form['reminder_time'], 0, 5)) ?>"></label>
                        <fieldset class="lembrete-days"><legend>Dias da semana</legend>
                            <?php foreach (Wellness::DAYS as $key => $day): ?>
                                <label><input type="checkbox" name="weekdays[]" value="<?= $key ?>" <?= $form['weekdays'] & (1 << $key) ? 'checked' : '' ?>> <?= e($day) ?></label>
                            <?php endforeach; ?>
                        </fieldset>
                        <label class="rotina-check"><input type="checkbox" name="enabled" value="1" <?= $form['enabled'] ? 'checked' : '' ?>> Lembrete ativo</label>
                        <div class="rotina-actions">
                            <button class="rotina-button" name="acao" value="salvar">Salvar lembrete</button>
                            <?php if ($id): ?><a href="<?= e(routine_url('lembretes', $activeQuery)) ?>">Cancelar edição</a><?php endif; ?>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    <?php endif; ?>
</section>
