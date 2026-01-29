<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan & Konfirmasi Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div style="background-color: #d1fae5; border-left: 4px solid #059669; color: #065f46; padding: 15px; margin-bottom: 20px; border-radius: 4px; font-weight: bold; shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div style="display: flex; align-items: center;">
                        <svg style="width: 20px; height: 20px; margin-right: 10px;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <table class="w-full text-sm text-left border" style="border-collapse: collapse;">
                    <thead class="bg-gray-100 uppercase font-bold text-gray-700">
                        <tr>
                            <th class="p-4 border border-gray-300">Nama Siswa</th>
                            <th class="p-4 border border-gray-300">Judul Buku</th>
                            <th class="p-4 border border-gray-300 text-center">Status Pinjam</th>
                            <th class="p-4 border border-gray-300 text-center">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $t)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="p-4 border border-gray-300 font-medium text-gray-900">{{ $t->user->name }}</td>
                            <td class="p-4 border border-gray-300 text-gray-600">{{ $t->buku->judul }}</td>
                            <td class="p-4 border border-gray-300 text-center">
                                <span style="padding: 4px 12px; border-radius: 999px; font-weight: 800; font-size: 11px; text-transform: uppercase; 
                                    background-color: {{ $t->status == 'menunggu' ? '#fef3c7' : ($t->status == 'dipinjam' ? '#d1fae5' : '#e5e7eb') }}; 
                                    color: {{ $t->status == 'menunggu' ? '#92400e' : ($t->status == 'dipinjam' ? '#065f46' : '#374151') }};">
                                    {{ $t->status }}
                                </span>
                            </td>
                            <td class="p-4 border border-gray-300 text-center">
                                @if($t->status == 'menunggu')
                                    <form action="{{ route('admin.pinjam.acc', $t->id) }}" method="POST" onsubmit="return confirm('Setujui peminjaman ini? Stok buku akan berkurang otomatis.')">
                                        @csrf
                                        <button type="submit" style="background-color: #059669 !important; color: white !important; padding: 7px 20px; border-radius: 6px; font-weight: bold; font-size: 11px; border: none; cursor: pointer; text-transform: uppercase; shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                            SETUJUI (ACC)
                                        </button>
                                    </form>
                                @elseif($t->status == 'dipinjam')
                                    <span class="text-indigo-600 font-bold text-xs italic">Siswa sedang meminjam</span>
                                @else
                                    <span class="text-gray-400 italic text-xs">Selesai / Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-gray-500 italic bg-gray-50">
                                Tidak ada antrian permintaan pinjaman saat ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>