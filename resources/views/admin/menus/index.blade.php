@extends('layouts.admin')
@section('title', 'Menu Management')
@section('actions')
    @can('menus.create')<a href="{{ route('admin.menus.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Add menu</a>@endcan
@endsection

@section('content')
<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>Sidebar structure</h5><small class="text-muted">{{ $total }} items · drag <i class="bi bi-grip-vertical"></i> to reorder within a level · toggle to show or hide.</small></div>
    </div>
    <div class="card-body" data-reorder-url="{{ route('admin.menus.reorder') }}">
        @if($total === 0)
            <x-empty-state icon="bi-list-nested" title="No menu items" text="Run php artisan db:seed --class=MenuSeeder or add one." />
        @else
            @include('admin.menus.node', ['byParent' => $byParent, 'pid' => 0])
        @endif
    </div>
</div>
@endsection
