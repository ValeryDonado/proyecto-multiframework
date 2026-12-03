document.addEventListener('DOMContentLoaded', () => {
    const datos = window.datosDashboard;

    const c = {
        vino: '#651E29',
        lima: '#C3D96E',
        pistacho: '#DDE9B8',
        rosa: '#9A4B5A',
        musgo: '#4A5933'
    };

    // 1. Números que suben hasta su valor
    document.querySelectorAll('[data-valor]').forEach(animarNumero);

    if (typeof Chart === 'undefined' || !datos) { return; }

    // Estilo general de las gráficas
    Chart.defaults.font.family = "'Jost', sans-serif";
    Chart.defaults.color = c.musgo;
    Chart.defaults.plugins.tooltip.backgroundColor = c.vino;
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;

    const leyenda = { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } };
    const rejilla = { color: 'rgba(74, 89, 51, 0.1)' };
    const ciclo = [c.rosa, c.musgo, c.vino, c.lima, c.pistacho];

    // 2. Barras apiladas: estado de los productos por categoría
    const barra = { borderRadius: 6, borderSkipped: false, barThickness: 14 };

    new Chart(document.getElementById('graficaEstado'), {
        type: 'bar',
        data: {
            labels: datos.estado.labels,
            datasets: [
                { ...barra, label: 'Disponible', data: datos.estado.disponible, backgroundColor: c.musgo },
                { ...barra, label: 'Stock bajo', data: datos.estado.bajo, backgroundColor: c.lima },
                { ...barra, label: 'Agotado', data: datos.estado.agotado, backgroundColor: c.vino }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: leyenda },
            scales: {
                x: { stacked: true, grid: { display: false } },
                y: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: rejilla }
            },
            animation: { duration: 1500, easing: 'easeOutQuart' }
        }
    });

    // 3. Dona: reparto de unidades, con el total en el centro
    const total = datos.reparto.unidades.reduce((suma, valor) => suma + valor, 0);

    const textoCentro = {
        id: 'textoCentro',
        afterDraw(grafica) {
            const { ctx, chartArea: { left, right, top, bottom } } = grafica;
            const x = (left + right) / 2;
            const y = (top + bottom) / 2;

            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = c.vino;
            ctx.font = "600 30px 'Cormorant Garamond', serif";
            ctx.fillText(total.toLocaleString('es-CO'), x, y - 8);
            ctx.fillStyle = c.musgo;
            ctx.font = "13px 'Jost', sans-serif";
            ctx.fillText('unidades', x, y + 16);
            ctx.restore();
        }
    };

    new Chart(document.getElementById('graficaReparto'), {
        type: 'doughnut',
        data: {
            labels: datos.reparto.labels,
            datasets: [{
                data: datos.reparto.unidades,
                backgroundColor: datos.reparto.labels.map((_, i) => ciclo[i % ciclo.length]),
                borderColor: '#fff',
                borderWidth: 3,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: { legend: leyenda },
            animation: { animateRotate: true, duration: 1800 }
        },
        plugins: [textoCentro]
    });

    // 4. Líneas: crecimiento del catálogo
    const lienzo = document.getElementById('graficaCrecimiento');
    const relleno = lienzo.getContext('2d').createLinearGradient(0, 0, 0, 280);
    relleno.addColorStop(0, 'rgba(195, 217, 110, 0.6)');
    relleno.addColorStop(1, 'rgba(195, 217, 110, 0)');

    new Chart(lienzo, {
        type: 'line',
        data: {
            labels: datos.crecimiento.labels,
            datasets: [
                {
                    label: 'Total acumulado',
                    data: datos.crecimiento.acumulado,
                    borderColor: c.musgo,
                    backgroundColor: relleno,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: c.musgo,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                },
                {
                    label: 'Productos nuevos',
                    data: datos.crecimiento.nuevos,
                    borderColor: c.rosa,
                    backgroundColor: c.rosa,
                    tension: 0.4,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: leyenda },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: rejilla }
            },
            animation: { duration: 1800, easing: 'easeOutQuart' }
        }
    });
});

// Sube un número desde 0 hasta su valor, frenando al final
function animarNumero(elemento) {
    const meta = parseFloat(elemento.dataset.valor);
    const esDinero = elemento.dataset.formato === 'dinero';
    const duracion = 1400;
    const inicio = performance.now();

    function paso(ahora) {
        const avance = Math.min((ahora - inicio) / duracion, 1);
        const suave = 1 - Math.pow(1 - avance, 3);
        const valor = Math.round(meta * suave);
        elemento.textContent = (esDinero ? '$' : '') + valor.toLocaleString('es-CO');
        if (avance < 1) { requestAnimationFrame(paso); }
    }
    requestAnimationFrame(paso);
}