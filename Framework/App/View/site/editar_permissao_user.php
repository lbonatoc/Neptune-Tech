<form class="card shadow m-3 p-3" action="/usuario/atualizarModeracao" method="POST" id="formEditarUsuario">

    <div class="mb-3">
        <label for="userId" class="form-label">ID do Usuario</label>
        <div class="input-group">
            <input type="number" class="form-control" name="userId" id="userId" value="<?php echo $this->getView()->usuario->__get('userId'); ?>" readonly />
        </div>
    </div>

    <div class="mb-3">
        <label for="userName" class="form-label">Nome ou Razão Social</label>
        <input type="text" class="form-control" name="userName" id="userName" placeholder="Roberto" value="<?php echo $this->getView()->usuario->__get('userName'); ?>" readonly />
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" name="email" id="email" value="<?php echo $this->getView()->usuario->__get('email'); ?>" readonly />
        </div>
    </div>
    <div class="mb-3">
        <label for="moderacaoAtual" class="form-label">Moderação atual</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="moderacaoAtual" class="form-control" name="moderacaoAtual" id="moderacaoAtual" value="<?php echo $this->getView()->usuario->__get('tipoModeracao'); ?>" readonly />
        </div>
    </div>
    <div class="mb-3">
        <label for="novaModeracao" class="form-label">Nova Moderação</label>
        <select id="novaModeracao" name="idNovaModeracao" class="form-select" aria-label="Default select example">
            <option value="<?php echo $this->getView()->usuario->__get('moderacaoId'); ?>" selected>Escolha uma opção</option>
            <?php foreach ($this->getView()->listaModeracao as $moderacao) { ?>
                <option value="<?php echo $moderacao->__get('id'); ?>"><?php echo $moderacao->__get('tipo'); ?></option>
            <?php  } ?>
        </select>
    </div>

    <div class="d-flex flex-row  justify-content-end align-items-center mb-3">
        <button type="submit" class="btn btn-primary" >Atualizar moderação do Usuário</button>
        <button type="button" class="btn btn-danger ms-1 me-1" onclick="history.back()" >Cancelar</button>
    </div>

</form>