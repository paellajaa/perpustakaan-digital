<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Registrasi Siswa Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-xl rounded-lg border border-gray-200">
                <form action="{{ route('anggota.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Lengkap Siswa</label>
                        <input type="text" name="name" style="width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px;" required>
                    </div>

                    <div class="mb-4">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Alamat Email</label>
                        <input type="email" name="email" style="width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px;" required>
                    </div>

                    <div class="mb-6">
                        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Password Default</label>
                        <input type="password" name="password" style="width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px;" placeholder="Minimal 8 karakter" required>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 20px; align-items: center;">
                        <a href="{{ route('anggota.index') }}" style="color: #666; text-decoration: none;">Batal</a>
                        <button type="submit" style="background-color: #059669 !important; color: white !important; padding: 12px 30px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer;">
                            DAFTARKAN SISWA
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>