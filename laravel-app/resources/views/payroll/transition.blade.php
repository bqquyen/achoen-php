@if($row->trang_thai !== 'paid' && $row->payrollPeriod->trang_thai !== 'locked')
    <form method="post" action="{{ route('payroll.update', $row) }}" data-yeu-cau-luong-confirm="{{ $row->trang_thai === 'draft' ? 'Xác nhận bảng lương' : 'Ghi nhận đã thanh toán' }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="{{ $row->trang_thai === 'draft' ? 'confirmed' : 'paid' }}">
        @if($row->trang_thai === 'draft')<input type="hidden" name="review_version" value="{{ $row->review_version }}">@endif
        <button class="button button-small button-primary" type="submit" @disabled($blocked)>{{ $row->trang_thai === 'draft' ? 'Xác nhận' : 'Ghi đã thanh toán' }}</button>
    </form>
@endif
