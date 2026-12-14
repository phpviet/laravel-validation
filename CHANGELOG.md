# Changelog

Tất cả lịch sử tiến trình phát triển thư viện

# 2.0.0

- **BREAKING:** yêu cầu PHP ^8.2 và Laravel ^11.0 || ^12.0 (bỏ Laravel 5.7 – 10, PHP 7.x).
- **BREAKING:** đổi tên package thành `quochao5622/laravel-validation-vn`.
- Bỏ phụ thuộc `phpviet/validation` và `respect/validation`; logic kiểm tra được chuyển vào `PHPViet\Laravel\Validation\Support\*`. Giữ `mlocati/ip-lib` cho rule IP.
- Namespace `PHPViet\Laravel\Validation` và tên rule (`mobile_vn`, `land_line_vn`, `id_vn`, `ip_vn`, `ipv4_vn`, `ipv6_vn`) được giữ nguyên.
- Các rule chỉ khớp toàn chuỗi (không chấp nhận ký tự xuống dòng ở cuối).
- Nâng test lên PHPUnit 10/11, thay Travis CI bằng GitHub Actions.

# 1.0.5

- Hổ trợ Laravel 6 & 7.

# 1.0.4

- Sửa lỗi DI khi khởi tạo ip rules.

# 1.0.3

- Sửa lỗi lazy load service provider đè lên thư viện.

# 1.0.2

- Cải thiện performance thông qua lazy load service provider.

# 1.0.1

- Hổ trợ đa ngôn ngữ mặc định.
