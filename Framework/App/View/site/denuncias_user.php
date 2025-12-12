<!-- Layout principal -->
<div class="flex-grow-1 d-flex">

    <!-- Conteúdo principal -->
    <main class="flex-grow-1">

        <div class="card p-4 m-4">
            <!-- Tabela de denúncias -->
            <nav class="navbar bg-body-tertiary px-3 py-3">

                <div class="container-fluid">

                    <!-- TÍTULO -->
                    <div class="d-flex align-items-center">
                        <h2 class="mb-2">Minhas Denúncias</h2>
                    </div>

                    <!-- BOTÕES DE MODERAÇÃO (somente se permitido) -->
                    <?php if ($_SESSION['moderacaoId'] > 1) { ?>
                        <div class="d-flex gap-2">

                            <form action="/denuncias/listar" method="POST">
                                <button class="btn btn-sm btn-outline-primary" type="submit">
                                    Denuncias de todos os usuários
                                </button>
                            </form>

                            <form action="/denuncias_user" method="POST">
                                <button class="btn btn-sm btn-outline-warning" type="submit">
                                    Apenas as minhas
                                </button>
                            </form>

                        </div>
                    <?php } ?>

                    <!-- FILTROS -->
                    <div class="d-flex gap-2">

                        <input id="filtroTexto" type="text" class="form-control"
                            placeholder="Filtrar por texto..." style="width: 200px;">

                        <select id="filtroStatus" class="form-select" style="width: 150px;">
                            <option value="">Todos os status</option>
                            <option value="Pendente">Pendente</option>
                            <option value="Em analise">Em análise</option>
                            <option value="Concluida">Concluída</option>
                        </select>

                        <select id="filtroTipo" class="form-select" style="width: 180px;">
                            <option value="">Todos os tipos</option>
                            <option value="Poluicao Marinha">Poluição</option>
                            <option value="Pesca Ilegal">Pesca Ilegal</option>
                            <option value="Trafico Marinho">Tráfico Marinho</option>
                            <option value="Embarcacao Suspeita">Embarcação Suspeita</option>
                        </select>

                    </div>

                </div>

            </nav>

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle shadow-sm text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome de Usuario</th>
                            <th>Tipo</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($this->getView()->listaDenuncias as $denuncia) { ?>
                            <tr id="<?php echo $denuncia->__get('denunciaId'); ?>">
                                <td><?php echo $denuncia->__get('denunciaId'); ?></td>
                                <td><?php echo $denuncia->__get('userName'); ?></td>
                                <td><?php echo $denuncia->__get('tipo'); ?></td>
                                <td><?php echo $denuncia->__get('dataDenuncia'); ?></td>
                                <?php if ($denuncia->__get('status') == 'Pendente') { ?>
                                    <td><span class="badge bg-secondary text-light"><?php echo $denuncia->__get('status'); ?></span></td>
                                <?php } elseif ($denuncia->__get('status') == 'Em analise') { ?>
                                    <td><span class="badge bg-warning text-light"><?php echo $denuncia->__get('status'); ?></span></td>
                                <?php } else { ?>
                                    <td><span class="badge bg-success text-light"><?php echo $denuncia->__get('status'); ?></span></td>
                                <?php } ?>
                                <td>
                                    <a class="btn btn-sm btn-outline-info me-1" href='/detalhes_denuncias?id=<?php echo $denuncia->__get('denunciaId'); ?>'>Detalhes<i
                                            class="bi bi-eye"></i></a>
                                    <?php if ($denuncia->__get('status') != "Concluida") { ?>
                                        <a class="btn btn-sm btn-outline-warning" href="/editar_denuncias?id=<?php echo $denuncia->__get('denunciaId') ?>">Editar</a>
                                        <a class="btn btn-sm btn-outline-danger" href="/denuncia/excluir?id=<?php echo $denuncia->__get('denunciaId'); ?>">Excluir<i
                                        <?php  } elseif ($denuncia->__get('status') == "Concluida") { ?>
                                            <a class="btn btn-sm btn-outline-primary" href="/visualizar_relatorio_denuncia?id=<?php echo $denuncia->__get('denunciaId'); ?>">Relatório<i
                                        
                                    <?php } ?>
                                            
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