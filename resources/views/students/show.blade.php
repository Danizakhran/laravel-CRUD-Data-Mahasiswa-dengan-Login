<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Detail Mahasiswa
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap data mahasiswa.
                </p>
            </div>
            <a href="{{ route('students.index') }}"
                class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">

                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-8 text-white">
                    <h3 class="text-3xl font-bold">{{ $student->name }}</h3>
                    <p class="mt-1 text-indigo-100">{{ $student->nim }} &mdash; {{ $student->major }}</p>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm font-semibold text-gray-500">NIM</p>
                            <p class="mt-1 text-gray-900">{{ $student->nim }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500">Nama Lengkap</p>
                            <p class="mt-1 text-gray-900">{{ $student->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500">Email</p>
                            <p class="mt-1 text-gray-900">{{ $student->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500">Program Studi</p>
                            <p class="mt-1 text-gray-900">{{ $student->major }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500">No. HP</p>
                            <p class="mt-1 text-gray-900">{{ $student->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500">Tanggal Input</p>
                            <p class="mt-1 text-gray-900">{{ $student->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-sm font-semibold text-gray-500">Alamat</p>
                            <p class="mt-1 text-gray-900">{{ $student->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t border-gray-100 bg-gray-50 px-8 py-5">
                    <a href="{{ route('students.edit', $student) }}"
                        class="rounded-md bg-yellow-400 px-4 py-2 text-sm font-semibold text-yellow-950 hover:bg-yellow-500">
                        Edit
                    </a>
                    <form action="{{ route('students.destroy', $student) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>