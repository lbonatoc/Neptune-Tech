// Simulação de preenchimento e salvamento
const form = document.getElementById("formPerfil");
const alerta = document.getElementById("alertSucesso");

form.addEventListener("submit", function (e) {
    e.preventDefault();

    const senha = document.getElementById("senha").value;
    const confirmar = document.getElementById("confirmarSenha").value;

    if (senha && senha !== confirmar) {
        alert("As senhas não coincidem.");
        return;
    }

    alerta.classList.remove("d-none");

    setTimeout(() => {
        alerta.classList.add("d-none");
        // Aqui poderia salvar no back-end ou localStorage
    }, 2000);
});

document.getElementById('btnVoltar').addEventListener('click', () => {
    window.location.href = 'pagina_inicial'; // Altere para a página inicial desejada
});

function fazerLogout() {
    // Aqui você pode limpar localStorage, sessão ou redirecionar
    localStorage.clear(); // se estiver usando localStorage
    alert("Logout realizado com sucesso!");
    window.location.href = "/"; // ajuste conforme o nome da sua página de login
}