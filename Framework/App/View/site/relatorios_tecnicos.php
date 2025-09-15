  <!-- Header -->
  <header class="d-flex justify-content-between align-items-center px-4 py-3 header-custom">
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
          <a class="nav-link text-dark" href="relatorios">📊 Relatórios Gerais</a>
          <a class="nav-link text-dark" href="listagem_relatorios">📁 Arquivo de Relatórios</a>
          <hr>
          <a class="nav-link active text-primary fw-bold" href="relatorios_tecnicos">📝 Criação de Relatórios
            Técnicos</a>
          <hr>
          <a class="nav-link text-danger" href="#" onclick="fazerLogout()">
            <i class="bi bi-box-arrow-right me-2"></i>Sair
          </a>
        </nav>
      </aside>

      <!-- Conteúdo principal -->
      <main class="col-md-9 col-lg-10 px-4 py-4">
        <h2 class="mb-4">Relatório Técnico</h2>

        <form id="formEstudo" class="card shadow-sm p-4">
          <div class="row g-3">
            <!-- ID da denúncia -->
            <div class="col-md-6">
              <label for="denunciaId" class="form-label">ID da Denúncia</label>
              <input type="text" class="form-control" id="denunciaId" placeholder="Ex: 12345" required />
            </div>

            <!-- Status do relatório -->
            <div class="col-md-6">
              <label for="statusRelatorio" class="form-label">Status do Relatório</label>
              <select class="form-select" id="statusRelatorio">
                <option value="rascunho">Rascunho</option>
                <option value="finalizado">Finalizado</option>
              </select>
            </div>

            <!-- Moderador responsável -->
            <div class="col-12">
              <label for="moderadorResponsavel" class="form-label">Moderador Responsável</label>
              <input type="text" class="form-control" id="moderadorResponsavel"
                placeholder="Ex: João Carlos / ID 0021" />
            </div>

            <!-- Resumo da investigação -->
            <div class="col-12">
              <label for="resumoCaso" class="form-label">Resumo da Investigação</label>
              <textarea class="form-control" id="resumoCaso" rows="5"
                placeholder="Descreva aqui o que foi apurado..."></textarea>
            </div>

            <!-- Comentários adicionais -->
            <div class="col-12">
              <label for="comentarios" class="form-label">Comentários Adicionais</label>
              <textarea class="form-control" id="comentarios" rows="3"
                placeholder="Observações relevantes..."></textarea>
            </div>

            <!-- Anexos -->
            <div class="col-12">
              <label for="anexos" class="form-label">Anexos</label>
              <input class="form-control" type="file" id="anexos" multiple />
              <small class="text-muted">Você pode anexar documentos, imagens ou áudios.</small>
              <div id="listaAnexos" class="mt-2"></div>
            </div>
          </div>

          <div class="text-end mt-4">
            <button id="btnSalvarRelatorio" type="submit" class="btn btn-success">Salvar Relatório</button>
          </div>
        </form>
      </main>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-center py-3 bg-dark shadow-sm mt-auto">
    <small class="text-light">&copy; 2025 Neptune Guard. Todos os direitos reservados.</small>
  </footer>