<!-- Conteúdo principal -->
<main class="container-fluid px-4 py-4">
  <h2 class="mb-4">Meus Relatórios</h2>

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

    <table class="table table-hover align-middle shadow-sm">
      <thead class="table-light">
        <tr>
          <th class="text-center">ID do Relatório</th>
          <th class="text-center">Tipo Denuncia</th>
          <th class="text-center">Moderador</th>
          <th class="text-center">Data</th>
          <th class="text-center">Status</th>
          <th class="text-center">Ações</th>
        </tr>
      </thead>
      <tbody id="tabelaRelatorios">
        <?php foreach($this->getView()->listaRelatorios as $relatorio) {?> 
            <tr>
              <td class="text-center"><?php echo $relatorio->__get('relatorioId');?></td>
              <td class="text-center"><?php echo $relatorio->__get('tipoDenuncia');?></td>
              <td class="text-center"><?php echo $relatorio->__get('usuarioNome');?></td>
              <td class="text-center"><?php echo $relatorio->__get('dataCriacaoRelatorio');?></td>
              <td class="text-center"><?php echo $relatorio->__get('tipoStatus');?></td>
              <td class="text-center"><a class="btn btn-primary" href='/visualizar_relatorio?id=<?php echo $relatorio->__get('relatorioId') ;?>'>Visualizar</a>
              <?php if($relatorio->__get('tipoStatus') === "Rascunho") {?>
                <a class="btn btn-warning" href='/editarRelatorios?id=<?php echo $relatorio->__get('relatorioId') ;?>'>Editar</a>
                <a class="btn btn-danger" href='/excluirRelatorios?id=<?php echo $relatorio->__get('relatorioId') ;?>'>Excluir</a>
              <?php } ?>
              </td>
            </tr>
        <?php }?> 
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