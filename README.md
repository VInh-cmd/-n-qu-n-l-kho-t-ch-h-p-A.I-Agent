# Dynamic Approval Platform Tích Hợp AI Agent (INTERN G02 - SMB PLUS)

Nền tảng tự động hóa quy trình phê duyệt nội bộ (Xin nghỉ phép, Onboarding, Phê duyệt mua hàng & Quản lý Kho) tích hợp AI Agent, xây dựng trên **PHP 8.2+ & Laravel 12**.

## 1. Yêu cầu môi trường
- PHP >= 8.2
- Composer
- MySQL (khuyên dùng Laragon hoặc XAMPP)
- Node.js & NPM

## 2. Hướng dẫn cài đặt cho thành viên nhóm
```bash
git clone <link-repo-github>
cd dynamic-approval-platform
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
```
Cập nhật thông tin MySQL (`DB_DATABASE=approval_platform`, `DB_USERNAME=root`, `DB_PASSWORD=`) trong file `.env`, sau đó chạy:
```bash
php artisan migrate --seed
php artisan serve
```

## 3. Tài khoản test mặc định (Mật khẩu chung: `password`)
- Admin: `admin@smbplus.vn`
- Nhân viên: `staff@smbplus.vn`
- Quản lý trực tiếp: `manager@smbplus.vn`
- Nhân sự (HR): `hr@smbplus.vn`
- Kỹ thuật (IT): `it@smbplus.vn`
- Thủ kho: `warehouse@smbplus.vn`
- Mua hàng / Kế toán: `procurement@smbplus.vn`
- Cấp phê duyệt: `approver@smbplus.vn`

## 4. Phân chia thư mục & nhánh Git (tránh xung đột code)
- **DEV 1 (Kho & Phê duyệt mua hàng):** Nhánh `feat/warehouse-procurement` | `routes/warehouse.php` | `Controllers/Warehouse/` | `views/warehouse/`
- **DEV 2 (Core, Users, Workflow & AI):** Nhánh `feat/core-workflow-ai` | `routes/core.php` | `Controllers/Core/` | `Services/ApprovalService.php` | `Services/AI/AIService.php` | `views/core/`
- **DEV 3 (Nghỉ phép, Onboarding & Báo cáo):** Nhánh `feat/hr-leave-onboarding` | `routes/hr.php` | `Controllers/HR/` | `views/hr/`
- **TESTER:** Kiểm thử trên nhánh `dev`, ghi nhận Bug Report qua GitHub Issues.
