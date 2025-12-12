<!-- Header -->

<!-- Conteúdo principal -->
<main class="container-fluid px-4 py-4">
    <div class="card shadow-sm p-4">
        <div class="d-flex align-items-center">
            <h2 class="mb-4">Nova Denúncia</h2>
        </div>
        <form action="denuncias/inserir" method="POST">
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de Denúncia</label>
                <select class="form-select" id="tipo" name="tipo" required>
                    <option value="">Selecione</option>
                    <option value="Pesca Predatoria">Pesca Ilegal</option>
                    <option value="Poluicao Marinha">Poluição Marinha</option>
                    <option value="Embarcacao Suspeita">Embarcação Suspeita</option>
                    <option value="Trafico Marinho">Tráfico Marinho</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Selecione o Local da Ocorrência</label>
                <div id="map" style="height: 300px; border-radius: 10px;"></div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" class="form-control" id="latitude" name="latitude" required />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" class="form-control" id="longitude" name="longitude" required />
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="4" placeholder="Adicione algo a mais..."
                    required></textarea>
            </div>

            <div class="mb-3">
                <label for="imagem" class="form-label">Anexar Imagem (opcional)</label>
                <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*" />
            </div>

            <div class="form-check form-switch mb-4">
                <input class="form-check-input" type="checkbox" id="anonimato" name="anonimato" value="1" />
                <label class="form-check-label" for="anonimato">Desejo manter anonimato</label>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-send-fill me-1"></i> Enviar Denúncia
            </button>
        </form>
    </div>
</main>