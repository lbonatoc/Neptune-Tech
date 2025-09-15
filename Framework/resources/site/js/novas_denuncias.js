const map = L.map('map').setView([-15.7801, -47.9292], 4); // Centro do Brasil

// OpenStreetMap tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

let marker;

map.on('click', function (e) {
    const { lat, lng } = e.latlng;

    // Remove o marcador anterior
    if (marker) map.removeLayer(marker);

    // Adiciona novo marcador
    marker = L.marker([lat, lng]).addTo(map);

    // Preenche os campos
    document.getElementById('latitude').value = lat.toFixed(6);
    document.getElementById('longitude').value = lng.toFixed(6);
});

function fazerLogout() {
  // Aqui você pode limpar localStorage, sessão ou redirecionar
  localStorage.clear(); // se estiver usando localStorage
  alert("Logout realizado com sucesso!");
  window.location.href = "pagina_inicial"; // ajuste conforme o nome da sua página de login
}