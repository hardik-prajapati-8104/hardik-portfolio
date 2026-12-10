@extends('layouts.admin')
@section('title', 'Configuration')
@section('crumbs')<li class="breadcrumb-item">Setting</li>@endsection
@section('actions')
    <div class="d-flex gap-2">
        @can('configurations.view')<a class="btn btn-light btn-sm" data-no-ajax href="{{ route('admin.configurations.export') }}"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel</a>@endcan
        @can('configurations.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.configurations.create') }}"><i class="bi bi-plus-lg me-1"></i> Add configuration</a>@endcan
    </div>
@endsection

@section('content')
<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>Configuration history</h5><small class="text-muted">Site-wide key / value settings used across the website.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:70px">Sr</th>
                    <th>Name</th>
                    <th>Key</th>
                    <th>Value</th>
                    <th>Updated At</th>
                    <th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($configurations as $c)
                <tr>
                    <td data-order="{{ $loop->iteration }}">{{ $loop->iteration }}</td>
                    <td class="fw-medium">{{ $c->name }}</td>
                    <td><code class="text-body">{{ $c->key }}</code></td>
                    <td class="cell-value" title="{{ $c->value }}">{{ \Illuminate\Support\Str::limit($c->value, 90) ?: '—' }}</td>
                    <td class="text-nowrap" data-order="{{ $c->updated_at?->timestamp ?? 0 }}">{{ $c->updated_at?->format('Y-m-d H:i') }}</td>
                    <td class="table-actions">
                        @can('update', $c)
                            <a href="{{ route('admin.configurations.edit', $c) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                        @endcan
                        @can('delete', $c)
                            <x-delete-form :action="route('admin.configurations.destroy', $c)" :title="'Delete '.$c->key.'?'" text="Anything using this setting will fall back to its default value." />
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
