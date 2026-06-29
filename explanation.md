admin@gmail.com/password
editor@gmail.com/passsword
khachang@gmail.com/password

# Fruit Commerce — Giải thích chi tiết flow dự án

> Ứng dụng thương mại điện tử bán trái cây xây dựng trên **Laravel 13** (PHP 8.3+),
> dùng **Blade + Tailwind CSS + Vite**, cơ sở dữ liệu **MySQL**, xác thực **session tự viết** (không dùng Breeze/Jetstream).

---

## 1. Tổng quan vai trò (Role-based)

Hệ thống có 3 vai trò, mỗi vai trò truy cập những khu vực khác nhau:

| Role       | Khu vực được phép                                                                 |
|------------|----------------------------------------------------------------------------------|
| `admin`    | Dashboard + Quản lý người dùng (xem/sửa tên, email, vai trò)                      |
| `editor`   | Dashboard + Quản lý sản phẩm (CRUD + upload ảnh) + Quản lý đơn hàng (xem/đổi trạng thái) |
| `customer` | Mua sắm ở storefront: xem sản phẩm, thêm giỏ hàng, thanh toán                     |

> Cách phân quyền: middleware tự viết `check.role` đọc `session('role')` để quyết định cho phép hay `abort(403)`.

---

## 2. Cấu trúc thư mục chính

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php        # Đăng nhập / đăng ký / đăng xuất (session)
│   │   ├── HomeController.php       # Trang chủ storefront
│   │   ├── CartController.php        # Giỏ hàng + thanh toán
│   │   ├── DashboardController.php   # Thống kê cho admin & editor
│   │   ├── ProductController.php     # CRUD sản phẩm (editor)
│   │   ├── OrderController.php       # Xem & đổi trạng thái đơn (editor)
│   │   └── UserController.php        # Quản lý user (admin)
│   ├── Middleware/CheckRole.php      # Middleware kiểm tra role theo session
│   └── Kernel.php                    # Đăng ký middleware `check.role`
├── Models/                           # User, Category, Product, Cart, Order, OrderDetail
└── Providers/

database/
├── migrations/                       # users, cache, jobs, carts (chỉ 4 bảng)
└── seeders/DatabaseSeeder.php

routes/web.php                         # Toàn bộ định tuyến web
db.sql (ngoài thư mục dự án)          # Script tạo bảng SQL Server cho categories/products/orders/order_details + dữ liệu mẫu
```

---

## 3. Cơ sở dữ liệu (6 bảng)

> **Lưu ý quan trọng:** File `db.sql` viết bằng cú pháp **SQL Server (T-SQL)** (`GO`, `IDENTITY`, `GETDATE`, `NVARCHAR`),
> trong khi `.env` cấu hình `DB_CONNECTION=mysql`. Laravel chỉ có migration cho `users`, `cache`, `jobs`, `carts`.
> Các bảng `categories`, `products`, `orders`, `order_details` phải được tạo thủ công (theo db.sql) trước khi chạy app.

### Sơ đồ thực thể — quan hệ (ERD)

```
users (id, name, email, password, avatar, role)
   │
   ├──1:N──> carts (user_id, product_id, quantity)
   │             │
   │             └──N:1──> products (id, category_id, name, price, image)
   │                              │
   │                              └──N:1──> categories (id, name)
   │
   └──1:N──> orders (user_id, status, total_amount, fullname, phone, address)
                 │
                 └──1:N──> order_details (order_id, product_id, quantity, price)
```

| Bảng            | Mô tả                                                        |
|-----------------|-------------------------------------------------------------|
| `users`         | Tài khoản, có `role` ∈ (admin, editor, customer)           |
| `categories`    | Danh mục trái cây (nhập khẩu / nội địa / cắt sẵn)           |
| `products`      | Sản phẩm, thuộc 1 danh mục, có giá & ảnh                   |
| `carts`         | Giỏ hàng tạm của user (theo session DB)                    |
| `orders`        | Đơn hàng: trạng thái + tổng tiền + thông tin giao hàng      |
| `order_details` | Chi tiết từng dòng trong đơn (sản phẩm, số lượng, đơn giá) |

**Trạng thái đơn hàng:** `pending` → `processing` → `completed` (hoặc `canceled`).

---

## 4. Luồng định tuyến (Routes)

Toàn bộ route khai báo trong `routes/web.php`, chia 3 nhóm:

### 4.1. Route công khai (kh cần đăng nhập)
```
GET  /            → HomeController@index        # Trang chủ storefront
GET  /login       → AuthController@showLogin   # Form đăng nhập
POST /login       → AuthController@login        # Xử lý đăng nhập
POST /logout      → AuthController@logout       # Đăng xuất
GET  /register    → AuthController@showRegister # Form đăng ký
POST /register    → AuthController@register     # Xử lý đăng ký
```

### 4.2. Route giỏ hàng (cần `auth`)
```
POST /cart/add        → CartController@add       # Thêm sản phẩm vào giỏ
GET  /cart            → CartController@index     # Xem giỏ
POST /cart/remove     → CartController@remove    # Xoá sản phẩm khỏi giỏ
GET  /checkout        → CartController@checkout   # Hiển thị form thanh toán
POST /cart/checkout   → CartController@checkout   # Xử lý đặt hàng
```

### 4.3. Route theo role (qua middleware `check.role`)
```
# Dashboard — admin VÀ editor đều vào được
GET  /dashboard  → DashboardController@index     middleware: check.role:admin,editor

# Chỉ admin — quản lý user
GET  /admin/users              → UserController@index
GET  /admin/users/{user}/edit  → UserController@edit
PUT  /admin/users/{user}      → UserController@update

# Chỉ editor — sản phẩm (resource) & đơn hàng
resource editor/products       → ProductController (index/create/store/edit/update/destroy)
GET  /editor/orders            → OrderController@index
GET  /editor/orders/{order}    → OrderController@show
PUT  /editor/orders/{order}/status → OrderController@updateStatus
```

---

## 5. Các luồng nghiệp vụ chi tiết

### 5.1. Luồng xác thực (Authentication)

Dự án **không dùng** guard mặc định kiểu form-login của Laravel, mà tự xử lý:

1. **Đăng ký** (`AuthController@register`):
   - Validate `name`, `email` (unique), `password` (min 6, confirmed).
   - Tạo `User` với `role = 'customer'` (mặc định), mật khẩu `Hash::make`.
   - `Auth::login($user)` + `Session::put('role', 'customer')`.
   - Chuyển về trang chủ.

2. **Đăng nhập** (`AuthController@login`):
   - Tìm user theo email → kiểm tra `Hash::check` mật khẩu.
   - Sai → trả lỗi "Invalid credentials".
   - Đúng → `Auth::login` + lưu `role` vào session.
   - **Chuyển hướng theo role:**
     - `admin`/`editor` → `/dashboard`
     - `customer` → `/` (storefront)

3. **Đăng xuất** (`AuthController@logout`):
   - `Auth::logout` → invalidate session → regenerate token → về `/login`.

> **Điểm thiết kế:** Role được lưu **cả** trong cột `users.role` **lẫn** `session('role')`.
> Middleware `CheckRole` chỉ đọc từ **session**, nên khi đổi role của user đang đăng nhập thì cần đăng nhập lại để session cập nhật.

### 5.2. Middleware CheckRole

```php
$role = session('role');
if (!in_array($role, $roles, true)) abort(403);
```
- Được đăng ký alias `check.role` ở cả `Kernel.php` và `bootstrap/app.php`.
- Cú pháp dùng: `check.role:admin` hoặc `check.role:admin,editor` (nhiều role).

### 5.3. Luồng mua hàng của Customer

```
[Xem sản phẩm ở trang chủ]
        │
        ▼
[Thêm vào giỏ (POST /cart/add)]
   → Tìm cart hiện có của user + product
   → Nếu có: increment('quantity')
   → Nếu không: Cart::create mới
        │
        ▼
[Xem giỏ (GET /cart)]
   → Tính total = Σ(quantity × product.price)
        │
        ▼
[Thanh toán (POST /cart/checkout)]
   → Kiểm tra giỏ không rỗng
   → Validate fullname, phone, address
   → DB::beginTransaction:
        1. Tạo Order (status='pending', total_amount, thông tin giao hàng)
        2. Với mỗi cart item → tạo OrderDetail (lưu giá tại thời điểm mua)
        3. Xoá toàn bộ cart của user
     → commit (lỗi thì rollBack)
   → Về trang chủ với thông báo "Đặt hàng thành công"
```

> **Đảm bảo toàn vẹn dữ liệu:** Toàn bộ việc tạo order + order_details + xoá cart nằm trong 1 transaction.

### 5.4. Luồng Admin (quản lý user)

```
[GET /dashboard]   → Đếm tổng users / products / orders → view admin.dashboard
[GET /admin/users] → Danh sách user
[GET /admin/users/{user}/edit] → Form sửa
[PUT /admin/users/{user}]      → Cập nhật name/email/role
```
- **Ràng buộc đặc biệt:** Nếu user đang sửa có `role = 'admin'` thì **không được đổi role** (bỏ qua trường role).

### 5.5. Luồng Editor (sản phẩm & đơn hàng)

**Quản lý sản phẩm (CRUD + ảnh):**
- `store`/`update`: validate `category_id`, `name`, `price`, `image` (jpg/jpeg/png/webp, max 2MB).
- Upload ảnh lưu vào disk `public` thư mục `products` (`Storage::disk('public')`).
- Khi `update` có ảnh mới → xoá ảnh cũ trước khi lưu mới.
- `destroy` → xoá file ảnh + bản ghi product.

**Quản lý đơn hàng:**
- `index`: load `orders` + eager load `user`, `orderDetails.product`, sắp xếp mới nhất.
- Hỗ trợ **lọc theo**: `start_date`, `end_date`, `status` (query parameter).
- `show`: chi tiết 1 đơn + các dòng sản phẩm.
- `updateStatus`: đổi `status` (pending/processing/completed/canceled).

---

## 6. Mô hình Eloquent & quan hệ

| Model          | Quan hệ chính                                                    |
|----------------|------------------------------------------------------------------|
| `User`         | `hasMany(Order)`, `hasMany(Cart)`                                 |
| `Category`     | `hasMany(Product)`                                               |
| `Product`      | `belongsTo(Category)`, `hasMany(OrderDetail)`                   |
| `Cart`         | `belongsTo(Product)`, `belongsTo(User)`                         |
| `Order`        | `belongsTo(User)`, `hasMany(OrderDetail)`                       |
| `OrderDetail`  | `belongsTo(Order)`, `belongsTo(Product)`                       |

- `User` extends `Authenticatable`, cast `password` → `hashed` (tự mã hoá khi gán).
- Dùng PHP 8 attribute `#[Fillable(...)]`/`#[Hidden(...)]` ở User, các model khác dùng `$fillable` truyền thống.

---

## 7. View (Blade) & Layout

```
resources/views/
├── layouts/
│   ├── store.blade.php     # Khung cho storefront (customer)
│   ├── admin.blade.php     # Khung cho khu vực admin
│   └── editor.blade.php    # Khung cho khu vực editor
├── home.blade.php          # Trang chủ (danh sách sản phẩm + danh mục)
├── cart.blade.php          # Giỏ hàng + form checkout
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── admin/
│   ├── dashboard.blade.php
│   └── users/ (index, edit)
└── editor/
    ├── products/ (index, create, edit)
    └── orders/ (index, show)
```

CSS/JS đóng gói qua **Vite** (`resources/css/app.css`, `resources/js/app.js`), Tailwind qua `@tailwindcss/vite`.

---

## 8. Cách chạy dự án

```bash
# 1. Cài dependency PHP
composer install

# 2. Cấu hình môi trường
cp .env.example .env
php artisan key:generate
# -> Chỉnh DB_CONNECTION, DB_DATABASE, DB_USERNAME, DB_PASSWORD trong .env

# 3. Tạo các bảng do Laravel quản lý
php artisan migrate

# 4. Tạo các bảng categories/products/orders/order_details + dữ liệu mẫu
#    (chạy script db.sql, lưu ý chuyển cú pháp SQL Server -> MySQL nếu cần)

# 5. (Tuỳ chọn) seed user test
php artisan db:seed

# 6. Chạy dev server + Vite + queue + log cùng lúc
composer dev
#  hoặc: php artisan serve  &&  npm run dev
```

### Tài khoản mẫu (theo db.sql, mật khẩu đã hash sẵn)
| Vai trò  | Email                   |
|----------|-------------------------|
| admin    | admin@gmail.com         |
| editor   | editor@gmail.com        |
| customer | khachhang@gmail.com     |

---

## 9. Một số điểm cần lưu ý / có thể cải thiện

1. **db.sql là SQL Server, .env là MySQL** — cần thống nhất hoặc viết migration Laravel cho `categories`, `products`, `orders`, `order_details` để thay thế db.sql.
2. **Role lưu cả DB và session** — đổi role của user đang online không tự cập nhật; cân nhắc đọc trực tiếp `$user->role` trong `CheckRole`.
3. **Chưa có `carts` migration cho SQLite test** — `phpunit.xml` dùng `:memory:` sqlite, sẽ thiếu các bảng products/orders khi test (cần thêm migration hoặc dùng RefreshDatabase + seed).
4. **Chưa có trang lịch sử đơn hàng cho customer** — customer đặt hàng xong không xem lại được đơn của mình.
5. **Quản lý tồn kho** — chưa trừ số lượng sản phẩm khi đặt hàng (bảng products chưa có cột `stock`).
6. **Bảo mật upload ảnh** — nên kiểm tra kích thước thực + loại MIME, đặt giới hạn quyền thư mục `public/products`.
7. **Checkout** dùng cả `GET /checkout` lẫn `POST /cart/checkout` trỏ cùng method — nên tách rõ (GET hiển thị, POST xử lý) để tránh nhầm lẫn.
```
