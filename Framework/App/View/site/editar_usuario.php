<form action="/usuario/atualizar" method="POST" id="formEditarUsuario">
      <div class="mb-3">
        <label for="cpf" class="form-label">CPF</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-card-text"></i></span>
          <input type="text" class="form-control" name="cpf" id="cpf" value="<?php echo $this->getView()->usuario->__get('cpf') ;?>" required />
        </div>
      </div>

      <div class="mb-3">
        <label for="userName" class="form-label">Nome ou Razão Social</label>
        <input type="text" class="form-control" name="userName" id="userName"  placeholder="Roberto" value="<?php echo $this->getView()->usuario->__get('userName');?>" required />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control" name="email" id="email" value="<?php echo $this->getView()->usuario->__get('email') ;?>" required />
        </div>
      
      </div>

      <div class="mb-3">
        <label for="telefone" class="form-label" >Telefone</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-telephone"></i></span>
          <input type="tel" class="form-control" name="telefone" id="telefone" placeholder="(XX) XXXX-XXXX" value="<?php echo $this->getView()->usuario->__get('telefone') ;?>" required />
        </div>
      
      </div>

      <div class="mb-3">
        <label for="senha" class="form-label">Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="text" class="form-control" name="senha" id="senha" value="<?php echo $this->getView()->usuario->__get('senha') ;?>" required />
        </div>
      </div>
      <div class="mb-3" >
        <label for="userId" class="form-label"></label>
        <div class="input-group">
          <input type="hidden" class="form-control" name="userId" id="userId" value="<?php echo $this->getView()->usuario->__get('userId'); ?>" required />
        </div>
      </div>

    
      <div class="d-grid mb-3">
        <button type="submit" class="btn" style="background-color:lightgray;">Atualizar Usuário</button>
      </div>

    </form>