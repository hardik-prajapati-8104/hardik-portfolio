<ul class="menu-tree" data-sortable>
    @foreach($byParent[$pid] ?? [] as $m)
        <li data-id="{{ $m->id }}">
            <div class="menu-node {{ $m->is_heading ? 'is-heading' : '' }} {{ $m->is_active ? '' : 'inactive' }}">
                @can('menus.edit')<i class="bi bi-grip-vertical drag-handle" aria-hidden="true"></i>@endcan
                <span class="mn-ico"><i class="bi {{ $m->is_heading ? 'bi-type-h1' : ($m->icon ?: 'bi-circle') }}"></i></span>
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-medium text-truncate">{{ $m->name }}
                        @if($m->is_heading)<span class="badge badge-soft-secondary ms-1">Heading</span>@endif
                        @if(($byParent[$m->id] ?? collect())->count())<span class="badge badge-soft-dark ms-1">{{ $byParent[$m->id]->count() }} sub</span>@endif
                    </div>
                    <small class="text-muted text-truncate d-block">
                        @if($m->route_name)<i class="bi bi-signpost-2"></i> {{ $m->route_name }}@elseif($m->url)<i class="bi bi-link-45deg"></i> {{ $m->url }}@elseif(!$m->is_heading)—@endif
                        @if($m->permission) · <i class="bi bi-shield-lock"></i> {{ $m->permission }}@endif
                    </small>
                </div>
                @can('menus.edit')
                    <div class="form-check form-switch m-0" data-bs-toggle="tooltip" data-bs-title="Enable / disable">
                        <input class="form-check-input" type="checkbox" role="switch" @checked($m->is_active) data-toggle-url="{{ route('admin.menus.toggle', $m) }}" aria-label="Enable {{ $m->name }}">
                    </div>
                    <a href="{{ route('admin.menus.edit', $m) }}" class="btn btn-sm btn-light btn-icon" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                @endcan
                @can('menus.delete')
                    <x-delete-form :action="route('admin.menus.destroy', $m)" :title="'Delete “'.$m->name.'”?'" :text="($byParent[$m->id] ?? collect())->count() ? 'Its sub-items will be deleted too.' : 'This cannot be undone.'" />
                @endcan
            </div>
            @if(($byParent[$m->id] ?? collect())->count())
                @include('admin.menus.node', ['byParent' => $byParent, 'pid' => $m->id])
            @endif
        </li>
    @endforeach
</ul>
