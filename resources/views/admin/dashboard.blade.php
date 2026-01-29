<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin - Perpustakaan Digital') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <p>Selamat datang, Admin! Di sini Anda bisa mengelola:</p>
                <ul class="list-disc ml-5 mt-2">
                    <li>CRUD Data Buku </li>
                    <li>Kelola Anggota </li>
                    <li>CRUD Transaksi </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>