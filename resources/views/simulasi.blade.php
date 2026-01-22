@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-slate-50" x-data="btsSim()">
        <main class="sim-main w-full px-6 py-6 lg:px-10">
            <header class="border-b border-slate-200/80 pb-5">
                <h1 class="text-2xl font-semibold text-slate-900 md:text-3xl" style="font-family: 'Space Grotesk', sans-serif;">
                    Simulasi Titik Kandidat
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Input koordinat untuk simulasi prediksi potensi lokasi BTS baru
                </p>
            </header>

            <section class="sim-grid mt-6">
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
                    <div class="relative h-full min-h-[420px]">
                        <div class="absolute inset-0 rounded-3xl border border-slate-100 bg-slate-50">
                            <div id="bts-map" class="h-full w-full"></div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
@endsection
