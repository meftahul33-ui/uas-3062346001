<x-filament-panels::page>
    <div class="space-y-6">

        <div class="bg-white rounded-lg shadow p-6">
            <div id="map" style="height: 600px; border: 1px solid #e5e7eb; border-radius: 8px;"></div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold mb-4">Daftar Lokasi Pendaftaran</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alamat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kecamatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Latitude</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Longitude</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($pendaftarans as $pendaftaran)
                            <tr>
                                <td class="px-6 py-4">{{ $pendaftaran['nama_depan'] }} {{ $pendaftaran['nama_belakang'] }}</td>
                                <td class="px-6 py-4">{{ $pendaftaran['alamat'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $pendaftaran['kecamatan'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $pendaftaran['latitude'] }}</td>
                                <td class="px-6 py-4">{{ $pendaftaran['longitude'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    @once
        @push('styles')
            <link
                rel="stylesheet"
                href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
                crossorigin=""
            />
        @endpush

        @push('scripts')
            <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js" crossorigin=""></script>

            <script>
                document.addEventListener('DOMContentLoaded', function () {

                    const map = L.map('map').setView([-6.200000, 106.816666], 11);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 18,
                    }).addTo(map);

                    const pendaftarans = @json($pendaftarans);

                    pendaftarans.forEach(item => {
                        if (!item.latitude || !item.longitude) return;

                        const marker = L.marker([item.latitude, item.longitude]).addTo(map);

                        marker.bindPopup(`
                            <strong>${item.nama_depan} ${item.nama_belakang}</strong><br>
                            ${item.alamat}<br>
                            Kecamatan: ${item.kecamatan}
                        `);
                    });

                    if (pendaftarans.length > 0 && pendaftarans[0].latitude) {
                        map.setView([pendaftarans[0].latitude, pendaftarans[0].longitude], 12);
                    }
                });
            </script>
        @endpush
    @endonce
</x-filament-panels::page>
