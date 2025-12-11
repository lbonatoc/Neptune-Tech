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
  <main class="d-flex flex-column">
    <div class="card shadow-lg m-3">
      <header class="card-header p-3 d-flex flex-row justify-content-center align-items-center">
        <h3 class="text-center text-dark fw-bold mt-3 mb-3">Cadastro</h3>
      </header>
      <form class="card-body" action="/cadastro/usuario" method="POST" id="formCadastro">
        <div class="mb-3">
          <label for="cpf" class="form-label">CPF</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
            <input type="text" class="form-control" name="cpf" id="cpf" required />
          </div>
          <div id="tipoDocumento" class="form-text text-muted mt-1"></div>
          <div id="feedbackCpfCnpj" class="form-text text-danger d-none">Documento inválido</div>
        </div>

        <div class="mb-3">
          <label for="userName" class="form-label">Nome ou Razão Social</label>
          <input type="text" class="form-control" name="userName" id="userName" placeholder="Roberto" required />
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">E-mail</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" name="email" id="email" required />
          </div>
          <div id="feedbackEmail" class="form-text text-danger d-none">E-mail inválido</div>
        </div>

        <div class="mb-3">
          <label for="telefone" class="form-label">Telefone</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
            <input type="tel" class="form-control" name="telefone" id="telefone" placeholder="(XX) XXXX-XXXX" required />
          </div>
          <div id="feedbackTelefone" class="form-text text-danger d-none">Telefone inválido</div>
        </div>

        <div class="mb-3">
          <label for="senha" class="form-label">Senha</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" name="senha" id="senha" required />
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
        <?php if (isset($this->getView()->erro)) { ?>
          <div class="alert alert-danger m-2">
            <?php echo $this->getView()->erro ?>
          </div>
        <?php } ?>
        <div class="d-flex flex-row justify-content-center align-items-center">
          <button type="submit" class="btn btn-primary p-2 pe-4 ps-4">Cadastrar</button>
        </div>
      </form>
      <div class="card-footer text-center p-3">
        <small>Já tem uma conta? <a href="/">Faça login</a></small>
      </div>
    </div>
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