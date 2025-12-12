document.addEventListener("DOMContentLoaded", function () {

    const input = document.querySelector(".navbar input[type='text']");
    const botao = document.getElementById("btnNavbarSearch");

    // Captura TODOS os links do menu lateral (navlinks)
    const links = document.querySelectorAll("#sidenavAccordion a.nav-link, #sidenavAccordion a.nav-link.collapsed, #sidenavAccordion a.nav-link:not(.collapsed)");

    function executarBusca() {
        const busca = input.value.trim().toLowerCase();
        if (busca === "") return;

        let encontrado = null;

        // Procura correspondência parcial com o texto do link
        links.forEach(link => {
            const texto = link.textContent.trim().toLowerCase();
            if (texto.includes(busca) && !encontrado) {
                encontrado = link;
            }
        });

        // Se encontrou algum link, faz o redirecionamento
        if (encontrado) {
            window.location.href = encontrado.getAttribute("href");
        } else {
            alert("Nenhuma página encontrada para: " + input.value);
        }
    }

    // Executa ao clicar na lupa
    botao.addEventListener("click", executarBusca);

    // Executa ao apertar Enter
    input.addEventListener("keypress", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            executarBusca();
        }
    });

});