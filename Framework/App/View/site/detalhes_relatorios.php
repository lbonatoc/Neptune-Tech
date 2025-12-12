<!-- Layout -->
<div class="container-fluid flex-grow-1 d-flex flex-column">


    <!-- Conteúdo Principal -->
    <main class="col-md-9 col-lg-10 px-4 py-4">
        
        <div id="conteudoRelatorio" class="card shadow-sm p-4">
            <h2 class="mb-4">Detalhes do Relatório Técnico</h2>
            <div class="row g-3">
                <!-- ID da denúncia -->
                <div class="col-md-6">
                    <label for="denunciaId" class="form-label">ID da Denúncia</label>
                    <input type="text" class="form-control" id="denunciaId" name="denunciaId" placeholder="Ex: 12345" value="<?php echo $this->getView()->Relatorio->__get('denunciaId'); ?>" required readonly/>

                    <label for="tipoDenuncia" class="form-label">Tipo da Denuncia</label>
                    <input type="text" class="form-control" id="tipoDenuncia" name="tipoDenuncia" placeholder="Ex: 12345" value="<?php echo $this->getView()->Relatorio->__get('tipoDenuncia'); ?>" required readonly/>
                    
                    <button type="button" class="btn btn-outline-primary mt-1" onclick="window.location.href='/detalhes_denuncia?id='<?php echo $this->getView()->Relatorio->__get('denunciaId'); ?>'">Ir para Denuncia</button>
                </div>

                <!-- Status do relatório -->
                <div class="col-md-6">
                    <label for="tipoStatus" class="form-label">Status do Relatório</label>
                    <input type="text" class="form-control" id="tipoStatus" name="tipoStatus" value="<?php echo $this->getView()->Relatorio->__get('tipoStatus'); ?>" readonly>
                </div>

                <!-- Moderador responsável -->
                <div class="col-12">
                    <label for="usuarioId" class="form-label">ID Moderador Responsável</label>
                    <input type="text" class="form-control" id="usuarioId" name="usuarioId"
                    placeholder="Ex: João Carlos / ID 0021" value="<?php echo $_SESSION['userId'] ?>" required readonly />
                    <label for="usuarioNome" class="form-label">Nome Moderador Responsável</label>
                    <input type="text" class="form-control" id="usuarioNome" name="usuarioNome"
                        placeholder="Ex: João Carlos / ID 0021" value="<?php echo $this->getView()->Relatorio->__get('usuarioNome'); ?>" required readonly />
                </div>

                <!-- Resumo da investigação -->
                <div class="col-12">
                    <label for="resumo" class="form-label">Resumo da Investigação</label>
                    <textarea class="form-control" id="resumo" name="resumo" rows="5"
                        placeholder="Descreva aqui o que foi apurado..." readonly><?php echo $this->getView()->Relatorio->__get('resumo'); ?></textarea>
                </div>

                <!-- Comentários adicionais -->
                <div class="col-12">
                    <label for="observacoes" class="form-label">Comentários Adicionais</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3"
                        placeholder="Observações relevantes..." readonly><?php echo $this->getView()->Relatorio->__get('observacoes'); ?></textarea>
                </div>

                <!-- Anexos -->
                <div class="col-12">
                    <label for="arquivos" class="form-label">Anexos</label>
                    <input class="form-control" type="image" id="arquivos" name="arquivos" value="<?php echo $this->getView()->Relatorio->__get('arquivos'); ?>" />
                    <small class="text-muted">Você pode anexar documentos, imagens ou áudios.</small>
                    <div id="listaAnexos" class="mt-2"></div>
                </div>
            </div>

            <div class="text-end mt-4">
                <button id="btnSalvarRelatorio" type="" class="btn btn-primary" onclick="history.back()">Voltar</button>
            </div>
        </div>

        <button class="btn btn-outline-primary mt-2" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>Imprimir Relatório
        </button>
    </main>

</div>