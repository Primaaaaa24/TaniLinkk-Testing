# 🔧 Troubleshooting: "Gagal terhubung ke server"

## ❌ Problem

Error message saat login: **"Gagal terhubung ke server"**

![Error Screenshot](file:///C:/Users/ghofu/.gemini/antigravity/brain/cd288584-72e9-4b28-8271-9ef5e06c7349/uploaded_image_1765185750482.png)

---

## ✅ Solutions

### Issue 1: Backend Tidak Running

**Symptom**: Frontend tidak bisa connect ke Backend API

**Solution**: Start Backend server

```bash
cd Backend
php artisan serve --host=127.0.0.1 --port=8000
```

**Verification**:
```bash
curl http://127.0.0.1:8000/api/ping
# Should return: {"pong":true}
```

---

### Issue 2: API_BASE_URL Salah

**Symptom**: Frontend mencoba connect ke port yang salah

**Root Cause**: `Frontend/.env` file memiliki `API_BASE_URL` yang salah

**Fix**:
1. Edit `Frontend/.env`
2. Change:
   ```
   API_BASE_URL=http://127.0.0.1:8001  ❌ SALAH (ini port Frontend)
   ```
   To:
   ```
   API_BASE_URL=http://127.0.0.1:8000  ✅ BENAR (port Backend)
   ```

3. Clear config cache:
   ```bash
   cd Frontend
   php artisan config:clear
   ```

**Quick Fix Command** (PowerShell):
```powershell
cd Frontend
(Get-Content .env) -replace 'API_BASE_URL=http://127.0.0.1:8001', 'API_BASE_URL=http://127.0.0.1:8000' | Set-Content .env
php artisan config:clear
```

---

### Issue 3: Port Already in Use

**Symptom**: Backend gagal start karena port 8000 sudah dipakai

**Solution 1** - Kill process yang menggunakan port 8000:
```powershell
# Check apa yang menggunakan port 8000
Get-NetTCPConnection -LocalPort 8000 | Select-Object OwningProcess

# Kill process (ganti <PID> dengan Process ID)
Stop-Process -Id <PID> -Force
```

**Solution 2** - Gunakan port berbeda:
```bash
# Backend di port 8080
cd Backend
php artisan serve --port=8080

# Jangan lupa update Frontend/.env
API_BASE_URL=http://127.0.0.1:8080
```

---

## 📋 Complete Checklist

Sebelum login, pastikan:

### Backend (Port 8000)
- [ ] Backend server running
- [ ] Test: `curl http://127.0.0.1:8000/api/ping` returns `{"pong":true}`
- [ ] Database migrations done: `php artisan migrate`
- [ ] User sudah terdaftar di database

### Frontend (Port 8001)
- [ ] Frontend server running
- [ ] `Frontend/.env` memiliki `API_BASE_URL=http://127.0.0.1:8000`
- [ ] Config cache di-clear: `php artisan config:clear`

---

## 🧪 Step-by-Step Testing

### 1. Start Backend
```bash
cd c:\laragon\www\TaniLink\Backend
php artisan serve --host=127.0.0.1 --port=8000
```

Leave this terminal **OPEN** (jangan ditutup!)

### 2. Start Frontend (Terminal Baru)
```bash
cd c:\laragon\www\TaniLink\Frontend
php artisan serve --host=127.0.0.1 --port=8001
```

### 3. Test Backend Connection
Open **NEW terminal**:
```powershell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/ping" -Method GET -Headers @{"Accept"="application/json"}
```

Should see: `{"pong":true}`

### 4. Check Database User Exists
```bash
cd Backend
php artisan tinker
```
```php
User::where('email', 'admin@gmail.com')->first();
// Should show user data, not null
```

If null, create user:
```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@gmail.com',
    'password' => bcrypt('password'),  // Change to your password!
    'avatar' => 'default-avatar.png'
]);
```

### 5. Test Login
1. Go to: `http://127.0.0.1:8001/login`
2. Enter credentials
3. Should login successfully!

---

## 🔍 Debugging Tips

### Check Backend Logs
Terminal yang menjalankan Backend akan menampilkan log setiap request. Watch for:
```
[2025-12-08 16:22:30] POST /api/login
```

### Check Frontend Network Tab
1. Open browser DevTools (F12)
2. Go to Network tab
3. Try login
4. Look for request to Backend
5. Check:
   - **Request URL**: Should be `http://127.0.0.1:8000/api/login`
   - **Status Code**: What's the response?
   - **Response**: What error message?

### Common Error Codes
- **404**: Endpoint tidak ditemukan (cek route)
- **401**: Credentials salah (cek email/password)
- **500**: Server error (cek Backend logs)
- **ERR_CONNECTION_REFUSED**: Backend tidak running
- **CORS Error**: CORS tidak dikonfigurasi

---

## 🎯 Quick Fix Summary

```bash
# Terminal 1: Backend
cd c:\laragon\www\TaniLink\Backend
php artisan serve --port=8000

# Terminal 2: Frontend
cd c:\laragon\www\TaniLink\Frontend

# Fix .env
(Get-Content .env) -replace 'API_BASE_URL=http://127.0.0.1:8001', 'API_BASE_URL=http://127.0.0.1:8000' | Set-Content .env

# Clear cache
php artisan config:clear

# Start Frontend
php artisan serve --port=8001
```

Now try login at: `http://127.0.0.1:8001/login`

---

## ✅ Expected Result

After fix, you should see:
1. No "Gagal terhubung ke server" error
2. Login successful redirect to `/home`
3. Posts displayed on home page

**Login is now working!** 🎉
