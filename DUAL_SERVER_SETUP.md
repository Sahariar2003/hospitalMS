# Running Node.js + Laravel Together

This project runs **two servers simultaneously**:
- **Node.js (Express)** on port 3000 - API backend
- **Laravel** on port 8000 - Web frontend

---

## Quick Start

### Windows
```bash
# Double-click this file:
start-both.bat

# Or run in terminal:
start-both.bat
```

### Mac/Linux
```bash
# Make script executable
chmod +x start-both.sh

# Run both servers
./start-both.sh
```

---

## Manual Start (Separate Terminals)

### Terminal 1: Node.js Express (API)
```bash
npm install
npm run dev
# Server runs on http://localhost:3000
```

### Terminal 2: Laravel (Web)
```bash
# If first time, generate key
php artisan key:generate --env=laravel

# Start Laravel dev server
php artisan serve --port=8000
# Server runs on http://localhost:8000
```

---

## Port Configuration

| Service | Port | URL | Purpose |
|---------|------|-----|---------|
| Node.js Express | 3000 | http://localhost:3000 | REST API, health checks |
| Laravel | 8000 | http://localhost:8000 | Web UI, rendering |

To change ports, edit:
- Node: `PORT=3000` in `.env`
- Laravel: `--port=8000` in `start-both.bat` or `php artisan serve`

---

## Architecture

```
┌─────────────────────────────────────────┐
│       Browser/Client                     │
└─────────────────────────────────────────┘
         ↓                    ↓
    API Calls              Page Requests
         ↓                    ↓
┌─────────────────┐    ┌──────────────────┐
│  Node.js/Express│    │  Laravel (Port   │
│  (Port 3000)    │    │  8000)           │
│  - REST APIs    │    │  - Web Routes    │
│  - Health Check │    │  - Views         │
│  - Auth (JWT)   │    │  - Forms         │
└─────────────────┘    └──────────────────┘
         ↓                    ↓
         └────────┬───────────┘
                  ↓
         ┌─────────────────┐
         │  MongoDB        │
         │  (localhost:27017)
         └─────────────────┘
```

---

## Environment Files

Two `.env` files control each server:

### `.env` (Node.js)
```env
NODE_ENV=development
PORT=3000
MONGODB_URI=mongodb://localhost:27017/hospital_ms
JWT_SECRET=your-secret
```

### `.env.laravel` (Laravel)
```env
APP_ENV=local
APP_DEBUG=false
APP_URL=http://localhost:8000
DB_CONNECTION=mongodb
DB_DATABASE=hospital_ms_laravel
```

---

## Dependencies

### Node.js Requirements
```bash
node --version   # v14+
npm --version    # v6+
mongod           # MongoDB running on localhost:27017
```

### Laravel Requirements
```bash
php --version    # v8+
composer --version
mongod           # MongoDB running on localhost:27017
```

---

## Troubleshooting

### Port 3000 already in use
```bash
# Find process using port 3000
netstat -ano | findstr :3000

# Kill the process (Windows)
taskkill /PID <PID> /F

# Or change port in .env
PORT=3001
```

### Port 8000 already in use
```bash
# Change in start-both.bat or manually:
php artisan serve --port=8001
```

### MongoDB not running
```bash
# Start MongoDB
mongod

# Or use MongoDB Atlas (update connection string)
```

### Laravel "key" missing
```bash
php artisan key:generate --env=laravel
```

### Session issues between servers
- Node.js uses in-memory sessions
- Laravel uses file sessions
- They don't share sessions by default (each maintains its own)
- To share: implement Redis session store for both

---

## CORS Configuration

Node.js (port 3000) accepts requests from:
```
http://localhost:3000
http://localhost:8000  (Laravel)
http://localhost:3001
```

Edit in `.env`:
```env
CORS_ORIGIN=http://localhost:3000,http://localhost:8000
```

---

## API Usage from Laravel

Laravel can call Node.js APIs:

```php
// In Laravel controller
use Illuminate\Support\Facades\Http;

$response = Http::get('http://localhost:3000/api/doctors');
```

---

## Testing

### Test Node.js
```bash
curl -v http://localhost:3000/health
curl -v http://localhost:3000/health/healthz
```

### Test Laravel
```bash
curl -v http://localhost:8000
```

### Test API from Laravel
```bash
curl -X POST http://localhost:3000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"test123"}'
```

---

## Stop Both Servers

### From Batch/Script
- Press `Ctrl+C` in the terminal window
- Both will stop gracefully

### From Task Manager (Windows)
- Find `node.exe` → End task
- Find `php.exe` → End task

### From Terminal (Mac/Linux)
```bash
pkill -f "npm run dev"
pkill -f "php artisan serve"
```

---

## Production Setup

For production, use:
- **PM2** for Node.js process management
- **Supervisor** or **systemd** for Laravel
- **Nginx** or **Apache** as reverse proxy
- Separate database instances
- Environment-specific `.env` files

---

## Common Issues

| Issue | Solution |
|-------|----------|
| Servers won't start | Check Node/PHP installed, ports available |
| Can't connect to MongoDB | Ensure `mongod` is running on 27017 |
| CORS errors | Add URL to `CORS_ORIGIN` in `.env` |
| Sessions not working | Clear cookies, restart servers |
| Laravel key error | Run `php artisan key:generate --env=laravel` |

---

## Next Steps

1. ✅ Run `start-both.bat` (Windows) or `./start-both.sh` (Mac/Linux)
2. ✅ Open http://localhost:3000 (Node.js)
3. ✅ Open http://localhost:8000 (Laravel)
4. ✅ Test both servers
5. ✅ Check MongoDB connection

---

**Questions?** Check server logs in each terminal window for detailed errors.
