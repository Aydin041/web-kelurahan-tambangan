import L from 'leaflet';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

document.addEventListener('DOMContentLoaded', async () => {
    // 1. Peta Utama (/peta atau cuplikan beranda)
    const mapEl = document.getElementById('sidiku-map');
    if (mapEl) {
        const defaultLat = parseFloat(mapEl.dataset.defaultLat || '-7.05');
        const defaultLng = parseFloat(mapEl.dataset.defaultLng || '110.33');
        const defaultZoom = parseInt(mapEl.dataset.defaultZoom || '15', 10);
        const dataUrl = mapEl.dataset.url || '/peta/data';
        const focusSlug = mapEl.dataset.focus || '';

        const map = L.map(mapEl).setView([defaultLat, defaultLng], defaultZoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        const markersLayer = L.layerGroup().addTo(map);

        async function loadMarkers(category = '') {
            markersLayer.clearLayers();
            const url = category ? `${dataUrl}?kategori=${encodeURIComponent(category)}` : dataUrl;
            const res = await fetch(url);
            const items = await res.json();

            items.forEach((item) => {
                const marker = L.marker([item.latitude, item.longitude]).addTo(markersLayer);
                marker.bindPopup(`
                    <div style="min-width:160px">
                        <div style="font-size:11px;color:#0E7C5A;font-weight:700">${item.category}</div>
                        <div style="font-size:14px;font-weight:800;margin:2px 0 6px">${item.name}</div>
                        <a href="${item.url}" style="font-size:12px;color:#0E7C5A;font-weight:600;text-decoration:none">Lihat detail &rarr;</a>
                    </div>
                `);

                if (focusSlug && item.slug === focusSlug) {
                    map.setView([item.latitude, item.longitude], 17);
                    marker.openPopup();
                }
            });
        }

        await loadMarkers();

        document.querySelectorAll('[data-map-category]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-map-category]').forEach((b) => {
                    b.classList.remove('bg-ink', 'text-white');
                    b.classList.add('bg-surface', 'text-muted', 'border', 'border-border');
                });
                btn.classList.add('bg-ink', 'text-white');
                btn.classList.remove('bg-surface', 'text-muted', 'border', 'border-border');
                loadMarkers(btn.dataset.mapCategory);
            });
        });
    }

    // 2. Peta Mini di Halaman Detail
    const miniMapEl = document.getElementById('mini-map');
    if (miniMapEl) {
        const lat = parseFloat(miniMapEl.dataset.lat);
        const lng = parseFloat(miniMapEl.dataset.lng);
        const name = miniMapEl.dataset.name || 'Lokasi UMKM';

        const miniMap = L.map(miniMapEl, { scrollWheelZoom: false }).setView([lat, lng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(miniMap);

        L.marker([lat, lng]).addTo(miniMap).bindPopup(name);
    }
});
