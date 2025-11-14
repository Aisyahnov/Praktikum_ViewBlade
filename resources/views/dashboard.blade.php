<x-app-layout>

    {{-- Header dari Breeze --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Jika user belum login --}}
                @guest
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        Anda harus login untuk melihat data mahasiswa.
                    </div>
                @endguest

                {{-- Jika user sudah login --}}
                @auth
                    {{-- Tempat tabel mahasiswa --}}
                    @include('layouts.mahasiswa-table')
                @endauth

            </div>
        </div>
    </div>

</x-app-layout>
