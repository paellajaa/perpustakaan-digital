<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border border-gray-200">
                <div class="p-8">
                    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
                        @csrf 
                        @method('PUT') <div class="mb-4">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Judul Buku</label>
                            <input type="text" name="judul" value="{{ $buku->judul }}" style="width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px;" required>
                        </div>

                        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                            <div style="flex: 1;">
                                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Penulis</label>
                                <input type="text" name="penulis" value="{{ $buku->penulis }}" style="width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px;" required>
                            </div>
                            <div style="flex: 1;">
                                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Penerbit</label>
                                <input type="text" name="penerbit" value="{{ $buku->penerbit }}" style="width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px;" required>
                            </div>
                        </div>

                        <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                            <div style="flex: 1;">
                                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}" style="width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px;" required>
                            </div>
                            <div style="flex: 1;">
                                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Stok Buku</label>
                                <input type="number" name="stok" value="{{ $buku->stok }}" style="width: 100%; border: 1px solid #ccc; padding: 10px; border-radius: 5px;" required>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: flex-end; align-items: center; gap: 20px;">
                            <a href="{{ route('buku.index') }}" style="color: #666; text-decoration: none; font-weight: bold;">Batal</a>
                            <button type="submit" 
                                    style="background-color: #d97706 !important; color: white !important; padding: 12px 30px; border-radius: 8px; font-weight: bold; border: none; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-transform: uppercase;">
                                UPDATE DATA BUKU
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>