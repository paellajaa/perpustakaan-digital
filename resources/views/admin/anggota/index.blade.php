<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Anggota (Siswa)</h2>
            <a href="{{ route('anggota.create') }}" style="background-color: #4f46e5 !important; color: white !important; padding: 10px 20px; border-radius: 8px; font-weight: bold; text-decoration: none;">
                + DAFTAR SISWA BARU
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div style="background-color: #d1fae5; color: #065f46; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-md rounded-lg border border-gray-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr style="background-color: #f3f4f6;">
                            <th style="padding: 12px; border: 1px solid #e5e7eb;">NAMA</th>
                            <th style="padding: 12px; border: 1px solid #e5e7eb;">EMAIL</th>
                            <th style="padding: 12px; border: 1px solid #e5e7eb; text-align: center;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($anggotas as $a)
                        <tr>
                            <td style="padding: 12px; border: 1px solid #e5e7eb;">{{ $a->name }}</td>
                            <td style="padding: 12px; border: 1px solid #e5e7eb;">{{ $a->email }}</td>
                            <td style="padding: 12px; border: 1px solid #e5e7eb; text-align: center;">
                                <form action="{{ route('anggota.destroy', $a->id) }}" method="POST" onsubmit="return confirm('Hapus siswa ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="color: #ef4444; font-weight: bold; background: none; border: none; cursor: pointer;">HAPUS</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>