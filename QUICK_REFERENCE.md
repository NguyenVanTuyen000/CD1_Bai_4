# Bài 4: Hệ Thống Đơn Hàng - Hướng Dẫn Nhanh

## 🎯 Yêu Cầu Hoàn Thành

### ✅ Yêu Cầu Chung
- [x] ✅ Sử dụng Laravel Framework
- [x] ✅ Áp dụng MVC: Route → Controller → Model → View
- [x] ✅ Sử dụng Migration, MySQL (SQLite)
- [x] ✅ Sử dụng Blade Templates
- [x] ✅ Có Validation dữ liệu
- [x] ✅ Giao diện rõ ràng (Bootstrap 5)

### ✅ Yêu Cầu Quan Trọng
- [x] ✅ Không viết HTML trong Controller
- [x] ✅ @csrf token trong tất cả form
- [x] ✅ Validation bắt buộc
- [x] ✅ Code rõ ràng, tách lớp

### ✅ Bài 4: Hệ Thống Đơn Hàng
- [x] ✅ Tạo đơn hàng với:
  - [x] ✅ Tên khách hàng
  - [x] ✅ Nhiều sản phẩm
- [x] ✅ Hiển thị danh sách đơn
- [x] ✅ Xem chi tiết đơn

### ✅ Chức Năng Nâng Cao
- [x] ✅ Tính tổng tiền tự động
- [x] ✅ Cập nhật trạng thái:
  - [x] ✅ pending (Chờ xử lý)
  - [x] ✅ processing (Đang xử lý)
  - [x] ✅ completed (Hoàn thành)
- [x] ✅ Hiển thị trạng thái màu (Badge colors)

### ✅ Database
- [x] ✅ Bảng `orders`
- [x] ✅ Bảng `order_items`

### ✅ Lưu Ý
- [x] ✅ Không cho đơn rỗng (validation: min:1)
- [x] ✅ Hiển thị trạng thái màu (success, warning, info)

---

## 📁 Các File Được Tạo

### Database
```
✅ database/migrations/2026_03_31_create_orders_table.php
✅ database/migrations/2026_03_31_create_order_items_table.php
✅ database/seeders/OrderSeeder.php
```

### Models
```
✅ app/Models/Order.php (với relationships & methods)
✅ app/Models/OrderItem.php (với relationships)
```

### Controller
```
✅ app/Http/Controllers/OrderController.php
   - index() ........................ Danh sách
   - create() ....................... Form tạo
   - store() ........................ Lưu mới
   - show() ......................... Chi tiết
   - edit() ......................... Form sửa
   - update() ....................... Cập nhật
   - destroy() ...................... Xóa
```

### Views
```
✅ resources/views/layouts/app.blade.php
   - Navbar
   - Footer
   - Bootstrap 5 styling
   
✅ resources/views/orders/index.blade.php
   - Bảng danh sách đơn hàng
   - Pagination
   - Status badges
   
✅ resources/views/orders/create.blade.php
   - Form tạo đơn hàng
   - Dynamic item rows
   - JavaScript for add/remove
   
✅ resources/views/orders/show.blade.php
   - Chi tiết đơn hàng
   - Bảng sản phẩm
   - Summary card
   
✅ resources/views/orders/edit.blade.php
   - Form sửa đơn hàng
   - Status selector
   - Dynamic items
```

### Routes
```
✅ routes/web.php
   - Resource routes (7 routes tự động)
```

---

## 🔗 Routes & Endpoints

| Method | Route | Controller | Mô Tả |
|--------|-------|-----------|-------|
| GET | `/orders` | index() | Danh sách đơn hàng |
| GET | `/orders/create` | create() | Form tạo đơn |
| POST | `/orders` | store() | Lưu đơn mới |
| GET | `/orders/{order}` | show() | Chi tiết |
| GET | `/orders/{order}/edit` | edit() | Form sửa |
| PUT | `/orders/{order}` | update() | Cập nhật |
| DELETE | `/orders/{order}` | destroy() | Xóa |

---

## 🧪 Dữ Liệu Mẫu

### Sample Orders (Từ Seeder)
```
1. Trần Văn A (Pending)
   - Laptop Dell XPS 13: 1 × 25.000.000₫
   - Chuột Logitech: 2 × 1.500.000₫
   Total: 28.000.000₫

2. Nguyễn Thị B (Processing)
   - iPhone 15 Pro: 1 × 30.000.000₫
   - AirPods Pro: 1 × 6.000.000₫
   Total: 36.000.000₫

3. Phạm Văn C (Completed)
   - Samsung Galaxy S24: 1 × 20.000.000₫
   Total: 20.000.000₫
```

---

## 🚀 Chạy Ứng Dụng

### 1. Cài đặt dependencies
```bash
cd c:\laravel\bai4
```

### 2. Chạy migrations
```bash
php artisan migrate
```

### 3. Seed sample data (tùy chọn)
```bash
php artisan db:seed --class=OrderSeeder
```

### 4. Khởi động server
```bash
php artisan serve
```

### 5. Truy cập
```
http://localhost:8000
```

---

## ✨ Special Features

### Form Features
- ✅ Dynamic product rows (Add/Remove)
- ✅ Real-time validation feedback
- ✅ Prevent empty orders
- ✅ Auto-calculate item totals
- ✅ Auto-calculate order total

### UI Features
- ✅ Responsive Bootstrap 5 design
- ✅ Color-coded status badges
  - 🟡 Warning (Pending)
  - 🔵 Info (Processing)
  - 🟢 Success (Completed)
- ✅ Icons with Bootstrap Icons
- ✅ Smooth animations
- ✅ Gradient styling
- ✅ Vietnamese localization

### Security Features
- ✅ CSRF protection (@csrf)
- ✅ Input validation
- ✅ Mass assignment protection
- ✅ SQL injection prevention (Eloquent)
- ✅ XSS protection (Blade escaping)

### Validation Rules
- ✅ Customer name required, max 255
- ✅ Items required, minimum 1
- ✅ Product name required
- ✅ Quantity required, min 1
- ✅ Price required, min 0.01
- ✅ Status required, enum validation

---

## 🎨 Color Scheme

### Status Colors
```
Pending     → Warning (bg-warning) 🟡
Processing  → Info (bg-info)       🔵
Completed   → Success (bg-success) 🟢
```

### Navbar
```
Gradient: #667eea → #764ba2
Text: White
```

---

## 📝 Model Relationships

### Order Model
```php
hasMany('order_items')
Methods:
  - calculateTotal() - Tính lại tổng
  - getStatusColor() - Lấy màu trạng thái
```

### OrderItem Model
```php
belongsTo('order')
```

---

## 🔍 Validation Messages

```php
'customer_name.required' => 'Tên khách hàng là bắt buộc'
'items.required' => 'Phải có ít nhất một sản phẩm'
'items.min' => 'Không được để danh sách sản phẩm trống'
'items.*.product_name.required' => 'Tên sản phẩm là bắt buộc'
'items.*.quantity.required' => 'Số lượng là bắt buộc'
'items.*.quantity.min' => 'Số lượng phải lớn hơn 0'
'items.*.unit_price.required' => 'Giá là bắt buộc'
'items.*.unit_price.min' => 'Giá phải lớn hơn 0'
'status.required' => 'Trạng thái là bắt buộc'
```

---

## 💾 Database Schema

### Orders Table
```sql
CREATE TABLE orders (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  customer_name VARCHAR(255) NOT NULL,
  status ENUM('pending', 'processing', 'completed') DEFAULT 'pending',
  total_amount DECIMAL(10,2) DEFAULT 0,
  notes TEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Order Items Table
```sql
CREATE TABLE order_items (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  order_id BIGINT NOT NULL,
  product_name VARCHAR(255) NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE
);
```

---

## 🎯 Testing Checklist

- [ ] Create order với 1 sản phẩm
- [ ] Create order với 3+ sản phẩm
- [ ] Verify tổng tiền tính đúng
- [ ] Thử tạo order rỗng (phải hiển thị error)
- [ ] View order detail
- [ ] Edit order (thêm/xóa sản phẩm)
- [ ] Change status pending → processing → completed
- [ ] Verify status color đổi
- [ ] Delete order
- [ ] Pagination (tạo 10+ orders)
- [ ] Validate CSRF token
- [ ] Validate input (âm số, text in price)

---

## 📞 Support

Nếu gặp lỗi:
1. Chạy `php artisan cache:clear`
2. Chạy `php artisan view:clear`  
3. Kiểm tra .env file
4. Chạy migrations lại: `php artisan migrate:refresh`

---

**Status**: ✅ COMPLETE  
**Version**: 1.0.0  
**Created**: 31/03/2026  
**Database**: SQLite (bai4/database/database.sqlite)
