@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold text-purple-700 mb-6">
    Dashboard
</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- CARD 1 -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-sm text-gray-500">Total WNA</h2>
        <p class="text-3xl font-bold text-purple-600 mt-2">120</p>
    </div>

    <!-- CARD 2 -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-sm text-gray-500">WNA Aktif</h2>
        <p class="text-3xl font-bold text-green-500 mt-2">95</p>
    </div>

    <!-- CARD 3 -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-sm text-gray-500">WNA Tidak Aktif</h2>
        <p class="text-3xl font-bold text-red-500 mt-2">25</p>
    </div>

</div>

@endsection