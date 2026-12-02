(() => {
  const calendar = document.querySelector('.calendario-page');
  if (!calendar || !window.fetch) return;

  const forms = [...calendar.querySelectorAll('.calendario-habit')];
  if (!forms.length) return;

  const selectedDay = calendar.querySelector('.calendario-day.selected');
  const dayLabel = calendar.querySelector('.wellness-day time').textContent;
  const daysTotal = calendar.querySelector('[data-wellness-stat="habitDays"]');
  const habitsTotal = calendar.querySelector('[data-wellness-stat="habitTotal"]');
  const status = calendar.querySelector('[data-habit-status]');
  const error = calendar.querySelector('[data-habit-error]');
  const [checkIcon, waterIcon] = calendar.querySelector('[data-calendar-icons]').content.children;
  let saves = Promise.resolve();

  function renderHabits(result) {
    for (const form of forms) {
      const done = result.selectedHabits.includes(Number(form.elements.habito.value));
      const button = form.elements.acao;
      button.setAttribute('aria-pressed', String(done));
      form.elements.concluido.value = done ? '0' : '1';
      const mark = button.querySelector('.calendar-habit-mark');
      mark.replaceChildren(...(done ? [checkIcon.cloneNode(true)] : []));
    }

    daysTotal.textContent = result.habitDays;
    habitsTotal.textContent = result.habitTotal;
    selectedDay.setAttribute('aria-label', `${dayLabel}, ${result.dayCount} hábitos concluídos, ${result.dayCups} copos, selecionado`);
    selectedDay.querySelector('.calendar-marks')?.remove();
    if (result.dayCount || result.dayCups) {
      const marks = document.createElement('span');
      marks.className = 'calendar-marks';
      marks.setAttribute('aria-hidden', 'true');
      if (result.dayCount) marks.append(checkIcon.cloneNode(true));
      if (result.dayCups) marks.append(waterIcon.cloneNode(true));
      selectedDay.append(marks);
    }
  }

  for (const form of forms) {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const button = form.elements.acao;
      if (button.hasAttribute('aria-disabled')) return;

      const fields = new FormData(form);
      fields.set(button.name, button.value);
      const name = button.textContent.trim();
      button.setAttribute('aria-disabled', 'true');
      button.setAttribute('aria-busy', 'true');

      // Save in order so an older response cannot overwrite a newer summary.
      saves = saves.then(async () => {
        error.hidden = true;
        status.textContent = '';
        try {
          const response = await fetch(form.action, {
            method: 'POST', body: fields, credentials: 'same-origin', headers: { Accept: 'application/json' }
          });
          if (!response.ok || response.redirected) throw new Error('Habit save failed');
          renderHabits(await response.json());
          const done = button.getAttribute('aria-pressed') === 'true';
          status.textContent = done ? `${name}: hábito marcado.` : `${name}: hábito desmarcado.`;
        } catch {
          error.textContent = `Não foi possível salvar “${name}”. Tente novamente.`;
          error.hidden = false;
          status.textContent = error.textContent;
        } finally {
          button.removeAttribute('aria-busy');
          button.removeAttribute('aria-disabled');
        }
      });
    });
  }
})();
