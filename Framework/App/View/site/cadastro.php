<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>Login - Neptune Guard</title>
  <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
  <link href="<?= $_ENV['BASE_URL']; ?>/resources/site/css/styles.css" rel="stylesheet" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
  <main class=" container-fluid px-4 py-4">
    <h3 class="mb-4 text-center ">Cadastro de Usuário</h3>

    <form action="/cadastro/usuario" method="POST" id="formCadastro">
      <div class="mb-3">
        <label for="USERCPF" class="form-label">CPF</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-card-text"></i></span>
          <input type="text" class="form-control" name="USERCPF" id="USERCPF" required />
        </div>
        <div id="tipoDocumento" class="form-text text-muted mt-1"></div>
        <div id="feedbackCpfCnpj" class="form-text text-danger d-none">Documento inválido</div>
      </div>

      <div class="mb-3">
        <label for="USERNAME" class="form-label">Nome ou Razão Social</label>
        <input type="text" class="form-control" name="USERNAME" id="USERNAME"  placeholder="Roberto" required />
      </div>

      <div class="mb-3">
        <label for="USERMAIL" class="form-label">E-mail</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control" name="USERMAIL" id="USERMAIL" required />
        </div>
        <div id="feedbackEmail" class="form-text text-danger d-none">E-mail inválido</div>
      </div>

      <div class="mb-3">
        <label for="USERTEL" class="form-label">Telefone</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-telephone"></i></span>
          <input type="tel" class="form-control" name="USERTEL" id="USERTEL" placeholder="(XX) XXXX-XXXX" required />
        </div>
        <div id="feedbackTelefone" class="form-text text-danger d-none">Telefone inválido</div>
      </div>

      <div class="mb-3">
        <label for="USERPASSWORD" class="form-label">Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control" name="USERPASSWORD" id="USERPASSWORD" required />
        </div>
      </div>

      <div class="mb-3">
        <label for="confirmarSenha" class="form-label">Confirmar Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" class="form-control" id="confirmarSenha" required />
        </div>
        <div id="feedbackSenha" class="form-text text-danger d-none">As senhas não coincidem</div>
      </div>

      <div class="d-grid mb-3">
        <button type="submit" class="btn" style="background-color:lightgray;">Cadastrar</button>
      </div>

      <div class="text-center">
        <small>Já tem uma conta? <a href="/">Faça login</a></small>
      </div>
    </form>
  </main>
  <footer class="py-4 bg-light mt-auto">
    <div class="container-fluid px-4">
      <div class="d-flex align-items-center justify-content-between small">
        <div class="text-muted">Copyright &copy; Neptune Tech 2023</div>
        <div>
          <a href="#">Politica de Privacidade</a>
          &middot;
          <a href="#">Termos &amp; Condições</a>
        </div>
      </div>
    </div>
  </footer>
  <script src="<?= $_ENV['BASE_URL']; ?>/resources/site/js/bootstrap.min.js" crossorigin="anonymous"></script>
  <script src="<?= $_ENV['BASE_URL']; ?>/resources/site/js/scripts.js"></script>
  <script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/cadastro.js"></script>
</body>

</html>