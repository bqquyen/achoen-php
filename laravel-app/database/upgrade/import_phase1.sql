-- Chạy trên schema Laravel thử nghiệm đã migrate, với nguồn Phase 1 chỉ đọc.
START TRANSACTION;
INSERT INTO roles (id,name,slug,created_at,updated_at)
SELECT id,name,code,NOW(),NOW() FROM achoen_php.roles;
INSERT INTO users (id,role_id,name,email,password,is_active,created_at,updated_at)
SELECT id,role_id,name,email,password_hash,is_active,NOW(),NOW() FROM achoen_php.users;
INSERT INTO stores (id,name,address,phone,is_active,created_at,updated_at)
SELECT id,name,address,'',is_active,NOW(),NOW() FROM achoen_php.stores;
INSERT INTO positions (id,code,name,base_salary,hourly_rate,is_active,created_at,updated_at)
SELECT id,code,name,monthly_salary,hourly_rate,is_active,NOW(),NOW() FROM achoen_php.positions;
INSERT INTO employees (id,user_id,store_id,position_id,employee_code,phone,address,hire_date,pay_basis,is_active,created_at,updated_at)
SELECT id,user_id,store_id,position_id,code,phone,address,hire_date,IF(pay_basis='monthly','fixed',pay_basis),is_active,NOW(),NOW() FROM achoen_php.employees;
INSERT INTO shifts (id,store_id,position_id,code,name,start_time,end_time,break_minutes,is_active,created_at,updated_at)
SELECT id,store_id,position_id,code,name,start_time,end_time,break_minutes,is_active,NOW(),NOW() FROM achoen_php.shifts;
INSERT INTO leave_requests (id,employee_id,store_id,approved_by_id,leave_type,start_date,end_date,total_days,reason,status,admin_note,decided_at,created_at,updated_at)
SELECT id,employee_id,store_id,decided_by,leave_type,start_date,end_date,DATEDIFF(end_date,start_date)+1,reason,status,decision_note,decided_at,created_at,COALESCE(decided_at,created_at) FROM achoen_php.leave_requests;
INSERT INTO work_schedules (id,employee_id,shift_id,store_id,work_date,check_in_time,check_out_time,status,cancelled_by_leave_request_id,created_at,updated_at)
SELECT id,employee_id,shift_id,store_id,work_date,TIME(planned_start_at + INTERVAL 7 HOUR),TIME(planned_end_at + INTERVAL 7 HOUR),status,leave_request_id,NOW(),NOW() FROM achoen_php.work_schedules;
INSERT INTO attendances (id,employee_id,work_schedule_id,shift_id,check_in_at,check_out_at,scheduled_start_at,scheduled_end_at,scheduled_break_minutes,actual_work_seconds,late_minutes,early_leave_minutes,notes,created_at,updated_at)
SELECT a.id,s.employee_id,s.id,s.shift_id,a.check_in_at,a.check_out_at,s.planned_start_at,s.planned_end_at,s.break_minutes,
    TIMESTAMPDIFF(SECOND,a.check_in_at,a.check_out_at),
    GREATEST(0,CEIL(TIMESTAMPDIFF(SECOND,s.planned_start_at,a.check_in_at)/60)),
    COALESCE(GREATEST(0,CEIL(TIMESTAMPDIFF(SECOND,a.check_out_at,s.planned_end_at)/60)),0),
    a.correction_reason,COALESCE(a.check_in_at,NOW()),COALESCE(a.corrected_at,a.check_out_at,a.check_in_at,NOW())
FROM achoen_php.attendances a JOIN achoen_php.work_schedules s ON s.id=a.work_schedule_id;
INSERT INTO shift_exchange_requests (id,store_id,from_employee_id,to_employee_id,work_schedule_id,target_schedule_id,approved_by_id,reason,status,admin_note,responded_at,decided_at,schedule_history,created_at,updated_at)
SELECT id,store_id,from_employee_id,to_employee_id,from_schedule_id,to_schedule_id,decided_by,reason,status,decision_note,responded_at,decided_at,
    JSON_OBJECT('phase1_assignments',submitted_assignments),created_at,COALESCE(decided_at,responded_at,created_at)
FROM achoen_php.shift_exchange_requests;
INSERT INTO payroll_periods (id,name,start_date,end_date,status,created_at,updated_at)
SELECT id,CONCAT('Tháng ',DATE_FORMAT(month_start,'%m/%Y')),month_start,LAST_DAY(month_start),IF(LAST_DAY(month_start) < UTC_DATE(),'closed','open'),NOW(),NOW()
FROM achoen_php.payroll_periods;
INSERT INTO payrolls (id,payroll_period_id,employee_id,store_id,pay_basis,hourly_rate,actual_work_seconds,calculation_inputs,base_salary,allowances,deductions,total_salary,status,created_at,updated_at)
SELECT id,payroll_period_id,employee_id,store_id,IF(pay_basis='monthly','fixed',pay_basis),IF(pay_basis='hourly',agreed_rate,NULL),eligible_seconds,
    JSON_OBJECT('phase1_attendance_snapshot',attendance_snapshot,'phase1_note',note,'phase1_agreed_rate',agreed_rate,
        'phase1_confirmed_at',confirmed_at,'phase1_paid_at',paid_at),
    base_pay,allowances,deductions,total_pay,status,COALESCE(confirmed_at,NOW()),COALESCE(paid_at,confirmed_at,NOW())
FROM achoen_php.payrolls;
INSERT INTO audit_logs (id,user_id,action,table_name,record_id,new_values,created_at,updated_at)
SELECT id,user_id,action,record_type,record_id,JSON_OBJECT('phase1_note',note),created_at,created_at FROM achoen_php.audit_logs;
COMMIT;
