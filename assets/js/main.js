document.addEventListener('DOMContentLoaded', () => {
    
    document.querySelectorAll('.navbar-burger').forEach((burger) => {
        burger.addEventListener('click', () => {
            const menu = document.getElementById(burger.dataset.target);
            burger.classList.toggle('is-active');
            menu.classList.toggle('is-active');
            burger.setAttribute('aria-expanded', burger.classList.contains('is-active'));
        });
    });

    const mapBox = document.getElementById('map');
    if (mapBox && typeof L !== 'undefined') {
        const lat = Number(mapBox.dataset.lat);
        const lng = Number(mapBox.dataset.lng);

        const map = L.map('map', { scrollWheelZoom: false }).setView([lat, lng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        L.marker([lat, lng])
            .addTo(map)
            .bindPopup('<strong>Δημοτική Βιβλιοθήκη</strong><br>Πλατεία Πλατάνου, Κηφισιά')
            .openPopup();
    }
});
