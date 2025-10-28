<form action="/editar_usuario/" method="POST" id="formEditarUsuario">
      <div class="mb-3">
        <label for="USERCPF" class="form-label">CPF</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-card-text"></i></span>
          <input type="text" class="form-control" name="USERCPF" id="USERCPF" value="<?php echo $this->getView()->usuario->__get('USERCPF') ;?>" required />
        </div>
      </div>

      <div class="mb-3">
        <label for="USERNAME" class="form-label">Nome ou Razão Social</label>
        <input type="text" class="form-control" name="USERNAME" id="USERNAME"  placeholder="Roberto" value="<?php echo $this->getView()->usuario->__get('USERNAME')?>" required />
      </div>

      <div class="mb-3">
        <label for="USERMAIL" class="form-label">E-mail</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control" name="USERMAIL" id="USERMAIL" value="<?php echo $this->getView()->usuario->__get('USERMAIL') ?>" required />
        </div>
      
      </div>

      <div class="mb-3">
        <label for="USERTEL" class="form-label" >Telefone</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-telephone"></i></span>
          <input type="tel" class="form-control" name="USERTEL" id="USERTEL" placeholder="(XX) XXXX-XXXX" value="<?php echo $this->getView()->usuario->__get('USERTEL') ?>" required />
        </div>
      
      </div>

      <div class="mb-3">
        <label for="USERPASSWORD" class="form-label">Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="text" class="form-control" name="USERPASSWORD" id="USERPASSWORD" value="<?php echo $this->getView()->usuario->__get('USERPASSWORD') ?>" required />
        </div>
      </div>
      <div class="mb-3" >
        <label for="USERID" class="form-label"></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="hidden" class="form-control" name="USERID" id="USERID" value="<?php echo $this->getView()->usuario->__get('USERID') ?>" required />
        </div>
      </div>

    
      <div class="d-grid mb-3">
        <button type="submit" class="btn" style="background-color:lightgray;">Cadastrar</button>
      </div>

    </form>