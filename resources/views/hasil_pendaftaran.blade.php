<x-app-layout>

    @if (session('success'))
        <div id="pesan" class="p-4 mb-4 font-medium text-green-300 border border-green-700 rounded-lg shadow-md bg-green-900/40">
            {{ session('success') }}
        </div>
        @php
            session()->forget('success');
        @endphp
    @endif
    <div class="p-4 space-y-6 bg-gray-800 border border-gray-800 shadow-xl md:py-8 md:px-4 md:space-y-8 rounded-2xl">
        <div class="flex flex-col gap-2 md:gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-100 md:text-3xl">Hasil Pendaftaran Beasiswa</h1>
                <p class="mt-1 text-xs text-gray-400 md:text-sm">Pantau status pengajuan mahasiswa yang masuk.</p>
            </div>
        </div>

        <!-- kalo desktop jadi table -->
        <div class="hidden w-full overflow-x-auto shadow-sm lg:block rounded-xl">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-800">
                    <tr class="text-xs tracking-wide text-blue-300 uppercase whitespace-nowrap">
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">No HP</th>
                        <th class="px-5 py-3">Semester</th>
                        <th class="px-5 py-3">IPK</th>
                        <th class="px-5 py-3">Jenis Beasiswa</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-800">
                    @forelse ($pendaftarans as $pendaftaran)
                        <tr class="transition-all duration-200 hover:bg-gray-900/60 whitespace-nowrap">
                            <td class="px-5 py-4 font-semibold text-gray-100">
                                {{ $pendaftaran->nama }}
                            </td>
                            <td class="px-5 py-4 text-gray-300">
                                {{ $pendaftaran->email }}
                            </td>
                            <td class="px-5 py-4 text-gray-300">
                                {{ $pendaftaran->no_hp }}
                            </td>
                            <td class="px-5 py-4 text-gray-300">
                                {{ $pendaftaran->semester }}
                            </td>
                            <td class="px-5 py-4 text-gray-300">
                                {{ number_format($pendaftaran->ipk, 2) }}
                            </td>
                            <td class="px-5 py-4 text-gray-200">
                                {{ $pendaftaran->jenisBeasiswa?->nama ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex px-3 py-1 text-xs font-semibold border rounded-full text-amber-300 border-amber-700 bg-amber-900/40">
                                    {{ ucwords($pendaftaran->status_ajuan) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-6 italic text-center text-gray-400">
                                Belum ada pendaftaran yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- kalo mobile jadi card -->
        <div class="space-y-4 lg:hidden">
            @forelse ($pendaftarans as $pendaftaran)
                <div class="p-4 transition-shadow duration-200 bg-gray-800 border border-gray-700 shadow-sm rounded-xl hover:shadow-md">
                    <div class="flex items-start justify-between pb-3 mb-3 border-b border-gray-700">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-bold text-gray-100 truncate">{{ $pendaftaran->nama }}</h3>
                            <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $pendaftaran->email }}</p>
                        </div>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap ml-2 bg-amber-900/40 text-amber-300 border border-amber-700">
                            {{ $pendaftaran->status_ajuan }}
                        </span>
                    </div>
                    <div class="space-y-2.5">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs font-medium text-gray-400">No HP</p>
                                <p class="text-sm text-gray-200 mt-0.5">{{ $pendaftaran->no_hp }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-gray-400">Semester</p>
                                <p class="text-sm text-gray-200 mt-0.5">{{ $pendaftaran->semester }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs font-medium text-gray-400">IPK</p>
                                <p class="text-sm text-gray-100 mt-0.5 font-semibold">{{ number_format($pendaftaran->ipk, 2) }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400">Jenis Beasiswa</p>
                            <p class="text-sm text-gray-200 mt-0.5 font-medium">{{ $pendaftaran->jenisBeasiswa?->nama ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center bg-gray-800 border border-gray-700 rounded-xl">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-sm italic text-gray-400">Belum ada pendaftaran yang masuk.</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        setTimeout(() => {
            const box = document.getElementById('pesan');
            if (box) {
                box.style.transition = "opacity 0.5s";
                box.style.opacity = "0";
                setTimeout(() => box.remove(), 500);
            }
        }, 3000); 
    </script>
</x-app-layout>