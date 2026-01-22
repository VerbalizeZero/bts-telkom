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
                min-height: 560px;
                height: 100%;
            }
        </style>
    </head>
    <body class="text-slate-900 antialiased">
        <div class="min-h-screen bg-slate-50" x-data="btsSim()">
            <div class="flex min-h-screen">
                <aside class="hidden w-72 border-r border-slate-200/80 bg-white px-6 py-8 md:flex md:flex-col">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--brand-600)] text-white shadow shadow-red-500/30">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2a1 1 0 0 1 1 1v2.07a7.02 7.02 0 0 1 4.87 4.87H20a1 1 0 1 1 0 2h-2.13A7.02 7.02 0 0 1 13 18.93V21a1 1 0 1 1-2 0v-2.07a7.02 7.02 0 0 1-4.87-4.87H4a1 1 0 1 1 0-2h2.13A7.02 7.02 0 0 1 11 5.07V3a1 1 0 0 1 1-1Z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900" style="font-family: 'Space Grotesk', sans-serif;">Telkom BTS</p>
                            <p class="text-xs text-slate-500">Rekomendasi Lokasi</p>
                        </div>
                    </div>

                    <nav class="mt-10 space-y-2 text-sm font-medium text-slate-600">
                        <a class="flex items-center gap-3 rounded-2xl px-4 py-3 transition hover:bg-slate-100/80" href="#">
                            <span class="h-8 w-8 rounded-xl border border-slate-200 bg-white"></span>
                            Dashboard
                        </a>
                        <a class="flex items-center gap-3 rounded-2xl px-4 py-3 transition hover:bg-slate-100/80" href="#">
                            <span class="h-8 w-8 rounded-xl border border-slate-200 bg-white"></span>
                            Peta &amp; Eksplorasi
                        </a>
                        <a class="flex items-center gap-3 rounded-2xl bg-[var(--brand-600)] px-4 py-3 text-white shadow-lg shadow-red-500/30" href="#">
                            <span class="h-8 w-8 rounded-xl bg-white/20"></span>
                            Simulasi Titik
                        </a>
                    </nav>

                    <div class="mt-auto flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-500 text-xs font-semibold text-white">PP</div>
                        <div class="flex-1">
                            <p class="text-xs text-slate-500">Project Planner</p>
                            <p class="text-sm font-semibold text-slate-800">Admin</p>
                        </div>
                        <button class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-slate-300">
                            Keluar
                        </button>
                    </div>
                </aside>

                <main class="flex-1 px-5 py-6 lg:px-10">
                    <header class="border-b border-slate-200/80 pb-5">
                        <h1 class="text-2xl font-semibold text-slate-900 md:text-3xl" style="font-family: 'Space Grotesk', sans-serif;">
                            Simulasi Titik Kandidat
                        </h1>
                        <p class="mt-1 text-sm text-slate-500">
                            Input koordinat untuk simulasi prediksi potensi lokasi BTS baru
                        </p>
                    </header>

                    <section class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-[360px_380px_minmax(0,1fr)]">
                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--brand-600)] text-white shadow shadow-red-500/30">
                                    <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2a7 7 0 0 1 7 7c0 4.67-4.23 9.74-6.06 11.76a1.3 1.3 0 0 1-1.88 0C9.23 18.74 5 13.67 5 9a7 7 0 0 1 7-7Zm0 4a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">Input Koordinat</p>
                                    <p class="text-xs text-slate-500">Simulasi titik kandidat BTS baru</p>
                                </div>
                            </div>

                            <div class="mt-6 space-y-4 text-sm">
                                <label class="block">
                                    <span class="text-xs font-semibold text-slate-600">Nama Lokasi</span>
                                    <input
                                        x-model="name"
                                        type="text"
                                        class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[var(--brand-600)] focus:outline-none"
                                        placeholder="Contoh: Kandidat Sidoarjo 1"
                                    />
                                </label>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <label class="block">
                                        <span class="text-xs font-semibold text-slate-600">Latitude</span>
                                        <input
                                            x-model="lat"
                                            @input="updateMarker"
                                            type="number"
                                            step="0.000001"
                                            class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[var(--brand-600)] focus:outline-none"
                                            placeholder="-7.2575"
                                        />
                                    </label>
                                    <label class="block">
                                        <span class="text-xs font-semibold text-slate-600">Longitude</span>
                                        <input
                                            x-model="lng"
                                            @input="updateMarker"
                                            type="number"
                                            step="0.000001"
                                            class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[var(--brand-600)] focus:outline-none"
                                            placeholder="112.7521"
                                        />
                                    </label>
                                </div>

                                <label class="block">
                                    <span class="text-xs font-semibold text-slate-600">Catatan (opsional)</span>
                                    <textarea
                                        x-model="note"
                                        rows="3"
                                        class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[var(--brand-600)] focus:outline-none"
                                        placeholder="Tambahkan catatan tentang lokasi ini..."
                                    ></textarea>
                                </label>
                            </div>

                            <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                                <button
                                    type="button"
                                    class="flex-1 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-xs font-semibold text-slate-600 transition hover:border-slate-300"
                                    @click="useCurrentLocation"
                                >
                                    Lokasi Saat Ini
                                </button>
                                <button
                                    type="button"
                                    class="flex-1 rounded-2xl bg-[var(--brand-600)] px-4 py-3 text-xs font-semibold text-white shadow-lg shadow-red-500/30 transition hover:bg-[var(--brand-700)]"
                                    @click="simulate"
                                >
                                    Jalankan Simulasi
                                </button>
                            </div>

                            <div class="mt-4 rounded-2xl border border-red-100 bg-[var(--brand-100)] p-4 text-xs text-slate-500">
                                Sistem akan mengonversi koordinat ke sel geohash terdekat dan menampilkan prediksi potensi lokasi.
                            </div>
                        </div>

                        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-slate-900">Hasil Prediksi AI</p>
                                    <p class="text-xs text-slate-500">Output estimasi payload dan revenue</p>
                                </div>
                                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-[var(--brand-600)]" x-text="result ? result.priority : 'Menunggu'"></span>
                            </div>

                            <div class="mt-4 flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-slate-50 p-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--brand-600)] text-white shadow shadow-red-500/30">
                                    <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2a7 7 0 0 1 7 7c0 4.67-4.23 9.74-6.06 11.76a1.3 1.3 0 0 1-1.88 0C9.23 18.74 5 13.67 5 9a7 7 0 0 1 7-7Zm0 4a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900" x-text="name || 'Lokasi Kandidat'"></p>
                                    <p class="text-xs text-slate-500" x-text="lat + ', ' + lng"></p>
                                </div>
                            </div>

                            <div class="mt-4 grid gap-4 md:grid-cols-2">
                                <div class="rounded-2xl border border-red-100 bg-[var(--brand-100)] p-4">
                                    <p class="text-xs font-semibold text-slate-500">Prediksi Revenue</p>
                                    <p class="mt-2 text-2xl font-semibold text-[var(--brand-600)]" x-text="result ? result.revenueLabel : 'Rp --'"></p>
                                    <p class="text-xs text-slate-500">per bulan</p>
                                </div>
                                <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-4">
                                    <p class="text-xs font-semibold text-slate-500">Prediksi Payload</p>
                                    <p class="mt-2 text-2xl font-semibold text-emerald-600" x-text="result ? result.payloadLabel : '-- GB'"></p>
                                    <p class="text-xs text-slate-500">kapasitas</p>
                                </div>
                            </div>

                            <div class="mt-4 rounded-2xl border border-slate-200/80 p-4 text-sm text-slate-600">
                                <div class="flex items-center justify-between">
                                    <span>Geohash</span>
                                    <span class="font-semibold text-slate-800" x-text="result ? result.geohash : '-'"></span>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <span>BTS Terdekat</span>
                                    <span class="font-semibold text-slate-800" x-text="result ? result.nearest : '-'"></span>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <span>Kepadatan Penduduk</span>
                                    <span class="font-semibold text-slate-800" x-text="result ? result.density : '-'"></span>
                                </div>
                            </div>

                            <div class="mt-4 rounded-2xl border border-red-100 bg-red-50 p-4 text-xs text-slate-500">
                                Prediksi dihasilkan menggunakan model AI (placeholder). Nilai aktual akan berasal dari API Python.
                            </div>

                            <button class="mt-4 w-full rounded-2xl bg-[var(--brand-600)] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-red-500/30 transition hover:bg-[var(--brand-700)]">
                                Simpan ke Kandidat
                            </button>
                        </div>

                        <div class="rounded-3xl border border-slate-200/80 bg-white p-4 shadow-sm">
                            <div class="relative h-full min-h-[560px]">
                                <div class="absolute inset-0 rounded-3xl border border-slate-100 bg-slate-50">
                                    <div id="bts-map" class="h-full w-full"></div>
                                </div>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>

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
