@props(['title','fields','back','edit' => null])
<x-hrm-header :title="$title" />
<section class="card record-card">
    <dl class="detail-list">
        @foreach($fields as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value ?? '—' }}</dd></div>@endforeach
    </dl>
    <div class="record-actions">
        @if($edit)<a href="{{ $edit }}" class="button button-primary">Sửa</a>@endif
        <a href="{{ $back }}" class="button button-outline">Quay lại</a>
    </div>
</section>
