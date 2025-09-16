<main class="container-fluid px-4 py-4" >
    <h3 class="mb-4 text-center">Redefinição de Senha</h3>

    <form id="formRedefinirSenha">
      <div class="mb-3">
        <label for="novaSenha" class="form-label">Nova Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control" id="novaSenha" required />
        </div>
      </div>

      <div class="mb-3">
        <label for="confirmarNovaSenha" class="form-label">Confirmar Nova Senha</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" class="form-control" id="confirmarNovaSenha" required />
        </div>
        <div id="feedbackSenha" class="form-text text-danger d-none">As senhas não coincidem</div>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn" style="background-color: lightgray;">Redefinir Senha</button>
      </div>
    </form>
    <div id="alertSucesso" class="alert alert-success mt-3 d-none text-center" role="alert">
      Senha redefinida com sucesso! Redirecionando para login...
    </div>
</main>
