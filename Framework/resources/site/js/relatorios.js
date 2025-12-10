const ctxBarra = document.getElementById('graficoDenuncias').getContext('2d');

const graficoBarra = new Chart(ctxBarra, {
    type: 'bar',
    data: {
        labels: ['Pendente', 'Em análise', 'Resolvida'],
        datasets: [{
            label: 'Quantidade de Denúncias',
            data: Object.values(dadosPorMes.janeiro), // <-- CORRIGIDO
            backgroundColor: ['#ffc107', '#0d6efd', '#198754'],
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

document.getElementById('filtroMes').addEventListener('change', function () {
    const mesSelecionado = this.value;

    graficoBarra.data.datasets[0].data = Object.values(dadosPorMes[mesSelecionado]); // <-- CORRIGIDO
    graficoBarra.update();
});
