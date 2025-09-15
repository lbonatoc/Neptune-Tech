<!-- Main -->
<main class="container-fluid px-4 py-4">
    <h2 class="mb-4">Configurações de Perfil</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form id="formPerfil">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="nome" placeholder="João da Silva"
                            required />
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" placeholder="usuario@email.com"
                            disabled />
                    </div>
                    <div class="col-md-6">
                        <label for="cpf" class="form-label">CPF / CNPJ</label>
                        <input type="text" class="form-control" id="cpf" disabled />
                    </div>
                    <div class="col-md-6">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="telefone"
                            placeholder="(00) 91234-5678" />
                    </div>
                    <div class="col-md-6">
                        <label for="senha" class="form-label">Nova Senha</label>
                        <input type="password" class="form-control" id="senha"
                            placeholder="Deixe em branco para manter" />
                    </div>
                    <div class="col-md-6">
                        <label for="confirmarSenha" class="form-label">Confirmar Nova Senha</label>
                        <input type="password" class="form-control" id="confirmarSenha" />
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>

                <div id="alertSucesso" class="alert alert-success mt-3 d-none text-center" role="alert">
                    Perfil atualizado com sucesso!
                </div>
            </form>
        </div>
    </div>
</main>