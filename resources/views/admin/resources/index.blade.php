@extends('layouts.admin')
@section('title', 'Gestión de Recursos')
@section('content')
<style>
    .tab-active {
        border-bottom: 2px solid #ffc800;
        color: #ffc800;
    }
    .tab-inactive {
        border-bottom: 2px solid transparent;
        color: #94a3b8;
    }
    .tab-inactive:hover {
        color: #e2e8f0;
    }
</style>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-white font-display">Gestión de Recursos</h1>
        <p class="text-sm text-gray-500">Administra recursos digitales, tipos, categorías y licencias</p>
    </div>
</div>
@if(session('success'))
    <div class="bg-green-500/10 border border-green-500/20 text-green-500 px-4 py-3 rounded-lg text-sm">
        {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div class="bg-red-500/10 border border-red-500/20 text-red-500 px-4 py-3 rounded-lg text-sm">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div id="alert-container"></div>

<div class="border-b border-dark-border overflow-x-auto">
    @include('admin.resources.partials.tabs')
</div>
@include('admin.resources.partials.tab-resources')
@include('admin.resources.partials.tab-types')
@include('admin.resources.partials.tab-categories')
@include('admin.resources.partials.tab-usages')
@include('admin.resources.partials.tab-licenses')
@include('admin.resources.partials.modals')
@include('admin.resources.partials.scripts')
@endsection
