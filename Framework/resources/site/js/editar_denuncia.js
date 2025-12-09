document.addEventListener('DOMContentLoaded', function () {

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    if (!latInput || !lngInput) {
        console.error("Inputs de latitude/longitude não encontrados na página.");
        return;
    }

    const lat = parseFloat(latInput.value);
    const lng = parseFloat(lngInput.value);

    // Se vierem nulos ou vazios, coloca fallback
    const latInicial = isNaN(lat) ? -23.5505 : lat;
    const lngInicial = isNaN(lng) ? -46.6333 : lng;

    inicializarMapa(latInicial, lngInicial);
});

document.getElementById('btnCancelar').addEventListener('click', () => {
    window.location.href = "denuncias_user";
});


function inicializarMapa(lat, lng) {
    const mapa = L.map('mapa').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapa);

    const marcador = L.marker([lat, lng], { draggable: true }).addTo(mapa);

    marcador.on('dragend', function (e) {
        const pos = e.target.getLatLng();
        atualizarCoordenadas(pos.lat, pos.lng);
    });

    mapa.on('click', function (e) {
        const pos = e.latlng;
        marcador.setLatLng([pos.lat, pos.lng]);
        atualizarCoordenadas(pos.lat, pos.lng);
    });

    // Atualiza inputs de início
    atualizarCoordenadas(lat, lng);
}

function atualizarCoordenadas(lat, lng) {
    document.getElementById('latitude').value = lat.toFixed(6);
    document.getElementById('longitude').value = lng.toFixed(6);
}
