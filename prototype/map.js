const libraryLocation = [40.629897, 22.951889];

const map = L.map('library-map', {
    scrollWheelZoom: false
}).setView(libraryLocation, 17);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

L.marker(libraryLocation, {
    alt: 'Κεντρική Δημοτική Βιβλιοθήκη Θεσσαλονίκης'
}).addTo(map).bindPopup('Κεντρική Δημοτική Βιβλιοθήκη Θεσσαλονίκης');
