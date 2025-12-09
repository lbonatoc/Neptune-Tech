<div class="container-fluid flex-grow-1 d-flex">
  <!-- Main -->
  <main class="flex-grow-1 px-4 py-4">
    <div class="card shadow-sm p-4">
      <h2 class="mb-4">Editar Denúncia</h2>
      <form id="formEditarDenuncia" action="denuncia/atualizar" method="POST">
        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="denunciaId" class="form-label">ID</label>
            <input type="text" class="form-control" id="denunciaId" name="denunciaId" value="<?php echo $this->getView()->Denuncia->__get("denunciaId"); ?>" readonly>
          </div>
          <div class="col-md-4 mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <select id="tipo" name="tipo" class="form-select" required>
              <option selected><?php echo $this->getView()->Denuncia->__get("tipo"); ?></option>
              <option value="Tráfico Marinho">Tráfico Marinho</option>
              <option value="Pesca Predatória">Pesca Predatória</option>
              <option value="Poluição Marinha">Poluição Marinha</option>
              <option value="Embarcação Suspeita">Embarcação Suspeita</option>
            </select>
          </div>

          <div class="col-md-4 mb-3">
            <label for="idStatus" class="form-label">Status</label>
            <input type="text" id="idStatus" name="idStatus" class="form-control" value="<?php echo $this->getView()->Denuncia->__get("status"); ?>" readonly>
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
            <input type="text" class="form-control" id="latitude" name="latitude" value="<?php echo $this->getView()->Denuncia->__get("latitude"); ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label for="longitude" class="form-label">Longitude</label>
            <input type="text" class="form-control" id="longitude" name="longitude" value="<?php echo $this->getView()->Denuncia->__get("longitude"); ?>">
          </div>
        </div>
        <div class="mb-3">
          <label for="descricao" class="form-label">Descrição</label>
          <textarea id="descricao" name="descricao" class="form-control" rows="4"><?php echo $this->getView()->Denuncia->__get("descricao"); ?></textarea>
        </div>
        <div class="mb-3">
          <label for="imagem" class="form-label">Anexar Nova Imagem Imagem</label>
          <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*""/>
            </div>
        <div class="d-flex flex-row-reverse justify-content-start">
          <button type="submit" class="btn btn-primary ms-1">
            <i class="bi bi-save me-1"></i> Salvar
          </button>

          <button id="btnCancelar" class="btn btn-danger ms-1" onclick="cancelar()">
            <i class="bi bi-save me-1"></i> Cancelar
          </button>

        </div>
      </form>
    </div>

  </main>
</div>