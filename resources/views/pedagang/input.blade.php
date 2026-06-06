<x-app-layout>
    <div class="py-6 max-w-md mx-auto px-4">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-gray-900">📲 Input Harga Harian</h3>
                <p class="text-xs text-gray-500">Pedagang: {{ auth()->user()->name }} ({{ auth()->user()->pasar }})</p>
            </div>

            @if(session('warning'))
                <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl text-red-800 text-sm font-semibold">
                    ⚠️ {{ session('warning') }}
                </div>
            @endif
            @if(session('success'))
                <div class="mb-4 p-4 bg-emerald-50 text-emerald-800 text-sm rounded-xl">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('pedagang.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Komoditas</label>
                    <select name="komoditas_id" class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        @foreach($komoditas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_komoditas }} (per {{ $k->satuan }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual Hari Ini (Rp)</label>
                    <input type="number" name="harga_harian" placeholder="Contoh: 45000" class="w-full rounded-xl border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok Yang Tersedia (kg)</label>
                    <input type="number" name="stok_tersedia" placeholder="Contoh: 80" class="w-full rounded-xl border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500" required>
                </div>

                <button type="submit" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md transition-colors text-sm">
                    Kirim Laporan Stok & Harga
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
