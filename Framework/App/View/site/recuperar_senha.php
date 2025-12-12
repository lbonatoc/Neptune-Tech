<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>Dashboard - SB Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
  <link href="<?= $_ENV['BASE_URL']; ?>/resources/site/css/styles.css" rel="stylesheet" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
  <main class="container-fluid px-4 py-4">
    <div class="card shadow-lg m-5">
      <div class="card-header">
        <h3 class="text-center p-2 fw-bold">Redefinição de Senha</h3>
      </div>

      <div class="card-body">

        <form id="formRedefinirSenha" action="/redefinir/senha" method="POST">

          <div class="mb-3">
            <label for="email" class="form-label">Email Cadastrado</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="email" class="form-control" id="email" name="email" required />
            </div>
            <?php if(isset($this->getView()->erro)) {?>
              <div class="alert alert-danger p-2 mt-1" role="alert"><?php echo $this->getView()->erro ;?></div>
            <?php }?>
          </div>
          <div class="mb-3">
            <label for="novaSenha" class="form-label">Nova Senha</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" class="form-control" id="novaSenha" name="novaSenha" required />
            </div>
          </div>

          <div class="mb-3">
            <label for="confirmarNovaSenha" class="form-label">Confirmar Nova Senha</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" class="form-control" id="confirmarNovaSenha" name="confirmarNovaSenha" required />
            </div>
            <?php if(isset($this->getView()->erroSenha)) {?>
              <div class="alert alert-danger p-2 mt-1" role="alert"><?php echo $this->getView()->erroSenha ;?></div>
            <?php }?>
          </div>

          <div class="d-flex justify-content-center align-items-center">
            <button type="submit" class="btn btn-primary">Redefinir Senha</button>
          </div>
        </form>
      </div>
      <div id="alertSucesso" class="alert alert-success mt-3 d-none text-center" role="alert">
        Senha redefinida com sucesso! Redirecionando para login...
      </div>
    </div>
  </main>
  <footer class="py-4 bg-light mt-auto" style="position:fixed; bottom:0">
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

  <script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/recuperar_senha.js"></script>
</body>

</html>