<?php use App\Models\Wellness; ?>
<section class="rotina-page painel-rotina">
    <header class="rotina-hero">
        <div><?php require __DIR__ . '/../components/brand.php'; ?><h1>Olá, <?= e($_SESSION['user']['name'] ?? '') ?>!</h1><p>Veja os registros de hoje e continue sua rotina por aqui.</p></div>
        <span class="rotina-tag"><?= e($today->format('d/m/Y')) ?></span>
    </header>

    <nav class="rotina-shortcuts" aria-label="Atalhos do painel">
        <?php $shortcuts = array_diff_key(wellness_nav(), ['meuPainel' => true]) + ['receitas' => 'Receitas saudáveis'];
        $icons = ['diario' => 'diary', 'evolucao' => 'chart', 'calendario' => 'calendar', 'lembretes' => 'clock', 'favoritos' => 'heart', 'receitas' => 'chef']; ?>
        <?php foreach ($shortcuts as $path => $label): ?>
            <a class="rotina-card" href="<?= e(url($path)) ?>"><span class="rotina-icon" aria-hidden="true"><?= nutri_icon($icons[$path]) ?></span><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="rotina-metrics">
        <div class="rotina-card">
            <b><?= $cups ?></b><a href="<?= e(url('ferramentas/agua')) ?>">Copos de água hoje</a>
            <?php if ($cupGoal): ?>
                <label>Referência da ferramenta: <?= $cupGoal ?> copos
                    <progress max="<?= $cupGoal ?>" value="<?= min($cups, $cupGoal) ?>"><?= min($cups, $cupGoal) ?> de <?= $cupGoal ?></progress>
                </label>
            <?php endif; ?>
        </div>
        <div class="rotina-card"><b><?= $diaryReady ? count($meals) : '—' ?></b><a href="<?= e(url('diario')) ?>">Refeições de hoje</a></div>
        <div class="rotina-card"><b><?= count($habits) ?></b><a href="<?= e(url('calendario')) ?>">Hábitos concluídos hoje</a></div>
    </div>

    <div class="rotina-grid painel-live">
        <section class="rotina-card">
            <h2>Refeições de hoje</h2>
            <?php if (!$diaryReady): require __DIR__ . '/../rotina/pending.php'; elseif ($meals): ?>
                <ul class="painel-live-list">
                    <?php foreach ($meals as $meal): ?>
                        <li><strong><?= e(Wellness::MEALS[$meal['category']]) ?></strong><p><?= e($meal['foods']) ?></p></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?><p class="rotina-muted">Você ainda não registrou uma refeição hoje.</p><?php endif; ?>
            <?php if ($diaryReady): ?>
                <details class="painel-meal">
                    <summary>+ Registrar refeição</summary>
                    <?php
                    $id = 0;
                    $form = ['meal_date' => $date, 'category' => '', 'foods' => '', 'notes' => ''];
                    require __DIR__ . '/../rotina/meal-form.php';
                    ?>
                </details>
            <?php endif; ?>
        </section>
        <section class="rotina-card">
            <h2>Hábitos de hoje</h2>
            <?php if (!$habitOptions): ?><p class="rotina-muted">Ainda não há hábitos disponíveis.</p><?php endif; ?>
            <ul class="painel-live-list">
                <?php foreach ($habitOptions as $habit): $done = in_array($habit['id'], array_column($habits, 'id'), true); ?>
                    <li><?= $done ? '✓' : '○' ?> <?= e($habit['name']) ?> <small class="rotina-muted">(<?= $done ? 'concluído' : 'pendente' ?>)</small></li>
                <?php endforeach; ?>
            </ul>
            <a class="rotina-button secondary" href="<?= e(url('calendario')) ?>#dia">Registrar hábitos</a>
        </section>
        <section class="rotina-card">
            <h2>Próximos lembretes</h2>
            <?php if (!$remindersReady): require __DIR__ . '/../rotina/pending.php'; elseif ($upcoming): ?>
                <ul class="painel-live-list">
                    <?php foreach ($upcoming as $reminder): ?>
                        <li><strong><?= e($reminder['at']->format('d/m · H:i')) ?></strong><p><?= e($reminder['title']) ?></p></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?><p class="rotina-muted">Nenhum lembrete ativo na sua agenda.</p><?php endif; ?>
            <a href="<?= e(url('lembretes')) ?>">Gerenciar lembretes →</a>
        </section>
        <section class="rotina-card">
            <h2>Receitas favoritas</h2>
            <?php if (!$favoritesReady): require __DIR__ . '/../rotina/pending.php'; elseif ($favoriteRecipes): ?>
                <ul class="painel-live-list">
                    <?php foreach ($favoriteRecipes as $key => $recipeTitle): ?>
                        <li><a href="<?= e(url('receitas/ver/' . $key)) ?>"><?= e($recipeTitle) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?><p class="rotina-muted">Salve uma receita para encontrá-la aqui.</p><?php endif; ?>
            <a href="<?= e(url('receitas')) ?>">Explorar receitas →</a>
        </section>
        <section class="rotina-card">
            <h2>Atividade recente</h2>
            <?php if (!$byDate): ?><p class="rotina-muted">Seus registros dos últimos sete dias aparecerão aqui.</p><?php endif; ?>
            <ul class="painel-live-list">
                <?php foreach ($byDate as $day => $counts): ?>
                    <li><strong><?= e(format_date($day)) ?></strong>
                        <?php foreach ($counts as $label => $count): ?><p><?= (int) $count ?> · <?= e($label) ?></p><?php endforeach; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="<?= e(url('evolucao')) ?>">Ver evolução →</a>
        </section>
    </div>
    <?php /* Sugestões já publicadas no painel. */ ?>
<section class="painel-sugestoes">

    <div class="painel-sugestoes-header rotina-toolbar">

        <div>
            <h2>SUGESTÕES PARA VOCÊ</h2>
            <p>Acompanhe seus hábitos e cuide de você no dia a dia.</p>
        </div>

        <a href="<?= url('conteudos') ?>" class="rotina-button secondary">
            Ver conteúdos →
        </a>

    </div>

    <div class="painel-sugestoes-grid rotina-grid">

        <div class="sugestao-card rotina-card">
            <h3>Café da manhã</h3>
            <p>
                Pão integral com queijo branco,
                café com leite e uma fruta.
            </p>
        </div>

        <div class="sugestao-card rotina-card">
            <h3>Almoço</h3>
            <p>
                Arroz, feijão, uma opção de proteína
                e legumes variados.
            </p>
        </div>

        <div class="sugestao-card rotina-card">
            <h3>Lanche</h3>
            <p>
                Banana com aveia e pasta de amendoim.
            </p>
        </div>

        <div class="sugestao-card rotina-card">
            <h3>Jantar</h3>
            <p>
                Wrap integral com frango, alface e tomate.
            </p>
        </div>

    </div>

</section>
</section>
