<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nearby Theatres Finder</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />

    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #0a0f1e;
            color: black;
        }

        h1 {
            color: #00bfff;
            text-align: center;
            margin-top: 20px;
            font-size: 28px;
        }

        #info {
            font-size: 18px;
            margin: 15px auto;
            text-align: center;
            color: #e0e0e0;
        }

        #map {
            height: 550px;
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 191, 255, 0.3);
        }

        .leaflet-popup-content {
            font-size: 14px;
            line-height: 1.5;
            color: #000;
        }

        button {
            background-color: #00bfff;
            color: #fff;
            border: none;
            padding: 6px 10px;
            margin-top: 5px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: 600;
        }

        button:hover {
            background-color: #0090cc;
        }

        @media screen and (max-width: 768px) {
            #map {
                height: 400px;
                width: 95%;
            }

            h1 {
                font-size: 22px;
            }

            #info {
                font-size: 16px;
                margin: 10px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>  

    <h1>Nearby Theatres Finder (50km Radius)</h1>
    <p id="info">Finding your location...</p>
    <div id="map"></div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

    <script>
        let map = L.map('map').setView([20, 78], 5); // Default view
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let theatreIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/3203/3203056.png',
            iconSize: [30, 30],
            iconAnchor: [15, 30],
            popupAnchor: [0, -30]
        });

        let routeControl = null;

        navigator.geolocation.getCurrentPosition(position => {
            let userLat = position.coords.latitude;
            let userLng = position.coords.longitude;

            let userMarker = L.marker([userLat, userLng]).addTo(map)
                .bindPopup("You are here").openPopup();

            map.setView([userLat, userLng], 12);

            fetch(`https://overpass-api.de/api/interpreter?data=[out:json];node["amenity"="cinema"](around:50000,${userLat},${userLng});out;`)
                .then(response => response.json())
                .then(data => {
                    if (data.elements.length === 0) {
                        document.getElementById("info").innerText = "No theatres found within 50km.";
                    } else {
                        document.getElementById("info").innerText = `Found ${data.elements.length} theatres nearby.`;
                    }
                    data.elements.forEach(place => {
                        let theatreLat = place.lat;
                        let theatreLng = place.lon;
                        let theatreName = place.tags.name || "Unnamed Theatre";

                        let theatreMarker = L.marker([theatreLat, theatreLng], {icon: theatreIcon}).addTo(map)
                            .bindPopup(`
                                <strong>${theatreName}</strong><br>
                                <button onclick="calculateDistance(${userLat}, ${userLng}, ${theatreLat}, ${theatreLng})">Find Distance</button><br>
                                <button onclick="showRoute(${userLat}, ${userLng}, ${theatreLat}, ${theatreLng})">Get Directions</button>
                            `);
                    });
                })
                .catch(error => console.error("Error fetching theatre data:", error));
        }, () => alert("Unable to fetch your location."));

        function calculateDistance(lat1, lon1, lat2, lon2) {
            function toRad(value) { return value * Math.PI / 180; }
            let R = 6371;
            let dLat = toRad(lat2 - lat1);
            let dLon = toRad(lon2 - lon1);
            let a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                    Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
                    Math.sin(dLon/2) * Math.sin(dLon/2);
            let c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            let distance = R * c;
            document.getElementById("info").innerText = `Distance: ${distance.toFixed(2)} km`;
        }

        function showRoute(lat1, lon1, lat2, lon2) {
            if (routeControl) {
                map.removeControl(routeControl);
            }
            routeControl = L.Routing.control({
                waypoints: [
                    L.latLng(lat1, lon1),
                    L.latLng(lat2, lon2)
                ],
                routeWhileDragging: false,
                lineOptions: {
                    styles: [{ color: '#0039a6', weight: 5 }]
                },
                createMarker: function() { return null; } // Removes default markers
            }).addTo(map);
        }
    </script>
</body>
</html>
