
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

          <a class="nav-link active text-primary fw-bold" href="relatorios">📊 Relatórios Gerais</a>
          <a class="nav-link text-dark" href="listagem_relatorios">📁 Arquivo de Relatórios</a>
          <hr>
          <a class="nav-link text-dark" href="relatorios_tecnicos">📝 Criação de Relatórios Técnicos</a>

          <hr>
          <a class="nav-link text-danger" href="#" onclick="fazerLogout()">
            <i class="bi bi-box-arrow-right me-2"></i>Sair
          </a>
        </nav>
      </aside>

      <!-- Main -->
      <main class="col-md-9 col-lg-10 px-4 py-4">
        <h2 class="mb-4">Relatórios de Denúncias</h2>

        <!-- Filtro por mês -->
        <div class="mb-3">
          <label for="filtroMes" class="form-label">Selecionar Mês:</label>
          <select class="form-select w-auto" id="filtroMes">
            <option value="janeiro">Janeiro</option>
            <option value="fevereiro">Fevereiro</option>
            <option value="marco">Março</option>
            <!-- adicione mais meses se quiser -->
          </select>
        </div>

        <!-- Gráfico de barras -->
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <canvas id="graficoDenuncias" height="100"></canvas>
          </div>
        </div>

        <!-- Gráfico de pizza -->
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Tipos de Denúncia</h5>
            <canvas id="graficoTipos"  height="400" style="max-width: 600px; margin: auto;"></canvas>
          </div>
        </div>
      </main>

      <!-- Footer -->
      <footer class="text-center py-3 bg-dark shadow-sm mt-auto">
        <small class="text-light">&copy; 2025 Neptune Guard. Todos os direitos reservados.</small>
      </footer>
