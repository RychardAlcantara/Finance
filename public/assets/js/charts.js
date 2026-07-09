/**
 * Finanças+ — helpers de gráficos (Chart.js)
 * Cada função recebe o id do <canvas> e os dados já formatados pelo PHP.
 */
(function () {
    'use strict';

    function cssVar(name) {
        return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    }

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#9AA1AC';

    window.FinanceCharts = {
        pieCategorias: function (canvasId, labels, data, colors) {
            const el = document.getElementById(canvasId);
            if (!el) return null;
            return new Chart(el, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{ data: data, backgroundColor: colors, borderWidth: 0, hoverOffset: 8 }],
                },
                options: {
                    cutout: '68%',
                    animation: { animateScale: true, duration: 900 },
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, padding: 16, usePointStyle: true, pointStyle: 'circle' } },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ` ${ctx.label}: R$ ${Number(ctx.raw).toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`,
                            },
                        },
                    },
                },
            });
        },

        barReceitasDespesas: function (canvasId, labels, receitas, despesas) {
            const el = document.getElementById(canvasId);
            if (!el) return null;
            return new Chart(el, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Receitas', data: receitas, backgroundColor: '#10B981', borderRadius: 8, maxBarThickness: 28 },
                        { label: 'Despesas', data: despesas, backgroundColor: '#EF4444', borderRadius: 8, maxBarThickness: 28 },
                    ],
                },
                options: {
                    animation: { duration: 800 },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: 'rgba(150,150,150,.12)' }, ticks: { callback: (v) => 'R$ ' + v } },
                    },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle' } } },
                },
            });
        },

        linhaEvolucao: function (canvasId, labels, saldos) {
            const el = document.getElementById(canvasId);
            if (!el) return null;
            const ctx = el.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 260);
            gradient.addColorStop(0, 'rgba(99,91,255,.35)');
            gradient.addColorStop(1, 'rgba(99,91,255,0)');

            return new Chart(el, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Saldo',
                        data: saldos,
                        borderColor: '#635BFF',
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: '#635BFF',
                        borderWidth: 2.5,
                    }],
                },
                options: {
                    animation: { duration: 900 },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: 'rgba(150,150,150,.12)' }, ticks: { callback: (v) => 'R$ ' + v } },
                    },
                    plugins: { legend: { display: false } },
                },
            });
        },

        barMensal: function (canvasId, labels, data) {
            const el = document.getElementById(canvasId);
            if (!el) return null;
            return new Chart(el, {
                type: 'bar',
                data: { labels: labels, datasets: [{ label: 'Saldo do mês', data: data, backgroundColor: '#8B7FFF', borderRadius: 8 }] },
                options: {
                    animation: { duration: 800 },
                    scales: { x: { grid: { display: false } }, y: { grid: { color: 'rgba(150,150,150,.12)' } } },
                    plugins: { legend: { display: false } },
                },
            });
        },

        comparativoAnual: function (canvasId, labels, anoAtual, anoAnterior) {
            const el = document.getElementById(canvasId);
            if (!el) return null;
            return new Chart(el, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Ano atual', data: anoAtual, borderColor: '#635BFF', backgroundColor: 'transparent', tension: .4, borderWidth: 2.5 },
                        { label: 'Ano anterior', data: anoAnterior, borderColor: '#9AA1AC', backgroundColor: 'transparent', tension: .4, borderDash: [6, 4], borderWidth: 2 },
                    ],
                },
                options: {
                    animation: { duration: 900 },
                    scales: { x: { grid: { display: false } }, y: { grid: { color: 'rgba(150,150,150,.12)' } } },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle' } } },
                },
            });
        },
    };
})();
