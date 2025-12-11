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
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="<?= $_ENV['BASE_URL']; ?>/resources/site/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <main class="container-fluid px-4 py-4">
        <h2 class="mb-4">Configurações de Perfil</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form id="formPerfil" action="atualizar/perfil" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="userId" class="form-label">ID</label>
                            <input type="number" class="form-control" id="userId" name="userId" placeholder="12345"
                               value="<?php echo $this->getView()->usuario->__get('userId'); ?>" readonly/>
                        </div>
                        <div class="col-md-6">
                            <label for="userName" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="userName" name="userName" placeholder="João da Silva"
                                value="<?php echo $this->getView()->usuario->__get('userName'); ?>" required />
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="usuario@email.com"
                               value="<?php echo $this->getView()->usuario->__get('email'); ?>" readonly />
                        </div>
                        <div class="col-md-6">
                            <label for="cpf" class="form-label">CPF</label>
                            <input type="text" class="form-control" id="cpf" name="cpf" value="<?php echo $this->getView()->usuario->__get('cpf'); ?>" readonly />
                        </div>
                        <div class="col-md-6">
                            <label for="telefone" class="form-label">Telefone</label>
                            <input type="text" class="form-control" value="<?php echo $this->getView()->usuario->__get('telefone'); ?>" id="telefone" name="telefone"
                                placeholder="(00) 91234-5678" />
                        </div>
                        <div class="col-md-6">
                            <label for="senha" class="form-label">Nova Senha</label>
                            <input type="password" class="form-control" id="senha" name="senha"
                                placeholder="Deixe em branco para manter" name="senha" value="<?php echo $this->getView()->usuario->__get('senha'); ?>"/>
                        </div>
                        <div class="col-md-6">
                            <label for="confirmarSenha" class="form-label">Confirmar Nova Senha</label>
                            <input type="password" class="form-control" id="confirmarSenha" />
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                        <button type="button" class="btn btn-danger ms-1" onclick="history.back()">cancelar</button>
                    </div>

                    <div id="alertSucesso" class="alert alert-success mt-3 d-none text-center" role="alert">
                        Perfil atualizado com sucesso!
                    </div>
                </form>
            </div>
        </div>
    </main>
    <footer class="py-4 bg-light mt-auto fixed-bottom">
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
    </div>
    </div>
    <script src="<?= $_ENV['BASE_URL']; ?>/resources/site/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="<?= $_ENV['BASE_URL']; ?>/resources/site/js/scripts.js"></script>
</body>

</html>