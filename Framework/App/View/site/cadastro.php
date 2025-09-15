<div class="card shadow p-4" style="width: 100%; max-width: 480px;">
    <h3 class="mb-4 text-center text-primary">Cadastro de Usuário</h3>

    <form id="formCadastro">
      <div class="mb-3">
        <label for="cpfCnpj" class="form-label">CPF ou CNPJ</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-card-text"></i></span>
          <input type="text" class="form-control" id="cpfCnpj" required />
        </div>
        <div id="tipoDocumento" class="form-text text-muted mt-1"></div>
        <div id="feedbackCpfCnpj" class="form-text text-danger d-none">Documento inválido</div>
      </div>

      <div class="mb-3">
        <label for="nome" class="form-label">Nome ou Razão Social</label>
        <input type="text" class="form-control" id="nome" placeholder="Roberto" required />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control" id="email" required />
        </div>
        <div id="feedbackEmail" class="form-text text-danger d-none">E-mail inválido</div>
      </div>

      <div class="mb-3">
        <label for="telefone" class="form-label">Telefone</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-telephone"></i></span>
          <input type="tel" class="form-control" id="telefone" placeholder="(XX) XXXX-XXXX" required />
        </div>
        <div id="feedbackTelefone" class="form-text text-danger d-none">Telefone inválido</div>
      </div>

      <div class="mb-3">
        <label for="senha" class="form-label">Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control" id="senha" required />
        </div>
      </div>

      <div class="mb-3">
        <label for="confirmarSenha" class="form-label">Confirmar Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" class="form-control" id="confirmarSenha" required />
        </div>
        <div id="feedbackSenha" class="form-text text-danger d-none">As senhas não coincidem</div>
      </div>

      <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary">Cadastrar</button>
      </div>

      <div class="text-center">
        <small>Já tem uma conta? <a href="index">Faça login</a></small>
      </div>
    </form>
  </div>