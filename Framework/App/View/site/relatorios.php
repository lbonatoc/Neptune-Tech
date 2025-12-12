<!-- Main -->
<main class="container-fluid px-4 py-4">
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
      <canvas id="graficoTipos" height="400" style="max-width: 600px; margin: auto;"></canvas>
    </div>
  </div>
</main>