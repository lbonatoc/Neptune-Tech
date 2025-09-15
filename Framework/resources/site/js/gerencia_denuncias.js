function abrirModalVisualizar(idDenuncia) {
    // Dados simulados
    const id = idDenuncia;
    const tipo = "Pesca Ilegal";
    const data = "10/06/2025";
    const local = "-23.5505, -46.6333";
    const status = "Em análise";
    const descricao = "A denúncia relata atividade suspeita de pesca em área restrita.";

    // Preencher campos
    document.getElementById('view-id').innerText = id;
    document.getElementById('view-tipo').innerText = tipo;
    document.getElementById('view-data').innerText = data;
    document.getElementById('view-local').innerText = local;
    document.getElementById('view-status').innerHTML = `<span class="badge bg-warning text-dark">${status}</span>`;
    document.getElementById('view-descricao').innerText = descricao;

    // Preparar mapa
    setTimeout(() => {
        const [lat, lng] = local.split(',').map(coord => parseFloat(coord.trim()));

        // Remove mapa anterior (se existir)
        if (window.mapaVisualizacao) {
            window.mapaVisualizacao.remove();
        }

        window.mapaVisualizacao = L.map('mapa-denuncia').setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(window.mapaVisualizacao);

        L.marker([lat, lng]).addTo(window.mapaVisualizacao)
            .bindPopup(`<strong>${tipo}</strong><br>${local}`)
            .openPopup();
    }, 300); // pequeno delay até modal renderizar DOM

    document.getElementById('view-moderador').innerText = "Marina Costa"; // Simulado
    // Mostrar modal

    const historicoKey = `historico-${id}`;
    const historico = JSON.parse(localStorage.getItem(historicoKey)) || [];

    const ul = document.getElementById('view-historico');
    ul.innerHTML = "";

    if (historico.length === 0) {
        ul.innerHTML = "<li>Nenhuma alteração registrada.</li>";
    } else {
        historico.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item;
            ul.appendChild(li);
        });
    }
    const modal = new bootstrap.Modal(document.getElementById('modalVisualizar'));
    modal.show();
}


function abrirModalEditar() {
    // Dados simulados
    const id = "001";
    const tipo = "Pesca Ilegal";
    const local = "-23.5505, -46.6333";
    const status = "Em análise";
    const descricao = "A denúncia relata atividade suspeita de pesca em área restrita.";

    // Preenche campos
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-tipo').value = tipo;
    document.getElementById('edit-local').value = local;
    document.getElementById('edit-status').value = status;
    document.getElementById('edit-descricao').value = descricao;

    // Abrir modal
    const modal = new bootstrap.Modal(document.getElementById('modalEditar'));
    modal.show();

    setTimeout(() => {
        const [lat, lng] = local.split(',').map(coord => parseFloat(coord.trim()));

        // Remove mapa anterior (se existir)
        if (window.mapaEdicao) {
            window.mapaEdicao.remove();
        }

        // Inicia mapa
        window.mapaEdicao = L.map('mapa-edicao').setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(window.mapaEdicao);

        // Adiciona marcador inicial
        let marcador = L.marker([lat, lng], { draggable: true }).addTo(window.mapaEdicao);

        // Atualiza campo ao clicar no mapa
        window.mapaEdicao.on('click', function (e) {
            const { lat, lng } = e.latlng;
            marcador.setLatLng([lat, lng]);
            document.getElementById('edit-local').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        });

        // Também atualiza se arrastar o marcador
        marcador.on('dragend', function (e) {
            const { lat, lng } = marcador.getLatLng();
            document.getElementById('edit-local').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        });
    }, 300); // delay para garantir que o mapa seja renderizado

    document.getElementById('edit-moderador').value = "moderador1";
}

// Simulação de envio
document.getElementById('formEditar').addEventListener('submit', function (e) {
    e.preventDefault();

    const id = document.getElementById('edit-id').value;
    const tipo = document.getElementById('edit-tipo').value;
    const local = document.getElementById('edit-local').value;
    const status = document.getElementById('edit-status').value;
    const descricao = document.getElementById('edit-descricao').value;
    const moderador = document.getElementById('edit-moderador').value;

    // Capturar valores anteriores (simulados neste exemplo)
    const denunciaAnterior = {
        status: "Em análise",
        local: "-23.5505, -46.6333",
        descricao: "A denúncia relata atividade suspeita de pesca em área restrita.",
    };

    const historicoKey = `historico-${id}`;
    const historico = JSON.parse(localStorage.getItem(historicoKey)) || [];

    const now = new Date().toLocaleString('pt-BR');

    if (denunciaAnterior.status !== status) {
        historico.push(`[${now}] Status alterado de "${denunciaAnterior.status}" para "${status}"`);
    }
    if (denunciaAnterior.local !== local) {
        historico.push(`[${now}] Local alterado de "${denunciaAnterior.local}" para "${local}"`);
    }
    if (denunciaAnterior.descricao !== descricao) {
        historico.push(`[${now}] Descrição editada`);
    }

    localStorage.setItem(historicoKey, JSON.stringify(historico));

    alert(`Denúncia #${id} atualizada com sucesso!`);
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalEditar'));
    modal.hide();

    atualizarPainelResumo();
});

let denunciaParaExcluirId = null;

function abrirModalExcluir(id) {
    denunciaParaExcluirId = id;
    document.getElementById('excluir-info').innerText = `#${id}`;

    const modal = new bootstrap.Modal(document.getElementById('modalExcluir'));
    modal.show();
}

document.getElementById('confirmarExclusao').addEventListener('click', function () {
    const linha = document.getElementById(`denuncia-${denunciaParaExcluirId}`);
    if (linha) linha.remove();

    const modal = bootstrap.Modal.getInstance(document.getElementById('modalExcluir'));
    modal.hide();

    alert(`Denúncia #${denunciaParaExcluirId} excluída com sucesso!`);
});

function fazerLogout() {
    // Aqui você pode limpar localStorage, sessão ou redirecionar
    localStorage.clear(); // se estiver usando localStorage
    alert("Logout realizado com sucesso!");
    window.location.href = "/"; // ajuste conforme o nome da sua página de login
}

document.getElementById('btn-aplicar-filtros').addEventListener('click', function () {
    const statusFiltro = document.getElementById('filtro-status').value.toLowerCase();
    const tipoFiltro = document.getElementById('filtro-tipo').value.toLowerCase();
    const termoBusca = document.getElementById('campo-busca').value.toLowerCase();

    const linhas = document.querySelectorAll('tbody tr');

    linhas.forEach((linha) => {
        const status = linha.getAttribute('data-status')?.toLowerCase() || '';
        const tipo = linha.getAttribute('data-tipo')?.toLowerCase() || '';
        const descricao = linha.getAttribute('data-descricao')?.toLowerCase() || '';
        const id = linha.querySelector('td')?.innerText.toLowerCase() || '';

        const correspondeStatus = !statusFiltro || status.includes(statusFiltro);
        const correspondeTipo = !tipoFiltro || tipo.includes(tipoFiltro);
        const correspondeBusca = !termoBusca || id.includes(termoBusca) || descricao.includes(termoBusca);

        if (correspondeStatus && correspondeTipo && correspondeBusca) {
            linha.style.display = '';
        } else {
            linha.style.display = 'none';
        }
    });
});

const getCellValue = (row, index) => row.cells[index].innerText.trim();

const comparar = (a, b, colIndex, tipo) => {
    const valA = getCellValue(a, colIndex);
    const valB = getCellValue(b, colIndex);

    // Comparação por tipo
    if (tipo === 'data') {
        const dateA = new Date(valA.split('/').reverse().join('-'));
        const dateB = new Date(valB.split('/').reverse().join('-'));
        return dateA - dateB;
    } else if (!isNaN(valA) && !isNaN(valB)) {
        return Number(valA) - Number(valB);
    } else {
        return valA.localeCompare(valB);
    }
};

document.querySelectorAll('th[data-sort]').forEach((th, index) => {
    let asc = true;

    th.addEventListener('click', () => {
        const tbody = th.closest('table').querySelector('tbody');
        const linhas = Array.from(tbody.querySelectorAll('tr'));

        const tipoColuna = th.getAttribute('data-sort');
        const colIndex = index;

        linhas.sort((a, b) => {
            const comp = comparar(a, b, colIndex, tipoColuna);
            return asc ? comp : -comp;
        });

        linhas.forEach(row => tbody.appendChild(row));
        asc = !asc;
    });
});


function atualizarPainelResumo() {
    const linhas = document.querySelectorAll('tbody tr');
    let total = 0;
    let emAnalise = 0;
    let concluida = 0;
    let cancelada = 0;

    linhas.forEach(linha => {
        if (linha.style.display === 'none') return; // ignora linhas ocultas por filtro

        total++;
        const status = linha.getAttribute('data-status')?.toLowerCase();

        if (status === 'em análise') emAnalise++;
        else if (status === 'concluída') concluida++;
        else if (status === 'cancelada') cancelada++;
    });

    document.getElementById('count-total').innerText = total;
    document.getElementById('count-analise').innerText = emAnalise;
    document.getElementById('count-concluida').innerText = concluida;
    document.getElementById('count-cancelada').innerText = cancelada;
}

// Chamar ao carregar a página
document.addEventListener('DOMContentLoaded', atualizarPainelResumo);

// Chamar sempre que filtros forem aplicados ou denúncia for editada/excluída
document.getElementById('btn-aplicar-filtros').addEventListener('click', () => {
    aplicarFiltros(); // se tiver função separada
    atualizarPainelResumo();
});

// Após exclusão
document.getElementById('confirmarExclusao').addEventListener('click', function () {
    const linha = document.getElementById(`denuncia-${denunciaParaExcluirId}`);
    if (linha) linha.remove();

    const modal = bootstrap.Modal.getInstance(document.getElementById('modalExcluir'));
    modal.hide();

    alert(`Denúncia #${denunciaParaExcluirId} excluída com sucesso!`);

    atualizarPainelResumo();
});

function obterIdsSelecionados() {
    const selecionados = [];
    document.querySelectorAll('.check-denuncia:checked').forEach(checkbox => {
        const linha = checkbox.closest('tr');
        const idTexto = linha.cells[1].innerText.replace('#', '');
        selecionados.push({ id: idTexto, linha });
    });
    return selecionados;
}

function atualizarStatusLote(novoStatus, classeBadge) {
    const selecionados = obterIdsSelecionados();
    if (selecionados.length === 0) {
        alert("Selecione pelo menos uma denúncia.");
        return;
    }

    selecionados.forEach(({ linha }) => {
        linha.setAttribute('data-status', novoStatus);
        linha.cells[5].innerHTML = `<span class="badge ${classeBadge}">${novoStatus}</span>`;
    });

    atualizarPainelResumo();
}

document.getElementById('btn-aprovar').addEventListener('click', () => {
    atualizarStatusLote("Concluída", "bg-success");
});

document.getElementById('btn-recusar').addEventListener('click', () => {
    atualizarStatusLote("Cancelada", "bg-secondary");
});

document.getElementById('btn-excluir-multiplas').addEventListener('click', () => {
    const selecionados = obterIdsSelecionados();
    if (selecionados.length === 0) {
        alert("Selecione pelo menos uma denúncia.");
        return;
    }

    if (!confirm(`Tem certeza que deseja excluir ${selecionados.length} denúncia(s)?`)) return;

    selecionados.forEach(({ id }) => {
        const linha = document.getElementById(`denuncia-${id}`);
        if (linha) linha.remove();
    });

    atualizarPainelResumo();
});


document.getElementById('check-todos').addEventListener('change', function () {
    const checkboxes = document.querySelectorAll('.check-denuncia');
    checkboxes.forEach(cb => cb.checked = this.checked);
});