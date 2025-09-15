<!-- Layout principal -->
<div class="flex-grow-1 d-flex">
  <main class="flex-grow-1">

    <div class="card p-4 m-4">
      <h2 class="mb-4">Gerenciar Denúncias</h2>
      <!-- Mini DashBoard -->
      <div class="row mb-4" id="painel-resumo">
        <div class="col-md-3 mb-3">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <h6 class="card-title text-muted">Total</h6>
              <h4 id="count-total" class="text-primary">0</h4>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-3">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <h6 class="card-title text-muted">Em Análise</h6>
              <h4 id="count-analise" class="text-warning">0</h4>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-3">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <h6 class="card-title text-muted">Concluídas</h6>
              <h4 id="count-concluida" class="text-success">0</h4>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-3">
          <div class="card text-center shadow-sm border-0">
            <div class="card-body">
              <h6 class="card-title text-muted">Canceladas</h6>
              <h4 id="count-cancelada" class="text-secondary">0</h4>
            </div>
          </div>
        </div>
      </div>
      <div class="mb-3 d-flex flex-wrap gap-2">
        <button class="btn btn-success btn-sm" id="btn-aprovar"><i class="bi bi-check-circle me-1"></i>Aprovar
          Selecionadas</button>
        <button class="btn btn-secondary btn-sm" id="btn-recusar"><i class="bi bi-x-circle me-1"></i>Recusar
          Selecionadas</button>
        <button class="btn btn-danger btn-sm" id="btn-excluir-multiplas"><i class="bi bi-trash me-1"></i>Excluir
          Selecionadas</button>
      </div>
      <!-- Filtros e busca -->
      <div class="row mb-4">
        <div class="col-md-3 mb-2">
          <label for="filtro-status" class="form-label">Status</label>
          <select id="filtro-status" class="form-select">
            <option value="">Todos</option>
            <option value="Em análise">Em análise</option>
            <option value="Concluída">Concluída</option>
            <option value="Cancelada">Cancelada</option>
          </select>
        </div>
        <div class="col-md-3 mb-2">
          <label for="filtro-tipo" class="form-label">Tipo de Crime</label>
          <select id="filtro-tipo" class="form-select">
            <option value="">Todos</option>
            <option value="Pesca Ilegal">Pesca Ilegal</option>
            <option value="Poluição">Poluição</option>
            <option value="Embarcação Suspeita">Embarcação Suspeita</option>
            <option value="Outro">Outro</option>
          </select>
        </div>
        <div class="col-md-4 mb-2">
          <label for="campo-busca" class="form-label">Buscar por ID ou Descrição</label>
          <input type="text" id="campo-busca" class="form-control" placeholder="Digite um ID ou termo..." />
        </div>
        <div class="col-md-2 d-flex align-items-end mb-2">
          <button class="btn btn-outline-primary w-100" id="btn-aplicar-filtros">
            <i class="bi bi-filter"></i> Filtrar
          </button>
        </div>
      </div>

      <!-- Tabela de denúncias -->
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th><input type="checkbox" id="check-todos"></th>
              <th data-sort="id" style="cursor: pointer;">ID</th>
              <th data-sort="tipo" style="cursor: pointer;">Tipo</th>
              <th data-sort="data" style="cursor: pointer;">Data</th>
              <th data-sort="local" style="cursor: pointer;">Local</th>
              <th data-sort="status" style="cursor: pointer;">Status</th>
              <th class="text-center">Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr id="denuncia-001" data-status="Em análise" data-tipo="Pesca Ilegal"
              data-descricao="Atividade suspeita de pesca em área restrita.">
              <td><input type="checkbox" class="check-denuncia"></td>
              <td>#001</td>
              <td>Pesca Ilegal</td>
              <td>10/06/2025</td>
              <td>-23.5505, -46.6333</td>
              <td><span class="badge bg-warning text-dark">Em análise</span></td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-info me-1" onclick="abrirModalVisualizar('001')"><i
                    class="bi bi-eye"></i></button>
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar()"><i
                    class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="abrirModalExcluir('001')"><i
                    class="bi bi-trash"></i></button>
              </td>
            </tr>

            <tr id="denuncia-002" data-status="Concluída" data-tipo="Poluição"
              data-descricao="Lançamento irregular de resíduos no mar.">
              <td><input type="checkbox" class="check-denuncia"></td>
              <td>#002</td>
              <td>Poluição</td>
              <td>12/06/2025</td>
              <td>-22.9035, -43.2096</td>
              <td><span class="badge bg-success">Concluída</span></td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-info me-1" onclick="abrirModalVisualizar('002')"><i
                    class="bi bi-eye"></i></button>
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar()"><i
                    class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="abrirModalExcluir('002')"><i
                    class="bi bi-trash"></i></button>
              </td>
            </tr>

            <tr id="denuncia-003" data-status="Cancelada" data-tipo="Embarcação Suspeita"
              data-descricao="Movimentação incomum próximo à costa.">
              <td><input type="checkbox" class="check-denuncia"></td>
              <td>#003</td>
              <td>Embarcação Suspeita</td>
              <td>09/06/2025</td>
              <td>-8.0476, -34.8770</td>
              <td><span class="badge bg-secondary">Cancelada</span></td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-info me-1" onclick="abrirModalVisualizar('003')"><i
                    class="bi bi-eye"></i></button>
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar()"><i
                    class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="abrirModalExcluir('003')"><i
                    class="bi bi-trash"></i></button>
              </td>
            </tr>

            <tr id="denuncia-004" data-status="Em análise" data-tipo="Outro"
              data-descricao="Denúncia de movimentação marítima irregular.">
              <td><input type="checkbox" class="check-denuncia"></td>
              <td>#004</td>
              <td>Outro</td>
              <td>14/06/2025</td>
              <td>-16.6809, -49.2539</td>
              <td><span class="badge bg-warning text-dark">Em análise</span></td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-info me-1" onclick="abrirModalVisualizar('004')"><i
                    class="bi bi-eye"></i></button>
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar()"><i
                    class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="abrirModalExcluir('004')"><i
                    class="bi bi-trash"></i></button>
              </td>
            </tr>

            <tr id="denuncia-005" data-status="Concluída" data-tipo="Pesca Ilegal"
              data-descricao="Flagrante de pesca com redes ilegais.">
              <td><input type="checkbox" class="check-denuncia"></td>
              <td>#005</td>
              <td>Pesca Ilegal</td>
              <td>08/06/2025</td>
              <td>-3.1190, -60.0217</td>
              <td><span class="badge bg-success">Concluída</span></td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-info me-1" onclick="abrirModalVisualizar('005')"><i
                    class="bi bi-eye"></i></button>
                <button class="btn btn-sm btn-outline-primary me-1" onclick="abrirModalEditar()"><i
                    class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="abrirModalExcluir('005')"><i
                    class="bi bi-trash"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>



<!-- Modal de Visualização -->
<div class="modal fade" id="modalVisualizar" tabindex="-1" aria-labelledby="modalVisualizarLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-light">
        <h5 class="modal-title" id="modalVisualizarLabel">Detalhes da Denúncia</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <dl class="row">
          <dt class="col-sm-3">ID</dt>
          <dd class="col-sm-9" id="view-id">#001</dd>

          <dt class="col-sm-3">Moderador</dt>
          <dd class="col-sm-9" id="view-moderador">Marina Costa</dd>

          <dt class="col-sm-3">Tipo</dt>
          <dd class="col-sm-9" id="view-tipo">Pesca Ilegal</dd>

          <dt class="col-sm-3">Data</dt>
          <dd class="col-sm-9" id="view-data">10/06/2025</dd>

          <dt class="col-sm-3">Local</dt>
          <dd class="col-sm-9" id="view-local">-23.5505, -46.6333</dd>

          <dt class="col-sm-3">Status</dt>
          <dd class="col-sm-9" id="view-status"><span class="badge bg-warning text-dark">Em análise</span></dd>

          <dt class="col-sm-3">Descrição</dt>
          <dd class="col-sm-9" id="view-descricao">A denúncia relata atividade suspeita de pesca em área restrita.
          </dd>

          <dt class="col-sm-3">Mapa</dt>
          <dd class="col-sm-9">
            <div id="mapa-denuncia" style="height: 300px; border: 1px solid #ccc; border-radius: 8px;"></div>
          </dd>
        </dl>
        <hr>
        <h6>Histórico de Alterações</h6>
        <ul id="view-historico" class="list-unstyled small text-muted">
          <li>Nenhuma alteração registrada.</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal de Edição -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-light">
        <h5 class="modal-title" id="modalEditarLabel">Editar Denúncia</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <form id="formEditar">
          <input type="hidden" id="edit-id" />

          <div class="mb-3">
            <label for="edit-tipo" class="form-label">Tipo de Denúncia</label>
            <select id="edit-tipo" class="form-select" required>
              <option value="Pesca Ilegal">Pesca Ilegal</option>
              <option value="Poluição">Poluição</option>
              <option value="Embarcação Suspeita">Embarcação Suspeita</option>
              <option value="Outro">Outro</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="edit-local" class="form-label">Local (Lat, Lng)</label>
            <input type="text" class="form-control" id="edit-local" required />
          </div>
          <div id="mapa-edicao" style="height: 300px; border: 1px solid #ccc; border-radius: 8px; margin-top: 10px;">
          </div>
          <small class="text-muted">Clique no mapa para atualizar o local.</small>

          <div class="mb-3">
            <label for="edit-status" class="form-label">Status</label>
            <select id="edit-status" class="form-select" required>
              <option value="Em análise">Em análise</option>
              <option value="Concluída">Concluída</option>
              <option value="Cancelada">Cancelada</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="edit-moderador" class="form-label">Moderador Responsável</label>
            <select id="edit-moderador" class="form-select" required>
              <option value="">Selecione um moderador</option>
              <option value="moderador1">Marina Costa</option>
              <option value="moderador2">Carlos Henrique</option>
              <option value="moderador3">Rafaela Moura</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="edit-descricao" class="form-label">Descrição</label>
            <textarea id="edit-descricao" class="form-control" rows="3" required></textarea>
          </div>

          <div class="text-end">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i> Salvar Alterações
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal de Exclusão -->
<div class="modal fade" id="modalExcluir" tabindex="-1" aria-labelledby="modalExcluirLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalExcluirLabel">Confirmar Exclusão</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <p>Tem certeza que deseja excluir a denúncia <strong id="excluir-info">#...</strong>?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="confirmarExclusao">Excluir</button>
      </div>
    </div>
  </div>
</div>