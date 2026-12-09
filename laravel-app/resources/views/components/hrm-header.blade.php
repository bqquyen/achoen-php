@props(['title','description' => null,'action' => null,'label' => null,'modal' => false])
<header {{ $attributes->class('hrm-header') }}>
    <div><h1>{{ $title }}</h1>@if($description)<p>{{ $description }}</p>@endif</div>
    @if($action)<a href="{{ $action }}" class="button button-primary" @if($modal) data-record-dialog @endif><x-icon name="plus" /> {{ $label }}</a>@endif
</header>
