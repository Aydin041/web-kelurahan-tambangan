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

document.addEventListener('DOMContentLoaded', () => {
    const mapEl = document.getElementById('coordinate-picker-map');
    if (!mapEl) return;

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    const defaultLat = parseFloat(mapEl.dataset.defaultLat || '-7.05');
    const defaultLng = parseFloat(mapEl.dataset.defaultLng || '110.33');
    const defaultZoom = parseInt(mapEl.dataset.defaultZoom || '15', 10);

    const initialLat = latInput.value ? parseFloat(latInput.value) : defaultLat;
    const initialLng = lngInput.value ? parseFloat(lngInput.value) : defaultLng;

    const map = L.map(mapEl).setView([initialLat, initialLng], defaultZoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);

    let marker = null;

    function setMarker(lat, lng) {
        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', (e) => {
                const pos = e.target.getLatLng();
                latInput.value = pos.lat.toFixed(7);
                lngInput.value = pos.lng.toFixed(7);
            });
        }
        latInput.value = lat.toFixed(7);
        lngInput.value = lng.toFixed(7);
    }

    if (latInput.value && lngInput.value) {
        setMarker(initialLat, initialLng);
    }

    map.on('click', (e) => {
        setMarker(e.latlng.lat, e.latlng.lng);
    });
});
