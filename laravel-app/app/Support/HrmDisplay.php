<?php

namespace App\Support;

class HrmDisplay
{
    public const REQUEST = [
        'pending' => 'Chờ xử lý', 'accepted' => 'Đồng nghiệp đã đồng ý', 'approved' => 'Đã duyệt',
        'rejected' => 'Từ chối', 'declined' => 'Đồng nghiệp từ chối', 'cancelled' => 'Đã hủy',
    ];

    public const LEAVE = [
        'annual' => 'Nghỉ năm', 'sick' => 'Nghỉ ốm', 'personal' => 'Việc riêng',
        'unpaid' => 'Nghỉ không lương', 'other' => 'Khác',
    ];

    public const PAYROLL = [
        'draft' => 'Nháp', 'confirmed' => 'Đã xác nhận', 'paid' => 'Đã thanh toán',
        'open' => 'Đang mở', 'closed' => 'Đã đóng', 'locked' => 'Đã khóa',
    ];

    public const ISSUES = [
        'missing_checkout' => 'Thiếu giờ ra',
        'invalid_timestamps' => 'Mốc giờ không hợp lệ',
        'overlapping_intervals' => 'Giờ thực tế trùng nhau',
        'approved_leave_overlap' => 'Giờ thực tế trùng kỳ nghỉ đã duyệt',
        'unlinked_attendance' => 'Chấm công cũ chưa liên kết lịch',
        'ineligible_attendance' => 'Chấm công chưa đủ điều kiện',
        'missing_historical_compensation' => 'Thiếu mức lương đã xác minh cho kỳ',
        'manual_fixed_review_required' => 'Cần xác minh và nhập số lương cố định được duyệt.',
        'hourly_history_ambiguous' => 'Mức lương giờ hoặc cách tính thay đổi trong kỳ. Cần đối soát.',
        'missing_historical_position' => 'Chưa xác minh được chức vụ trong kỳ.',
        'missing_historical_hourly_rate' => 'Chưa có bằng chứng đơn giá giờ trong kỳ.',
        'missing_historical_pay_basis' => 'Chưa xác minh được loại lương trong kỳ.',
        'historical_rate_mismatch' => 'Mức nhập khác mức đã xác minh trong lịch sử.',
        'schedule_attendance_missing' => 'Ca có trạng thái chấm công nhưng thiếu bản ghi.',
        'payroll_period_open' => 'Kỳ lương chưa kết thúc theo giờ Việt Nam.',
        'unfinished_scheduled_work' => 'Ca chưa hoàn tất hoặc còn thời gian chấm công ra, kể cả ca qua đêm.',
    ];

    public static function money(int|string $amount): string
    {
        return preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', (string) $amount).' ₫';
    }

    public static function date(string $date): string
    {
        return implode('/', array_reverse(explode('-', substr($date, 0, 10))));
    }
}
