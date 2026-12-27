"use strict";
// Map of the Saint John area on the contact page. No exact address is shown.
$(window).on("load", function () {
	if (!document.getElementById("map-canvas")) { return; }
	var map = L.map("map-canvas", { scrollWheelZoom: false }).setView([45.2733, -66.0633], 11);
	L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
		maxZoom: 19,
		attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
	}).addTo(map);
});
