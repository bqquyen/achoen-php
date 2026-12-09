@props(['groups','drawer' => false])
<div class="sidebar-brand">
    <span class="sidebar-logo">AC</span>
    <span class="sidebar-name">A Choén HRM</span>
    @if($drawer)
        <button type="button" class="button ghost icon-button" data-close aria-label="Đóng menu"><x-icon name="close" /></button>
    @endif
</div>
<nav class="sidebar-nav" aria-label="Điều hướng chính">
    @foreach($groups as $label => $items)
        <div class="nav-group">
            @if($label)<p>{{ $label }}</p>@endif
            @foreach($items as [$name, $icon, $destination])
                @if($destination)
                    @php($active = request()->routeIs(str_replace('.index', '.*', $destination)))
                    <a @class(['nav-entry', 'active' => $active]) @if($active) aria-current="page" @endif href="{{ route($destination) }}" title="{{ $name }}"><x-icon :name="$icon" /><span>{{ $name }}</span></a>
                @else
                    <span class="nav-entry" aria-disabled="true" title="{{ $name }} · Chưa mở"><x-icon :name="$icon" /><span>{{ $name }}</span></span>
                @endif
            @endforeach
        </div>
    @endforeach
</nav>
