@props(['title','description','reset'])
<div class="hrm-empty"><x-icon name="search" /><h3>{{ $title }}</h3><p>{{ $description }}</p><a class="button button-primary" href="{{ $reset }}">Xóa bộ lọc</a></div>
