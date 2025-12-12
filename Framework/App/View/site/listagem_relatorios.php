<!-- Conteúdo principal -->
<main class="container-fluid px-4 py-4">
  <div class="card shadow-sm p-4">
    <h2 class="mb-4">Relatórios Técnicos Arquivados</h2>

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

      <table class="table table-striped table-hover align-middle shadow-sm text-center">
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
              <td>
                <span class="d-flex flex-row justify-content-evenly align-items-center">
                  <a class="btn btn-primary" href='/visualizar_relatorio?id=<?php echo $relatorio->__get('relatorioId'); ?>'>Visualizar</a>
                  <?php if ($_SESSION['moderacaoId'] > 2) { ?>
                    <a class="btn btn-danger" href='/excluirRelatorios?id=<?php echo $relatorio->__get('relatorioId'); ?>'>Excluir</a>
                  <?php } ?>
                </span>
              </td>

            </tr>
          <?php } ?>

          <?php ?>
          <?php ?>
          <!-- Linhas serão preenchidas via JS -->
        </tbody>
      </table>
    </div>
  </div>
</main>