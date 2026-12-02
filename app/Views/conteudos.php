<section class="conteudos-page" id="conteudos">
    <header class="conteudos-header">
        <span class="page-kicker"><?= nutri_icon('book') ?> Biblioteca</span>
        <h1>Alimentação, sem complicar</h1>
        <p>Informação confiável e direta para você entender melhor a sua alimentação.</p>
    </header>

    <input class="filtro-radio" type="radio" name="categoria-conteudo" id="filtro-todos" checked>
    <input class="filtro-radio" type="radio" name="categoria-conteudo" id="filtro-artigos">
    <input class="filtro-radio" type="radio" name="categoria-conteudo" id="filtro-dicas">
    <input class="filtro-radio" type="radio" name="categoria-conteudo" id="filtro-videos">

    <nav class="conteudos-filtros" aria-label="Filtrar conteúdos">
        <label class="filtro" for="filtro-todos">Todos</label>
        <label class="filtro" for="filtro-artigos">Artigos</label>
        <label class="filtro" for="filtro-dicas">Dicas</label>
        <label class="filtro" for="filtro-videos">Vídeos</label>
    </nav>

    <?php if ($message !== ''): ?><p class="conteudo-favorite-message" role="status"><?= e($message) ?></p><?php endif; ?>

    <div class="conteudos-grid">
        <article class="conteudo-card" data-category="artigo">
            <a class="conteudo-card-link" href="#conteudo-01" aria-label="Abrir: Como montar um prato equilibrado">
                <img class="conteudo-capa-img" src="<?= asset('img/01-prato-equilibrado.png') ?>" alt="Prato equilibrado">
                <div class="conteudo-card-body">
                    <span class="conteudo-tag">Artigo</span>
                    <h2>COMO MONTAR UM PRATO EQUILIBRADO</h2>
                    <p>Metade vegetais, um quarto proteína, um quarto carboidrato: o método do prato simplifica qualquer refeição.</p>
                </div>
            </a>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-01'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </article>

        <article class="conteudo-card" data-category="artigo">
            <a class="conteudo-card-link" href="#conteudo-02" aria-label="Abrir: Por que comer de 3 em 3 horas não é regra">
                <img class="conteudo-capa-img" src="<?= asset('img/02-rotina-refeicoes.png') ?>" alt="Alimentos para a rotina de refeições">
                <div class="conteudo-card-body">
                    <span class="conteudo-tag">Artigo</span>
                    <h2>POR QUE COMER DE 3 EM 3 HORAS NÃO É REGRA</h2>
                    <p>O que importa é a qualidade e a quantidade total do dia, respeitando sua fome e sua rotina.</p>
                </div>
            </a>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-02'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </article>

        <article class="conteudo-card" data-category="artigo">
            <a class="conteudo-card-link" href="#conteudo-03" aria-label="Abrir: Entendendo o IMC">
                <img class="conteudo-capa-img" src="<?= asset('img/03-imc.png') ?>" alt="Ilustração sobre o IMC">
                <div class="conteudo-card-body">
                    <span class="conteudo-tag">Artigo</span>
                    <h2>ENTENDENDO O IMC</h2>
                    <p>O Índice de Massa Corporal é um ponto de partida, não um diagnóstico.</p>
                </div>
            </a>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-03'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </article>

        <article class="conteudo-card" data-category="dica">
            <a class="conteudo-card-link" href="#conteudo-04" aria-label="Abrir: Hidrate-se antes de sentir sede">
                <img class="conteudo-capa-img conteudo-capa-dica" src="<?= asset('img/04-hidratacao.png') ?>" alt="Dica de hidratação">
                <div class="conteudo-card-body">
                    <span class="conteudo-tag">Dica</span>
                    <h2>HIDRATE-SE ANTES DE SENTIR SEDE</h2>
                    <p>Deixe água por perto e beba ao longo do dia, acompanhando sua sede e sua rotina.</p>
                </div>
            </a>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-04'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </article>

        <article class="conteudo-card" data-category="dica">
            <a class="conteudo-card-link" href="#conteudo-05" aria-label="Abrir: Planeje as compras da semana">
                <img class="conteudo-capa-img conteudo-capa-dica" src="<?= asset('img/05-compras-semana.png') ?>" alt="Planejamento das compras da semana">
                <div class="conteudo-card-body">
                    <span class="conteudo-tag">Dica</span>
                    <h2>PLANEJE AS COMPRAS DA SEMANA</h2>
                    <p>Uma lista feita com calma facilita escolhas variadas e ajuda a organizar as refeições.</p>
                </div>
            </a>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-05'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </article>

        <article class="conteudo-card" data-category="dica">
            <a class="conteudo-card-link" href="#conteudo-06" aria-label="Abrir: Leia o rótulo dos alimentos">
                <img class="conteudo-capa-img conteudo-capa-dica" src="<?= asset('img/06-rotulo-alimentos_v2.png') ?>" alt="Leitura do rótulo de alimentos">
                <div class="conteudo-card-body">
                    <span class="conteudo-tag">Dica</span>
                    <h2>LEIA O RÓTULO DOS ALIMENTOS</h2>
                    <p>Os ingredientes aparecem em ordem de quantidade: os primeiros são os que mais pesam.</p>
                </div>
            </a>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-06'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </article>
    </div>

    <p class="conteudos-vazio">Ainda não há vídeos publicados.</p>

    <div class="conteudo-modal" id="conteudo-01" role="dialog" tabindex="-1" aria-modal="true" aria-labelledby="conteudo-titulo-01">
        <a class="conteudo-modal-fundo" tabindex="-1" href="#conteudos" aria-label="Fechar conteúdo"></a>
        <div class="conteudo-modal-painel">
            <a class="conteudo-modal-fechar" href="#conteudos" aria-label="Fechar conteúdo">×</a>
            <span class="conteudo-modal-tipo">ARTIGO</span>
            <h2 id="conteudo-titulo-01">COMO MONTAR UM PRATO EQUILIBRADO</h2>
            <?php if ($message !== ''): ?><p role="status" class="conteudo-favorite-message"><?= e($message) ?></p><?php endif; ?>
            <p class="conteudo-modal-resumo">Metade vegetais, um quarto proteína, um quarto carboidrato: o método do prato simplifica qualquer refeição.</p>
            <div class="conteudo-modal-texto">
                <p>Divida o prato em partes. Metade pode ter legumes e verduras variados, de preferência com cores diferentes. Um quarto fica para uma fonte de proteína, como feijão, ovos, frango, peixe ou tofu.</p>
                <p>O outro quarto pode incluir alimentos como arroz, milho, batata ou mandioca. As proporções são apenas uma referência visual: suas necessidades variam, e não existe um único prato ideal para todo mundo.</p>
            </div>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-01'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </div>
    </div>

    <div class="conteudo-modal" id="conteudo-02" role="dialog" tabindex="-1" aria-modal="true" aria-labelledby="conteudo-titulo-02">
        <a class="conteudo-modal-fundo" tabindex="-1" href="#conteudos" aria-label="Fechar conteúdo"></a>
        <div class="conteudo-modal-painel">
            <a class="conteudo-modal-fechar" href="#conteudos" aria-label="Fechar conteúdo">×</a>
            <span class="conteudo-modal-tipo">ARTIGO</span>
            <h2 id="conteudo-titulo-02">POR QUE COMER DE 3 EM 3 HORAS NÃO É REGRA</h2>
            <?php if ($message !== ''): ?><p role="status" class="conteudo-favorite-message"><?= e($message) ?></p><?php endif; ?>
            <p class="conteudo-modal-resumo">O que importa é a qualidade e a quantidade total do dia, respeitando sua fome e sua rotina.</p>
            <div class="conteudo-modal-texto">
                <p>Não há um intervalo único entre refeições que funcione para todas as pessoas. Horários, rotina, preferências, fome e necessidades individuais podem mudar a frequência mais confortável.</p>
                <p>Procure perceber seus sinais de fome e saciedade e manter refeições variadas ao longo do dia. Se tiver dúvidas sobre sua rotina alimentar, converse com um nutricionista.</p>
            </div>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-02'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </div>
    </div>

    <div class="conteudo-modal" id="conteudo-03" role="dialog" tabindex="-1" aria-modal="true" aria-labelledby="conteudo-titulo-03">
        <a class="conteudo-modal-fundo" tabindex="-1" href="#conteudos" aria-label="Fechar conteúdo"></a>
        <div class="conteudo-modal-painel">
            <a class="conteudo-modal-fechar" href="#conteudos" aria-label="Fechar conteúdo">×</a>
            <span class="conteudo-modal-tipo">ARTIGO</span>
            <h2 id="conteudo-titulo-03">ENTENDENDO O IMC</h2>
            <?php if ($message !== ''): ?><p role="status" class="conteudo-favorite-message"><?= e($message) ?></p><?php endif; ?>
            <p class="conteudo-modal-resumo">O Índice de Massa Corporal é um ponto de partida, não um diagnóstico.</p>
            <div class="conteudo-modal-texto">
                <p>O IMC é calculado dividindo o peso, em quilogramas, pela altura, em metros, ao quadrado. É uma medida geral usada como referência em alguns contextos.</p>
                <p>Ele não considera todos os aspectos da saúde e não deve ser usado sozinho para avaliar uma pessoa. Para interpretar medidas e cuidar da saúde, procure orientação de um profissional.</p>
            </div>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-03'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </div>
    </div>

    <div class="conteudo-modal" id="conteudo-04" role="dialog" tabindex="-1" aria-modal="true" aria-labelledby="conteudo-titulo-04">
        <a class="conteudo-modal-fundo" tabindex="-1" href="#conteudos" aria-label="Fechar conteúdo"></a>
        <div class="conteudo-modal-painel">
            <a class="conteudo-modal-fechar" href="#conteudos" aria-label="Fechar conteúdo">×</a>
            <span class="conteudo-modal-tipo">DICA</span>
            <h2 id="conteudo-titulo-04">HIDRATE-SE ANTES DE SENTIR SEDE</h2>
            <?php if ($message !== ''): ?><p role="status" class="conteudo-favorite-message"><?= e($message) ?></p><?php endif; ?>
            <p class="conteudo-modal-resumo">Deixe água por perto e beba ao longo do dia, acompanhando sua sede e sua rotina.</p>
            <div class="conteudo-modal-texto">
                <p>Manter água por perto pode ajudar a lembrar de beber ao longo do dia. A necessidade varia conforme clima, atividade física, alimentação e características de cada pessoa.</p>
                <p>Não é preciso seguir uma quantidade fixa baseada no peso: observe sua sede e converse com um profissional de saúde se tiver dúvidas ou alguma orientação específica.</p>
            </div>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-04'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </div>
    </div>

    <div class="conteudo-modal" id="conteudo-05" role="dialog" tabindex="-1" aria-modal="true" aria-labelledby="conteudo-titulo-05">
        <a class="conteudo-modal-fundo" tabindex="-1" href="#conteudos" aria-label="Fechar conteúdo"></a>
        <div class="conteudo-modal-painel">
            <a class="conteudo-modal-fechar" href="#conteudos" aria-label="Fechar conteúdo">×</a>
            <span class="conteudo-modal-tipo">DICA</span>
            <h2 id="conteudo-titulo-05">PLANEJE AS COMPRAS DA SEMANA</h2>
            <?php if ($message !== ''): ?><p role="status" class="conteudo-favorite-message"><?= e($message) ?></p><?php endif; ?>
            <p class="conteudo-modal-resumo">Uma lista feita com calma facilita escolhas variadas e ajuda a organizar as refeições.</p>
            <div class="conteudo-modal-texto">
                <p>Antes de ir às compras, confira o que já tem em casa e anote alguns alimentos que gostaria de incluir. Uma lista flexível pode facilitar a organização e reduzir esquecimentos.</p>
                <p>Considere sua rotina, seu orçamento e os alimentos disponíveis na sua região. Planejar é uma ajuda, não uma obrigação: você pode adaptar a lista conforme precisar.</p>
            </div>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-05'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </div>
    </div>

    <div class="conteudo-modal" id="conteudo-06" role="dialog" tabindex="-1" aria-modal="true" aria-labelledby="conteudo-titulo-06">
        <a class="conteudo-modal-fundo" tabindex="-1" href="#conteudos" aria-label="Fechar conteúdo"></a>
        <div class="conteudo-modal-painel">
            <a class="conteudo-modal-fechar" href="#conteudos" aria-label="Fechar conteúdo">×</a>
            <span class="conteudo-modal-tipo">DICA</span>
            <h2 id="conteudo-titulo-06">LEIA O RÓTULO DOS ALIMENTOS</h2>
            <?php if ($message !== ''): ?><p role="status" class="conteudo-favorite-message"><?= e($message) ?></p><?php endif; ?>
            <p class="conteudo-modal-resumo">Os ingredientes aparecem em ordem de quantidade: os primeiros são os que mais pesam.</p>
            <div class="conteudo-modal-texto">
                <p>A lista de ingredientes aparece em ordem decrescente de quantidade. Observar os primeiros itens pode ajudar a entender melhor a composição do produto.</p>
                <p>Use essa informação junto com a tabela nutricional e considere o alimento no contexto das suas refeições. Se precisar de ajuda para interpretar rótulos, um nutricionista pode orientar você.</p>
            </div>
            <?php if ($favoritesReady):
                $type = 'artigo'; $key = 'conteudo-06'; $origin = 'conteudos'; $saved = !empty($savedFavorites[$type][$key]);
                require __DIR__ . '/rotina/favorite-button.php';
            endif; ?>
        </div>
    </div>
</section>
