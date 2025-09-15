 <!-- Header -->
    <header class="d-flex justify-content-between align-items-center px-4 py-3 header-custom">
        <button id="btnVoltar" class="btn btn-link text-light d-flex align-items-center p-0 gap-1">
            <i class="bi bi-arrow-left fs-4"></i>
            <span class="fs-5">Voltar</span>
        </button>
    </header>

    <!-- Layout -->
    <div class="container-fluid flex-grow-1 d-flex flex-column">
        <div class="row h-100">

            <!-- Sidebar -->
            <aside class="col-md-3 col-lg-2 bg-white shadow-sm d-flex flex-column py-4 position-sticky top-0"
                style="height: 100vh;">
                <nav class="nav flex-column px-3">
                    <a class="nav-link text-dark" href="listagem_relatorios">📁 Arquivo de Relatórios</a>
                    <a class="nav-link active text-primary fw-bold" href="#">🧾 Detalhes do Relatório</a>
                    <hr>
                    <button class="btn btn-outline-primary mt-2" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Imprimir Relatório
                    </button>
                    <hr>
                    <a class="nav-link text-danger" href="#" onclick="fazerLogout()">
                        <i class="bi bi-box-arrow-right me-2"></i> Sair
                    </a>
                </nav>
            </aside>

            <!-- Conteúdo Principal -->
            <main class="col-md-9 col-lg-10 px-4 py-4">
                <h2 class="mb-4">Detalhes do Relatório Técnico</h2>

                <div id="conteudoRelatorio" class="card shadow-sm p-4">
                    <!-- Os dados serão inseridos via JS -->
                </div>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 bg-dark shadow-sm mt-auto">
        <small class="text-light">&copy; 2025 Neptune Guard. Todos os direitos reservados.</small>
    </footer>
