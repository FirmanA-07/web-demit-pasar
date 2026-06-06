<x-app-layout>
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6 text-center sm:text-left">
            <h2 class="text-2xl font-bold text-gray-800 leading-tight">📍 Monitoring Pangan Purwokerto</h2>
            <p class="text-sm text-gray-500">Pantau stabilitas harga pangan harian di Pasar Manis & Pasar Wage</p>
        </div>

        <div class="mb-6 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <form method="GET" action="{{ route('pangan.index') }}" class="flex items-center gap-3">
                <label class="text-sm font-medium text-gray-700">Pilih Lokasi Pasar:</label>
                <select name="pasar" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm focus:ring-emerald-500">
                    <option value="Pasar Manis" {{ $pasarDipilih == 'Pasar Manis' ? 'selected' : '' }}>Pasar Manis</option>
                    <option value="Pasar Wage" {{ $pasarDipilih == 'Pasar Wage' ? 'selected' : '' }}>Pasar Wage</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            @forelse($hargaHariIni as $item)
                <div class="p-6 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">Komoditas</span>
                        <h3 class="text-xl font-bold text-gray-900 mt-2">{{ $item->komoditas->nama_komoditas ?? 'Komoditas Tidak Diketahui' }}</h3>
                    <div class="mt-4">
                        <div class="text-2xl font-black text-gray-900">Rp {{ number_format($item->avg_harga, 0, ',', '.') }} <span class="text-xs text-gray-500 font-normal">/{{ $item->komoditas->satuan }}</span></div>
                        <div class="text-sm text-gray-500 mt-1">Total Pasokan Pasar: <span class="font-semibold text-gray-800">{{ $item->total_stok }} kg</span></div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 p-8 bg-amber-50 rounded-xl text-center text-amber-800 border border-amber-200">
                    Belum ada pedagang yang menginputkan laporan harga pada hari ini di {{ $pasarDipilih }}.
                </div>
            @endforelse
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📈 Grafik Tren Rata-Rata Harga (7 Hari Terakhir)</h3>
            <div class="relative w-full h-64 md:h-96">
                <canvas id="panganChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('panganChart').getContext('2d');
        const riwayatData = @json($riwayatHarga);

        const labels = riwayatData.map(item => item.tanggal_lapor);
        const dataHarga = riwayatData.map(item => item.avg_harga);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Rata-rata Harga Pangan (Rp)',
                    data: dataHarga,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: false }
                }
            }
        });
    </script>
</x-app-layout>
