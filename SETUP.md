# Hospital Management System - Setup & Deployment Guide

## Overview
A production-ready Hospital Management System built with Node.js, Express, MongoDB, and Bootstrap. This system provides complete functionality for hospital operations including doctor management, appointment booking, patient authentication, and more.

## Features
- ✅ User Authentication (Login/Signup) with JWT & Sessions
- ✅ Doctor & Patient Management
- ✅ Appointment Booking System
- ✅ Service Information Pages
- ✅ Contact Form Management
- ✅ Dashboard with Appointment History
- ✅ Responsive Design (Mobile-friendly)
- ✅ RESTful API Endpoints
- ✅ Error Handling & Validation
- ✅ Session Management

## System Requirements
- Node.js >= 14.0.0
- npm >= 6.0.0
- MongoDB >= 4.0 (Local or Atlas)
- Modern Web Browser

## Installation

### 1. Clone the Repository
```bash
git clone https://github.com/tauseedzaman/hospitalMS.git
cd hospitalMS
```

### 2. Install Dependencies
```bash
npm install
```

### 3. Configure Environment Variables
Copy `.env.example` to `.env` and update with your settings:
```bash
cp .env.example .env
```

Edit `.env` file:
```env
NODE_ENV=development
PORT=3000
MONGODB_URI=mongodb://localhost:27017/hospital_ms
JWT_SECRET=your-secure-secret-key
SESSION_SECRET=your-session-secret
```

### 4. MongoDB Setup

#### Option A: Local MongoDB
```bash
# Install MongoDB Community Edition
# Start MongoDB service
mongod
```

#### Option B: MongoDB Atlas (Cloud)
1. Create account at https://www.mongodb.com/cloud/atlas
2. Create a cluster
3. Get connection string
4. Update `.env`:
```env
MONGODB_URI=mongodb+srv://username:password@cluster.mongodb.net/hospital_ms
```

### 5. Start the Application
```bash
# Development mode with auto-reload
npm run dev

# Production mode
npm start
```

The application will be available at `http://localhost:3000`

## Project Structure
```
hospitalMS/
├── public/              # Static files (CSS, JS, Images)
│   ├── css/
│   ├── js/
│   └── images/
├── views/               # EJS templates
│   ├── header.ejs
│   ├── footer.ejs
│   ├── index.ejs
│   ├── login.ejs
│   ├── signup.ejs
│   └── ...
├── routes/              # Route definitions
│   ├── web.js          # Web routes
│   └── api.js          # API routes
├── controllers/         # Business logic
│   ├── authController.js
│   └── appController.js
├── models/              # Database schemas
│   ├── User.js
│   ├── Appointment.js
│   └── Contact.js
├── middleware/          # Express middleware
│   └── auth.js
├── config/              # Configuration files
│   └── database.js
├── server.js            # Main server file
├── package.json
├── .env                 # Environment variables
└── README.md
```

## API Documentation

### Authentication Endpoints

#### Login
```
POST /api/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123"
}

Response: { success: true, token: "jwt_token", user: {...} }
```

#### Signup
```
POST /api/auth/signup
Content-Type: application/json

{
  "firstName": "John",
  "lastName": "Doe",
  "email": "john@example.com",
  "phone": "1234567890",
  "password": "password123",
  "role": "patient"
}

Response: { success: true, token: "jwt_token", user: {...} }
```

### Doctor Endpoints

#### Get All Doctors
```
GET /api/doctors

Response: { success: true, count: 5, data: [...] }
```

#### Get Doctor by ID
```
GET /api/doctors/:id

Response: { success: true, data: {...} }
```

### Appointment Endpoints

#### Book Appointment
```
POST /api/appointments
Authorization: Bearer {token}
Content-Type: application/json

{
  "doctorId": "doctor_id",
  "date": "2024-02-15",
  "time": "14:30",
  "reason": "General checkup"
}

Response: { success: true, data: {...} }
```

#### Get User Appointments
```
GET /api/appointments
Authorization: Bearer {token}

Response: { success: true, count: 3, data: [...] }
```

#### Update Appointment
```
PUT /api/appointments/:id
Authorization: Bearer {token}
Content-Type: application/json

{
  "date": "2024-02-20",
  "time": "15:00",
  "reason": "Follow-up consultation"
}

Response: { success: true, data: {...} }
```

#### Delete Appointment
```
DELETE /api/appointments/:id
Authorization: Bearer {token}

Response: { success: true, message: "Appointment deleted" }
```

## Web Routes

| Route | Method | Description |
|-------|--------|-------------|
| / | GET | Home page |
| /home | GET | Home page |
| /services | GET | Services page |
| /doctors | GET | Doctors listing |
| /about | GET | About page |
| /contact | GET | Contact page |
| /login | GET | Login page |
| /login | POST | Process login |
| /signup | GET | Signup page |
| /signup | POST | Process signup |
| /logout | GET | Logout user |
| /dashboard | GET | User dashboard (Protected) |
| /appointments | GET | User appointments (Protected) |
| /profile | GET | User profile (Protected) |

## Database Schema

### User Model
```javascript
{
  firstName: String,
  lastName: String,
  email: String (unique),
  phone: String,
  password: String (hashed),
  role: String (patient|doctor|admin),
  specialization: String (for doctors),
  qualifications: String,
  experience: Number,
  consultationFee: Number,
  isActive: Boolean,
  profileImage: String,
  createdAt: Date,
  updatedAt: Date
}
```

### Appointment Model
```javascript
{
  patient: ObjectId (ref: User),
  doctor: ObjectId (ref: User),
  date: Date,
  time: String (HH:MM),
  reason: String,
  status: String (pending|confirmed|completed|cancelled),
  notes: String,
  prescription: String,
  consultationFee: Number,
  paymentStatus: String (pending|completed|refunded),
  createdAt: Date,
  updatedAt: Date
}
```

### Contact Model
```javascript
{
  name: String,
  email: String,
  phone: String,
  subject: String,
  message: String,
  status: String (new|read|replied),
  reply: String,
  repliedAt: Date,
  createdAt: Date,
  updatedAt: Date
}
```

## Testing

### Manual Testing
1. Navigate to http://localhost:3000
2. Click "Sign Up" to create an account
3. Login with your credentials
4. Book an appointment with a doctor
5. View appointments in dashboard

### API Testing with cURL or Postman

```bash
# Login
curl -X POST http://localhost:3000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password123"}'

# Get doctors
curl -X GET http://localhost:3000/api/doctors

# Book appointment (requires token)
curl -X POST http://localhost:3000/api/appointments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "doctorId": "doctor_id",
    "date": "2024-02-15",
    "time": "14:30",
    "reason": "General checkup"
  }'
```

## Production Deployment

### Heroku Deployment

1. Install Heroku CLI
2. Login: `heroku login`
3. Create app: `heroku create hospital-ms`
4. Set environment variables:
   ```bash
   heroku config:set NODE_ENV=production
   heroku config:set JWT_SECRET=your-production-secret
   heroku config:set MONGODB_URI=your-mongodb-uri
   ```
5. Deploy: `git push heroku main`

### Docker Deployment

Create `Dockerfile`:
```dockerfile
FROM node:16-alpine
WORKDIR /app
COPY package*.json ./
RUN npm install --production
COPY . .
EXPOSE 3000
CMD ["npm", "start"]
```

Build and run:
```bash
docker build -t hospital-ms .
docker run -p 3000:3000 hospital-ms
```

## Troubleshooting

### Issue: "Cannot find module 'express'"
**Solution**: Run `npm install`

### Issue: "MongoDB connection refused"
**Solution**: 
- Make sure MongoDB is running
- Check MONGODB_URI in .env
- Use MongoDB Atlas if local MongoDB is not available

### Issue: "Page not found" errors
**Solution**:
- Ensure routes are properly defined in `/routes/web.js`
- Check that views are in `/views` directory
- Restart the server after making changes

### Issue: Session not persisting
**Solution**:
- Update SESSION_SECRET in .env
- Check that express-session is properly configured
- Clear browser cookies and try again

## Security Best Practices

1. **Environment Variables**: Never commit `.env` to version control
2. **Password Hashing**: Passwords are hashed using bcryptjs
3. **JWT Tokens**: Use secure JWT secrets in production
4. **HTTPS**: Always use HTTPS in production
5. **CORS**: Configure CORS properly for cross-origin requests
6. **Input Validation**: All inputs are validated server-side
7. **SQL/NoSQL Injection**: Protected using mongoose ODM
8. **XSS Protection**: Using helmet.js middleware

## Performance Optimization

1. **Database Indexing**: Create indexes on frequently queried fields
2. **Caching**: Implement Redis for session/cache management
3. **Pagination**: Implement pagination for large datasets
4. **Image Optimization**: Compress images before upload
5. **Load Balancing**: Use Nginx for load balancing in production

## Monitoring & Logging

1. **Error Logging**: Set up error logging service (e.g., Sentry)
2. **Performance Monitoring**: Use APM tools (e.g., New Relic)
3. **Database Monitoring**: Monitor MongoDB performance
4. **Server Logs**: Check server logs for issues

## Support & Documentation

- [Express.js Documentation](https://expressjs.com)
- [MongoDB Documentation](https://docs.mongodb.com)
- [Bootstrap Documentation](https://getbootstrap.com)
- [Node.js Documentation](https://nodejs.org)

## License

MIT License - See LICENSE file for details

## Author

Your Name - Hospital Management System

## Contributing

Contributions are welcome! Please follow the project coding standards and submit pull requests.

---

**Last Updated**: 2024
**Version**: 1.0.0
