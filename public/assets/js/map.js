document.addEventListener('DOMContentLoaded', () => {
    const mapContainer = document.getElementById('map');
    if (!mapContainer) {
        return;
    }

    const map = L.map('map').setView([55.751244, 37.618423], 10);
    map.doubleClickZoom.disable();

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const coordsDisplay = document.getElementById('selected-coords');
    const createBtn = document.getElementById('go-to-create-btn');
    let selectionMarker = null;

    const applySelection = (lat, lng) => {
        const latFixed = lat.toFixed(6);
        const lngFixed = lng.toFixed(6);

        if (selectionMarker) {
            selectionMarker.setLatLng([lat, lng]);
        } else {
            selectionMarker = L.marker([lat, lng], { opacity: 0.8 }).addTo(map);
        }

        if (coordsDisplay) {
            coordsDisplay.textContent = `Lat: ${latFixed}, Lng: ${lngFixed}`;
        }

        if (createBtn) {
            createBtn.classList.remove('disabled');
            createBtn.href = `/?r=place/create&lat=${latFixed}&lng=${lngFixed}`;
        }
    };

    map.on('click', (e) => applySelection(e.latlng.lat, e.latlng.lng));
    map.on('dblclick', (e) => applySelection(e.latlng.lat, e.latlng.lng));

    fetch('/?r=map/markers')
        .then((response) => response.json())
        .then((markers) => {
            markers.forEach((marker) => {
                const { lat, lng, title, description, author, photo, can_edit, can_delete, id } = marker;
                const popupParts = [];
                popupParts.push(`<strong>${escapeHtml(title)}</strong>`);
                if (description) {
                    popupParts.push(`<div>${escapeHtml(description)}</div>`);
                }
                if (photo) {
                    popupParts.push(`<div class="mt-2"><img src="${escapeHtml(photo)}" alt="Фото" class="map-popup-img"></div>`);
                }
                popupParts.push(`<div class="text-muted small mt-1">Автор: ${escapeHtml(author || '—')}</div>`);

                if (can_edit || can_delete) {
                    const actions = [];
                    if (can_edit) {
                        actions.push(`<a class="btn btn-sm btn-outline-primary" href="/?r=place/edit&id=${id}">Редактировать</a>`);
                    }
                    if (can_delete) {
                        actions.push(`<form method="post" action="/?r=place/delete" style="display:inline" onsubmit="return confirm('Удалить точку?');">
                            <input type="hidden" name="id" value="${id}">
                            <button type="submit" class="btn btn-sm btn-outline-danger mt-2">Удалить</button>
                        </form>`);
                    }
                    popupParts.push(`<div class="mt-2 d-flex flex-column gap-1">${actions.join('')}</div>`);
                }
                popupParts.push(`<div class="mt-2"><a class="btn btn-sm btn-outline-secondary" href="/?r=place/show&id=${id}">Подробнее</a></div>`);

                L.marker([lat, lng]).addTo(map).bindPopup(popupParts.join(''));
            });
        })
        .catch(() => {
            // swallow errors in MVP
        });
});

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    };
    return String(text ?? '').replace(/[&<>"']/g, (m) => map[m]);
}
