@props(['action', 'title' => 'Delete this item?', 'text' => 'This action cannot be undone.', 'label' => null, 'class' => 'btn btn-sm btn-soft-danger btn-icon'])
<form method="POST" action="{{ $action }}" class="d-inline" data-confirm="{{ $title }}" data-confirm-text="{{ $text }}" data-confirm-btn="Yes, delete" data-no-lock>
    @csrf @method('DELETE')
    <button type="submit" class="{{ $class }}" @if(!$label) data-bs-toggle="tooltip" data-bs-title="Delete" aria-label="Delete" @endif>
        <i class="bi bi-trash3"></i>@if($label) <span class="ms-1">{{ $label }}</span>@endif
    </button>
</form>
