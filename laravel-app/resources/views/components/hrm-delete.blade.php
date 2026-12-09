@props(['action','label'])
<form method="post" action="{{ $action }}" data-confirm-delete="{{ $label }}">
    @csrf
    @method('DELETE')
    <button class="button button-small button-danger" type="submit" aria-label="Xóa {{ $label }}">Xóa</button>
</form>
