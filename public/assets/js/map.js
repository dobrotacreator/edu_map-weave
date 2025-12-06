document.addEventListener('DOMContentLoaded', () => {
    const mapContainer = document.getElementById('map');
    if (!mapContainer) {
        return;
    }

    const map = L.map('map').setView([55.751244, 37.618423], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    fetch('/?r=map/markers')
        .then((response) => response.json())
        .then((markers) => {
            markers.forEach((marker) => {
                const { lat, lng, title, description } = marker;
                L.marker([lat, lng]).addTo(map).bindPopup(`<strong>${title}</strong><br>${description || ''}`);
            });
        })
        .catch(() => {
            // swallow errors in MVP
        });
});

