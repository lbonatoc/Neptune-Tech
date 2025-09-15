<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Página Inicial - Neptune Guard</title>

  <link rel="stylesheet" href="<?= $_ENV['BASE_URL']; ?>resources/site/css/bootstrap.min.css" />
  <link rel="stylesheet" href="<?= $_ENV['BASE_URL']; ?>resources/site/css/style_pagina_inicial.css" />
  <link rel="stylesheet" href="<?= $_ENV['BASE_URL']; ?>resources/site/css/style_index.css" />

  <!-- Ícones Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
</head>


<?php
if ($this->getView()->header == "voltar") {
?>

  <body class="d-flex flex-column min-vh-100">
    <!-- Header com logo e gradiente -->
    <header class="d-flex justify-content-between align-items-center px-4 py-3 header-custom">
      <button id="btnVoltar" class="btn btn-link text-light d-flex align-items-center p-0 gap-1">
        <i class="bi bi-arrow-left fs-4"></i>
        <span class="fs-5">Voltar</span>
      </button>
    </header>

  <?php
} else if ($this->getView()->header == "logo") {
  ?>

    <body class="d-flex flex-column min-vh-100">
      <header class="d-flex justify-content-between align-items-center px-4 py-3 header-custom">
        <div class="d-flex align-items-center gap-3">
          <img src="Imagens/Neptune-tech-logo.png" alt="Logo Neptune Guard" class="logo-header" />
          <h1 class="h4 m-0 text-light">Neptune Guard</h1>
        </div>
        <div>
          <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-light text-decoration-none dropdown-toggle"
              id="perfilDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle fs-4 me-1"></i>
              <span class="d-none d-md-inline">Admin</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="perfilDropdown">
              <li><a class="dropdown-item" href="configuracoes"><i class="bi bi-gear me-2"></i>Configurações</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item text-danger" href="#" onclick="fazerLogout()"><i
                    class="bi bi-box-arrow-right me-2"></i>Sair</a></li>
            </ul>
          </div>
        </div>
      <?php
    } else {
      ?>

        <body class="bg-light d-flex align-items-center justify-content-center vh-100">
        <?php
      }
        ?>
      </header>

      <!-- Layout principal -->
      <div class="flex-grow-1 d-flex">