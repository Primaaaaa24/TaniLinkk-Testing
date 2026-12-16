# 🚀 TaniLink - Quick Start Guide

## ✅ Apa yang Sudah Dilakukan?

Saya telah menyesuaikan **seluruh project TaniLink** (Backend + Frontend) agar route `/home` dan semua protected routes **TIDAK DAPAT DIAKSES** tanpa login terlebih dahulu.

## 📁 Project Structure

```
TaniLink/
├── Backend/          # REST API (Laravel + Sanctum)
│   ├── Route /api/home dilindungi auth:sanctum
│   └── Semua protected routes memerlukan Bearer token
│
└── Frontend/         # BFF - Backend For Frontend (Laravel + Blade)
    ├── Semua routes dilindungi CheckAuth middleware
    └── Semua controller mengirim Bearer token ke Backend
```

## 🔐 Authentication Flow

```
1. User akses /home → CheckAuth middleware cek session
2. Tidak ada session → Redirect ke /login
3. Login berhasil → Token disimpan di session
4. Akses /home → Frontend kirim token ke Backend API
5. Backend validasi token → Return data posts
6. Frontend tampilkan data ke user
```

## 🧪 Testing Manual

### Step 1: Pastikan Backend & Frontend Sudah Running

**Backend** (Port 8000):
```bash
cd Backend
php artisan serve --port=8000
```

**Frontend** (Port 8001):
```bash
cd Frontend
php artisan serve --port=8001
```

Atau gunakan **Laragon** (lebih mudah):
- Backend: `http://tanilink-backend.test`
- Frontend: `http://tanilink.test` atau `http://localhost/TaniLink/Frontend/public`

### Step 2: Clear Browser & Test

1. **Buka browser Incognito/Private mode**
2. **Akses**: `http://localhost:8001/home`
3. **Expected**: Redirect ke `/login` dengan pesan "Silakan login terlebih dahulu"

### Step 3: Login

1. **Akses**: `http://localhost:8001/login`
2. **Login dengan**:
   - Email: `user@example.com`
   - Password: `password`
3. **Expected**: Login berhasil, redirect ke `/home`, tampil posts

### Step 4: Lihat Network Tab

1. Buka **Developer Tools** (F12)
2. Tab **Network**
3. Refresh halaman `/home`
4. Klik request ke `http://localhost:8000/api/home`
5. **Lihat Headers** → Harus ada `Authorization: Bearer {token}`

### Step 5: Test Logout

1. Klik **Logout**
2. **Expected**: Session cleared, redirect ke `/login`
3. Coba akses `/home` again → **Harus redirect ke login**

## 📋 Verification Checklist

### Backend Protection
- [x] Route `/api/home` dilindungi `auth:sanctum` middleware
- [x] Sanctum middleware terpasang di `bootstrap/app.php`
- [x] Stateful domains dikosongkan (force token-based auth)
- [x] Request tanpa token → 401 Unauthorized

### Frontend Protection
- [x] Route `/home` dilindungi `CheckAuth` middleware
- [x] Middleware cek session `auth_token`
- [x] Tidak ada token → Redirect ke `/login`
- [x] Semua controller kirim Bearer token

### Controllers Updated
- [x] HomeController
- [x] PostController
- [x] CommentController
- [x] LikeController
- [x] ProfileController
- [x] FriendshipController
- [x] MessageController

### Error Handling
- [x] 401 dari Backend → Frontend clear session + redirect login
- [x] Token expired → Auto redirect ke login
- [x] User-friendly error messages

## 📄 Dokumentasi Lengkap

### Backend Documentation
- **[Backend/README_TESTING_AUTH.md](../Backend/README_TESTING_AUTH.md)** - Cara testing Backend API dengan Postman/curl
- **[Backend/QUICK_START.md](../Backend/QUICK_START.md)** - Quick start Backend
- **[Backend/test-auth.ps1](../Backend/test-auth.ps1)** - Script otomatis testing (PowerShell)
- **[Backend/test-auth.sh](../Backend/test-auth.sh)** - Script otomatis testing (Bash)

### Frontend Documentation
- **[Frontend/README_FRONTEND_AUTH.md](./README_FRONTEND_AUTH.md)** - Frontend authentication implementation details

## 🔧 Troubleshooting

### Issue: "Silakan login terlebih dahulu" meskipun sudah login

**Solution**:
```bash
# Clear semua cache
cd Frontend
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan session:clear  # atau php artisan cache:clear
```

### Issue: "Gagal memuat posts" di halaman /home

**Kemungkinan Penyebab**:
1. Backend tidak running
2. Backend URL salah di `.env` Frontend
3. Token tidak terkirim

**Cek**:
```bash
# 1. Cek Backend running
curl http://localhost:8000/api/ping

# 2. Cek .env Frontend
cat Frontend/.env | grep API_BASE_URL
# Harus: API_BASE_URL=http://localhost:8000

# 3. Cek Network tab di browser
# Request harus ada Authorization header
```

### Issue: 401 Unauthorized terus menerus

**Solution**:
```bash
# 1. Hapus token lama dari database
php artisan tinker
>>> DB::table('personal_access_tokens')->truncate();

# 2. Logout & Login ulang
```

### Issue: CORS Error

**Solution**:
```bash
# Backend: Install laravel-cors jika belum ada
composer require laravel/cors

# Backend: config/cors.php sudah dikonfigurasi
# Restart Backend server
```

## 🎯 User Credentials untuk Testing

Jika belum ada user, buat dengan:

```bash
cd Backend
php artisan tinker
```

```php
User::create([
    'name' => 'Test User',
    'email' => 'user@example.com',
    'password' => bcrypt('password'),
    'avatar' => 'default-avatar.png',
    'bio' => 'Test user for authentication'
]);
```

## 📊 Summary of Changes

### Backend Files Modified
1. `routes/api.php` - Added auth:sanctum middleware
2. `bootstrap/app.php` - Added Sanctum middleware
3. `config/sanctum.php` - Disabled stateful domains

### Frontend Files Created
1. `app/Http/Middleware/CheckAuth.php` - Session authentication check
2. `app/Traits/CallsBackendAPI.php` - Reusable API calling trait

### Frontend Files Modified
1. `routes/web.php` - Added CheckAuth middleware
2. `app/Http/Controllers/HomeController.php`
3. `app/Http/Controllers/PostController.php`
4. `app/Http/Controllers/CommentController.php`
5. `app/Http/Controllers/LikeController.php`
6. `app/Http/Controllers/ProfileController.php`
7. `app/Http/Controllers/FriendshipController.php`
8. `app/Http/Controllers/MessageController.php`

**Total**: 2 new files + 11 modified files

## ✨ Key Features

✅ **Secure Authentication**: Route `/home` hanya bisa diakses setelah login  
✅ **Token-Based**: Menggunakan Laravel Sanctum Bearer tokens  
✅ **Session Management**: Frontend menyimpan token di session  
✅ **Auto Redirect**: Expired token otomatis redirect ke login  
✅ **Clean Code**: Reusable trait untuk API calls  
✅ **Error Handling**: Proper 401 error handling  

## 🎉 Result

**Route `/home` sekarang 100% terlindungi!**

- ❌ Tanpa login → Can't access
- ✅ Dengan login → Can access  
- ✅ Token expired → Auto logout & redirect

**Happy Testing!** 🚀

---

**Need Help?**
- Check [Backend/README_TESTING_AUTH.md](../Backend/README_TESTING_AUTH.md) for API testing
- Check [Frontend/README_FRONTEND_AUTH.md](./README_FRONTEND_AUTH.md) for implementation details
