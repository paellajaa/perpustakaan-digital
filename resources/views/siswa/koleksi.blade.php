<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buku yang Sedang Saya Pinjam</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div style="background-color: #d1fae5; color: #065f46; padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: bold;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($pinjamans as $p)
                <div class="bg-white p-6 rounded-lg shadow-md border-l-8" style="border-color: #4f46e5;">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-xl text-gray-800">{{ $p->buku->judul }}</h3>
                            <p class="text-sm text-gray-500 mt-1">Dipinjam pada: {{ $p->tanggal_pinjam }}</p>
                        </div>
                        <span style="background-color: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 5px; font-size: 11px; font-weight: bold; text-transform: uppercase;">
                            {{ $p->status }}
                        </span>
                    </div>
                    
                    <hr class="my-4">

                    <form action="{{ route('pinjam.kembalikan', $p->id) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                style="width: 100%; background-color: #ef4444 !important; color: white !important; padding: 10px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer; transition: 0.3s;"
                                onmouseover="this.style.backgroundColor='#dc2626'" 
                                onmouseout="this.style.backgroundColor='#ef4444'">
                            KEMBALIKAN BUKU INI
                        </button>
                    </form>
                </div>
                @empty
                <div style="grid-column: span 2; text-align: center; padding: 50px; background-color: white; border-radius: 10px; border: 2px dashed #e5e7eb;">
                    <p class="text-gray-500 italic font-medium">Kamu tidak memiliki pinjaman aktif saat ini.</p>
                    <a href="{{ route('pinjam.index') }}" style="color: #4f46e5; font-weight: bold; text-decoration: underline; display: block; mt-2;">Cari buku untuk dipinjam?</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>