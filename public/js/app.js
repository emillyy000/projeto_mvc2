// Lembretes em abas abertas do NutriUp.
document.addEventListener("DOMContentLoaded", function () {
  const alerts = document.querySelector("[data-reminders-url]");
  if (!alerts) return;

  const permissionButton = document.getElementById("enable-notifications");
  const permissionStatus = document.getElementById("notification-status");
  const notifications = window.isSecureContext && "Notification" in window;
  const schedule = new Intl.DateTimeFormat("en-CA", {
    timeZone: "America/Bahia", year: "numeric", month: "2-digit",
    day: "2-digit", hour: "2-digit", minute: "2-digit", hourCycle: "h23"
  });
  const routes = { agua: "ferramentas/agua", refeicao: "diario", habitos: "calendario", personalizado: "lembretes" };
  const seenHere = new Set();
  let pending = false;
  let signedOut = false;

  function updatePermission() {
    if (!permissionButton || !permissionStatus) return;
    permissionButton.hidden = !notifications || Notification.permission !== "default";
    permissionStatus.textContent = !notifications
      ? "Este navegador oferece apenas os alertas dentro do NutriUp."
      : {
          granted: "Notificações do navegador ativadas.",
          denied: "Permissão bloqueada nas configurações do navegador. Os alertas dentro do NutriUp continuam ativos.",
          default: "Os alertas dentro do NutriUp já estão ativos."
        }[Notification.permission];
  }

  if (permissionButton && notifications) {
    permissionButton.addEventListener("click", async function () {
      try {
        await Notification.requestPermission();
      } catch {
        permissionStatus.textContent = "Não foi possível solicitar a permissão agora.";
        return;
      }
      updatePermission();
    });
  }
  updatePermission();

  function showReminder(reminder) {
    const alert = document.createElement("article");
    const heading = document.createElement("strong");
    const link = document.createElement("a");
    const close = document.createElement("button");
    heading.textContent = reminder.title;
    link.textContent = "Abrir na minha rotina";
    link.href = new URL("../" + routes[reminder.category], new URL(alerts.dataset.remindersUrl, location.origin));
    close.type = "button";
    close.textContent = "Dispensar";
    close.addEventListener("click", function () { alert.remove(); });
    alert.append(heading, link, close);
    alerts.prepend(alert);
    if (notifications && Notification.permission === "granted") {
      try {
        const notice = new Notification("NutriUp · Lembrete", { body: reminder.title, tag: String(reminder.id) });
        notice.onclick = function () { window.focus(); notice.close(); };
      } catch {
        // Em navegadores sem suporte ao construtor, o alerta na página continua disponível.
      }
    }
  }

  async function checkReminders() {
    if (pending || signedOut) return;
    pending = true;
    try {
      const response = await fetch(alerts.dataset.remindersUrl, { cache: "no-store", credentials: "same-origin" });
      if (response.status === 401) signedOut = true;
      if (!response.ok) return;
      const data = await response.json();
      const parts = Object.fromEntries(schedule.formatToParts(new Date()).map(part => [part.type, part.value]));
      const date = parts.year + "-" + parts.month + "-" + parts.day;
      const time = parts.hour + ":" + parts.minute;
      const weekday = (new Date(date + "T00:00:00Z").getUTCDay() + 6) % 7;
      const storageKey = "nutriup-reminders-" + data.account;
      let stored = {};
      try { stored = JSON.parse(localStorage.getItem(storageKey) || "{}"); } catch { /* Aba privada. */ }
      if (!stored || typeof stored !== "object") stored = {};
      for (const reminder of data.reminders) {
        const key = reminder.id + ":" + date + ":" + time;
        if (reminder.time !== time || !(reminder.days & (1 << weekday)) || seenHere.has(key) || stored[key]) continue;
        seenHere.add(key);
        stored[key] = true;
        const recent = Object.fromEntries(Object.entries(stored).filter(([id]) => id.includes(":" + date + ":")));
        try { localStorage.setItem(storageKey, JSON.stringify(recent)); } catch { /* Sem armazenamento compartilhado. */ }
        showReminder(reminder);
      }
    } catch {
      // A próxima consulta recupera falhas temporárias de rede.
    } finally {
      pending = false;
    }
  }

  checkReminders();
  window.setInterval(checkReminders, 30000);
  document.addEventListener("visibilitychange", function () {
    if (!document.hidden) checkReminders();
  });
});

// Mantém o foco nos detalhes dos artigos, inclusive nos links salvos.
document.addEventListener("DOMContentLoaded", function () {
  const contents = document.querySelector(".conteudos-page");
  if (!contents) return;
  let dialog = null;

  function showArticle() {
    const target = document.getElementById(location.hash.slice(1));
    const previous = dialog;
    dialog = target?.classList.contains("conteudo-modal") ? target : null;
    if (dialog) {
      const opened = dialog;
      requestAnimationFrame(() => requestAnimationFrame(() => {
        if (dialog === opened) opened.querySelector(".conteudo-modal-fechar").focus({ preventScroll: true });
      }));
    } else if (previous) {
      const origin = contents.querySelector('.conteudo-card-link[href="#' + previous.id + '"]');
      const fallback = contents.querySelector(".filtro-radio:checked");
      (origin?.getClientRects().length ? origin : fallback)?.focus({ preventScroll: true });
    }
  }
  showArticle();
  window.addEventListener("load", showArticle, { once: true });
  window.addEventListener("hashchange", showArticle);
  document.addEventListener("keydown", function (event) {
    if (!dialog) return;
    if (event.key === "Escape") {
      location.hash = "conteudos";
    }
    if (event.key !== "Tab") return;
    const controls = [...dialog.querySelectorAll('a[href]:not([tabindex="-1"]), button')];
    const first = controls[0];
    const last = controls[controls.length - 1];
    const active = document.activeElement;
    if (active === dialog || !dialog.contains(active) || (event.shiftKey ? active === first : active === last)) {
      event.preventDefault();
      (event.shiftKey ? last : first).focus();
    }
  });
});

// Navegação, estados de formulário e controles de conta.
document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.querySelector("[data-menu-toggle]");
  const sidebar = document.getElementById("menu-site");
  const narrow = matchMedia("(max-width: 930px)");

  if (toggle && sidebar) {
    const label = toggle.querySelector(".sr-only");
    function showMenu(open) {
      sidebar.toggleAttribute("data-open", open && narrow.matches);
      sidebar.inert = narrow.matches && !open;
      toggle.setAttribute("aria-expanded", String(open && narrow.matches));
      label.textContent = open ? "Fechar menu" : "Abrir menu";
    }
    document.body.classList.add("enhanced-nav");
    toggle.hidden = false;
    showMenu(false);
    narrow.addEventListener("change", () => showMenu(false));
    toggle.addEventListener("click", () => {
      const open = toggle.getAttribute("aria-expanded") === "false";
      showMenu(open);
      if (open) (sidebar.querySelector('a[aria-current="page"]') || sidebar.querySelector(".site-links a"))?.focus({ preventScroll: true });
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && toggle.getAttribute("aria-expanded") === "true") {
        showMenu(false);
        toggle.focus();
      }
    });
  }

  for (const input of document.querySelectorAll("[data-password]")) {
    const wrapper = document.createElement("span");
    const button = document.createElement("button");
    wrapper.className = "password-field";
    button.className = "password-toggle";
    button.type = "button";
    button.textContent = "Mostrar";
    button.setAttribute("aria-label", "Mostrar senha");
    input.before(wrapper);
    wrapper.append(input, button);
    button.addEventListener("click", () => {
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      button.textContent = show ? "Ocultar" : "Mostrar";
      button.setAttribute("aria-label", show ? "Ocultar senha" : "Mostrar senha");
    });
  }

  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (event.defaultPrevented || !form.matches("form") || form.classList.contains("favorite-form")) return;
    if (form.hasAttribute("data-submitting")) {
      event.preventDefault();
      return;
    }
    if (event.submitter) {
      form.setAttribute("data-submitting", "");
      form.setAttribute("aria-busy", "true");
      event.submitter.setAttribute("data-busy-button", "");
    }
  });

  window.addEventListener("pageshow", () => {
    document.querySelectorAll("[data-submitting], [data-busy-button]").forEach((element) => {
      element.removeAttribute("data-submitting");
      element.removeAttribute("data-busy-button");
      element.removeAttribute("aria-busy");
    });
  });
});

// Gráficos de evolução: navegação sem recarregar, barras consultáveis e seletor de dia.
document.addEventListener("DOMContentLoaded", function () {
  for (const chart of document.querySelectorAll("[data-progress]")) {
    const links = [...chart.querySelectorAll("[data-chart-period], [data-chart-metric]")];
    const panels = [...chart.querySelectorAll("[data-chart-panel]")];

    function selectDay(panel, index) {
      const point = panel.querySelector('[data-chart-point="' + Number(index) + '"]');
      const output = panel.querySelector("[data-chart-output]");
      if (!point || !output) return;
      panel.querySelector("[data-selected-point]")?.removeAttribute("data-selected-point");
      point.setAttribute("data-selected-point", "");
      panel.querySelector("[data-chart-slider]").value = index;
      output.textContent = point.dataset.date + " · " + point.dataset.value + " — " + output.dataset.unit;
    }

    function show(period, metric) {
      chart.dataset.period = period;
      chart.dataset.metric = metric;
      for (const panel of panels) {
        panel.hidden = panel.dataset.chartPanel !== metric + "-" + period;
      }
      for (const link of links) {
        const linkPeriod = link.dataset.chartPeriod || period;
        const linkMetric = link.dataset.chartMetric || metric;
        if (linkPeriod === period && linkMetric === metric) link.setAttribute("aria-current", "true");
        else link.removeAttribute("aria-current");
        const href = new URL(link.href);
        href.searchParams.set("periodo", linkPeriod);
        href.searchParams.set("metrica", linkMetric);
        link.href = href;
      }
    }

    for (const panel of panels) {
      const slider = panel.querySelector("[data-chart-slider]");
      if (!slider) continue;
      panel.querySelector(".chart-inspect").hidden = false;
      slider.addEventListener("input", () => selectDay(panel, slider.value));
      panel.querySelector(".chart-columns").addEventListener("pointerover", (event) => {
        const point = event.target.closest("[data-chart-point]");
        if (point && event.pointerType !== "touch") selectDay(panel, point.dataset.chartPoint);
      });
      panel.querySelector(".chart-columns").addEventListener("click", (event) => {
        const point = event.target.closest("[data-chart-point]");
        if (point) selectDay(panel, point.dataset.chartPoint);
      });
      selectDay(panel, slider.value);
    }

    for (const link of links) {
      link.addEventListener("click", (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        const href = new URL(link.href);
        href.hash = location.hash;
        show(link.dataset.chartPeriod || chart.dataset.period, link.dataset.chartMetric || chart.dataset.metric);
        history.replaceState(null, "", href);
      });
    }
  }
});

// Detalhes de receita e favoritos, compartilhando os formulários e a proteção CSRF.
document.addEventListener("DOMContentLoaded", function () {
  const dialog = document.querySelector("[data-recipe-dialog]");
  const templates = [...document.querySelectorAll("[data-recipe-template]")];
  const reducedMotion = matchMedia("(prefers-reduced-motion: reduce)");
  const closeButton = dialog?.querySelector("[data-recipe-close]");
  let opener;
  let startedOnBackdrop = false;
  const pending = new Set();

  function afterMotion(element, action) {
    if (!reducedMotion.matches && typeof element.getAnimations === "function") {
      const animations = element.getAnimations();
      if (animations.length) {
        Promise.allSettled(animations.map((animation) => animation.finished)).then(action);
        return;
      }
    }
    action();
  }

  function closeRecipe() {
    if (!dialog.open || dialog.hasAttribute("data-closing")) return;
    dialog.setAttribute("data-closing", "");
    afterMotion(dialog, () => dialog.close());
  }

  if (dialog && typeof dialog.showModal === "function") {
    const target = dialog.querySelector("[data-recipe-content]");
    const notice = dialog.querySelector("[data-recipe-notice]");
    document.addEventListener("click", (event) => {
      const trigger = event.target.closest("a[data-recipe]");
      if (!trigger || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      const template = templates.find((element) => element.dataset.recipeTemplate === trigger.dataset.recipe);
      if (!template || dialog.open) return;
      event.preventDefault();
      opener = trigger.closest("article")?.querySelector(".recipe-trigger") ?? trigger;
      notice.textContent = "";
      target.replaceChildren(template.content.cloneNode(true));
      dialog.showModal();
      dialog.scrollTop = 0;
      closeButton.focus({ preventScroll: true });
    });
    closeButton.addEventListener("click", closeRecipe);
    dialog.addEventListener("cancel", (event) => { event.preventDefault(); closeRecipe(); });
    dialog.addEventListener("pointerdown", (event) => { startedOnBackdrop = event.target === dialog; });
    dialog.addEventListener("click", (event) => { if (startedOnBackdrop && event.target === dialog) closeRecipe(); });
    dialog.addEventListener("close", () => {
      dialog.removeAttribute("data-closing");
      target.replaceChildren();
      opener?.focus({ preventScroll: true });
    });
    dialog.addEventListener("keydown", (event) => {
      if (event.key !== "Tab") return;
      const controls = [...dialog.querySelectorAll("button:not(:disabled), a[href]")];
      const first = controls[0];
      const last = controls.at(-1);
      if (event.shiftKey ? document.activeElement === first : document.activeElement === last) {
        event.preventDefault();
        (event.shiftKey ? last : first)?.focus();
      }
    });
  }

  function announce(message, error = false) {
    if (dialog?.open) {
      const notice = dialog.querySelector("[data-recipe-notice]");
      notice.textContent = message;
      notice.toggleAttribute("data-error", error);
      return;
    }
    const host = document.querySelector("[data-toasts]");
    const toast = document.createElement("div");
    toast.className = "site-toast";
    toast.textContent = message;
    toast.toggleAttribute("data-error", error);
    host.replaceChildren(toast);
    window.setTimeout(() => toast.remove(), 4300);
  }

  function updateButton(form, saved) {
    const button = form.querySelector(".favorite-button");
    button.value = saved ? "remover" : "guardar";
    button.setAttribute("aria-pressed", String(saved));
    button.querySelector(".favorite-label").textContent = saved ? "Remover dos favoritos" : "Salvar nos favoritos";
  }

  document.addEventListener("submit", async (event) => {
    const form = event.target;
    if (!form.matches(".favorite-form") || typeof window.fetch !== "function") return;
    const button = event.submitter || form.querySelector(".favorite-button");
    const fields = new FormData(form);
    const item = fields.get("item");
    const type = fields.get("tipo");
    const key = type + ":" + item;
    fields.set("acao", button.value);
    event.preventDefault();
    if (pending.has(key)) return;
    pending.add(key);
    button.setAttribute("data-busy-button", "");
    button.setAttribute("aria-busy", "true");

    try {
      const response = await fetch(form.action, {
        method: "POST", body: fields, credentials: "same-origin", headers: { Accept: "application/json" }
      });
      if (response.redirected) {
        location.assign(response.url);
        return;
      }
      if (!response.ok) throw new Error();
      const result = await response.json();
      const forms = [...document.querySelectorAll(".favorite-form")];
      for (const template of templates) forms.push(...template.content.querySelectorAll(".favorite-form"));
      for (const other of forms) {
        if (other.elements.namedItem("item").value === item && other.elements.namedItem("tipo").value === type) updateButton(other, result.saved);
      }
      const card = form.closest("[data-favorites-grid] article");
      if (card && !result.saved) {
        card.classList.add("favorite-leaving");
        afterMotion(card, () => {
          const grid = card.parentElement;
          const wasFocused = card.contains(document.activeElement);
          card.remove();
          const empty = document.querySelector("[data-favorites-empty]");
          empty.hidden = Boolean(grid.firstElementChild);
          if (wasFocused) (grid.querySelector(".favorite-button") || empty).focus({ preventScroll: true });
        });
      }
      announce(result.message);
    } catch {
      announce("Não foi possível atualizar o favorito. Tente novamente.", true);
    } finally {
      pending.delete(key);
      button.removeAttribute("data-busy-button");
      button.removeAttribute("aria-busy");
    }
  });
});

// Ferramentas de uso imediato.
document.addEventListener("DOMContentLoaded", function () {
  const habits = document.getElementById("habit-list");
  if (habits) {
    const inputs = [...habits.querySelectorAll("[data-habit]")];
    const key = "nutriup-checklist:" + habits.dataset.day;
    let saved = [];
    try { saved = JSON.parse(localStorage.getItem(key) || "[]"); } catch { /* Armazenamento indisponível. */ }
    if (!Array.isArray(saved)) saved = [];
    inputs.forEach((input) => { input.checked = saved.includes(input.dataset.habit); });

    function refresh() {
      const selected = inputs.filter((input) => input.checked);
      const percent = Math.round(selected.length * 100 / inputs.length);
      const progress = document.getElementById("habit-progress");
      progress.value = percent;
      document.getElementById("habit-progress-label").textContent = selected.length + " de " + inputs.length + " hábitos marcados";
      try { localStorage.setItem(key, JSON.stringify(selected.map((input) => input.dataset.habit))); } catch { /* Sessão sem armazenamento. */ }
    }
    habits.addEventListener("change", refresh);
    refresh();
  }

  const plate = document.querySelector(".plate-groups");
  if (plate) {
    plate.addEventListener("click", (event) => {
      const option = event.target.closest(".plate-option");
      if (!option) return;
      option.setAttribute("aria-pressed", String(option.getAttribute("aria-pressed") === "false"));
      const counts = [...plate.querySelectorAll(".plate-group")].map((group) => group.querySelectorAll('[aria-pressed="true"]').length);
      const guide = document.getElementById("plate-guide");
      const done = counts[0] >= 2 && counts[1] >= 1 && counts[2] >= 1;
      guide.textContent = done ? "Prato montado! Você pode trocar os ingredientes quando quiser." : "Escolha pelo menos 2 vegetais, 1 proteína e 1 carboidrato.";
      guide.toggleAttribute("data-done", done);
    });
  }
});

// Painel: hidratação confirmada pelo servidor, gráfico acessível e carrossel.
document.addEventListener("DOMContentLoaded", function () {
  const dashboard = document.querySelector("[data-dashboard]");
  if (!dashboard) return;

  const feedback = dashboard.querySelector("[data-dashboard-feedback]");
  for (const form of dashboard.querySelectorAll("[data-water-form]")) {
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      const button = event.submitter || form.querySelector('button[name="acao"]');
      if (!button || button.disabled) return;
      button.disabled = true;
      button.setAttribute("aria-busy", "true");
      try {
        const fields = new FormData(form);
        fields.set("acao", button.value);
        const response = await fetch(form.action, {
          method: "POST", body: fields, credentials: "same-origin",
          headers: { Accept: "application/json" }
        });
        if (!response.ok) throw new Error("server");
        const result = await response.json();
        const count = Number(result.cups);
        if (!Number.isFinite(count) || count < 0) throw new Error("invalid");
        const goal = Number(dashboard.dataset.hydrationGoal) || 0;
        const ring = dashboard.querySelector('[data-ring="hydration"]');
        const label = dashboard.querySelector("[data-cup-count]");
        if (label) label.textContent = String(count);
        const heroCount = dashboard.querySelector("[data-dashboard-water-summary]");
        if (heroCount) heroCount.textContent = count + (count === 1 ? " copo de água" : " copos de água");
        if (ring) {
          const percent = goal ? Math.min(100, Math.round(count * 100 / goal)) : 0;
          ring.style.setProperty("--ring-progress", percent + "%");
          ring.setAttribute("aria-valuenow", String(count));
          ring.setAttribute("aria-valuemax", String(goal || 99));
          ring.setAttribute("aria-label", goal ? "Hidratação: " + count + " de " + goal + " copos" : count + " copos registrados");
        }
        const hydrationHeading = dashboard.querySelector(".hydration-copy h3");
        const hydrationText = dashboard.querySelector(".hydration-copy p");
        if (goal && hydrationHeading) hydrationHeading.textContent = Math.min(100, Math.round(count * 100 / goal)) + "% da referência";
        if (goal && hydrationText) hydrationText.textContent = count + " de " + goal + " copos · referência do app";
        feedback.removeAttribute("data-error");
        feedback.textContent = result.message || "Água registrada.";
      } catch {
        feedback.textContent = "Não foi possível registrar a água agora. Confira sua conexão e tente novamente.";
        feedback.setAttribute("data-error", "");
      } finally {
        button.disabled = false;
        button.removeAttribute("aria-busy");
        button.removeAttribute("data-busy-button");
        form.removeAttribute("aria-busy");
        form.removeAttribute("data-submitting");
      }
    });
  }

  const dataElement = dashboard.querySelector("[data-chart-data]");
  const svg = dashboard.querySelector("[data-dashboard-chart]");
  const tooltip = dashboard.querySelector("[data-chart-tooltip]");
  const summary = dashboard.querySelector("[data-chart-summary]");
  const textSummary = dashboard.querySelector("[data-chart-text-summary]");
  if (dataElement && svg) {
    let data = {};
    try { data = JSON.parse(dataElement.textContent); } catch { data = {}; }
    const metricButtons = [...dashboard.querySelectorAll("[data-chart-metric]")];
    const periodButtons = [...dashboard.querySelectorAll("[data-chart-period]")];
    let metric = metricButtons.find((button) => button.getAttribute("aria-pressed") === "true")?.dataset.chartMetric || metricButtons[0]?.dataset.chartMetric;
    let period = 7;
    const NS = "http://www.w3.org/2000/svg";
    const make = (name, attributes = {}) => {
      const node = document.createElementNS(NS, name);
      for (const [key, value] of Object.entries(attributes)) node.setAttribute(key, String(value));
      return node;
    };
    const hideTooltip = () => { if (tooltip) tooltip.hidden = true; };

    function renderChart() {
      if (!metric || !data[metric]) return;
      const item = data[metric];
      const points = item.days.slice(-period);
      const values = points.map((point) => Number(point.value) || 0);
      const maxValue = Math.max(1, ...values);
      const scaleMax = Math.ceil(maxValue / (maxValue <= 5 ? 1 : maxValue <= 20 ? 2 : 5)) * (maxValue <= 5 ? 1 : maxValue <= 20 ? 2 : 5);
      const left = 48, right = 16, top = 18, bottom = 34, width = 760 - left - right, height = 280 - top - bottom;
      const x = (index) => left + (points.length <= 1 ? width / 2 : index * width / (points.length - 1));
      const y = (value) => top + height - value / scaleMax * height;
      svg.replaceChildren();
      svg.setAttribute("aria-label", item.label + " nos últimos " + period + " dias");
      const defs = make("defs");
      const gradient = make("linearGradient", { id: "dashboard-chart-gradient", x1: "0", y1: "0", x2: "0", y2: "1" });
      gradient.append(make("stop", { offset: "0%", "stop-color": "#BD7D68", "stop-opacity": ".32" }));
      gradient.append(make("stop", { offset: "100%", "stop-color": "#F6DCCD", "stop-opacity": ".03" }));
      defs.append(gradient); svg.append(defs);

      for (let tick = 0; tick <= 4; tick++) {
        const value = scaleMax * tick / 4;
        const position = y(value);
        svg.append(make("line", { x1: left, y1: position, x2: 760 - right, y2: position, class: "chart-grid-line" }));
        const label = make("text", { x: left - 10, y: position + 4, "text-anchor": "end", class: "chart-axis-label" });
        label.textContent = String(Math.round(value)); svg.append(label);
      }
      const labelStep = period === 7 ? 1 : 5;
      points.forEach((point, index) => {
        if (index % labelStep !== 0 && index !== points.length - 1) return;
        const text = make("text", { x: x(index), y: 272, "text-anchor": "middle", class: "chart-axis-label" });
        text.textContent = point.label; svg.append(text);
      });

      const coords = points.map((point, index) => [x(index), y(Number(point.value) || 0)]);
      if (!values.some((value) => value > 0)) {
        const empty = make("text", { x: 380, y: 145, "text-anchor": "middle", class: "chart-axis-label" });
        empty.textContent = "Sem registros neste período"; svg.append(empty);
      } else {
        const linePath = coords.map(([px, py], index) => (index ? "L" : "M") + px + " " + py).join(" ");
        const area = linePath + " L " + coords.at(-1)[0] + " " + (top + height) + " L " + coords[0][0] + " " + (top + height) + " Z";
        svg.append(make("path", { d: area, class: "chart-area" }));
        svg.append(make("path", { d: linePath, class: "chart-line", pathLength: 1 }));
        coords.forEach(([px, py], index) => {
          const point = points[index];
          const circle = make("circle", { cx: px, cy: py, r: 4, class: "chart-point", tabindex: "0", role: "img", "aria-label": point.label + ": " + point.value + " " + item.unit.toLowerCase() });
          const show = () => {
            if (!tooltip) return;
            tooltip.textContent = point.label + " · " + point.value + " " + item.unit.toLowerCase();
            tooltip.hidden = false;
            const wrapper = svg.parentElement.getBoundingClientRect();
            const rect = circle.getBoundingClientRect();
            tooltip.style.left = (rect.left + rect.width / 2 - wrapper.left) + "px";
            tooltip.style.top = (rect.top - wrapper.top) + "px";
          };
          circle.addEventListener("pointerenter", show);
          circle.addEventListener("pointerleave", hideTooltip);
          circle.addEventListener("focus", show);
          circle.addEventListener("blur", hideTooltip);
          circle.addEventListener("click", show);
          svg.append(circle);
        });
      }

      const total = values.reduce((sum, value) => sum + value, 0);
      const daysWithRecords = values.filter((value) => value > 0).length;
      const periodText = period === 7 ? "últimos 7 dias" : "últimos 30 dias";
      const summaryText = total
        ? periodText + ": " + total + " " + item.unit.toLowerCase() + " registrados em " + daysWithRecords + (daysWithRecords === 1 ? " dia." : " dias.")
        : "Nenhum registro de " + item.label.toLowerCase() + " nos " + (period === 7 ? "últimos 7 dias." : "últimos 30 dias.");
      dashboard.querySelector("[data-chart-unit]").textContent = item.unit + " por dia";
      if (summary) summary.textContent = summaryText;
      if (textSummary) {
        textSummary.replaceChildren();
        points.forEach((point) => {
          const row = document.createElement("li");
          row.textContent = point.label + ": " + point.value + " " + item.unit.toLowerCase();
          textSummary.append(row);
        });
      }
    }

    metricButtons.forEach((button) => button.addEventListener("click", () => {
      metric = button.dataset.chartMetric;
      metricButtons.forEach((item) => item.setAttribute("aria-pressed", String(item === button)));
      renderChart();
    }));
    periodButtons.forEach((button) => button.addEventListener("click", () => {
      period = Number(button.dataset.chartPeriod) === 30 ? 30 : 7;
      periodButtons.forEach((item) => item.setAttribute("aria-pressed", String(item === button)));
      renderChart();
    }));
    renderChart();
  }

  const carousel = dashboard.querySelector("[data-recipe-carousel]");
  if (carousel) {
    const behavior = matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth";
    dashboard.querySelector("[data-carousel-prev]")?.addEventListener("click", () => carousel.scrollBy({ left: -carousel.clientWidth * .78, behavior }));
    dashboard.querySelector("[data-carousel-next]")?.addEventListener("click", () => carousel.scrollBy({ left: carousel.clientWidth * .78, behavior }));
  }
});

// Foto da conta no cabeçalho.
(() => {
  const avatar = document.querySelector("[data-header-avatar]");
  if (!avatar) return;

  const sync = () => avatar.toggleAttribute("data-loaded", avatar.complete && avatar.naturalWidth > 0);
  avatar.addEventListener("load", sync);
  avatar.addEventListener("error", sync);
  sync();
})();
