<?php

namespace Database\Seeders;

use Illuminate\Support\Str;

final class DemoDirectory
{
    public const BRANCHES = [
        ['name' => 'A Choén Cầu Giấy', 'manager_name' => 'Trần Hoàng Nam'],
        ['name' => 'A Choén Đống Đa', 'manager_name' => 'Nguyễn Thanh Mai'],
        ['name' => 'A Choén Hà Đông', 'manager_name' => 'Phạm Minh Đức'],
        ['name' => 'A Choén Thanh Xuân', 'manager_name' => 'Lê Ngọc Linh'],
        ['name' => 'A Choén Hai Bà Trưng', 'manager_name' => 'Vũ Quang Huy'],
    ];

    private const EMPLOYEE_NAMES = [
        'Trần Đức Huy',
        'Lê Hoàng Nam',
        'Phạm Ngọc Linh',
        'Nguyễn Thu Trang',
        'Hoàng Gia Bảo',
        'Vũ Thảo Nguyên',
        'Đỗ Minh Quân',
        'Bùi Phương Anh',
        'Đặng Tuấn Kiệt',
        'Ngô Thanh Hương',
        'Nguyễn Hải Đăng',
        'Trần Khánh Vy',
        'Lê Đức Anh',
        'Phạm Thùy Dương',
        'Hoàng Minh Khang',
        'Vũ Ngọc Hân',
        'Đỗ Anh Tuấn',
        'Bùi Thu Hà',
        'Đặng Hoàng Long',
        'Ngô Mai Anh',
        'Nguyễn Quang Minh',
        'Trần Bảo Ngọc',
        'Lê Quốc Hưng',
        'Phạm Hà My',
        'Hoàng Thanh Tùng',
        'Vũ Khánh Linh',
        'Đỗ Tiến Đạt',
        'Bùi Minh Châu',
        'Đặng Duy Khánh',
        'Ngô Phương Thảo',
        'Nguyễn Thành Đạt',
        'Trần Ngọc Mai',
        'Lê Anh Dũng',
        'Phạm Kim Ngân',
        'Hoàng Đức Thịnh',
        'Vũ Bảo Trâm',
        'Đỗ Nhật Minh',
        'Bùi Thùy Linh',
        'Đặng Hữu Phúc',
        'Ngô Diệu Linh',
        'Nguyễn Trung Kiên',
        'Trần Thanh Huyền',
        'Lê Gia Hưng',
        'Phạm Hoài An',
        'Hoàng Việt Anh',
        'Vũ Hải Yến',
        'Đỗ Quang Huy',
        'Bùi Lan Anh',
        'Đặng Thảo Nhi',
        'Ngô Minh Tuấn',
    ];

    public static function employeeIdentity(int $index): array
    {
        $name = self::EMPLOYEE_NAMES[$index];

        return [
            'name' => $name,
            'email' => Str::slug($name, '.', 'vi').'@example.com',
        ];
    }

    public static function employeeCode(int $number): string
    {
        return sprintf('AC%04d', $number);
    }
}
