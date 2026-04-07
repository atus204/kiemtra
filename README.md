# Course Management System

Hệ thống quản lý khóa học trực tuyến được xây dựng bằng Laravel.

## Yêu cầu hệ thống

- PHP >= 8.1
- Composer
- Node.js & NPM (cho frontend assets)

## Cài đặt

1. Clone repository:
```bash
git clone <repository-url>
cd course-management-system
```

2. Cài đặt dependencies PHP:
```bash
composer install
```

3. Cài đặt dependencies Node.js:
```bash
npm install
```

4. Sao chép file cấu hình:
```bash
cp .env.example .env
```

5. Tạo application key:
```bash
php artisan key:generate
```

6. Chạy migrations:
```bash
php artisan migrate
```

7. Tạo symbolic link cho storage:
```bash
php artisan storage:link
```

8. Build assets:
```bash
npm run build
```

## Chạy ứng dụng

```bash
php artisan serve
```

Truy cập: http://localhost:8000

## Tính năng

### Quản lý khóa học
- Thêm, sửa, xóa khóa học
- Upload hình ảnh
- Phân trang và tìm kiếm
- Soft delete và khôi phục

### Quản lý bài học
- Thêm bài học vào khóa học
- Sắp xếp theo thứ tự
- Liên kết video

### Quản lý đăng ký
- Đăng ký học viên vào khóa học
- Xem danh sách học viên theo khóa
- Tự động tạo học viên mới nếu chưa tồn tại

### Dashboard
- Thống kê tổng quan
- Khóa học phổ biến nhất
- 5 khóa học mới nhất

## Cấu trúc database

- **courses**: Thông tin khóa học
- **lessons**: Bài học trong khóa học
- **students**: Thông tin học viên
- **enrollments**: Quan hệ đăng ký (many-to-many giữa courses và students)

## API Routes

- `GET /` - Dashboard
- `GET /courses` - Danh sách khóa học
- `GET /courses/create` - Form tạo khóa học
- `POST /courses` - Tạo khóa học mới
- `GET /courses/{course}` - Chi tiết khóa học
- `GET /courses/{course}/edit` - Form chỉnh sửa khóa học
- `PUT /courses/{course}` - Cập nhật khóa học
- `DELETE /courses/{course}` - Xóa khóa học
- `GET /courses/{course}/lessons` - Danh sách bài học
- `GET /enrollments` - Danh sách đăng ký
- `GET /enrollments/create` - Form đăng ký
- `POST /enrollments` - Tạo đăng ký mới

## Công nghệ sử dụng

- **Backend**: Laravel 11
- **Frontend**: Bootstrap 5, Blade templates
- **Database**: SQLite (có thể thay đổi trong .env)
- **File Storage**: Local storage với symbolic link

## License

This project is licensed under the MIT License.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
