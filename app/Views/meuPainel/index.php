<?php
use App\Models\Catalog;
use App\Models\Wellness;

$firstName = preg_split('/\s+/', trim((string) ($account['name'] ?? '')))[0] ?? '';
$firstName = $firstName !== '' ? $firstName : 'por aí';
$weekdayNames = ['segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado', 'domingo'];
$monthNames = Wellness::MONTHS;
$dateLabel = $weekdayNames[(int) $today->format('N') - 1] . ', ' . $today->format('j') . ' de '
    . mb_strtolower($monthNames[(int) $today->format('n') - 1], 'UTF-8');
$habitCount = count($habitOptions);
$completedCount = count($completedIds);
$habitPercent = $habitCount ? (int) round($completedCount * 100 / $habitCount) : 0;
$hydrationPercent = $cupGoal ? min(100, (int) round($cups * 100 / $cupGoal)) : 0;
$mealSymbols = ['cafe' => '☀', 'lanche-manha' => '◇', 'almoco' => '◉', 'lanche-tarde' => '◈', 'jantar' => '☾', 'ceia' => '✦'];
$metricLabels = ['agua' => 'Hidratação', 'habitos' => 'Hábitos', 'refeicoes' => 'Refeições'];
?>
<section class="rotina-page painel-rotina dashboard" data-dashboard data-hydration-goal="<?= $cupGoal ?>">
    <header class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <span class="dashboard-eyebrow"><?= nutri_icon('sun') ?> <?= e($dateLabel) ?></span>
            <div class="dashboard-greeting">
                <span class="dashboard-avatar" aria-hidden="true"><?= e(nutri_initials($account)) ?></span>
                <div><h1>Olá, <?= e($firstName) ?>!</h1><p>Que bom ter você por aqui. Seu bem-estar se constrói um dia de cada vez.</p></div>
            </div>
            <div class="dashboard-hero-actions">
                <form method="post" action="<?= e(url('meuPainel')) ?>" data-water-form>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <button class="rotina-button dashboard-water-action" name="acao" value="agua" type="submit"><?= nutri_icon('water') ?> Registrar água</button>
                </form>
                <a class="rotina-button secondary" href="<?= e(url('diario#refeicao')) ?>"><?= nutri_icon('diary') ?> Adicionar refeição</a>
            </div>
        </div>
        <div class="dashboard-hero-note" aria-label="Resumo de hoje">
            <span class="dashboard-note-spark" aria-hidden="true">✳</span>
            <strong>Seu dia, no seu ritmo</strong>
            <p><span data-dashboard-water-summary><?= $cups ?> <?= $cups === 1 ? 'copo' : 'copos' ?> de água</span> <span aria-hidden="true">·</span> <?= $completedCount ?> <?= $completedCount === 1 ? 'hábito' : 'hábitos' ?> <span aria-hidden="true">·</span> <?= count($meals) ?> <?= count($meals) === 1 ? 'refeição' : 'refeições' ?></p>
            <a href="<?= e(url('evolucao')) ?>">Acompanhar minha evolução <?= nutri_icon('arrow') ?></a>
        </div>
        <span class="dashboard-hero-orbit dashboard-orbit-one" aria-hidden="true"></span>
        <span class="dashboard-hero-orbit dashboard-orbit-two" aria-hidden="true"></span>
    </header>

    <?php if ($message !== ''): ?><p class="rotina-notice" role="status"><?= e($message) ?></p><?php endif; ?>
    <p class="dashboard-feedback" data-dashboard-feedback role="status" aria-live="polite"></p>

    <section class="dashboard-section" aria-labelledby="today-title">
        <div class="dashboard-section-heading"><div><span class="dashboard-kicker">Um retrato de hoje</span><h2 id="today-title">Sua rotina de hoje</h2></div><span class="dashboard-date-chip"><?= e($today->format('d/m/Y')) ?></span></div>
        <div class="dashboard-overview">
            <article class="dashboard-overview-card hydration-card">
                <div class="dashboard-card-heading"><span class="dashboard-icon-tile"><?= nutri_icon('water') ?></span><span class="dashboard-kicker">Hidratação</span></div>
                <div class="hydration-content">
                    <div class="dashboard-ring hydration-ring" data-ring="hydration" role="progressbar" aria-label="Progresso da hidratação" aria-valuemin="0" aria-valuemax="<?= $cupGoal ?: 99 ?>" aria-valuenow="<?= $cups ?>" style="--ring-progress: <?= $hydrationPercent ?>%">
                        <span class="dashboard-ring-center"><strong data-cup-count><?= $cups ?></strong><small>copos</small></span>
                    </div>
                    <div class="hydration-copy"><h3><?= $cupGoal ? e($hydrationPercent . '% da referência') : 'Água registrada' ?></h3><p><?= $cupGoal ? e($cups . ' de ' . $cupGoal . ' copos · referência do app') : 'Acompanhe seus registros do dia.' ?></p>
                        <form method="post" action="<?= e(url('meuPainel')) ?>" data-water-form>
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <button class="rotina-button dashboard-small-action" name="acao" value="agua" type="submit">+ Registrar água</button>
                        </form>
                    </div>
                </div>
                <a class="dashboard-card-link" href="<?= e(url('ferramentas/agua')) ?>">Ver hidratação <?= nutri_icon('arrow') ?></a>
            </article>

            <article class="dashboard-overview-card habits-card">
                <div class="dashboard-card-heading"><span class="dashboard-icon-tile">✳</span><span class="dashboard-kicker">Pequenos passos</span></div>
                <div class="dashboard-summary-line"><strong><?= $completedCount ?><span> / <?= $habitCount ?></span></strong><span>hábitos concluídos</span></div>
                <div class="dashboard-progress-track" role="progressbar" aria-label="Hábitos concluídos hoje" aria-valuemin="0" aria-valuemax="<?= $habitCount ?>" aria-valuenow="<?= $completedCount ?>"><span style="width: <?= $habitPercent ?>%"></span></div>
                <?php if ($habitOptions): ?>
                    <ul class="dashboard-habit-list">
                        <?php foreach (array_slice($habitOptions, 0, 4) as $habit): $done = in_array((int) $habit['id'], $completedIds, true); ?>
                            <li class="<?= $done ? 'is-done' : '' ?>"><span class="dashboard-check" aria-hidden="true"><?= $done ? '✓' : '·' ?></span><span><?= e($habit['name']) ?></span><small><?= $done ? 'feito' : 'em aberto' ?></small></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?><p class="rotina-muted">Seus hábitos aparecerão aqui quando estiverem disponíveis.</p><?php endif; ?>
                <a class="dashboard-card-link" href="<?= e(url('calendario')) ?>">Ver calendário completo <?= nutri_icon('arrow') ?></a>
            </article>

            <article class="dashboard-overview-card meals-card">
                <div class="dashboard-card-heading"><span class="dashboard-icon-tile"><?= nutri_icon('chef') ?></span><span class="dashboard-kicker">Diário alimentar</span></div>
                <div class="dashboard-summary-line"><strong><?= count($meals) ?></strong><span><?= count($meals) === 1 ? 'refeição registrada' : 'refeições registradas' ?></span></div>
                <?php if (!$diaryReady): ?>
                    <p class="rotina-muted">O diário alimentar ainda não está disponível.</p>
                <?php elseif ($meals): ?>
                    <ul class="dashboard-meal-mini-list">
                        <?php foreach (array_slice($meals, 0, 3) as $meal): ?>
                            <li><span class="meal-symbol" aria-hidden="true"><?= e($mealSymbols[$meal['category']] ?? '✦') ?></span><span><strong><?= e(Wellness::MEALS[$meal['category']] ?? 'Refeição') ?></strong><small><?= e(mb_strimwidth($meal['foods'], 0, 68, '…', 'UTF-8')) ?></small></span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?><p class="rotina-muted">Nenhuma refeição registrada hoje. Quando fizer sentido, anote por aqui.</p><?php endif; ?>
                <a class="dashboard-card-link" href="<?= e(url('diario')) ?>">Abrir diário alimentar <?= nutri_icon('arrow') ?></a>
            </article>
        </div>
    </section>

    <section class="dashboard-section dashboard-chart-section" aria-labelledby="activity-title">
        <div class="dashboard-section-heading"><div><span class="dashboard-kicker">Seus registros, com contexto</span><h2 id="activity-title">Minha atividade</h2></div><a class="dashboard-text-link" href="<?= e(url('evolucao')) ?>">Ver evolução completa <?= nutri_icon('arrow') ?></a></div>
        <div class="dashboard-chart-card">
            <div class="dashboard-chart-toolbar">
                <div class="dashboard-chart-metrics" role="group" aria-label="Escolha o indicador">
                    <?php foreach ($metricLabels as $key => $label): if (!isset($chartSeries[$key])) continue; ?>
                        <button type="button" data-chart-metric="<?= e($key) ?>" aria-pressed="<?= $key === 'agua' ? 'true' : 'false' ?>"><?= e($label) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="dashboard-period-switch" role="group" aria-label="Período do gráfico">
                    <button type="button" data-chart-period="7" aria-pressed="true">7 dias</button>
                    <button type="button" data-chart-period="30" aria-pressed="false">30 dias</button>
                </div>
            </div>
            <div class="dashboard-chart-meta"><span data-chart-unit>Copos de água por dia</span><span class="dashboard-chart-legend"><i aria-hidden="true"></i> Seus registros</span></div>
            <div class="dashboard-chart-wrap"><svg class="dashboard-chart" data-dashboard-chart viewBox="0 0 760 280" role="img" aria-label="Gráfico de atividade dos últimos 7 dias"></svg><div class="dashboard-chart-tooltip" data-chart-tooltip role="tooltip" hidden></div></div>
            <p class="dashboard-chart-summary" data-chart-summary aria-live="polite"></p>
            <ul class="sr-only" data-chart-text-summary aria-label="Resumo textual do gráfico"></ul>
            <script type="application/json" data-chart-data><?= json_encode($chartSeries, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
        </div>
    </section>

    <div class="dashboard-lower-grid">
        <section class="dashboard-section dashboard-meals-section" aria-labelledby="meals-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-kicker">Comida de verdade, sem pressa</span><h2 id="meals-title">Refeições de hoje</h2></div><a class="dashboard-text-link" href="<?= e(url('diario')) ?>">Ver diário <?= nutri_icon('arrow') ?></a></div>
            <?php if (!$diaryReady): ?>
                <article class="dashboard-empty"><span class="dashboard-empty-art" aria-hidden="true">♡</span><h3>Seu diário está chegando</h3><p>Os registros das refeições poderão ser acompanhados aqui.</p></article>
            <?php elseif ($meals): ?>
                <div class="dashboard-meal-cards">
                    <?php foreach (array_slice($meals, 0, 3) as $meal): $time = strtotime((string) ($meal['created_at'] ?? '')); ?>
                        <article class="dashboard-meal-card">
                            <div class="dashboard-meal-art" aria-hidden="true"><span><?= e($mealSymbols[$meal['category']] ?? '✦') ?></span><small><?= e(Wellness::MEALS[$meal['category']] ?? 'Refeição') ?></small></div>
                            <div class="dashboard-meal-copy"><span class="dashboard-kicker"><?= $time ? e(date('H:i', $time)) . ' · ' : '' ?>Hoje</span><h3><?= e(Wellness::MEALS[$meal['category']] ?? 'Refeição') ?></h3><p><?= e($meal['foods']) ?></p>
                                <?php if ($meal['notes'] !== ''): ?><small><?= e(mb_strimwidth($meal['notes'], 0, 100, '…', 'UTF-8')) ?></small><?php endif; ?>
                                <a href="<?= e(routine_url('diario', ['data' => $date, 'editar' => $meal['id']])) ?>">Ver registro <?= nutri_icon('arrow') ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <article class="dashboard-empty"><span class="dashboard-empty-art" aria-hidden="true">✦</span><h3>Um espaço para suas escolhas</h3><p>Quando registrar uma refeição, ela aparecerá aqui com os detalhes que você anotou.</p><a class="rotina-button secondary" href="<?= e(url('diario#refeicao')) ?>">Registrar refeição</a></article>
            <?php endif; ?>
        </section>

        <section class="dashboard-section dashboard-timeline-section" aria-labelledby="timeline-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-kicker">Sem cobrança, só acompanhamento</span><h2 id="timeline-title">Atividade recente</h2></div></div>
            <?php if ($byDate): ?>
                <ol class="dashboard-timeline">
                    <?php foreach ($byDate as $day => $counts): ?>
                        <li><span class="dashboard-timeline-dot" aria-hidden="true"></span><div><time datetime="<?= e($day) ?>"><?= e(format_date($day)) ?></time>
                            <?php foreach ($counts as $label => $count): ?><p><?= (int) $count ?> <?= e(mb_strtolower($label, 'UTF-8')) ?></p><?php endforeach; ?>
                        </div></li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?><div class="dashboard-empty compact"><span class="dashboard-empty-art" aria-hidden="true">⌁</span><p>Seus registros recentes vão aparecer aqui.</p></div><?php endif; ?>
            <a class="dashboard-card-link" href="<?= e(url('evolucao')) ?>">Explorar minha evolução <?= nutri_icon('arrow') ?></a>
        </section>
    </div>

    <section class="dashboard-section dashboard-discover" aria-labelledby="discover-title">
        <div class="dashboard-section-heading"><div><span class="dashboard-kicker">Ideias que cabem na rotina</span><h2 id="discover-title">Inspiração para hoje</h2></div><div class="dashboard-carousel-actions"><a class="dashboard-text-link" href="<?= e(url('receitas')) ?>">Ver todas as receitas <?= nutri_icon('arrow') ?></a><button type="button" class="icon-button" data-carousel-prev aria-label="Receitas anteriores">←</button><button type="button" class="icon-button" data-carousel-next aria-label="Próximas receitas">→</button></div></div>
        <div class="dashboard-recipe-carousel" data-recipe-carousel tabindex="0" aria-label="Receitas em destaque">
            <?php foreach ($recipes as $key => $recipe): ?>
                <article class="dashboard-recipe-card">
                    <a href="<?= e(url('receitas/ver/' . $key)) ?>" data-recipe="<?= e($key) ?>" class="dashboard-recipe-image"><img src="<?= e(asset($recipe[4])) ?>" alt="Imagem de <?= e($recipe[0]) ?>" loading="lazy"><span><?= e(Catalog::CATEGORIES[$recipe[1]] ?? 'Receita') ?></span></a>
                    <div class="dashboard-recipe-copy"><h3><a href="<?= e(url('receitas/ver/' . $key)) ?>" data-recipe="<?= e($key) ?>"><?= e($recipe[0]) ?></a></h3><p><?= (int) $recipe[2] ?> min <span aria-hidden="true">·</span> <?= (int) $recipe[3] ?> <?= $recipe[3] === 1 ? 'porção' : 'porções' ?></p>
                        <div class="dashboard-recipe-actions"><a href="<?= e(url('receitas/ver/' . $key)) ?>" data-recipe="<?= e($key) ?>">Ver receita <?= nutri_icon('arrow') ?></a>
                            <?php if ($favoritesReady): $type = 'receita'; $origin = 'painel'; $saved = !empty($savedRecipeKeys[$key]); $favoriteQuery = []; require __DIR__ . '/../rotina/favorite-button.php'; endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <dialog class="recipe-dialog" data-recipe-dialog aria-labelledby="recipe-dialog-title">
            <div class="recipe-dialog-inner"><button type="button" class="icon-button recipe-close" data-recipe-close aria-label="Fechar receita"><?= nutri_icon('close') ?></button><div data-recipe-content></div><div data-recipe-notice class="recipe-notice" role="status"></div></div>
        </dialog>
        <?php $savedFavorites = ['receita' => array_fill_keys(array_keys($savedRecipeKeys), true)]; $favoriteQuery = []; $inDialog = true; ?>
        <?php foreach ($recipes as $key => $recipe): ?><template data-recipe-template="<?= e($key) ?>"><?php require __DIR__ . '/../receitas/details.php'; ?></template><?php endforeach; ?>
        <?php $articles = array_slice(Catalog::articles(), 0, 3, true); ?>
        <?php $articleIcons = ['conteudo-01' => 'chef', 'conteudo-02' => 'clock', 'conteudo-03' => 'scale']; ?>
        <div class="dashboard-content-picks" aria-label="Conteúdos selecionados">
            <?php foreach ($articles as $key => [$articleTitle]): ?>
                <a class="dashboard-content-pick" href="<?= e(url('conteudos#' . $key)) ?>"><span class="dashboard-content-icon" aria-hidden="true"><?= nutri_icon($articleIcons[$key] ?? 'book') ?></span><span><small>Para ler quando quiser</small><strong><?= e($articleTitle) ?></strong><span>Ver conteúdo <?= nutri_icon('arrow') ?></span></span></a>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="dashboard-bottom-grid">
        <section class="dashboard-section dashboard-reminders" aria-labelledby="reminders-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-kicker">Organize com leveza</span><h2 id="reminders-title">Próximos lembretes</h2></div><a class="dashboard-text-link" href="<?= e(url('lembretes')) ?>">Gerenciar <?= nutri_icon('arrow') ?></a></div>
            <?php if ($upcoming): ?><ul class="dashboard-reminder-list">
                <?php foreach ($upcoming as $reminder): ?><li><span class="dashboard-reminder-icon" aria-hidden="true"><?= nutri_icon('bell') ?></span><span class="dashboard-reminder-copy"><strong><?= e($reminder['title']) ?></strong><small><?= e($reminder['category']) ?> · <?= e($reminder['at']->format('d/m · H:i')) ?></small></span><span class="dashboard-enabled"><i aria-hidden="true"></i> Ativo</span></li><?php endforeach; ?>
            </ul><?php elseif (!$remindersReady): ?><div class="dashboard-empty compact"><p>Os lembretes ficarão disponíveis nesta área.</p></div><?php else: ?><div class="dashboard-empty compact"><span class="dashboard-empty-art" aria-hidden="true">◷</span><p>Nenhum lembrete próximo. Crie um para acompanhar sua rotina.</p><a href="<?= e(url('lembretes')) ?>">Criar lembrete <?= nutri_icon('arrow') ?></a></div><?php endif; ?>
        </section>

        <section class="dashboard-section dashboard-favorites" aria-labelledby="favorites-title">
            <div class="dashboard-section-heading"><div><span class="dashboard-kicker">Guardados para depois</span><h2 id="favorites-title">Meus favoritos</h2></div><a class="dashboard-text-link" href="<?= e(url('favoritos')) ?>">Ver todos <?= nutri_icon('arrow') ?></a></div>
            <?php if ($favoriteItems): ?><ul class="dashboard-favorite-list">
                <?php foreach ($favoriteItems as $favorite): ?><li><span class="dashboard-favorite-icon" aria-hidden="true"><?= $favorite['type'] === 'receita' ? nutri_icon('chef') : nutri_icon('book') ?></span><span><small><?= $favorite['type'] === 'receita' ? 'Receita' : 'Conteúdo' ?></small><a href="<?= e(url($favorite['url'])) ?>"><?= e($favorite['title']) ?></a></span><?= nutri_icon('arrow') ?></li><?php endforeach; ?>
            </ul><?php elseif (!$favoritesReady): ?><div class="dashboard-empty compact"><p>Seus itens salvos aparecerão por aqui.</p></div><?php else: ?><div class="dashboard-empty compact"><span class="dashboard-empty-art" aria-hidden="true">♡</span><p>Guarde receitas e conteúdos para encontrar com facilidade depois.</p><a href="<?= e(url('receitas')) ?>">Explorar receitas <?= nutri_icon('arrow') ?></a></div><?php endif; ?>
        </section>
    </div>

    <nav class="dashboard-quick-nav" aria-label="Acessos rápidos">
        <a href="<?= e(url('evolucao')) ?>"><span><?= nutri_icon('chart') ?></span>Minha evolução</a>
        <a href="<?= e(url('calendario')) ?>"><span><?= nutri_icon('calendar') ?></span>Calendário de hábitos</a>
        <a href="<?= e(url('favoritos')) ?>"><span><?= nutri_icon('heart') ?></span>Favoritos</a>
        <a href="<?= e(url('conteudos')) ?>"><span><?= nutri_icon('book') ?></span>Conteúdos</a>
    </nav>
</section>
