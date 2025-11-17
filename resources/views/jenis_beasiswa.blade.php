<x-app-layout>
    <div class="p-6 bg-white rounded-lg shadow-lg">
        <!-- Header -->
        <div class="flex flex-col gap-3 pb-5 mb-5 border-b border-gray-200 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-semibold tracking-wide text-blue-500 uppercase">Informasi Program</p>
                <h1 class="text-2xl font-bold text-gray-900">Jenis Beasiswa Kampus</h1>
                <p class="mt-1 text-sm text-gray-500">Pilih beasiswa sesuai IPK dan pencapaianmu.</p>
            </div>
            <a href="{{ route('pendaftaran.create') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white transition bg-blue-600 rounded-lg shadow hover:bg-blue-700">
                Daftar Sekarang
            </a>
        </div>

        <!-- jenis Beasiswa -->
        <div class="grid max-w-4xl grid-cols-1 gap-4 mx-auto md:grid-cols-2 lg:grid-cols-2">
            @forelse ($jenisBeasiswa as $jenis)
                <div class="relative p-4 overflow-hidden transition-all duration-300 border border-gray-200 rounded-lg bg-gradient-to-br from-blue-50 to-white hover:shadow-lg hover:border-blue-400 group">
                    <div class="absolute top-0 left-0 w-1 h-full transition-all duration-300 bg-blue-600 group-hover:w-1.5"></div>

                    <div class="pl-3 space-y-3">
                        <h3 class="text-base font-bold text-gray-900">{{ $jenis->nama }}</h3>
                        <div>
                            <p class="text-sm text-gray-600">IPK Minimum</p>
                            <span class="px-3 py-1 text-sm font-bold text-blue-700 bg-blue-100 rounded-full">
                                {{ number_format($jenis->minimal_ipk, 2) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Syarat:</p>

                            @if ($jenis->nama == 'Beasiswa Akademik')
                                <ul class="space-y-1 text-sm text-gray-600 list-disc list-inside">
                                    <li>IPK minimum 3.00</li>
                                    <li>Nilai minimal B untuk seluruh mata kuliah.</li>
                                    <li>Tidak mengulang mata kuliah inti.</li>
                                    <li>Status mahasiswa aktif.</li>
                                    <li>Tidak sedang menerima beasiswa lain.</li>
                                    <li>Transkrip nilai terbaru.</li>
                                    <li>Surat rekomendasi dosen PA.</li>
                                </ul>
                            @elseif ($jenis->nama == 'Beasiswa Non Akademik')
                                <ul class="space-y-1 text-sm text-gray-600 list-disc list-inside">
                                    <li>Prestasi minimal tingkat kota/provinsi.</li>
                                    <li>Melampirkan sertifikat/piagam prestasi.</li>
                                    <li>IPK minimum 3.00</li>
                                    <li>Aktif dalam organisasi/UKM kampus.</li>
                                    <li>Surat rekomendasi pembina UKM/pelatih.</li>
                                    <li>Portofolio atau dokumentasi kegiatan.</li>
                                </ul>
                            @else
                                <p class="text-sm text-gray-600">Belum ada syarat khusus.</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Keterangan:</p>
                            @if ($jenis->nama == 'Beasiswa Akademik')
                                <p class="text-sm text-gray-600">
                                    Beasiswa diberikan kepada mahasiswa dengan prestasi akademik tinggi.
                                </p>
                            @elseif ($jenis->nama == 'Beasiswa Non Akademik')
                                <p class="text-sm text-gray-600">
                                    Beasiswa diberikan kepada mahasiswa dengan prestasi di bidang seni, olahraga, atau organisasi.
                                </p>
                            @else
                                <p class="text-sm text-gray-600">Tidak ada keterangan tambahan.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-gray-500 border border-gray-200 rounded-lg col-span-full bg-gray-50">
                    Belum ada data jenis beasiswa.
                </div>
            @endforelse
        </div>
        
        <!-- lihat table hasil -->
        <div class="mt-10">
            <h2 class="text-xl font-bold text-gray-900">Lihat Hasil Pendaftaran</h2>
            <p class="text-sm text-gray-600">Cek status beasiswa yang telah kamu daftar.</p>
            <a href="{{ route('hasil.pendaftaran') }}"
               class="block p-4 mt-3 transition border border-green-200 rounded-lg bg-green-50 hover:bg-green-100">
                <div class="flex items-center justify-between">
                    <span class="font-semibold text-green-700">Klik untuk melihat hasil pendaftaran kamu</span>
                    <span class="px-3 py-1 text-sm text-white bg-green-600 rounded-lg">Lihat</span>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>
