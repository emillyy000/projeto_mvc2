<section class="plate-page">
    <div class="plate-container">
        <div class="plate-heading">
            <a class="tool-back text-link" href="<?= e(url('ferramentas')) ?>"><?= nutri_icon('back') ?> Ferramentas</a>
            <span class="icon-tile tool-heading-icon"><?= nutri_icon('chef') ?></span>
            <span class="plate-eyebrow">PRATIQUE</span>
            <h1>Monte seu prato</h1>
            <p>Metade vegetais, um quarto prote&iacute;na, um quarto carboidrato.</p>
        </div>

        <div class="plate-groups">
            <section class="plate-group" aria-labelledby="plate-vegetables-title">
                <h2 id="plate-vegetables-title">VEGETAIS</h2>
                <p class="plate-portion">&frac12; do prato</p>
                <div class="plate-options">
                    <button type="button" class="plate-option" aria-pressed="false">Alface</button>
                    <button type="button" class="plate-option" aria-pressed="false">Br&oacute;colis</button>
                    <button type="button" class="plate-option" aria-pressed="false">Cenoura</button>
                    <button type="button" class="plate-option" aria-pressed="false">Tomate</button>
                    <button type="button" class="plate-option" aria-pressed="false">Abobrinha</button>
                </div>
            </section>

            <section class="plate-group" aria-labelledby="plate-proteins-title">
                <h2 id="plate-proteins-title">PROTE&Iacute;NAS</h2>
                <p class="plate-portion">&frac14; do prato</p>
                <div class="plate-options">
                    <button type="button" class="plate-option" aria-pressed="false">Frango</button>
                    <button type="button" class="plate-option" aria-pressed="false">Ovo</button>
                    <button type="button" class="plate-option" aria-pressed="false">Feij&atilde;o</button>
                    <button type="button" class="plate-option" aria-pressed="false">Peixe</button>
                    <button type="button" class="plate-option" aria-pressed="false">Lentilha</button>
                </div>
            </section>

            <section class="plate-group" aria-labelledby="plate-carbs-title">
                <h2 id="plate-carbs-title">CARBOIDRATOS</h2>
                <p class="plate-portion">&frac14; do prato</p>
                <div class="plate-options">
                    <button type="button" class="plate-option" aria-pressed="false">Arroz</button>
                    <button type="button" class="plate-option" aria-pressed="false">Batata</button>
                    <button type="button" class="plate-option" aria-pressed="false">Mandioca</button>
                    <button type="button" class="plate-option" aria-pressed="false">Macarr&atilde;o</button>
                    <button type="button" class="plate-option" aria-pressed="false">Quinoa</button>
                </div>
            </section>
        </div>

        <p class="plate-guide" id="plate-guide" aria-live="polite">Escolha pelo menos 2 vegetais, 1 prote&iacute;na e 1 carboidrato.</p>
    </div>
</section>
