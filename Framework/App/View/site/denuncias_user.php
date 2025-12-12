<!-- Layout principal -->
<div class="flex-grow-1 d-flex">

    <!-- Conteúdo principal -->
    <main class="flex-grow-1">

        <div class="card p-4 m-4">
            <!-- Tabela de denúncias -->
            <nav class="navbar bg-body-tertiary">
                <div class="d-flex flex-row justify-content-between">
                    <div class="">
                        <h2 class="mb-2">Minhas Denúncias</h2>
                    </div>
                    <?php if ($_SESSION['moderacaoId'] > 1) { ?>
                        <div class="d-flex flex-row justify-content-evenly align-items-center">
                            <form class="container-fluid" action="/denuncias/listar" method="POST">
                                <button class="btn btn-sm btn-outline-primary " type="submit">Denuncias de todos os usuários</button>
                            </form>
                            <form class="container-fluid" action="/denuncias_user" method="POST">
                                <button class="btn btn-sm btn-outline-warning p-2" type="submit">Apenas as minhas</button>
                            </form>
                        </div>
                    <?php  } ?>
                    <div class="row mb-3 px-3">
                        <div class="col-md-4">
                            <input id="filtroTexto" type="text" class="form-control" placeholder="Filtrar por texto...">
                        </div>

                        <div class="col-md-3">
                            <select id="filtroStatus" class="form-select">
                                <option value="">Todos os status</option>
                                <option value="Pendente">Pendente</option>
                                <option value="Em análise">Em análise</option>
                                <option value="Concluída">Concluída</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select id="filtroTipo" class="form-select">
                                <option value="">Todos os tipos</option>
                                <option value="Poluição">Poluição</option>
                                <option value="Pesca Ilegal">Pesca Ilegal</option>
                                <option value="Vazamento">Vazamento</option>
                            </select>
                        </div>
                    </div>

                </div>
            </nav>

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nome de Usuario</th>
                            <th>Tipo</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->getView()->listaDenuncias as $denuncia) { ?>
                            <tr id="<?php echo $denuncia->__get('denunciaId'); ?>">
                                <td><?php echo $denuncia->__get('denunciaId'); ?></td>
                                <td><?php echo $denuncia->__get('userName'); ?></td>
                                <td><?php echo $denuncia->__get('tipo'); ?></td>
                                <td><?php echo $denuncia->__get('dataDenuncia'); ?></td>
                                <td><span class="badge bg-warning text-dark"><?php echo $denuncia->__get('status'); ?></span></td>
                                <td class="text-center">
                                    <a class="btn btn-sm btn-outline-info me-1" href='/detalhes_denuncias?id=<?php echo $denuncia->__get('denunciaId'); ?>'>Detalhes<i
                                            class="bi bi-eye"></i></a>
                                    <a class="btn btn-sm btn-outline-warning" href="/editar_denuncia?id=<?php echo $denuncia->__get('denunciaId') ?>">Editar</a>
                                    <a class="btn btn-sm btn-outline-danger" href="/denuncia/excluir?id=<?php echo $denuncia->__get('denunciaId'); ?>">Excluir<i
                                            class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php } ?>
                        <!-- Mais denúncias futuras aqui -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modais: Visualizar / Editar / Excluir -->
<!-- Modal Visualizar -->
<div class="modal fade" id="modalVisualizar" tabindex="-1" aria-labelledby="modalVisualizarLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-light">
                <h5 class="modal-title" id="modalVisualizarLabel">Detalhes da Denúncia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-sm-3">ID</dt>
                    <dd class="col-sm-9" id="view-id">#001</dd>
                    <dt class="col-sm-3">Tipo</dt>
                    <dd class="col-sm-9" id="view-tipo"></dd>
                    <dt class="col-sm-3">Data</dt>
                    <dd class="col-sm-9" id="view-data"></dd>
                    <dt class="col-sm-3">Local</dt>
                    <dd class="col-sm-9" id="view-local"></dd>
                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9" id="view-status"></dd>
                    <dt class="col-sm-3">Descrição</dt>
                    <dd class="col-sm-9" id="view-descricao"></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal Exclusão -->
<div class="modal fade" id="modalExcluir" tabindex="-1" aria-labelledby="modalExcluirLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalExcluirLabel">Confirmar Exclusão</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir a denúncia <strong id="excluir-info">#...</strong>?</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-danger" id="confirmarExclusao">Excluir</button>
            </div>
        </div>
    </div>
</div>