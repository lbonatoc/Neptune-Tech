<!-- Conteúdo principal -->
<main class="container-fluid px-4 py-4">
  <h2 class="mb-4">Relatório Técnico</h2>

  <form id="formEstudo" class="card shadow-sm p-4" action="/relatorio/alterar" method="POST">
    <div class="row g-3">
      <input type="number" class="form-control" id="relatorioId" name="relatorioId" placeholder="Ex: 12345" value="<?php echo $this->getView()->Relatorio->__get('relatorioId'); ?>" required hidden />
      <!-- ID da denúncia -->
      <div class="col-md-6">
        <label for="denunciaId" class="form-label">ID da Denúncia</label>
          <input type="text" class="form-control" id="denunciaId" name="denunciaId" placeholder="Ex: 12345" value="<?php echo $this->getView()->Relatorio->__get('denunciaId'); ?>" required />
        <button type="button" class="btn btn-outline-primary mt-1" onclick="window.location.href='/denuncias/listar'">Procurar denuncia</button>
      </div>

      <!-- Status do relatório -->
      <div class="col-md-6">
        <label for="tipoStatus" class="form-label">Status do Relatório</label>
        <select class="form-select" id="tipoStatus" name="tipoStatus">
          <option value="Rascunho" selected><?php echo $this->getView()->Relatorio->__get('tipoStatus');  ?></option>
          <option value="Rascunho">Rascunho</option>
          <option value="Finalizada">Finalizada</option>
        </select>
      </div>

      <!-- Moderador responsável -->
      <div class="col-12">
        <label for="usuarioId" class="form-label">Moderador Responsável</label>
        <input type="text" class="form-control" id="usuarioId" name="usuarioId"
          placeholder="Ex: João Carlos / ID 0021" value="<?php echo $this->getView()->Relatorio->__get('usuarioId'); ?>" required readonly />
      </div>

      <!-- Resumo da investigação -->
      <div class="col-12">
        <label for="resumo" class="form-label">Resumo da Investigação</label>
        <textarea class="form-control" id="resumo" name="resumo" rows="5"
          placeholder="Descreva aqui o que foi apurado..."><?php echo $this->getView()->Relatorio->__get('resumo'); ?></textarea>
      </div>

      <!-- Comentários adicionais -->
      <div class="col-12">
        <label for="observacoes" class="form-label">Comentários Adicionais</label>
        <textarea class="form-control" id="observacoes" name="observacoes" rows="3"
          placeholder="Observações relevantes..."><?php echo $this->getView()->Relatorio->__get('observacoes'); ?></textarea>
      </div>

      <!-- Anexos -->
      <div class="col-12">
        <label for="arquivos" class="form-label">Novo anexos</label>
        <input class="form-control" type="file" id="arquivos" name="arquivos" />
        <small class="text-muted">Você pode anexar documentos, imagens ou áudios.</small>
        <div id="listaAnexos" class="mt-2"></div>
      </div>
    </div>

    <div class="text-end mt-4">
      <button id="btnSalvarRelatorio" type="submit" class="btn btn-success">Salvar Relatório</button>
      <button id="btnSalvarRelatorio" type="button" class="btn btn-danger" onclick="history.back()">Cancelar</button>
    </div>
  </form>
</main>