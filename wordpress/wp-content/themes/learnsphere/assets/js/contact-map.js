/**
 * LearnSphere – Initialisation de la carte OpenStreetMap (Leaflet.js).
 * Modifier LAT/LNG pour pointer vers l'adresse réelle de l'organisme.
 */
(function () {
    'use strict';

    var mapEl = document.getElementById('ls-contact-map');
    if (!mapEl) return;

    // Coordonnées du siège (Levallois-Perret – à modifier si besoin)
    var LAT = 48.8924;
    var LNG = 2.2877;
    var ZOOM = 15;

    var map = L.map('ls-contact-map', {
        center: [LAT, LNG],
        zoom: ZOOM,
        scrollWheelZoom: false // désactive le zoom molette pour l'UX
    });

    // Tuiles OpenStreetMap (gratuites, sans clé API)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    // Marqueur avec popup
    var marqueur = L.marker([LAT, LNG]).addTo(map);
    marqueur.bindPopup(
        '<strong>LearnSphere</strong><br>1 Rue d\'Alsace<br>92300 Levallois-Perret'
    ).openPopup();
})();
