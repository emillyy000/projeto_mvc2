(() => {
    const chart = document.querySelector('[data-activity-chart]');
    if (!chart) return;

    const periods = Array.from(chart.querySelectorAll('[data-pf-period]'));
    const metrics = Array.from(chart.querySelectorAll('[data-pf-metric]'));
    const panels = Array.from(chart.querySelectorAll('[data-pf-panel]'));
    const status = chart.querySelector('[data-pf-chart-status]');

    function drawChart(updateUrl = false) {
        const {period, metric} = chart.dataset;
        for (const link of [...periods, ...metrics]) {
            const active = link.dataset.pfPeriod === period || link.dataset.pfMetric === metric;
            if (active) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
            const url = new URL(link.href);
            url.searchParams.set('periodo', link.dataset.pfPeriod || period);
            url.searchParams.set('metrica', link.dataset.pfMetric || metric);
            link.href = url.href;
        }
        panels.forEach((panel) => {
            panel.hidden = panel.dataset.pfPanel !== `${metric}-${period}`;
            if (!panel.hidden) status.textContent = panel.dataset.summary;
        });

        if (updateUrl) {
            const url = new URL(location.href);
            url.searchParams.set('periodo', period);
            url.searchParams.set('metrica', metric);
            history.replaceState(history.state, '', url);
        }
    }
    if (periods.length && metrics.length) {
        drawChart();
        chart.addEventListener('click', (event) => {
            const link = event.target.closest('[data-pf-metric], [data-pf-period]');
            if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            chart.dataset.period = link.dataset.pfPeriod || chart.dataset.period;
            chart.dataset.metric = link.dataset.pfMetric || chart.dataset.metric;
            drawChart(true);
        });
    }

    panels.forEach((panel) => {
        const table = panel.querySelector('[data-pf-days]');
        if (!table) return;
        const points = Array.from(table.rows, (row) => ({
            date: row.cells[0].textContent,
            value: Number(row.cells[1].textContent),
        }));
        const plot = panel.querySelector('[data-pf-plot]');
        const dot = panel.querySelector('[data-pf-dot]');
        const tooltip = panel.querySelector('[data-pf-tooltip]');
        const slider = panel.querySelector('[data-pf-slider]');
        const output = panel.querySelector('[data-pf-output]');

        function inspect(index, tooltipVisible) {
            const {date, value} = points[index];
            const unit = value === 1 ? table.dataset.singular : table.dataset.unit;
            const text = `${date} · ${value} ${unit}`;
            const x = 100 * index / (points.length - 1);
            const y = 100 * (1 - value / Number(table.dataset.scale));
            dot.style.left = `${x}%`;
            dot.style.top = `${y}%`;
            tooltip.style.left = `${x}%`;
            tooltip.style.top = `${y}%`;
            tooltip.dataset.align = x < 25 ? 'left' : x > 75 ? 'right' : 'middle';
            tooltip.dataset.down = String(y < 35);
            tooltip.textContent = text;
            tooltip.hidden = !tooltipVisible;
            dot.hidden = !tooltipVisible;
            slider.value = index;
            slider.setAttribute('aria-valuetext', text);
            output.textContent = text;
        }

        function inspectPointer(event) {
            const rect = plot.getBoundingClientRect();
            const ratio = Math.min(1, Math.max(0, (event.clientX - rect.left) / rect.width));
            inspect(Math.round(ratio * (points.length - 1)), true);
        }
        plot.addEventListener('pointermove', inspectPointer);
        plot.addEventListener('pointerdown', inspectPointer);
        function hidePoint() {
            tooltip.hidden = true;
            dot.hidden = true;
        }
        plot.addEventListener('pointerleave', (event) => {
            if (event.pointerType !== 'touch') hidePoint();
        });
        slider.addEventListener('input', () => inspect(Number(slider.value), true));
        slider.addEventListener('focus', () => inspect(Number(slider.value), true));
        slider.addEventListener('blur', hidePoint);
        inspect(Number(slider.value), false);
        slider.closest('.pf-inspect').hidden = false;
    });
})();
