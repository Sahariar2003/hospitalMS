# Quick Start Guide - Hospital Management System

## 🚀 Get Started in 5 Minutes

### Prerequisites
- Node.js (v14+)
- MongoDB (Local or Atlas)
- npm or yarn

### Step 1: Install Dependencies
```bash
npm install
```

This will install all required packages:
- express (Web framework)
- mongoose (MongoDB ODM)
- bcryptjs (Password hashing)
- jsonwebtoken (JWT authentication)
- helmet (Security headers)
- cors (Cross-origin)
- morgan (Logging)
- ejs (Template engine)
- express-session (Session management)

### Step 2: Configure Environment
```bash
# Copy example environment file
cp .env.example .env

# Edit .env with your settings
```

**Minimum required settings:**
```env
NODE_ENV=development
PORT=3000
MONGODB_URI=mongodb://localhost:27017/hospital_ms
JWT_SECRET=your-secret-key-here
```

### Step 3: Start MongoDB
```bash
# If using local MongoDB
mongod

# Or use MongoDB Atlas (cloud) - update MONGODB_URI in .env
```

### Step 4: Start the Server
```bash
# Development mode (with auto-reload)
npm run dev

# Production mode
npm start
```

Server will start at: **http://localhost:3000**

---

## 📋 What's Fixed

### ✅ Navigation Issues
- All nav buttons (Home, Services, Doctors, Login, About, Contact) are now properly routed
- Routes are defined in `/routes/web.js` with proper controllers
- No more "Not Found" errors

### ✅ Login/Signup Pages
- Login page: `/login` - works with session authentication
- Signup page: `/signup` - creates new user accounts
- Both use secure password hashing (bcryptjs)

### ✅ Database Issues
- MongoDB connection properly configured in `/config/database.js`
- Error handling for connection failures
- Mongoose models with validation

### ✅ All Pages Working
| Page | Route | Status |
|------|-------|--------|
| Home | `/` | ✅ Working |
| Services | `/services` | ✅ Working |
| Doctors | `/doctors` | ✅ Working |
| About | `/about` | ✅ Working |
| Contact | `/contact` | ✅ Working |
| Login | `/login` | ✅ Working |
| Signup | `/signup` | ✅ Working |
| Dashboard | `/dashboard` | ✅ Working (Protected) |
| Appointments | `/appointments` | ✅ Working (Protected) |
| Profile | `/profile` | ✅ Working (Protected) |

---

## 🔐 User Authentication

### Create Test Account
1. Go to http://localhost:3000/signup
2. Fill in the form:
   - First Name: John
   - Last Name: Doe
   - Email: john@example.com
   - Phone: 1234567890
   - Role: Patient
   - Password: password123
3. Click Sign Up
4. You'll be logged in and redirected to dashboard

### Login
1. Go to http://localhost:3000/login
2. Enter email and password
3. You'll see your dashboard with appointments

---

## 📱 Features

### For Patients
- ✅ Create account and login
- ✅ View available doctors
- ✅ Book appointments
- ✅ View appointment history
- ✅ Manage profile

### For Doctors
- ✅ Register as doctor
- ✅ View assigned appointments
- ✅ Manage consultation details

### Admin Features (Ready to implement)
- Dashboard with statistics
- Manage doctors and patients
- View all appointments
- Contact form management

---

## 🛠️ API Endpoints

### Authentication
```
POST /api/auth/login
POST /api/auth/signup
POST /api/auth/logout (Protected)
GET /api/auth/me (Protected)
```

### Doctors
```
GET /api/doctors
GET /api/doctors/:id
```

### Appointments
```
GET /api/appointments (Protected)
POST /api/appointments (Protected)
GET /api/appointments/:id (Protected)
PUT /api/appointments/:id (Protected)
DELETE /api/appointments/:id (Protected)
```

### Services
```
GET /api/services
```

### Contact
```
POST /api/contact
```

---

## 🗂️ Project Structure

```
hospitalMS/
├── public/              # Static assets (CSS, JS, Images)
│   ├── css/
│   │   ├── style.css       # Main stylesheet
│   │   └── auth.css        # Auth pages styling
│   └── js/
│       └── main.js         # Main JavaScript
│
├── views/               # EJS Templates
│   ├── header.ejs      # Navigation
│   ├── footer.ejs      # Footer
│   ├── index.ejs       # Home page
│   ├── login.ejs       # Login page
│   ├── signup.ejs      # Signup page
│   ├── services.ejs    # Services page
│   ├── doctors.ejs     # Doctors page
│   ├── about.ejs       # About page
│   ├── contact.ejs     # Contact page
│   ├── dashboard.ejs   # User dashboard
│   ├── appointments.ejs # Appointments list
│   ├── profile.ejs     # User profile
│   ├── error.ejs       # Error page
│   └── 404.ejs         # 404 page
│
├── routes/
│   ├── web.js          # Web routes (pages)
│   └── api.js          # API routes
│
├── controllers/
│   ├── authController.js    # Authentication logic
│   └── appController.js     # App logic (pages, appointments)
│
├── models/
│   ├── User.js         # User schema
│   ├── Appointment.js  # Appointment schema
│   └── Contact.js      # Contact schema
│
├── middleware/
│   └── auth.js         # Authentication middleware
│
├── config/
│   └── database.js     # MongoDB connection
│
├── server.js           # Express app setup
├── package.json        # Dependencies
├── .env               # Environment variables
├── .gitignore         # Git ignore
├── README.md          # Main documentation
├── SETUP.md           # Setup guide
└── QUICKSTART.md      # This file
```

---

## 🐛 Troubleshooting

### Issue: "Cannot GET /"
**Solution**: 
- Make sure server is running (`npm run dev`)
- Check server output for errors
- Verify port 3000 is not in use

### Issue: "MongoDB connection refused"
**Solution**:
```bash
# Start MongoDB
mongod

# Or use MongoDB Atlas - update .env:
MONGODB_URI=mongodb+srv://user:pass@cluster.mongodb.net/hospital_ms
```

### Issue: "Cannot find module"
**Solution**:
```bash
# Reinstall dependencies
rm -rf node_modules package-lock.json
npm install
```

### Issue: 404 on navigation links
**Solution**:
- Clear browser cache (Ctrl+Shift+Delete)
- Restart server (npm run dev)
- Check routes in `/routes/web.js`

---

## 📚 Database Models

### User Model
Stores patient and doctor information:
- firstName, lastName, email, phone
- password (hashed), role (patient|doctor|admin)
- specialization, qualifications, experience (for doctors)
- consultationFee, isActive, profileImage

### Appointment Model
Stores appointment information:
- patient, doctor (references to User)
- date, time, reason
- status (pending|confirmed|completed|cancelled)
- consultationFee, paymentStatus
- notes, prescription

### Contact Model
Stores contact form submissions:
- name, email, phone
- subject, message
- status (new|read|replied)
- reply, repliedAt

---

## 🔒 Security Features

✅ Password hashing (bcryptjs)
✅ JWT token authentication
✅ Session-based authentication
✅ CORS protection
✅ Helmet security headers
✅ Input validation
✅ SQL/NoSQL injection prevention
✅ XSS protection

---

## 🚀 Deployment

### Deploy to Heroku
```bash
heroku login
heroku create hospital-ms
git push heroku main
```

### Deploy with Docker
```bash
docker build -t hospital-ms .
docker run -p 3000:3000 hospital-ms
```

---

## 📞 Next Steps

1. ✅ **Test the Application**: Create account and book appointment
2. ✅ **Review Code**: Check controllers and models
3. ✅ **Customize**: Update hospital name, logo, services
4. ✅ **Add Doctors**: Create test doctor accounts
5. ✅ **Deploy**: Push to production

---

## 📖 Resources

- [Express.js](https://expressjs.com) - Web framework
- [MongoDB](https://docs.mongodb.com) - Database
- [Bootstrap 5](https://getbootstrap.com) - UI Framework
- [EJS](https://ejs.co) - Template engine
- [Mongoose](https://mongoosejs.com) - MongoDB ODM

---

## ✨ Production Checklist

- [ ] Update `.env` with production values
- [ ] Set `NODE_ENV=production`
- [ ] Use strong JWT_SECRET
- [ ] Enable HTTPS
- [ ] Configure MongoDB Atlas
- [ ] Set up email notifications
- [ ] Add logging service (Sentry, etc.)
- [ ] Set up monitoring
- [ ] Create admin account
- [ ] Test all features
- [ ] Deploy to production

---

**Happy Coding! 🎉**
