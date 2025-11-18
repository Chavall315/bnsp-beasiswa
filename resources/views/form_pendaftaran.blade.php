@php
    $eligible = $ipk >= 3;
@endphp
<x-app-layout>
    <div class="p-8 space-y-8 bg-gray-800 border border-gray-800 shadow-xl rounded-2xl"
        x-data="{ disableField: {{ $eligible ? 'false' : 'true' }} }"
        x-init="if (!disableField) { $nextTick(() => $refs.jenis.focus()); }"
    >
        <!-- Header -->
        <div class="space-y-1">
            <h1 class="text-3xl font-bold text-gray-100">Pendaftaran Beasiswa</h1>
            <p class="text-sm text-gray-400">
                Pastikan semua data sesuai dengan data akademik Anda.
            </p>
        </div>

        <!-- form -->
        <form method="POST" action="{{ route('pendaftaran.store') }}"
              enctype="multipart/form-data"
              class="space-y-6"
        >
            @csrf
            <input type="hidden" name="ipk" value="{{ $ipk }}">

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">Nama Lengkap</label>
                    <input type="text" name="nama"
                           value="{{ old('nama') }}"
                           required
                           class="w-full text-gray-100 placeholder-gray-500 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Contoh: Adeline Wijaya">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">Nomor HP</label>
                    <input type="text" name="no_hp"
                           value="{{ old('no_hp') }}"
                           required inputmode="numeric" pattern="[0-9]+"
                           class="w-full text-gray-100 placeholder-gray-500 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="08xxxxxxxxxx">
                </div>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">Email Kamu</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           required
                           class="w-full text-gray-100 placeholder-gray-500 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="nama@gmail.com">
                </div>
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">IPK</label>
                    <input type="text"
                           value="{{ number_format($ipk, 2) }}"
                           readonly
                           class="w-full text-gray-400 bg-gray-800 border border-gray-700 rounded-lg">
                </div>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">Semester</label>
                    <select name="semester"
                            class="w-full text-gray-100 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="" class="bg-gray-800">Pilih Semester</option>
                        @for ($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }} class="bg-gray-800">
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-300">Jenis Beasiswa</label>
                    <select name="jenis_beasiswa_id"
                            x-ref="jenis"
                            x-bind:disabled="disableField"
                            class="w-full text-gray-100 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500 disabled:bg-gray-700 disabled:text-gray-500">
                        <option value="" class="bg-gray-800">Pilih Jenis Beasiswa</option>
                        @foreach ($jenisBeasiswa as $jenis)
                            <option value="{{ $jenis->id }}" class="bg-gray-800">
                                {{ $jenis->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block mb-1 text-sm font-semibold text-gray-300">Upload Dokumen</label>
                <input type="file" name="dokumen" accept=".pdf,.jpg,.zip"
                       x-bind:disabled="disableField"
                       class="w-full text-gray-100 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500 disabled:bg-gray-700 disabled:text-gray-500">
                <p class="mt-1 text-xs text-gray-500">Format: PDF/JPG — Maks 2MB</p>
            </div>

            @if ($errors->any())
                <div class="p-4 text-red-300 border-l-4 border-red-500 rounded-lg shadow-sm bg-red-900/40">
                    <p class="font-semibold text-red-200">Periksa kembali form:</p>
                    <ul class="mt-1 space-y-1 text-sm text-red-300 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (! $eligible)
                <div class="p-4 border-l-4 rounded-lg shadow-sm border-amber-500 bg-amber-900/30 text-amber-300">
                    <p class="font-semibold text-amber-200">IPK Tidak Memenuhi Syarat</p>
                    <p class="text-sm">
                        IPK kamu ({{ number_format($ipk, 2) }}) belum memenuhi syarat mengajukan beasiswa.
                        Tidak dapat melanjutkan pengisian form.
                    </p>
                </div>
            @else
                <div class="p-4 text-green-300 border-l-4 border-green-500 rounded-lg shadow-sm bg-green-900/30">
                    <p class="font-semibold text-green-200">IPK Memenuhi Syarat</p>
                    <p class="text-sm">
                        Selamat IPK kamu ({{ number_format($ipk, 2) }}) sudah memenuhi syarat untuk daftar beasiswa disini.
                    </p>
                </div>
            @endif

            <!-- Button -->
            <div class="flex justify-end">
                <button type="submit"
                        x-bind:disabled="disableField"
                        class="px-6 py-3 font-semibold text-white transition bg-blue-600 shadow-md rounded-xl hover:bg-blue-700 disabled:bg-gray-600 disabled:text-gray-300 hover:shadow-lg">
                    Daftar Sekarang
                </button>
            </div>
        </form>
    </div>
</x-app-layout>