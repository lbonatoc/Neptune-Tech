document.getElementById('btnVoltar').addEventListener('click', () => {
    window.location.href = 'relatorios';
});

function fazerLogout() {
    // Aqui você pode limpar localStorage, sessão ou redirecionar
    localStorage.clear(); // se estiver usando localStorage
    alert("Logout realizado com sucesso!");
    window.location.href = "/"; // ajuste conforme o nome da sua página de login
}