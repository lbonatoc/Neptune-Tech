  <!-- Header -->
  <header class="d-flex justify-content-between align-items-center px-4 py-3 header-custom">
    <button id="btnVoltar" class="btn btn-link text-light d-flex align-items-center p-0 gap-1">
      <i class="bi bi-arrow-left fs-4"></i>
      <span class="fs-5">Voltar</span>
    </button>
  </header>

  <div class="container-fluid flex-grow-1 d-flex">
    <!-- Sidebar -->
    <aside class="col-md-3 col-lg-2 d-flex flex-column py-4 px-3">
      <nav class="nav flex-column">
        <a class="nav-link" href="denuncias_user">📋 Minhas Denúncias</a>
        <hr>
        <a class="nav-link text-danger" href="#" onclick="fazerLogout()">
          <i class="bi bi-box-arrow-right me-2"></i>Sair
        </a>
      </nav>
    </aside>

    <!-- Main -->
    <main class="flex-grow-1 px-4 py-4">
      <div class="card shadow-sm p-4">
        <h2 class="mb-4">Editar Denúncia</h2>
        <form id="formEditarDenuncia">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="idDenuncia" class="form-label">ID</label>
              <input type="text" class="form-control" id="idDenuncia" readonly>
            </div>

            <div class="col-md-4 mb-3">
              <label for="tipoDenuncia" class="form-label">Tipo</label>
              <select id="tipoDenuncia" class="form-select" required>
                <option value="Pesca Ilegal">Pesca Ilegal</option>
                <option value="Poluição">Poluição</option>
                <option value="Embarcação Suspeita">Embarcação Suspeita</option>
                <option value="Outro">Outro</option>
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <label for="statusDenuncia" class="form-label">Status</label>
              <input type="text" id="statusDenuncia" class="form-control" readonly>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Localização</label>
            <div class="mb-3">
              <label class="form-label">Local no Mapa</label>
              <div id="mapa" style="height: 400px; border: 1px solid #ccc;"></div>
            </div>

          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="latitude" class="form-label">Latitude</label>
              <input type="text" class="form-control" id="latitude" name="latitude" readonly>
            </div>
            <div class="col-md-6 mb-3">
              <label for="longitude" class="form-label">Longitude</label>
              <input type="text" class="form-control" id="longitude" name="longitude" readonly>
            </div>
          </div>
          <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea id="descricao" class="form-control" rows="4" required></textarea>
          </div>

          <div class="text-end">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i> Salvar
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>

  <footer class="text-center py-3 bg-dark mt-auto">
    <small class="text-light">&copy; 2025 Neptune Guard. Todos os direitos reservados.</small>
  </footer>
