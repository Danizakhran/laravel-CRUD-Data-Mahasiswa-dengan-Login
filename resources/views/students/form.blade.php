@csrf
@if ($mode === 'edit')
    @method('PUT')
@endif

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="nim" value="NIM" />
        <x-text-input id="nim" name="nim" type="text"
            class="mt-1 block w-full"
            value="{{ old('nim', $student->nim) }}"
            placeholder="Contoh: 21.11.1111" />
        <x-input-error :messages="$errors->get('nim')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="name" value="Nama Lengkap" />
        <x-text-input id="name" name="name" type="text"
            class="mt-1 block w-full"
            value="{{ old('name', $student->name) }}"
            placeholder="Contoh: Rizky Aditya Pratama" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email"
            class="mt-1 block w-full"
            value="{{ old('email', $student->email) }}"
            placeholder="Contoh: rizky@students.amikom.ac.id" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="major" value="Program Studi" />
        <x-text-input id="major" name="major" type="text"
            class="mt-1 block w-full"
            value="{{ old('major', $student->major) }}"
            placeholder="Contoh: S1 Informatika" />
        <x-input-error :messages="$errors->get('major')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="phone" value="No. HP (Opsional)" />
        <x-text-input id="phone" name="phone" type="text"
            class="mt-1 block w-full"
            value="{{ old('phone', $student->phone) }}"
            placeholder="Contoh: 0812-3456-7890" />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="address" value="Alamat (Opsional)" />
        <textarea id="address" name="address" rows="3"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Contoh: Jl. Magelang No. 14, Sleman, Yogyakarta">{{ old('address', $student->address) }}</textarea>
        <x-input-error :messages="$errors->get('address')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('students.index') }}"
        class="rounded-md bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200">
        Batal
    </a>
    <x-primary-button>
        {{ $mode === 'edit' ? 'Update Data' : 'Simpan Data' }}
    </x-primary-button>
</div>