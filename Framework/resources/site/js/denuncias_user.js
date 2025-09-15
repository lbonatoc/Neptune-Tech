let denunciaParaExcluirId = null;

document.getElementById('confirmarExclusao').addEventListener('click', function () {
    console.log("Confirmar Exclusão clicado")
    const linha = document.getElementById(`denuncia-${denunciaParaExcluirId}`);
    if (linha) linha.remove();

    const modal = bootstrap.Modal.getInstance(document.getElementById('modalExcluir'));
    modal.hide();

    alert(`Denúncia #${denunciaParaExcluirId} excluída com sucesso!`);
});

document.getElementById('btnVoltar').addEventListener('click', () => {
    window.location.href = 'Pagina_inicial.html';
});

function abrirModalVisualizar() {
    document.getElementById('view-id').innerText = "#001";
    document.getElementById('view-tipo').innerText = "Pesca Ilegal";
    document.getElementById('view-data').innerText = "10/06/2025";
    document.getElementById('view-local').innerText = "-23.5505, -46.6333";
    document.getElementById('view-status').innerHTML = '<span class="badge bg-warning text-dark">Em análise</span>';
    document.getElementById('view-descricao').innerText = "A denúncia relata atividade suspeita de pesca em área restrita.";

    const modal = new bootstrap.Modal(document.getElementById('modalVisualizar'));
    modal.show();
}


function editarDenuncia(id, tipo, local, data, descricao, status) {
  const url = `editar_denuncia?id=${id}&tipo=${encodeURIComponent(tipo)}&local=${encodeURIComponent(local)}&data=${encodeURIComponent(data)}&descricao=${encodeURIComponent(descricao)}&status=${encodeURIComponent(status)}`;
  window.location.href = url;
}

document.getElementById('formEditar').addEventListener('submit', function (e) {
    e.preventDefault();
    alert("Denúncia atualizada com sucesso!");
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalEditar'));
    modal.hide();
});



function abrirModalExcluir(id) {
    denunciaParaExcluirId = id;
    document.getElementById('excluir-info').innerText = `#${id}`;
    const modal = new bootstrap.Modal(document.getElementById('modalExcluir'));
    modal.show();
}



function fazerLogout() {
    localStorage.clear();
    alert("Logout realizado com sucesso!");
    window.location.href = "Index.html";
}
