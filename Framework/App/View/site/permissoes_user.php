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
                <table class="table table-striped table-hover align-middle shadow-sm text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>CPF</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Permissão</th>
                            <th>data de Criação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="tabelaUsuarios">
                        <?php foreach ($this->getView()->listar_usuarios as $user) { ?>
                            <tr>
                                <td><?php echo $user->__get('userId'); ?></td>
                                <td><?php echo $user->__get('cpf'); ?></td>
                                <td><?php echo $user->__get('userName'); ?></td>
                                <td><?php echo $user->__get('email'); ?></td>
                                <td><?php echo $user->__get('telefone'); ?></td>
                                <td><?php echo $user->__get('tipoModeracao'); ?></td>
                                <td><?php echo $user->__get('dataCriacao'); ?></td>

                                <td>
                                    <span class="d-flex flex-row justify-content-evenly">
                                        <a class="btn btn-outline-primary me-1" href="editar/moderacao?id=<?php echo $user->__get('userId'); ?>">Editar</a>
                                        <a class="btn btn-outline-danger" href="usuario/excluir?id=<?php echo $user->__get('userId'); ?>">Excluir</a>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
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