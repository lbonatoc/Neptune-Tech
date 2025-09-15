</div>

<?php
if ($this->getView()->footer == "footerPrincipal") {
?>
  <!-- Rodapé -->
<footer class="text-center py-3 mt-auto">
  <small>&copy; 2025 Neptune Guard. Todos os direitos reservados.</small>
</footer>
<?php
}
?>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/bootstrap.min.js"></script>
<script>
  function fazerLogout() {
    localStorage.clear();
    alert("Logout realizado com sucesso!");
    window.location.href = "/";
  }
</script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/index.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/cadastro.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/denuncias_user.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/recuperar_senha.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/denuncias_user.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/novas_denuncias.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/relatorios.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/relatorios_tecnicos.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/listagem_relatorios.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/detalhes_relatorios.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/gerencia_denuncias.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/permissoes_user.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/editar_denuncia.js"></script>
<script src="<?= $_ENV['BASE_URL']; ?>resources/site/js/configuracoes.js"></script>

</body>

</html>