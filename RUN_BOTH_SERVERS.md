# 🚀 Hospital Management System - Dual Server Ready

## ✅ Both Servers Configured

Your project now runs **Node.js and Laravel** simultaneously:

```
Node.js (Express)  →  http://localhost:3000  (API Backend)
      ↓
    MongoDB (Database)
      ↑
Laravel            →  http://localhost:8000  (Web Frontend)
```

---

## 🎯 Quick Start

### Windows Users
```bash
# Just double-click:
start-both.bat
```

### Mac/Linux Users
```bash
chmod +x start-both.sh
./start-both.sh
```

### Manual Start (Two Terminals)

**Terminal 1 - Node.js API:**
```bash
npm install
npm run dev
# Runs on http://localhost:3000
```

**Terminal 2 - Laravel Web:**
```bash
php artisan serve --port=8000
# Runs on http://localhost:8000
```

---

## 📁 Files Added

```
.env.laravel              ← Laravel configuration
start-both.bat            ← Windows startup script
start-both.sh             ← Mac/Linux startup script
DUAL_SERVER_SETUP.md      ← This detailed guide
```

---

## 🔧 Configuration

### Node.js (.env)
```env
NODE_ENV=development
PORT=3000
MONGODB_URI=mongodb://localhost:27017/hospital_ms
```

### Laravel (.env.laravel)
```env
APP_ENV=local
APP_URL=http://localhost:8000
DB_CONNECTION=mongodb
```

---

## 🛠️ Before You Start

### 1. MongoDB Running ✅
```bash
mongod
# Should show: "waiting for connections on port 27017"
```

### 2. Dependencies Installed ✅
```bash
npm install
composer install
```

### 3. Laravel Key Generated ✅
```bash
php artisan key:generate --env=laravel
```

---

## 📊 Architecture Overview

| Component | Port | Purpose |
|-----------|------|---------|
| **Node.js Express** | 3000 | REST APIs, authentication, health checks |
| **Laravel** | 8000 | Web interface, views, rendering |
| **MongoDB** | 27017 | Shared database for both |

---

## 🔗 URLs to Access

| Service | URL | Purpose |
|---------|-----|---------|
| Node.js Health | http://localhost:3000/health | API status |
| Node.js Doctors | http://localhost:3000/api/doctors | API endpoint |
| Laravel Home | http://localhost:8000 | Web home page |
| Laravel Dashboard | http://localhost:8000/dashboard | User dashboard |

---

## ⚠️ Common Issues & Fixes

### "Port 3000 already in use"
```bash
# Change in .env
PORT=3001

# Or kill process
taskkill /PID <PID> /F  (Windows)
kill -9 $(lsof -ti:3000)  (Mac/Linux)
```

### "Port 8000 already in use"
```bash
# Edit start-both.bat or run:
php artisan serve --port=8001
```

### "MongoDB connection refused"
```bash
# Start MongoDB
mongod

# Or check connection string in .env
```

### "Laravel key error"
```bash
php artisan key:generate --env=laravel
```

---

## 📋 Startup Checklist

Before running, ensure:

- [ ] MongoDB is running (`mongod`)
- [ ] Node.js installed (`node --version`)
- [ ] PHP installed (`php --version`)
- [ ] npm dependencies installed (`npm install`)
- [ ] Composer dependencies installed (`composer install`)
- [ ] Laravel key generated (`php artisan key:generate --env=laravel`)
- [ ] Ports 3000 & 8000 are free

---

## 🧪 Testing Both Servers

### Test Node.js API
```bash
curl http://localhost:3000/health
# Should return: {"status":"ok",...}
```

### Test Laravel
```bash
curl http://localhost:8000
# Should return HTML page
```

### Test Node.js Doctors Endpoint
```bash
curl http://localhost:3000/api/doctors
# Should return JSON array of doctors
```

---

## 🔄 Workflow

```
1. Start MongoDB
   mongod

2. Start both servers (choose one):
   - Windows: Double-click start-both.bat
   - Mac/Linux: ./start-both.sh
   - Or run both terminals manually

3. Access services:
   - API Tests: http://localhost:3000/health
   - Web UI: http://localhost:8000

4. Sign up / Login:
   - Create account on Laravel web UI
   - Or call API: POST /api/auth/signup

5. Book appointment:
   - Via Laravel web: http://localhost:8000/doctors
   - Via API: POST /api/appointments

6. Stop servers:
   - Ctrl+C in terminal(s)
   - Or close batch/script window
```

---

## 📚 Documentation

For detailed setup, see:
- **DUAL_SERVER_SETUP.md** - Complete dual-server guide
- **QUICKSTART.md** - Node.js quick start
- **SETUP.md** - Full Node.js setup
- **START_HERE.md** - Project overview

---

## 🎯 Next Steps

1. **Open two terminals** (or run batch file on Windows)
2. **Terminal 1:** Start Node.js API
   ```bash
   npm run dev
   ```
3. **Terminal 2:** Start Laravel Web
   ```bash
   php artisan serve --port=8000
   ```
4. **Access both:**
   - API: http://localhost:3000/health
   - Web: http://localhost:8000

---

## ✨ Features Now Available

### Node.js API (Port 3000)
✅ REST endpoints
✅ User authentication (JWT)
✅ Appointment management
✅ Doctor listings
✅ Health checks
✅ CORS enabled

### Laravel Web (Port 8000)
✅ User interface
✅ Page rendering
✅ Form handling
✅ View templates
✅ Blade templating
✅ Laravel features

### Shared Database
✅ MongoDB for both apps
✅ Unified user data
✅ Shared appointments
✅ Consistent records

---

## 🚀 You're Ready!

Everything is configured and ready to run. Just:

### Windows
```bash
start-both.bat
```

### Mac/Linux
```bash
./start-both.sh
```

Then visit:
- **http://localhost:3000** (Node.js API)
- **http://localhost:8000** (Laravel Web)

---

**Happy Coding!** 🎉

Need help? Check:
- Terminal logs for errors
- DUAL_SERVER_SETUP.md for troubleshooting
- MongoDB connection string in both .env files
