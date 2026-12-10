@extends('layouts.admin')
@section('title', 'FAQs')
@section('crumbs')<li class="breadcrumb-item">Setting</li>@endsection
@section('actions')
    @can('faqs.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.faqs.create') }}"><i class="bi bi-plus-lg me-1"></i> Add FAQ</a>@endcan
@endsection

@section('content')
<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>History</h5><small class="text-muted">Questions shown on the website FAQ page, lowest sort order first.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:70px">#</th>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Sort Order</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($faqs as $f)
                <tr>
                    <td>{{ $f->id }}</td>
                    <td class="fw-medium cell-faq-q">{{ $f->question }}</td>
                    <td class="cell-value" title="{{ $f->answer }}">{{ \Illuminate\Support\Str::limit($f->answer, 140) }}</td>
                    <td>{{ $f->sort_order }}</td>
                    <td data-order="{{ (int) $f->is_active }}"><span class="badge {{ $f->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $f->is_active ? 'Enabled' : 'Disabled' }}</span></td>
                    <td class="text-nowrap" data-order="{{ $f->created_at?->timestamp ?? 0 }}">{{ $f->created_at?->format('Y-m-d H:i:s') }}</td>
                    <td class="table-actions">
                        @can('update', $f)
                            <a href="{{ route('admin.faqs.edit', $f) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>
                        @endcan
                        @can('delete', $f)
                            <x-delete-form :action="route('admin.faqs.destroy', $f)" title="Delete this FAQ?" :text="\Illuminate\Support\Str::limit($f->question, 80)" />
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
