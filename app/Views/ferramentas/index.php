<section class="tools-page">
    <div class="tools-container">
        <header class="tools-header">
            <div>
                <p class="eyebrow">CUIDADO EM PR&Aacute;TICA</p>
                <h1>Ferramentas NutriUp</h1>
            </div>
            <p class="tools-intro">Pequenos passos para uma alimenta&ccedil;&atilde;o mais equilibrada e uma rotina mais saud&aacute;vel.</p>
        </header>

        <div class="tools-grid">
            <article class="tool-card">
                <div class="tool-icon"><?= nutri_icon('scale') ?></div>
                <p class="tool-category">SEU CORPO</p>
                <h2>Calculadora de IMC</h2>
                <p>Um primeiro olhar para a rela&ccedil;&atilde;o entre seu peso e sua altura.</p>
                <a href="<?= url('ferramentas/imc') ?>" class="tool-link"><span>Calcular meu IMC</span><span class="arrow" aria-hidden="true">&#8599;</span></a>
            </article>

            <article class="tool-card">
                <div class="tool-icon"><?= nutri_icon('water') ?></div>
                <p class="tool-category">HIDRATA&Ccedil;&Atilde;O</p>
                <h2>Hidratação</h2>
                <p>Descubra sua meta di&aacute;ria e acompanhe cada copo de &aacute;gua.</p>
                <a href="<?= url('ferramentas/agua') ?>" class="tool-link"><span>Ver minha meta</span><span class="arrow" aria-hidden="true">&#8599;</span></a>
            </article>

            <article class="tool-card">
                <div class="tool-icon"><?= nutri_icon('chef') ?></div>
                <p class="tool-category">ALIMENTA&Ccedil;&Atilde;O</p>
                <h2>Monte seu prato</h2>
                <p>Combine vegetais, prote&iacute;nas e carboidratos em um prato equilibrado.</p>
                <a href="<?= url('ferramentas/prato') ?>" class="tool-link"><span>Montar meu prato</span><span class="arrow" aria-hidden="true">&#8599;</span></a>
            </article>

            <article class="tool-card">
                <div class="tool-icon"><?= nutri_icon('help') ?></div>
                <p class="tool-category">CONHECIMENTO</p>
                <h2>Quiz nutricional</h2>
                <p>Teste seus conhecimentos em cinco perguntas sobre alimenta&ccedil;&atilde;o.</p>
                <a href="<?= url('ferramentas/quiz') ?>" class="tool-link"><span>Come&ccedil;ar o quiz</span><span class="arrow" aria-hidden="true">&#8599;</span></a>
            </article>

            <article class="tool-card">
                <div class="tool-icon"><?= nutri_icon('check') ?></div>
                <p class="tool-category">SUA ROTINA</p>
                <h2>Checklist de hábitos</h2>
                <p>Cada pequena conquista conta. Marque os h&aacute;bitos saud&aacute;veis de hoje.</p>
                <a href="<?= url('ferramentas/checklist') ?>" class="tool-link"><span>Marcar meus h&aacute;bitos</span><span class="arrow" aria-hidden="true">&#8599;</span></a>
            </article>
        </div>
    </div>
</section>
