<!-- Header -->

<!-- Conteúdo principal -->
<main class="container-fluid px-4 py-4"> 
    <h2 class="mb-4">Nova Denúncia</h2>
    <div class="card shadow-sm p-4">   
        <form>
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de Denúncia</label>
                <select class="form-select" id="tipo" required>
                    <option value="">Selecione</option>
                    <option value="pesca">Pesca Ilegal</option>
                    <option value="poluicao">Poluição</option>
                    <option value="embarque">Embarcação Suspeita</option>
                    <option value="trafico">Tráfico Ilegal</option>
                    <option value="outro">Outro</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Selecione o Local da Ocorrência</label>
                <div id="map" style="height: 300px; border-radius: 10px;"></div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" class="form-control" id="latitude" name="latitude" readonly />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" class="form-control" id="longitude" name="longitude" readonly />
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" rows="4" placeholder="Adicione algo a mais..."
                    required></textarea>
            </div>

            <div class="mb-3">
                <label for="arquivo" class="form-label">Anexar Imagem (opcional)</label>
                <input type="file" class="form-control" id="arquivo" accept="image/*" />
            </div>

            <div class="form-check form-switch mb-4">
                <input class="form-check-input" type="checkbox" id="anonima" />
                <label class="form-check-label" for="anonima">Desejo manter anonimato</label>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-send-fill me-1"></i> Enviar Denúncia
            </button>
        </form>
    </div>
</main>
