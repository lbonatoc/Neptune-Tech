 <!-- Header -->
    <header class="d-flex justify-content-between align-items-center px-4 py-3 header-custom">
        <!-- Botão voltar -->
        <button id="btnVoltar" class="btn btn-link text-light d-flex align-items-center p-0 gap-1">
            <i class="bi bi-arrow-left fs-4"></i>
            <span class="fs-5">Voltar</span>
        </button>
    </header>

    <div class="container-fluid flex-grow-1 d-flex flex-column">
        <div class="row h-100">
            <!-- Sidebar -->
            <aside class="col-md-3 col-lg-2 bg-white shadow-sm d-flex flex-column py-4 position-sticky top-0"
                style="height: 100vh;">
                <nav class="nav flex-column px-3">

                    <a class="nav-link active text-primary" href="#">👤 Perfil</a>

                    <hr>
                    <a class="nav-link text-danger" href="#" onclick="fazerLogout()"><i
                            class="bi bi-box-arrow-right me-2"></i>Sair</a>
                </nav>
            </aside>

            <!-- Main -->
            <main class="col-md-9 col-lg-10 px-4 py-4">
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
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 bg-dark shadow-sm mt-auto">
        <small class="text-light">&copy; 2025 Neptune Guard. Todos os direitos reservados.</small>
    </footer>