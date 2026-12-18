<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">Edit Data Penduduk</h2></x-slot>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
                @include('admin.residents.form', ['action' => route('admin.residents.update', $resident), 'method' => 'PUT', 'resident' => $resident, 'neighborhoods' => $neighborhoods, 'territoryType' => $territoryType, 'neighborhoodLabel' => $neighborhoodLabel])
            </div>
        </div>
    </div>
</x-app-layout>
