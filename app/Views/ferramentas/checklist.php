<section class="habit-page">
    <div class="habit-container">
        <div class="habit-heading">
            <a class="tool-back text-link" href="<?= e(url('ferramentas')) ?>"><?= nutri_icon('back') ?> Ferramentas</a>
            <span class="icon-tile tool-heading-icon"><?= nutri_icon('check') ?></span>
            <span class="habit-eyebrow">ACOMPANHE</span>
            <h1>Checklist de hábitos</h1>
            <p>Marque o que voc&ecirc; j&aacute; fez hoje.</p>
        </div>

        <div class="habit-card">
            <div class="habit-progress">
                <progress id="habit-progress" max="100" value="0" aria-label="Progresso dos hábitos de hoje"></progress>
            </div>
            <p class="habit-progress-label" id="habit-progress-label" aria-live="polite">0% do dia conclu&iacute;do</p>

            <div class="habit-list" id="habit-list" data-day="<?= e(routine_today()->format('Y-m-d')) ?>">
                <label class="habit-item">
                    <input type="checkbox" data-habit="breakfast">
                    <span class="habit-check" aria-hidden="true"></span>
                    <span class="habit-text">Tomei caf&eacute; da manh&atilde;</span>
                </label>
                <label class="habit-item">
                    <input type="checkbox" data-habit="fruit">
                    <span class="habit-check" aria-hidden="true"></span>
                    <span class="habit-text">Comi pelo menos 1 fruta</span>
                </label>
                <label class="habit-item">
                    <input type="checkbox" data-habit="water">
                    <span class="habit-check" aria-hidden="true"></span>
                    <span class="habit-text">Bebi &aacute;gua ao longo do dia</span>
                </label>
                <label class="habit-item">
                    <input type="checkbox" data-habit="vegetables">
                    <span class="habit-check" aria-hidden="true"></span>
                    <span class="habit-text">Comi vegetais no almo&ccedil;o</span>
                </label>
                <label class="habit-item">
                    <input type="checkbox" data-habit="variety">
                    <span class="habit-check" aria-hidden="true"></span>
                    <span class="habit-text">Escolhi alimentos variados</span>
                </label>
                <label class="habit-item">
                    <input type="checkbox" data-habit="movement">
                    <span class="habit-check" aria-hidden="true"></span>
                    <span class="habit-text">Me movimentei um pouco</span>
                </label>
                <label class="habit-item">
                    <input type="checkbox" data-habit="rest">
                    <span class="habit-check" aria-hidden="true"></span>
                    <span class="habit-text">Tive um tempo para descansar</span>
                </label>
            </div>
            <p class="habit-note">Esta lista fica neste navegador. Para guardar hábitos na sua conta, <a href="<?= e(url('calendario')) ?>">use o calendário</a>.</p>
        </div>
    </div>
</section>
