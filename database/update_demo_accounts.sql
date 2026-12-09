-- Cập nhật đúng ba tài khoản seed của achoen_php; giữ nguyên ID và vai trò.
-- Chạy được nhiều lần. Nếu email đã bị tài khoản khác sử dụng, cả lệnh UPDATE sẽ thất bại.
USE achoen_php;

UPDATE users AS u
JOIN roles AS r ON r.id = u.role_id
SET u.email = CASE r.code
        WHEN 'admin' THEN 'admin@achoen.com'
        WHEN 'manager' THEN 'manager@achoen.com'
        WHEN 'employee' THEN 'employee@achoen.com'
    END,
    u.password_hash = CASE r.code
        WHEN 'admin' THEN '$2y$10$0PLH4IZ.QiWJlc31PoR1JOxYhUqUKe3uBBtwMq2/SE.eUSg50jXuy'
        WHEN 'manager' THEN '$2y$10$x9B6gaqVl1AWMgFKshNtJ..3N3lYT28RU5a0y.ucpQo7FLMq7LR7y'
        WHEN 'employee' THEN '$2y$10$VIGb21gQ7q3CEYmrhJlVduiA2YMnJzTxrwYPIrNL48iiJPgyavqdG'
    END
WHERE (u.id = 1 AND r.code = 'admin' AND u.email IN ('admin@achoen.test', 'admin@achoen.com'))
   OR (u.id = 2 AND r.code = 'manager' AND u.email IN ('manager@achoen.test', 'manager@achoen.com'))
   OR (u.id = 3 AND r.code = 'employee' AND u.email IN ('employee@achoen.test', 'employee@achoen.com'));
