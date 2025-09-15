document.getElementById('btnVoltar').addEventListener('click', () => {
    window.location.href = 'pagina_inicial';
});

document.getElementById('btnSair').addEventListener('click', () => {
    fazerLogout();
});

document.getElementById('formEstudo').addEventListener('submit', function (e) {
    e.preventDefault();

    const id = document.getElementById('denunciaId').value.trim();
    if (!id) {
        alert("Por favor, preencha o ID da denúncia.");
        return;
    }

    alert("Relatório técnico salvo com sucesso para a denúncia ID: " + id);
});

document.getElementById('anexos').addEventListener('change', function () {
    const files = Array.from(this.files).map(f => `<li>${f.name}</li>`).join('');
    document.getElementById('listaAnexos').innerHTML = `<ul>${files}</ul>`;
});

document.getElementById('dataCriacao').value = new Date().toLocaleString('pt-BR');

const statusSelect = document.getElementById('statusRelatorio');
const btnSalvar = document.getElementById('btnSalvarRelatorio');

function atualizarEstadoDoBotao() {
    const status = statusSelect.value;
    btnSalvar.disabled = (status === 'rascunho');
}

// Verifica sempre que o status mudar
statusSelect.addEventListener('change', atualizarEstadoDoBotao);

// Chama ao carregar a página também
atualizarEstadoDoBotao();