<?php
$fullName = trim($user['name'] . ' ' . $user['last_name']);
$displayName = $user['display_name'] ?? '';
$visibleName = $displayName !== '' ? $displayName : $user['name'];
$initials = nutri_initials($user);
$weight = (float) $user['weight'];
$height = (int) $user['height'];
$facts = [
    ['user', 'Nome completo', $fullName],
    ['mail', 'E-mail', $user['email']],
    ['calendar', 'Data de nascimento', format_date($user['birth_date'])],
    ['heart', 'Sexo', $user['gender']],
    ['scale', 'Peso', $weight > 0 ? number_format($weight, 2, ',', '.') . ' kg' : ''],
    ['sliders', 'Altura', $height > 0 ? $height . ' cm' : ''],
];
$metricDetails = [
    'agua' => ['Copos hoje', 'Acompanhar hidratação', 'Comece com seu primeiro copo.'],
    'habitos' => ['Concluídos hoje', 'Abrir calendário', 'Marque um hábito no calendário.'],
    'refeicoes' => ['Registros em 7 dias', 'Abrir diário', 'Anote sua primeira refeição.'],
];
$renderAvatar = static function () use ($initials, $avatarUrl): void { ?>
    <span class="pf-avatar" aria-hidden="true">
        <span><?= e($initials) ?></span>
        <img alt="" data-perfil-avatar <?= $avatarUrl ? 'src="' . e($avatarUrl) . '"' : 'hidden' ?>>
    </span>
<?php }; ?>
<section class="perfil-page">
    <header class="pf-hero">
        <div class="pf-avatar-control">
            <?php $renderAvatar(); ?>
            <?php if ($profileCustomizationReady): ?>
                <button type="button" class="pf-avatar-trigger" data-perfil-edit aria-label="Editar foto do perfil" aria-haspopup="dialog" hidden>
                    <span class="pf-avatar-edit" aria-hidden="true"><?= nutri_icon('edit') ?></span>
                </button>
            <?php endif; ?>
        </div>
        <div class="pf-hero-copy">
            <p class="pf-kicker"><?= nutri_icon('sparkle') ?> Meu perfil</p>
            <h1>Olá, <span data-perfil-name><?= e($visibleName) ?></span>!</h1>
            <p class="pf-full-name"><?= e($fullName ?: $user['email']) ?></p>
            <a class="pf-button pf-dashboard" href="<?= e(url('meuPainel')) ?>"><?= nutri_icon('grid') ?> Meu painel</a>
        </div>
        <div class="pf-hero-art" aria-hidden="true">
            <img src="<?= e(asset('img/perfil/frutas.jpg')) ?>" alt="" width="640" height="640">
            <span class="pf-sparkle one"><?= nutri_icon('sparkle') ?></span>
            <span class="pf-sparkle two"><?= nutri_icon('star') ?></span>
        </div>
    </header>

    <?php if (!$profileCustomizationReady): ?><p class="rotina-notice" role="status">Seu perfil está disponível. Para editar o nome de exibição ou a foto neste notebook, falta aplicar a atualização do banco de dados.</p><?php endif; ?>

    <section class="pf-overview" aria-labelledby="pf-overview-title">
        <h2 id="pf-overview-title">Sua rotina em foco</h2>
        <div class="pf-stats">
            <?php foreach ($progress as $key => $metric):
                [$caption, $action, $empty] = $metricDetails[$key];
                $days = $metric['days'];
                $latest = $days[array_key_last($days)]['value'];
                $total = $key === 'refeicoes' ? array_sum(array_column(array_slice($days, -7), 'value')) : $latest;
                $goal = ['agua' => $waterGoal, 'habitos' => $habitGoal][$key] ?? 0;
                $done = $key === 'habitos' ? $activeHabitsDone : $total;
                $percent = $goal ? min(100, (int) round(100 * $done / $goal)) : 0;
                $description = match ($key) {
                    'agua' => $goal ? "Meta de $goal copos por dia" : 'Copos anotados na hidratação.',
                    'habitos' => $goal ? "$done de $goal hábitos ativos" : 'Confira seu calendário de hábitos.',
                    default => 'Refeições anotadas no diário.',
                };
                ?>
                <article class="pf-stat pf-<?= e($key) ?>">
                    <div class="pf-stat-art" aria-hidden="true">
                        <img src="<?= e(asset('img/perfil/' . $key . '.jpg')) ?>" alt="" width="460" height="259">
                    </div>
                    <div class="pf-stat-copy">
                        <h3><?= nutri_icon($metric['icon']) ?> <?= e($metric['label']) ?></h3>
                        <p class="pf-stat-value"><strong><?= $total ?></strong><span><?= e($caption) ?></span></p>
                        <p class="pf-stat-description"><?= e($total ? $description : $empty) ?></p>
                        <a href="<?= e(url($metric['link'])) ?>"><?= e($action) ?> <?= nutri_icon('chevron') ?></a>
                    </div>
                    <?php if ($goal): ?>
                        <div class="pf-ring" role="img" aria-label="<?= e("$done de $goal " . ($key === 'habitos' ? 'hábitos ativos concluídos hoje' : 'copos de água hoje')) ?>">
                            <svg viewBox="0 0 56 56" aria-hidden="true">
                                <circle cx="28" cy="28" r="23"/>
                                <circle cx="28" cy="28" r="23" pathLength="100" stroke-dasharray="<?= $percent ?> 100"/>
                            </svg>
                            <span aria-hidden="true"><?= $percent ?>%</span>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <?php require __DIR__ . '/../components/activity-chart.php'; ?>

    <div class="pf-bottom">
        <section class="pf-surface pf-personal" aria-labelledby="pf-personal-title">
            <header class="pf-section-head">
                <h2 id="pf-personal-title">Meus dados</h2>
                <button type="button" class="pf-button pf-outline" data-perfil-edit aria-haspopup="dialog" hidden><?= nutri_icon('edit') ?> Editar perfil</button>
            </header>
            <dl class="pf-facts">
                <?php foreach ($facts as [$icon, $label, $value]): ?>
                    <div>
                        <span class="pf-icon" aria-hidden="true"><?= nutri_icon($icon) ?></span>
                        <div><dt><?= e($label) ?></dt><dd><?= e($value ?: 'Não informado') ?></dd></div>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>

        <section class="pf-surface pf-recent" aria-labelledby="pf-recent-title">
            <header class="pf-section-head"><h2 id="pf-recent-title">Registros recentes</h2></header>
            <?php if ($recent): ?>
                <ol class="pf-timeline">
                    <?php foreach ($recent as $entry):
                        $key = $entry['metric'];
                        $metric = $progress[$key];
                        $label = match ($key) {
                            'agua' => $entry['amount'] . ((int) $entry['amount'] === 1 ? ' copo de água' : ' copos de água'),
                            'habitos' => $entry['label'],
                            'refeicoes' => \App\Models\Wellness::MEALS[$entry['label']] ?? 'Refeição registrada',
                        }; ?>
                        <li class="pf-<?= e($key) ?>">
                            <span class="pf-icon"><?= nutri_icon($metric['icon']) ?></span>
                            <div>
                                <h3><?= e($label) ?></h3>
                                <time datetime="<?= e($entry['day'] . ($entry['time'] ? 'T' . $entry['time'] : '')) ?>"><?= e(format_date($entry['day']) . ($entry['time'] ? ' · ' . $entry['time'] : '')) ?></time>
                            </div>
                            <span class="pf-badge"><?= e($metric['label']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?>
                <div class="pf-timeline-empty">
                    <img src="<?= e(asset('img/perfil/habitos.jpg')) ?>" alt="" width="460" height="259" loading="lazy">
                    <div>
                        <p>Seus registros dos últimos 30 dias aparecerão aqui.</p>
                        <a href="<?= e(url('calendario')) ?>">Abrir calendário de hábitos</a>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <section class="pf-surface pf-delete-zone" id="excluir-conta" aria-labelledby="pf-delete-title">
        <div class="pf-delete-intro">
            <p class="pf-kicker"><?= nutri_icon('user') ?> Configurações da conta</p>
            <h2 id="pf-delete-title">Excluir conta</h2>
            <p>Você pode encerrar sua conta e apagar seus registros pessoais do NutriUp. Essa ação é permanente.</p>
        </div>
        <details class="pf-delete-confirm">
            <summary class="pf-button pf-danger">Excluir minha conta</summary>
            <div class="pf-delete-panel">
                <p><strong>Antes de continuar:</strong> seu perfil, registros de hábitos, hidratação, refeições, lembretes e favoritos serão removidos. Essa ação não pode ser desfeita.</p>
                <?php if ($deleteError !== ''): ?><p class="pf-error" role="alert"><?= e($deleteError) ?></p><?php endif; ?>
                <form action="<?= e(url('profile/delete')) ?>" method="post" class="pf-delete-form">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <label for="pf-delete-password">Sua senha atual</label>
                    <input type="password" id="pf-delete-password" name="current_password" autocomplete="current-password" required maxlength="4096">
                    <label for="pf-delete-phrase">Digite <strong>EXCLUIR</strong> para confirmar</label>
                    <input type="text" id="pf-delete-phrase" name="confirm_delete" autocomplete="off" autocapitalize="characters" required pattern="EXCLUIR" title="Digite EXCLUIR exatamente como aparece">
                    <button type="submit" class="pf-button pf-danger-submit">Excluir conta e dados</button>
                </form>
            </div>
        </details>
    </section>

    <?php if ($profileCustomizationReady): ?>
    <dialog class="pf-dialog" id="pf-editor" aria-labelledby="pf-dialog-title" aria-describedby="pf-dialog-description">
        <form action="<?= e(url('profile/save')) ?>" method="post" enctype="multipart/form-data">
            <button type="button" class="pf-close" data-perfil-close aria-label="Fechar"><?= nutri_icon('close') ?></button>
            <h2 id="pf-dialog-title">Personalize seu perfil</h2>
            <p id="pf-dialog-description">Deixe seu espaço com a sua cara.</p>

            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="remove_avatar" value="0">
            <div class="pf-photo">
                <?php $renderAvatar(); ?>
                <div>
                    <strong>Foto de perfil</strong>
                    <p id="pf-file-help">JPEG, PNG ou WebP, até 5 MB.</p>
                    <div class="pf-photo-actions">
                        <button type="button" class="pf-button pf-outline" data-perfil-choose aria-describedby="pf-file-help">Alterar foto</button>
                        <button type="button" class="pf-link-button" data-perfil-remove hidden>Remover foto</button>
                    </div>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" aria-label="Foto de perfil" hidden>
                </div>
            </div>
            <p class="pf-removal" data-perfil-removal role="status" hidden>A foto será removida ao salvar.</p>
            <label class="pf-name-label" for="pf-display-name">Nome de exibição</label>
            <input type="text" id="pf-display-name" name="display_name" value="<?= e($displayName) ?>"
                placeholder="<?= e($user['name']) ?>" maxlength="50" aria-describedby="pf-name-help" autofocus>
            <p class="pf-help" id="pf-name-help">Aparece nesta página. Se ficar vazio, usamos seu primeiro nome.</p>
            <p class="pf-error" data-perfil-error role="alert" hidden></p>
            <div class="pf-dialog-actions">
                <button type="button" class="pf-button pf-outline" data-perfil-close>Cancelar</button>
                <button type="submit" class="pf-button pf-primary">Salvar alterações</button>
            </div>
        </form>
    </dialog>
    <?php endif; ?>
    <div class="pf-notification" role="status" aria-live="polite"></div>
</section>
<?php if ($profileCustomizationReady): ?><script src="<?= e(asset('js/perfil.js')) ?>" defer></script><?php endif; ?>
