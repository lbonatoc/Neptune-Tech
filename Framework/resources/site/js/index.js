document.getElementById('btn-entrar').addEventListener('click', function () {
  const form = document.getElementById('login-form');

  if (form.checkValidity()) {
    // Validação OK -> Redireciona
    window.location.href = '/pagina_inicial';
  } else {
    // Força exibição dos avisos de validação
    form.reportValidity();
  }
});

document.getElementById("formRecuperarSenha").addEventListener("submit", function (e) {
  e.preventDefault();
  const email = document.getElementById("emailRecuperar").value.trim();

  alert("Se o e-mail informado estiver cadastrado, você receberá um link de recuperação.");
  const link = "Recuperar-senha.html?email=" + encodeURIComponent(email);
  console.log("Link de recuperação (simulado):", link);

  // Simula redirecionamento para teste imediato (opcional)
  window.location.href = "Recuperar_senha.html";
});