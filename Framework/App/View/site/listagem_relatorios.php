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
          <a class="nav-link active text-primary fw-bold" href="listagem_relatorios">📁 Arquivo de Relatórios</a>
          <hr>
          <a class="nav-link text-dark" href="relatorios_tecnicos">📝 Criação de Relatórios Técnicos</a>
          <hr>
          <a class="nav-link text-danger" href="#" onclick="fazerLogout()">
            <i class="bi bi-box-arrow-right me-2"></i>Sair
          </a>
        </nav>
      </aside>

      <!-- Conteúdo principal -->
      <main class="col-md-9 col-lg-10 px-4 py-4">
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

          <table class="table table-hover align-middle shadow-sm">
            <thead class="table-light">
              <tr>
                <th>ID da Denúncia</th>
                <th>Moderador</th>
                <th>Data</th>
                <th>Status</th>
                <th>Ações</th>
              </tr>
            </thead>
            <tbody id="tabelaRelatorios">
              <!-- Linhas serão preenchidas via JS -->
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-center py-3 bg-dark shadow-sm mt-auto">
    <small class="text-light">&copy; 2025 Neptune Guard. Todos os direitos reservados.</small>
  </footer>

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