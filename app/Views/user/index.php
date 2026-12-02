<?php
use App\Models\Catalog;
$recipes = Catalog::recipes();
$signedIn = !empty($_SESSION['user']['id']);
$features = [
    ['ferramentas/agua', 'water', 'Hidratação', 'Registre seus copos e acompanhe como a água entra na sua rotina.'],
    ['ferramentas/prato', 'chef', 'Monte seu prato', 'Explore combinações de ingredientes para variar as refeições.'],
    ['diario', 'diary', 'Diário alimentar', 'Guarde o que comeu e volte aos seus registros quando quiser.'],
    ['calendario', 'calendar', 'Calendário de hábitos', 'Marque pequenas ações e veja sua rotina ao longo do mês.'],
];
?>
<section class="page-shell home-page">
    <header class="home-hero">
        <div class="home-hero-copy">
            <span class="home-eyebrow"><?= nutri_icon('sparkle') ?> Alimentação e bem-estar</span>
            <h1>Cuidar de você pode ser <em>mais simples.</em></h1>
            <p>Descubra receitas, organize suas refeições e acompanhe seus hábitos no seu próprio ritmo.</p>
            <div class="home-actions">
                <a class="rotina-button home-primary" href="<?= e(url($signedIn ? 'meuPainel' : 'user/create')) ?>"><?= $signedIn ? 'Abrir meu painel' : 'Criar minha conta' ?> <?= nutri_icon('arrow') ?></a>
                <a class="rotina-button home-secondary" href="<?= e(url('receitas')) ?>">Explorar receitas</a>
            </div>
        </div>
        <figure><img src="<?= e(asset('img/receitas/hero.jpg')) ?>" width="554" height="554" alt="Tigela de iogurte com frutas e granola"></figure>
    </header>

    <section class="home-block" aria-labelledby="inicio-ferramentas">
        <div class="section-line">
            <div><h2 id="inicio-ferramentas">O que você quer fazer hoje?</h2><p>Escolha por onde começar.</p></div>
            <a class="text-link" href="<?= e(url('ferramentas')) ?>">Todas as ferramentas <?= nutri_icon('arrow') ?></a>
        </div>
        <div class="home-quick-grid">
            <?php foreach ($features as [$path, $icon, $name, $description]): ?>
                <a class="home-feature" href="<?= e(url($path)) ?>">
                    <span class="icon-tile"><?= nutri_icon($icon) ?></span>
                    <strong><?= e($name) ?></strong><span><?= e($description) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-block" aria-labelledby="inicio-receitas">
        <div class="section-line">
            <div><h2 id="inicio-receitas">Da cozinha para a rotina</h2><p>Receitas com ingredientes do dia a dia.</p></div>
            <a class="text-link" href="<?= e(url('receitas')) ?>">Ver todas as receitas <?= nutri_icon('arrow') ?></a>
        </div>
        <div class="home-recipe-grid">
            <?php foreach (['prato-colorido', 'salada-crocante', 'laranja-com-coco'] as $key): $recipe = $recipes[$key]; ?>
                <article class="home-recipe">
                    <a href="<?= e(url(Catalog::path('receita', $key))) ?>">
                        <img src="<?= e(asset($recipe[4])) ?>" alt="" loading="lazy">
                        <div><span class="rotina-tag"><?= e(Catalog::CATEGORIES[$recipe[1]]) ?></span><h3><?= e($recipe[0]) ?></h3><p><?= (int) $recipe[2] ?> min · <?= (int) $recipe[3] ?> porções</p></div>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-reading">
        <img src="<?= e(asset('img/05-compras-semana.png')) ?>" alt="" loading="lazy">
        <div>
            <span class="page-kicker"><?= nutri_icon('book') ?> Conteúdos educativos</span>
            <h2>Ideias para levar ao dia a dia</h2>
            <p>Veja como montar um prato variado, organizar as compras e entender o rótulo dos alimentos.</p>
            <a class="rotina-button secondary" href="<?= e(url('conteudos')) ?>">Explorar conteúdos <?= nutri_icon('arrow') ?></a>
        </div>
    </section>
</section>
