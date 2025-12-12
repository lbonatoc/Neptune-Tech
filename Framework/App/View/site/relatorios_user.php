<!-- Conteúdo principal -->
<main class="container-fluid px-4 py-4">
  <div class="d-flex align-items-center">
    <h2 class="mb-2">Meus Relatórios</h2>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label for="filtroModerador" class="form-label">Filtrar por Moderador</label>
      <input type="text" class="form-control" id="filtroModerador" placeholder="Ex: João">
    </div>
    <div class="col-md-4">
      <label for="filtroData" class="form-label">Filtrar por Data</label>
      <input type="date" class="form-control" id="filtroData">
    </div>
  </div>
  <div class="table-responsive">

    <table class="table table-hover table-striped align-middle shadow-sm text-center">
      <thead class="table-dark">
        <tr>
          <th>ID do Relatório</th>
          <th>Tipo Denuncia</th>
          <th>Moderador</th>
          <th>Data</th>
          <th>Status</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody id="tabelaRelatorios">
        <?php foreach ($this->getView()->listaRelatorios as $relatorio) { ?>
          <tr>
            <td><?php echo $relatorio->__get('relatorioId'); ?></td>
            <td><?php echo $relatorio->__get('tipoDenuncia'); ?></td>
            <td><?php echo $relatorio->__get('usuarioNome'); ?></td>
            <td><?php echo $relatorio->__get('dataCriacaoRelatorio'); ?></td>
            <td><?php echo $relatorio->__get('tipoStatus'); ?></td>
            <td><a class="btn btn-primary" href='/visualizar_relatorio?id=<?php echo $relatorio->__get('relatorioId'); ?>'>Visualizar</a>
              <?php if ($relatorio->__get('tipoStatus') === "Rascunho") { ?>
                <a class="btn btn-warning" href='/editarRelatorios?id=<?php echo $relatorio->__get('relatorioId'); ?>'>Editar</a>
                <a class="btn btn-danger" href='/excluirRelatorios?id=<?php echo $relatorio->__get('relatorioId'); ?>'>Excluir</a>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
        <!-- Linhas serão preenchidas via JS -->
      </tbody>
    </table>
  </div>
</main>

<!-- Modal Detalhes -->
<div class="modal fade" id="modalDetalhes" tabindex="-1" aria-labelledby="modalDetalhesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetalhesLabel">Detalhes do Relatório</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body" id="conteudoDetalhes">
        <!-- Conteúdo será inserido via JS -->
      </div>
    </div>
  </div>
</div>