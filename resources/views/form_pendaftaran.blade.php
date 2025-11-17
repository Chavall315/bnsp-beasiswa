@php
    $eligible = $ipk >= 3;
@endphp

<x-app-layout>
    <div class="p-8 space-y-8 bg-white border border-gray-100 shadow-xl rounded-2xl"
        x-data="{ disableField: {{ $eligible ? 'false' : 'true' }} }"
        x-init="if (!disableField) { $nextTick(() => $refs.jenis.focus()); }"
    >
        <!-- Header -->
        <div class="space-y-1">
            <p class="text-xs font-semibold tracking-wider text-blue-500 uppercase">
                Formulir Resmi
            </p>
            <h1 class="text-3xl font-bold text-gray-900">Pendaftaran Beasiswa</h1>
            <p class="text-sm text-gray-500">
                Pastikan semua data sesuai dengan data akademik Anda.
            </p>
        </div>

        @if ($errors->any())
            <div class="p-4 text-red-700 border-l-4 border-red-400 rounded-lg shadow-sm bg-red-50">
                <p class="font-semibold">Periksa kembali form:</p>
                <ul class="mt-1 space-y-1 text-sm list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (! $eligible)
            <div class="p-4 border-l-4 rounded-lg shadow-sm bg-amber-50 border-amber-400 text-amber-700">
                <p class="font-semibold">IPK Tidak Memenuhi Syarat</p>
                <p class="text-sm">
                    IPK kamu ({{ number_format($ipk, 2) }}) belum memenuhi syarat mengajukan beasiswa.
                    Tidak dapat melanjutkan pengisian from.
                </p>
            </div>
        @else
            <div class="p-4 text-green-700 border-l-4 border-green-400 rounded-lg shadow-sm bg-green-50">
                <p class="font-semibold">IPK Memenuhi Syarat</p>
                <p class="text-sm">
                    Anda dapat melanjutkan untuk memilih beasiswa dan mengunggah berkas pendukung.
                </p>
            </div>
        @endif

        <!-- from -->
        <form method="POST" action="{{ route('pendaftaran.store') }}"
              enctype="multipart/form-data"
              class="space-y-6"
        >
            @csrf
            <input type="hidden" name="ipk" value="{{ $ipk }}">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Nama Lengkap</label>
                    <input type="text" name="nama"
                           value="{{ old('nama') }}"
                           required
                           class="w-full transition-all border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400"
                           placeholder="Contoh: Adeline Wijaya">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Email Kampus</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           required
                           class="w-full transition-all border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400"
                           placeholder="nama@gmail.com">
                </div>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Nomor HP</label>
                    <input type="text" name="no_hp"
                           value="{{ old('no_hp') }}"
                           required inputmode="numeric" pattern="[0-9]+"
                           class="w-full transition-all border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400"
                           placeholder="08xxxxxxxxxx">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Semester</label>
                    <select name="semester"
                            class="w-full transition-all border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400"
                            required>
                        <option value="">Pilih Semester</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">
                        IPK 
                    </label>
                    <input type="text"
                           value="{{ number_format($ipk, 2) }}"
                           readonly
                           class="w-full text-gray-600 border-gray-200 rounded-lg bg-gray-50">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Jenis Beasiswa</label>
                    <select name="jenis_beasiswa_id"
                            x-ref="jenis"
                            x-bind:disabled="disableField"
                            class="w-full transition-all border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 disabled:bg-gray-100 disabled:text-gray-400">
                        <option value="">Pilih Jenis Beasiswa</option>
                        @foreach ($jenisBeasiswa as $jenis)
                            <option value="{{ $jenis->id }}">
                                {{ $jenis->nama }} 
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block mb-1 text-sm font-semibold text-gray-700">Upload Dokumen</label>
                <input type="file" name="dokumen" accept=".pdf,.jpg,.zip"
                       x-bind:disabled="disableField"
                       class="w-full transition-all border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 disabled:bg-gray-100 disabled:text-gray-400">
                <p class="mt-1 text-xs text-gray-500">Format: PDF/JPG/ZIP — Maks 2MB</p>
            </div>

            <!-- Button -->
            <div class="flex justify-end">
                <button type="submit"
                        x-bind:disabled="disableField"
                        class="px-6 py-3 font-semibold text-white transition bg-blue-600 shadow-md rounded-xl hover:bg-blue-700 disabled:bg-gray-300 hover:shadow-lg">
                    Daftar Sekarang
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
