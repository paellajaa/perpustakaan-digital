<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Koleksi Buku') }}
            </h2>
            <a href="{{ route('buku.create') }}" 
               style="background-color: #4f46e5 !important; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-transform: uppercase; font-size: 12px; text-decoration: none; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                + TAMBAH BUKU BARU
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div style="background-color: #d1fae5; border-left: 4px solid #10b981; color: #065f46; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <table class="w-full text-sm text-left border-collapse" style="border: 1px solid #e5e7eb;">
                        <thead style="background-color: #f3f4f6;">
                            <tr>
                                <th style="border: 1px solid #e5e7eb; padding: 12px;">JUDUL</th>
                                <th style="border: 1px solid #e5e7eb; padding: 12px;">PENULIS</th>
                                <th style="border: 1px solid #e5e7eb; padding: 12px; text-align: center;">STOK</th>
                                <th style="border: 1px solid #e5e7eb; padding: 12px; text-align: center;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bukus as $b)
                                <tr>
                                    <td style="border: 1px solid #e5e7eb; padding: 12px;">{{ $b->judul }}</td>
                                    <td style="border: 1px solid #e5e7eb; padding: 12px;">{{ $b->penulis }}</td>
                                    <td style="border: 1px solid #e5e7eb; padding: 12px; text-align: center; font-weight: bold; color: #4f46e5;">{{ $b->stok }}</td>
                                    <td style="border: 1px solid #e5e7eb; padding: 12px; text-align: center;">
                                        <div style="display: flex; justify-content: center; gap: 15px; align-items: center;">
                                            <a href="{{ route('buku.edit', $b->id) }}" 
                                               style="color: #d97706; font-weight: bold; text-decoration: none; font-size: 11px;">EDIT</a>
                                            
                                            <span style="color: #ccc;">|</span>

                                            <form action="{{ route('buku.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Yakin hapus buku ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" style="color: #ef4444; font-weight: bold; background: none; border: none; cursor: pointer; font-size: 11px; padding: 0;">HAPUS</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 40px; color: #9ca3af; font-style: italic;">Belum ada buku terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>