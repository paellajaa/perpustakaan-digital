<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Buku Tersedia</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($bukus as $b)
                <div class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
                    <h3 class="font-bold text-lg text-gray-800">{{ $b->judul }}</h3>
                    <p class="text-gray-600 text-sm">Penulis: {{ $b->penulis }}</p>
                    <div class="mt-4 flex justify-between items-center">
                        <span style="background-color: #e0e7ff; color: #4338ca; padding: 4px 12px; border-radius: 9999px; font-weight: bold; font-size: 12px;">
                            Stok: {{ $b->stok }}
                        </span>
                        
                        <form action="{{ route('pinjam.store', $b->id) }}" method="POST">
                            @csrf
                            <button type="submit" style="background-color: #4f46e5 !important; color: white !important; padding: 8px 16px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                                PINJAM BUKU
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>