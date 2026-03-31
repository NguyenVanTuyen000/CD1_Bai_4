# Hệ Thống Quản Lý Đơn Hàng (Order Management System)

## 📋 Tổng Quan

Hệ thống quản lý đơn hàng được xây dựng với **Laravel Framework** theo mô hình **MVC**. Ứng dụng cho phép tạo, quản lý, và theo dõi đơn hàng có nhiều sản phẩm với giao diện đẹp được thiết kế bằng **Bootstrap 5**.

## 🎯 Chức Năng Chính

### 1. **Tạo Đơn Hàng**
- Nhập tên khách hàng
- Thêm nhiều sản phẩm vào một đơn hàng
- Nhập thông tin sản phẩm:
  - Tên sản phẩm
  - Số lượng
  - Giá đơn vị
- Thêm/xóa sản phẩm một cách linh hoạt
- Tính tổng tiền tự động
- Thêm ghi chú cho đơn hàng (tùy chọn)

### 2. **Danh Sách Đơn Hàng**
- Hiển thị tất cả các đơn hàng
- Phân trang (10 đơn/trang)
- Hiển thị thông tin:
  - Mã đơn hàng
  - Tên khách hàng
  - Số sản phẩm
  - Tổng tiền (format VND)
  - Trạng thái (với mã màu)
  - Ngày tạo
- Hành động nhanh: Xem chi tiết, Sửa, Xóa

### 3. **Xem Chi Tiết Đơn Hàng**
- Hiển thị đầy đủ thông tin đơn hàng
- Bảng danh sách sản phẩm:
  - Tên sản phẩm
  - Số lượng
  - Giá đơn vị
  - Thành tiền
- Tóm tắt đơn hàng
- Nút chỉnh sửa/xóa
- Hiển thị ghi chú

### 4. **Sửa Đơn Hàng**
- Cập nhật tên khách hàng
- Thay đổi trạng thái:
  - **Pending** (Chờ xử lý) - 🟡 Vàng
  - **Processing** (Đang xử lý) - 🔵 Xanh
  - **Completed** (Hoàn thành) - 🟢 Xanh lá
- Chỉnh sửa thông tin sản phẩm
- Thêm/xóa sản phẩm
- Cập nhật ghi chú
- Tính lại tổng tiền tự động

### 5. **Xóa Đơn Hàng**
- Xóa toàn bộ đơn hàng và chi tiết
- Xác nhận trước khi xóa

## 📊 Cấu Trúc Database

### Bảng `orders`
```sql
- id (Primary Key)
- customer_name (String) - Tên khách hàng
- status (Enum: 'pending', 'processing', 'completed')
- total_amount (Decimal 10,2) - Tổng tiền
- notes (Text) - Ghi chú
- created_at (Timestamp)
- updated_at (Timestamp)
```

### Bảng `order_items`
```sql
- id (Primary Key)
- order_id (Foreign Key → orders.id)
- product_name (String) - Tên sản phẩm
- quantity (Integer) - Số lượng
- unit_price (Decimal 10,2) - Giá đơn vị
- total_price (Decimal 10,2) - Thành tiền
- created_at (Timestamp)
- updated_at (Timestamp)
```

## 🏗️ Cấu Trúc MVC

### Models
- **`App\Models\Order`**
  - Mối quan hệ: hasMany(OrderItem)
  - Method: `calculateTotal()` - Tính lại tổng tiền
  - Method: `getStatusColor()` - Lấy mã màu theo trạng thái

- **`App\Models\OrderItem`**
  - Mối quan hệ: belongsTo(Order)

### Controllers
- **`App\Http\Controllers\OrderController`**
  - `index()` - Danh sách đơn hàng
  - `create()` - Form tạo đơn hàng
  - `store()` - Lưu đơn hàng mới
  - `show()` - Chi tiết đơn hàng
  - `edit()` - Form sửa đơn hàng
  - `update()` - Cập nhật đơn hàng
  - `destroy()` - Xóa đơn hàng

### Views (Blade Templates)
- **`layouts/app.blade.php`** - Layout chính
- **`orders/index.blade.php`** - Danh sách đơn hàng
- **`orders/create.blade.php`** - Form tạo đơn hàng
- **`orders/show.blade.php`** - Chi tiết đơn hàng
- **`orders/edit.blade.php`** - Form sửa đơn hàng

## ✅ Validation & Security

### Validation Rules
```
customer_name:
  - required (bắt buộc)
  - string
  - max:255

items:
  - required (phải có ít nhất 1 sản phẩm)
  - array
  - min:1

items.*.product_name:
  - required
  - string
  - max:255

items.*.quantity:
  - required
  - integer
  - min:1

items.*.unit_price:
  - required
  - numeric
  - min:0.01

status:
  - required
  - in:pending,processing,completed

notes:
  - nullable
  - string
```

### Security
- **CSRF Protection**: @csrf token trong tất cả form
- **Method Spoofing**: @method('PUT'/'DELETE') cho REST
- **Mass Assignment**: Fillable attributes được định nghĩa
- **Input Validation**: Tất cả dữ liệu được xác thực

## 🎨 Giao Diện

### Công Nghệ
- **Bootstrap 5.3** - Responsive CSS framework
- **Bootstrap Icons** - Icon library
- **Custom CSS** - Gradient navbar, animations
- **Vanilla JavaScript** - Dynamic form handling

### Features
- Responsive design (mobile-first)
- Gradient navbar
- Color-coded status badges
- Card-based layout
- Smooth transitions
- Form validation feedback
- Pagination

## 🚀 Hướng Dẫn Sử Dụng

### 1. Cài Đặt Và Chạy

```bash
# Di chuyển vào thư mục project
cd c:\laravel\bai4

# Chạy migrations
php artisan migrate

# Seed sample data (tùy chọn)
php artisan db:seed --class=OrderSeeder

# Khởi động server
php artisan serve
```

### 2. Truy Cập Ứng Dụng
```
http://localhost:8000
```

### 3. Quy Trình Tạo Đơn
- Nhấp **"Tạo Đơn Mới"** trên navbar
- Nhập tên khách hàng
- Thêm sản phẩm (nhấp **"Thêm Sản Phẩm"**)
- Nhập tên, số lượng, giá
- Click **"Tạo Đơn Hàng"**
- Tổng tiền tính tự động

### 4. Quản Lý Đơn
- **Xem chi tiết**: Nhấp biểu tượng 👁️
- **Sửa**: Nhấp biểu tượng ✏️
- **Xóa**: Nhấp biểu tượng 🗑️
- **Thay đổi trạng thái**: Click "Sửa" → Chọn trạng thái

## 📝 API Routes

```php
GET     /orders                 - Danh sách đơn hàng
GET     /orders/create          - Form tạo đơn
POST    /orders                 - Tạo đơn hàng mới
GET     /orders/{order}         - Chi tiết đơn hàng
GET     /orders/{order}/edit    - Form sửa đơn
PUT     /orders/{order}         - Cập nhật đơn hàng
DELETE  /orders/{order}         - Xóa đơn hàng
```

## 💾 Sample Data

### Đơn Hàng Mẫu
1. **Trần Văn A** - Pending
   - Laptop Dell XPS 13: 1 × 25.000.000 = 25.000.000₫
   - Chuột Logitech: 2 × 1.500.000 = 3.000.000₫
   - **Total**: 28.000.000₫

2. **Nguyễn Thị B** - Processing
   - iPhone 15 Pro: 1 × 30.000.000 = 30.000.000₫
   - AirPods Pro: 1 × 6.000.000 = 6.000.000₫
   - **Total**: 36.000.000₫

3. **Phạm Văn C** - Completed
   - Samsung Galaxy S24: 1 × 20.000.000 = 20.000.000₫
   - **Total**: 20.000.000₫

## 🔧 Customization

### Thêm Trạng Thái Mới
Edit file `app/Models/Order.php`:
```php
// Bảng migration
$table->enum('status', ['pending', 'processing', 'completed', 'cancelled']);

// getStatusColor() method
case 'cancelled' => 'danger',
```

### Thay Đổi Màu
Edit `resources/views/layouts/app.blade.php` CSS hoặc `app/Models/Order.php`

### Thêm Trường Dữ Liệu
1. Tạo migration mới
2. Update Model fillable
3. Update Controller store/update
4. Update View form

## 📋 Checklist

✅ MVC Architecture  
✅ Migration & Database  
✅ Eloquent Models & Relationships  
✅ Controller CRUD Operations  
✅ Blade Templates  
✅ Bootstrap UI  
✅ Form Validation  
✅ CSRF Token  
✅ Error Messages  
✅ Pagination  
✅ Status Badges  
✅ Dynamic Form (JavaScript)  
✅ Auto Calculate Total  
✅ Multiple Items Support  
✅ Vietnamese Language  

## 📄 File Structure

```
bai4/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── OrderController.php
│   └── Models/
│       ├── Order.php
│       └── OrderItem.php
├── database/
│   ├── migrations/
│   │   ├── 2026_03_31_create_orders_table.php
│   │   └── 2026_03_31_create_order_items_table.php
│   └── seeders/
│       └── OrderSeeder.php
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── orders/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── show.blade.php
│   │   │   └── edit.blade.php
│   │   └── welcome.blade.php
│   └── css/
│       └── app.css
├── routes/
│   └── web.php
└── ...
```

## 🐛 Troubleshooting

### Lỗi "CSRF Token Mismatch"
- Đảm bảo form có `@csrf`
- Xóa cache: `php artisan cache:clear`

### Database Error
- Chạy: `php artisan migrate:reset`
- Sau đó: `php artisan migrate`

### View Not Found
- Xác nhận tên file blade chính xác
- Xác nhận tên view trong controller

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Blade Templates](https://laravel.com/docs/blade)
- [Form Validation](https://laravel.com/docs/validation)
- [Bootstrap 5](https://getbootstrap.com/docs/5.3)

---

**Tạo bởi:** Hệ Thống Quản Lý Đơn Hàng Laravel  
**Phiên bản:** 1.0.0  
**Ngày tạo:** 31/03/2026
