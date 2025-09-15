document.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.search);

    const id = params.get('id');
    const tipo = params.get('tipo');
    const lat = parseFloat(params.get('lat'));
    const lng = parseFloat(params.get('lng'));
    const status = params.get('status');
    const descricao = params.get('descricao');
    // const data = params.get('data'); // remover ou implementar campo no HTML

    // Preenche os campos do formulário
    if (id) document.getElementById('idDenuncia').value = id;
    if (tipo) document.getElementById('tipoDenuncia').value = tipo;
    if (status) document.getElementById('statusDenuncia').value = status;
    if (descricao) document.getElementById('descricao').value = descricao;
    // if (data) document.getElementById('dataDenuncia').value = data; // sem campo no HTML

    // Inicializa o mapa
    if (!isNaN(lat) && !isNaN(lng)) {
        inicializarMapa(lat, lng);
    } else {
        inicializarMapa(-23.5505, -46.6333); // coords padrão
    }

    // Evento submit do formulário
    document.getElementById('formEditarDenuncia').addEventListener('submit', function (e) {
        e.preventDefault();

        const dadosAtualizados = {
            id: document.getElementById('idDenuncia').value,
            tipo: document.getElementById('tipoDenuncia').value,
            descricao: document.getElementById('descricao').value,
            status: document.getElementById('statusDenuncia').value,
            local: {
                lat: parseFloat(document.getElementById('latitude').value),
                lng: parseFloat(document.getElementById('longitude').value)
            }
        };

        console.log("Denúncia atualizada:", dadosAtualizados);
        alert("Denúncia atualizada com sucesso!");
        window.location.href = 'denuncias_user';
    });
});

document.getElementById('btnVoltar').addEventListener('click', () => {
    window.location.href = "oagina_incial";
});

// Função Logout
function fazerLogout() {
    localStorage.clear();
    alert("Logout realizado com sucesso!");
    window.location.href = "/";
}

function inicializarMapa(lat, lng) {
    const mapa = L.map('mapa').setView([lat, lng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapa);

    const marcador = L.marker([lat, lng], { draggable: true }).addTo(mapa);

    // Atualiza inputs ao arrastar o marcador
    marcador.on('dragend', function (e) {
        const { lat, lng } = e.target.getLatLng();
        atualizarCoordenadas(lat, lng);
    });

    // Atualiza marcador ao clicar no mapa
    mapa.on('click', function (e) {
        const { lat, lng } = e.latlng;
        marcador.setLatLng([lat, lng]);
        atualizarCoordenadas(lat, lng);
    });

    // Inicializa inputs
    atualizarCoordenadas(lat, lng);
}

function atualizarCoordenadas(lat, lng) {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    if (latInput && lngInput) {
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
    }
}