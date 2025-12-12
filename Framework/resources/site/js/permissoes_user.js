document.addEventListener("DOMContentLoaded", function () {

    const input = document.getElementById("filtroUsuario");
    const tabela = document.getElementById("tabelaUsuarios");
    const linhas = tabela.getElementsByTagName("tr");

    input.addEventListener("input", function () {
        const filtro = input.value.toLowerCase().trim();

        for (let linha of linhas) {
            const cpf = linha.children[1].textContent.toLowerCase();
            const nome = linha.children[2].textContent.toLowerCase();

            if (cpf.includes(filtro) || nome.includes(filtro)) {
                linha.style.display = "";
            } else {
                linha.style.display = "none";
            }
        }
    });

});