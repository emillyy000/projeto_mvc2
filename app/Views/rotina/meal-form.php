<?php use App\Models\Wellness; ?>
<form class="rotina-form" method="post" action="<?= e(routine_url('diario', ['data' => $date])) ?>#refeicao">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <label>Data da refeição <input type="date" name="meal_date" value="<?= e($form['meal_date']) ?>" max="<?= e($today->format('Y-m-d')) ?>" required></label>
    <label>Categoria
        <select name="category" required><option value="">Selecione</option>
        <?php foreach (Wellness::MEALS as $value => $category): ?>
            <option value="<?= e($value) ?>" <?= $form['category'] === $value ? 'selected' : '' ?>><?= e($category) ?></option>
        <?php endforeach; ?>
        </select>
    </label>
    <label>Alimentos <textarea name="foods" rows="4" maxlength="2000" required><?= e($form['foods']) ?></textarea></label>
    <label>Quantidades ou observações (opcional) <textarea name="notes" rows="3" maxlength="1000"><?= e($form['notes']) ?></textarea></label>
    <div class="rotina-actions">
        <button class="rotina-button" name="acao" value="salvar">Salvar refeição</button>
        <?php if ($id): ?><a href="<?= e(routine_url('diario', ['data' => $date])) ?>">Cancelar edição</a><?php endif; ?>
    </div>
</form>
