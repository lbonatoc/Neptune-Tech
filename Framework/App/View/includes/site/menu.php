<?php
if ($this->getView()->menu == "menuDenuncias") {
?>
    <div class="flex-grow-1 d-flex">
        <aside class="col-md-3 col-lg-2 d-flex flex-column py-4 px-3">
            <nav class="nav flex-column">
                <a class="nav-link active fw-bold text-primary" href="#">📋 Minhas Denúncias</a>
                <hr>
                <a class="nav-link text-danger" href="#" onclick="fazerLogout()">
                    <i class="bi bi-box-arrow-right me-2"></i>Sair
                </a>
            </nav>
        </aside>
    <?php
} else if ($this->getView()->menu == "menuPrincipal") {
    ?>
        <aside class="col-md-3 col-lg-2 d-flex flex-column py-4 px-3">
            <nav class="nav flex-column">
                <a class="nav-link  active" href="pagina_inicial">🏠 Início</a>
                <a class="nav-link" href="novas_denuncias">📣 Nova Denúncia</a>
                <a class="nav-link" href="denuncias_user">📋 Minhas Denuncias</a>
                <hr>
                <a class="nav-link" href="relatorios">📊 Relatórios</a>
                <a class="nav-link " href="gerencia_denuncias">👩‍💼 Gerencia de Denuncias</a>
                <hr>
                <a class="nav-link" href="permissoes_user">👤 Permissões de Perfil</a>
            </nav>
        </aside>
    <?php
}
    ?>