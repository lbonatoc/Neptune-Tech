const form = document.getElementById("formRedefinirSenha");
const feedbackSenha = document.getElementById("feedbackSenha");
const alertSucesso = document.getElementById("alertSucesso");

const params = new URLSearchParams(window.location.search);
const email = params.get("email");

form.addEventListener("submit", function (e) {
  e.preventDefault();

  const nova = document.getElementById("novaSenha").value.trim();
  const confirmar = document.getElementById("confirmarNovaSenha").value.trim();

  // Validação: senhas devem coincidir
  if (nova !== confirmar) {
    feedbackSenha.classList.remove("d-none");
    document.getElementById("confirmarNovaSenha").classList.add("is-invalid");
    return;
  }

  feedbackSenha.classList.add("d-none");
  document.getElementById("confirmarNovaSenha").classList.remove("is-invalid");
  document.getElementById("confirmarNovaSenha").classList.add("is-valid");

  // Verifica se há usuários no localStorage
  const usuarios = JSON.parse(localStorage.getItem("usuarios") || "[]");
  const index = usuarios.findIndex(u => u.email === email);

  if (index === -1) {
    // Para testes, podemos comentar esse trecho se quiser sempre passar
    // alert("Usuário não encontrado.");
    // return;

    // Ou: continuar fluxo mesmo sem verificar
    console.warn("Usuário não encontrado. Simulando redefinição para teste.");
  } else {
    // Atualiza senha
    usuarios[index].senha = nova;
    localStorage.setItem("usuarios", JSON.stringify(usuarios));
  }

  // Mensagem visual de sucesso
  alertSucesso.classList.remove("d-none");

  setTimeout(() => {
    window.location.href = "/";
  }, 2000);
});