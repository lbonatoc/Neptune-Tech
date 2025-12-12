<!-- Header -->

<!-- Conteúdo principal -->
<main class="container-fluid px-4 py-4">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4">Detalhes Denuncia</h2>
        <form action="" method="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="denunciaId" class="form-label">identificador Denuncia</label>
                    <input class="form-control" id="denunciaId" name="denunciaId" type='text' value="<?php echo $this->getView()->Denuncia->__get('denunciaId'); ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tipo" class="form-label">Tipo de Denúncia</label>
                    <input class="form-control" id="tipo" name="tipo" type='text' value="<?php echo $this->getView()->Denuncia->__get('tipo'); ?>" readonly>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="dataDenuncia" class="form-label">Data da Denuncia</label>
                    <input class="form-control" id="dataDenuncia" name="dataDenuncia" type='text' value="<?php echo $this->getView()->Denuncia->__get('dataDenuncia'); ?>" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="idStatus" class="form-label">Status</label>
                    <input class="form-control" id="idStatus" name="idStatus" type='text' value="<?php echo $this->getView()->Denuncia->__get('idStatus'); ?>" readonly>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Local da Ocorrência</label>
                <div id="mapa" style="height: 300px; border-radius: 10px;"></div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" class="form-control" id="latitude" name="latitude" value="<?php echo $this->getView()->Denuncia->__get('latitude'); ?>" readonly />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" class="form-control" id="longitude" name="longitude" value="<?php echo $this->getView()->Denuncia->__get('longitude'); ?>" readonly />
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="descricao" rows="4" placeholder="Sua descrição está vazia" readonly
                    required><?php echo $this->getView()->Denuncia->__get('descricao'); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="imagem" class="form-label">Anexar Imagem (opcional)</label>
                <!-- <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*" /> -->
                <p>Carregamento das imagens indisponivel no momento</p>
                <img id="imagem" src="<?php echo $this->getView()->Denuncia->__get('imagem'); ?>" type="image/*">
            </div>

            <div class="form-check form-switch mb-4">
                <label class="form-check-label" for="anonimato">Anonimato: <?php echo $this->getView()->Denuncia->__get('anonimato'); ?></label>
            </div>
            <div class="text-end">
                <a type="" class="btn btn-primary" onclick="window.location.href = 'denuncias_user' ">
                    <i class="bi bi-send-fill me-1"></i> Voltar
                </a>

                <?php if ($_SESSION['moderacaoId'] > 1) { ?>

                    <a type="" class="btn btn-success" onclick="window.location.href = 'relatorio/denuncia/selecionar?id=<?php echo $this->getView()->Denuncia->__get('denunciaId'); ?>' ">
                        <i class="bi bi-send-fill me-1"></i> Criar Relatório
                    </a>

                <?php } ?>
                <a type="" class="btn btn-danger" onclick="window.location.href = 'denuncia/excluir?id=<?php echo $this->getView()->Denuncia->__get('denunciaId'); ?>' ">
                    <i class="bi bi-send-fill me-1"></i> Excluir
                </a>
            </div>
        </form>
    </div>
</main>