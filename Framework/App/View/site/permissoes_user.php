<div class="flex-grow-1 d-flex">

    <!-- Conteúdo principal -->
    <main class="flex-grow-1">
        <div class="card m-4 p-4">
            <h2 class="mb-4">Gerenciamento de Usuários</h2>

            <!-- Campo de busca -->
            <div class="mb-4">
                <input type="text" id="filtroUsuario" class="form-control" placeholder="Buscar por CPF ou Nome...">
            </div>

            <!-- Tabela de usuários -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>CPF</th>
                            <th>Nome</th>
                            <th>Permissão</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaUsuarios">
                        <!-- Conteúdo será inserido via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal de Alterar Permissão -->
<div class="modal fade" id="modalPermissao" tabindex="-1" aria-labelledby="modalPermissaoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-light">
                <h5 class="modal-title" id="modalPermissaoLabel">Alterar Permissão</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p>Alterar permissão de <strong id="usuarioNomePermissao"></strong>:</p>
                <select id="selectPermissao" class="form-select">
                    <option value="Administrador">Administrador</option>
                    <option value="Moderador">Moderador</option>
                    <option value="Denunciante">Denunciante</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnSalvarPermissao">Salvar</button>
            </div>
        </div>
    </div>
</div>