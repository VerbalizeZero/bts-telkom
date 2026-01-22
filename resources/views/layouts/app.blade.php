<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Telkom BTS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|space-grotesk:500,600,700" rel="stylesheet" />
        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
            crossorigin=""
        />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            :root {
                color-scheme: light;
                --brand-700: #b90d0d;
                --brand-600: #e11919;
                --brand-500: #f23030;
                --brand-100: #fff1f1;
                --surface: #ffffff;
                --ink: #0f172a;
                --muted: #64748b;
            }

            body {
                font-family: "Plus Jakarta Sans", system-ui, sans-serif;
                background: #f7f7fb;
            }

            .leaflet-container {
                border-radius: 18px;
                font-family: "Plus Jakarta Sans", system-ui, sans-serif;
            }

            #bts-map {
                min-height: 360px;
                height: 100%;
            }

            .sim-main {
                min-height: 100vh;
            }

            .sim-grid {
                display: grid;
                gap: 20px;
            }

            @media (min-width: 1280px) {
                .sim-main {
                    height: 100vh;
                    overflow: hidden;
                }

                .sim-grid {
                    grid-template-columns: 380px 380px minmax(0, 1fr);
                    height: calc(100vh - 170px);
                }
            }
        </style>
    </head>
    <body class="text-slate-900 antialiased">
        @yield('content')

        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script
            src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""
        ></script>
        <script>
            const formatNumber = (value, digits = 1) => {
                if (!Number.isFinite(value)) {
                    return "--";
                }
                return value.toFixed(digits).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            };

            document.addEventListener("alpine:init", () => {
                Alpine.data("btsSim", () => ({
                    name: "Kandidat Sidoarjo 1",
                    lat: -7.2575,
                    lng: 112.7521,
                    note: "",
                    map: null,
                    marker: null,
                    result: null,
                    init() {
                        this.initMap();
                        this.$watch("lat", () => this.updateMarker());
                        this.$watch("lng", () => this.updateMarker());
                    },
                    initMap() {
                        this.map = L.map("bts-map").setView([this.lat, this.lng], 11);
                        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                            maxZoom: 19,
                            attribution: "&copy; OpenStreetMap contributors",
                        }).addTo(this.map);
                        this.marker = L.marker([this.lat, this.lng]).addTo(this.map);
                        this.marker.bindPopup(this.popupHtml());
                        this.map.on("click", (event) => {
                            this.lat = event.latlng.lat.toFixed(6);
                            this.lng = event.latlng.lng.toFixed(6);
                            this.updateMarker();
                        });
                        setTimeout(() => this.map.invalidateSize(), 150);
                    },
                    popupHtml() {
                        const payload = this.result ? this.result.payloadLabel : "--";
                        const revenue = this.result ? this.result.revenueLabel : "--";
                        return `
                            <div style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                <div style="font-weight: 600; margin-bottom: 4px;">${this.name || "Lokasi Kandidat"}</div>
                                <div style="font-size: 12px; color: #6b7280;">${this.lat}, ${this.lng}</div>
                                <div style="margin-top: 8px; font-size: 12px;">
                                    Payload: <strong style="color: #e11d48;">${payload}</strong><br>
                                    Revenue: <strong style="color: #10b981;">${revenue}</strong>
                                </div>
                            </div>
                        `;
                    },
                    updateMarker() {
                        const lat = Number(this.lat);
                        const lng = Number(this.lng);
                        if (!Number.isFinite(lat) || !Number.isFinite(lng) || !this.map) {
                            return;
                        }
                        this.marker.setLatLng([lat, lng]);
                        this.marker.setPopupContent(this.popupHtml());
                        this.map.panTo([lat, lng]);
                    },
                    simulate() {
                        const lat = Number(this.lat);
                        const lng = Number(this.lng);
                        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                            return;
                        }

                        const seed = Math.abs(Math.sin(lat + lng) * 10000);
                        const payload = Math.round(180 + (seed % 380));
                        const revenue = 35 + (seed % 70) / 1.8;
                        const btsCount = Math.max(1, Math.round(seed % 6));
                        const geohash = `${Math.abs(Math.round(lat * 1000)).toString(36)}${Math.abs(Math.round(lng * 1000)).toString(36)}`.slice(0, 7);
                        const density = seed % 3 < 1 ? "Rendah" : seed % 3 < 2 ? "Sedang" : "Tinggi";

                        this.result = {
                            payload,
                            revenue,
                            payloadLabel: `${formatNumber(payload, 0)} GB`,
                            revenueLabel: `Rp ${formatNumber(revenue, 1)}M`,
                            priority: revenue > 70 ? "Prioritas Tinggi" : "Prioritas Menengah",
                            geohash,
                            nearest: `${btsCount} unit`,
                            density,
                        };

                        this.updateMarker();
                        this.marker.openPopup();
                    },
                    useCurrentLocation() {
                        if (!navigator.geolocation) {
                            return;
                        }
                        navigator.geolocation.getCurrentPosition((position) => {
                            this.lat = position.coords.latitude.toFixed(6);
                            this.lng = position.coords.longitude.toFixed(6);
                            this.updateMarker();
                        });
                    },
                }));
            });
        </script>
    </body>
</html>
