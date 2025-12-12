// Seletores dos filtros e da tabela
const filtroModerador = document.getElementById('filtroModerador');
const filtroData = document.getElementById('filtroData');
const tabela = document.getElementById('tabelaRelatorios');

// Evento para filtrar sempre que o usuário digita ou escolhe uma data
filtroModerador.addEventListener('input', filtrarTabela);
filtroData.addEventListener('change', filtrarTabela);

function filtrarTabela() {
    const textoModerador = filtroModerador.value.toLowerCase().trim();
    const dataFiltro = filtroData.value; // yyyy-mm-dd

    const linhas = tabela.getElementsByTagName('tr');

    for (let linha of linhas) {
        const colunas = linha.getElementsByTagName('td');
        if (colunas.length === 0) continue;

        const moderador = colunas[2].innerText.toLowerCase();
        const data = colunas[3].innerText.trim(); // formato que vem do PHP

        let mostrar = true;

        // Filtro por moderador
        if (textoModerador !== '' && !moderador.includes(textoModerador)) {
            mostrar = false;
        }

        // Filtro por data (dataFiltro é yyyy-mm-dd)
        if (dataFiltro !== '') {
            // Normalizar data da tabela
            // Se vier em outro formato, ajustar aqui.
            const dataLinha = new Date(data);
            const dataComparar = new Date(dataFiltro);

            if (isNaN(dataLinha.getTime()) || dataLinha.toISOString().slice(0, 10) !== dataFiltro) {
                mostrar = false;
            }
        }

        linha.style.display = mostrar ? '' : 'none';
    }
}