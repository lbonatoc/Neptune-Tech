const dadosPorMes = {
    janeiro: [12, 19, 7],
    fevereiro: [8, 15, 10],
    marco: [5, 9, 12]
};

const ctxBarra = document.getElementById('graficoDenuncias').getContext('2d');
const graficoBarra = new Chart(ctxBarra, {
    type: 'bar',
    data: {
        labels: ['Pendente', 'Em análise', 'Resolvida'],
        datasets: [{
            label: 'Quantidade de Denúncias',
            data: dadosPorMes.janeiro,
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
    graficoBarra.data.datasets[0].data = dadosPorMes[mesSelecionado];
    graficoBarra.update();
});

// Gráfico de tipos de denúncia (pizza)
const ctxTipos = document.getElementById('graficoTipos').getContext('2d');
const graficoTipos = new Chart(ctxTipos, {
    type: 'pie',
    data: {
        labels: ['Poluição', 'Pesca Ilegal', 'Vazamento de Óleo', 'Outros'],
        datasets: [{
            label: 'Tipos de Denúncias',
            data: [30, 25, 20, 10], // dados fictícios
            backgroundColor: ['#0d6efd', '#dc3545', '#198754', '#6f42c1']
        }]
    },
    options: {
        responsive: true
    }
});

// Voltar
document.getElementById('btnVoltar').addEventListener('click', () => {
    window.location.href = 'pagina_inicial';
});

// Sair
function fazerLogout() {
    // Aqui você pode limpar localStorage, sessão ou redirecionar
    localStorage.clear(); // se estiver usando localStorage
    alert("Logout realizado com sucesso!");
    window.location.href = "/"; // ajuste conforme o nome da sua página de login
}