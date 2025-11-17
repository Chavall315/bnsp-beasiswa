<x-app-layout>
    <div class="p-4 space-y-6 bg-white border border-gray-100 shadow-xl md:p-8 md:space-y-8 rounded-2xl">
        <!-- Header -->
        <div class="flex flex-col gap-2 md:gap-3">
            <div>
                <p class="text-xs font-semibold tracking-wide text-blue-500 uppercase">Monitoring</p>
                <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Hasil Pendaftaran Beasiswa</h1>
                <p class="mt-1 text-xs text-gray-500 md:text-sm">Pantau status pengajuan mahasiswa yang masuk.</p>
            </div>
        </div>

        <!-- Table Desktop -->
        <div class="hidden w-full overflow-x-auto border border-gray-200 shadow-sm lg:block rounded-xl">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-blue-50/70">
                    <tr class="text-xs tracking-wide text-blue-700 uppercase whitespace-nowrap">
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">No HP</th>
                        <th class="px-5 py-3">Semester</th>
                        <th class="px-5 py-3">IPK</th>
                        <th class="px-5 py-3">Jenis Beasiswa</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-center">Berkas</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse ($pendaftarans as $pendaftaran)
                        <tr class="transition-all duration-200 hover:bg-gray-50 whitespace-nowrap">
                            <td class="px-5 py-4 font-semibold text-gray-800">
                                {{ $pendaftaran->nama }}
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $pendaftaran->email }}
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $pendaftaran->no_hp }}
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $pendaftaran->semester }}
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ number_format($pendaftaran->ipk, 2) }}
                            </td>
                            <td class="px-5 py-4 text-gray-700">
                                {{ $pendaftaran->jenisBeasiswa?->nama ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $status = strtolower($pendaftaran->status_ajuan);
                                    $badgeColor = match ($status) {
                                        'diterima' => 'bg-green-100 text-green-700',
                                        'diproses' => 'bg-yellow-100 text-yellow-700',
                                        'ditolak'  => 'bg-red-100 text-red-700',
                                        default    => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp

                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $badgeColor }}">
                                    {{ ucwords($pendaftaran->status_ajuan) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if ($pendaftaran->file_path)
                                    <a href="{{ asset('storage/'.$pendaftaran->file_path) }}"
                                    target="_blank"
                                    class="font-semibold text-blue-600 hover:underline">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">Tidak ada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-6 italic text-center text-gray-500">
                                Belum ada pendaftaran yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card -->
        <div class="space-y-4 lg:hidden">
            @forelse ($pendaftarans as $pendaftaran)
                <div class="p-4 transition-shadow duration-200 bg-white border border-gray-200 shadow-sm rounded-xl hover:shadow-md">
                    <!-- Header Card -->
                    <div class="flex items-start justify-between pb-3 mb-3 border-b border-gray-100">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-bold text-gray-900 truncate">{{ $pendaftaran->nama }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $pendaftaran->email }}</p>
                        </div>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap ml-2">
                            {{ $pendaftaran->status_ajuan }}
                        </span>
                    </div>

                    <div class="space-y-2.5">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs font-medium text-gray-500">No HP</p>
                                <p class="text-sm text-gray-800 mt-0.5">{{ $pendaftaran->no_hp }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-500">Semester</p>
                                <p class="text-sm text-gray-800 mt-0.5">{{ $pendaftaran->semester }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs font-medium text-gray-500">IPK</p>
                                <p class="text-sm text-gray-800 mt-0.5 font-semibold">{{ number_format($pendaftaran->ipk, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-500">Berkas</p>
                                <div class="mt-0.5">
                                    @if ($pendaftaran->file_path)
                                        <a href="{{ asset('storage/'.$pendaftaran->file_path) }}"
                                        target="_blank"
                                        class="text-sm font-semibold text-blue-600 hover:underline">
                                            Lihat Berkas
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-gray-500">Jenis Beasiswa</p>
                            <p class="text-sm text-gray-800 mt-0.5 font-medium">{{ $pendaftaran->jenisBeasiswa?->nama ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center bg-white border border-gray-200 rounded-xl">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-sm italic text-gray-500">Belum ada pendaftaran yang masuk.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>