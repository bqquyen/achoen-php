@props(['action','placeholder','status' => false,'activeLabel' => 'Hoạt động','inactiveLabel' => 'Ngừng hoạt động'])
<form class="hrm-filters" action="{{ $action }}" method="get" data-hrm-filters>
    <label class="hrm-search"><x-icon name="search" /><input type="search" name="search" value="{{ request('search') }}" placeholder="{{ $placeholder }}" aria-label="Tìm kiếm" maxlength="150"></label>
    {{ $slot }}
    @if($status)
        <select name="is_active" aria-label="Trạng thái"><option value="">Tất cả trạng thái</option>
            <option value="1" @selected(request('is_active') === '1')>{{ $activeLabel }}</option>
            <option value="0" @selected(request('is_active') === '0')>{{ $inactiveLabel }}</option>
        </select>
    @endif
    <noscript><button type="submit" class="button button-outline">Lọc</button></noscript>
</form>
