
  <!-- Layout principal -->
  <div class="flex-grow-1 d-flex">
     
      <!-- Conteúdo principal -->
      <main class="flex-grow-1">
          <div class="card p-4 m-4">
              <h2 class="mb-4">Minhas Denúncias</h2>

              <!-- Tabela de denúncias -->
              <div class="table-responsive">
                  <table class="table table-striped table-hover align-middle">
                      <thead class="table-primary">
                          <tr>
                              <th>ID</th>
                              <th>Tipo</th>
                              <th>Data</th>
                              <th>Local</th>
                              <th>Status</th>
                              <th class="text-center">Ações</th>
                          </tr>
                      </thead>
                      <tbody>
                          <tr id="denuncia-001">
                              <td>#001</td>
                              <td>Pesca Ilegal</td>
                              <td>10/06/2025</td>
                              <td>-23.5505, -46.6333</td>
                              <td><span class="badge bg-warning text-dark">Em análise</span></td>
                              <td class="text-center">
                                  <button class="btn btn-sm btn-outline-info me-1" onclick="abrirModalVisualizar()"><i
                                          class="bi bi-eye"></i></button>
                                  <button class="btn btn-sm btn-outline-primary me-1"
                                      onclick="editarDenuncia('001', 
                                        'Pesca Ilegal',
                                        '-23.5505, -46.6333',
                                        '10/06/2025',
                                        'A denúncia relata atividade suspeita de pesca em área restrita.',
                                        'Em análise'
                                        )">
                                      <i class="bi bi-pencil"></i>
                                  </button>
                                  <button class="btn btn-sm btn-outline-danger" onclick="abrirModalExcluir('001')"><i
                                          class="bi bi-trash"></i></button>
                              </td>
                          </tr>
                          <!-- Mais denúncias futuras aqui -->
                      </tbody>
                  </table>
              </div>
          </div>
      </main>
  </div>

  <!-- Modais: Visualizar / Editar / Excluir -->
  <!-- Modal Visualizar -->
  <div class="modal fade" id="modalVisualizar" tabindex="-1" aria-labelledby="modalVisualizarLabel"
      aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content">
              <div class="modal-header bg-primary text-light">
                  <h5 class="modal-title" id="modalVisualizarLabel">Detalhes da Denúncia</h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                      aria-label="Fechar"></button>
              </div>
              <div class="modal-body">
                  <dl class="row">
                      <dt class="col-sm-3">ID</dt>
                      <dd class="col-sm-9" id="view-id">#001</dd>
                      <dt class="col-sm-3">Tipo</dt>
                      <dd class="col-sm-9" id="view-tipo"></dd>
                      <dt class="col-sm-3">Data</dt>
                      <dd class="col-sm-9" id="view-data"></dd>
                      <dt class="col-sm-3">Local</dt>
                      <dd class="col-sm-9" id="view-local"></dd>
                      <dt class="col-sm-3">Status</dt>
                      <dd class="col-sm-9" id="view-status"></dd>
                      <dt class="col-sm-3">Descrição</dt>
                      <dd class="col-sm-9" id="view-descricao"></dd>
                  </dl>
              </div>
              <div class="modal-footer">
                  <button class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
              </div>
          </div>
      </div>
  </div>


  <!-- Modal Exclusão -->
  <div class="modal fade" id="modalExcluir" tabindex="-1" aria-labelledby="modalExcluirLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
              <div class="modal-header bg-danger text-white">
                  <h5 class="modal-title" id="modalExcluirLabel">Confirmar Exclusão</h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                      aria-label="Fechar"></button>
              </div>
              <div class="modal-body">
                  <p>Tem certeza que deseja excluir a denúncia <strong id="excluir-info">#...</strong>?</p>
              </div>
              <div class="modal-footer">
                  <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                  <button class="btn btn-danger" id="confirmarExclusao">Excluir</button>
              </div>
          </div>
      </div>
  </div>