document.addEventListener("DOMContentLoaded", () => {

    const filtroTexto = document.getElementById("filtroTexto");
    const filtroStatus = document.getElementById("filtroStatus");
    const filtroTipo = document.getElementById("filtroTipo");

    const linhas = document.querySelectorAll("tbody tr");

    function aplicarFiltros() {

        let texto = filtroTexto.value.toLowerCase();
        let statusFiltro = filtroStatus.value.toLowerCase();
        let tipoFiltro = filtroTipo.value.toLowerCase();

        linhas.forEach(tr => {

            let id = tr.children[0].textContent.toLowerCase();
            let usuario = tr.children[1].textContent.toLowerCase();
            let tipo = tr.children[2].textContent.toLowerCase();
            let data = tr.children[3].textContent.toLowerCase();
            let status = tr.children[4].textContent.toLowerCase();

            // Filtro texto (busca em todas as colunas principais)
            let passaTexto = (
                id.includes(texto) ||
                usuario.includes(texto) ||
                tipo.includes(texto) ||
                data.includes(texto) ||
                status.includes(texto)
            );

            // Filtro de status
            let passaStatus = statusFiltro === "" || status.includes(statusFiltro);

            // Filtro de tipo
            let passaTipo = tipoFiltro === "" || tipo.includes(tipoFiltro);

            // Exibir ou ocultar
            if (passaTexto && passaStatus && passaTipo) {
                tr.style.display = "";
            } else {
                tr.style.display = "none";
            }
        });
    }

    filtroTexto.addEventListener("input", aplicarFiltros);
    filtroStatus.addEventListener("change", aplicarFiltros);
    filtroTipo.addEventListener("change", aplicarFiltros);

});

