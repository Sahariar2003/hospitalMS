# API Testing Guide

This guide shows how to test the Hospital Management System API using cURL, Postman, or similar tools.

## Base URL
```
http://localhost:3000/api
```

---

## 🔐 Authentication Endpoints

### 1. User Signup
Create a new user account

**Endpoint**: `POST /api/auth/signup`

**Request**:
```bash
curl -X POST http://localhost:3000/api/auth/signup \
  -H "Content-Type: application/json" \
  -d '{
    "firstName": "John",
    "lastName": "Doe",
    "email": "john@example.com",
    "phone": "1234567890",
    "password": "password123",
    "role": "patient"
  }'
```

**Response** (Success):
```json
{
  "success": true,
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "user": {
    "id": "507f1f77bcf86cd799439011",
    "firstName": "John",
    "lastName": "Doe",
    "email": "john@example.com",
    "role": "patient"
  }
}
```

---

### 2. User Login
Authenticate with email and password

**Endpoint**: `POST /api/auth/login`

**Request**:
```bash
curl -X POST http://localhost:3000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

**Response**:
```json
{
  "success": true,
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "user": {
    "id": "507f1f77bcf86cd799439011",
    "firstName": "John",
    "lastName": "Doe",
    "email": "john@example.com",
    "role": "patient"
  }
}
```

---

### 3. Get Current User
Get authenticated user information

**Endpoint**: `GET /api/auth/me`

**Request**:
```bash
curl -X GET http://localhost:3000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Response**:
```json
{
  "success": true,
  "user": {
    "id": "507f1f77bcf86cd799439011",
    "firstName": "John",
    "lastName": "Doe",
    "email": "john@example.com",
    "phone": "1234567890",
    "role": "patient"
  }
}
```

---

### 4. User Logout
Logout and invalidate session

**Endpoint**: `POST /api/auth/logout`

**Request**:
```bash
curl -X POST http://localhost:3000/api/auth/logout \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Response**:
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

## 👨‍⚕️ Doctor Endpoints

### 1. Get All Doctors
Get list of all available doctors

**Endpoint**: `GET /api/doctors`

**Request**:
```bash
curl -X GET http://localhost:3000/api/doctors
```

**Response**:
```json
{
  "success": true,
  "count": 2,
  "data": [
    {
      "_id": "507f1f77bcf86cd799439011",
      "firstName": "Dr.",
      "lastName": "Smith",
      "email": "doctor@hospital.com",
      "specialization": "Cardiology",
      "experience": 10,
      "consultationFee": 500,
      "profileImage": "/images/doctor1.jpg"
    },
    {
      "_id": "507f1f77bcf86cd799439012",
      "firstName": "Dr.",
      "lastName": "Johnson",
      "email": "doctor2@hospital.com",
      "specialization": "Neurology",
      "experience": 15,
      "consultationFee": 600,
      "profileImage": "/images/doctor2.jpg"
    }
  ]
}
```

---

### 2. Get Single Doctor
Get details of a specific doctor

**Endpoint**: `GET /api/doctors/:id`

**Request**:
```bash
curl -X GET http://localhost:3000/api/doctors/507f1f77bcf86cd799439011
```

**Response**:
```json
{
  "success": true,
  "data": {
    "_id": "507f1f77bcf86cd799439011",
    "firstName": "Dr.",
    "lastName": "Smith",
    "email": "doctor@hospital.com",
    "specialization": "Cardiology",
    "qualifications": "MD, Cardiology Specialist",
    "experience": 10,
    "consultationFee": 500,
    "profileImage": "/images/doctor1.jpg",
    "isActive": true
  }
}
```

---

## 📅 Appointment Endpoints

### 1. Book Appointment
Create a new appointment

**Endpoint**: `POST /api/appointments`

**Request**:
```bash
curl -X POST http://localhost:3000/api/appointments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "doctorId": "507f1f77bcf86cd799439011",
    "date": "2024-02-15",
    "time": "14:30",
    "reason": "General checkup"
  }'
```

**Response**:
```json
{
  "success": true,
  "message": "Appointment booked successfully",
  "data": {
    "_id": "507f1f77bcf86cd799439020",
    "patient": "507f1f77bcf86cd799439011",
    "doctor": "507f1f77bcf86cd799439011",
    "date": "2024-02-15",
    "time": "14:30",
    "reason": "General checkup",
    "status": "pending",
    "consultationFee": 500
  }
}
```

---

### 2. Get User Appointments
Get all appointments for logged-in user

**Endpoint**: `GET /api/appointments`

**Request**:
```bash
curl -X GET http://localhost:3000/api/appointments \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Response**:
```json
{
  "success": true,
  "count": 2,
  "data": [
    {
      "_id": "507f1f77bcf86cd799439020",
      "patient": {...},
      "doctor": {...},
      "date": "2024-02-15",
      "time": "14:30",
      "reason": "General checkup",
      "status": "pending"
    }
  ]
}
```

---

### 3. Get Single Appointment
Get details of a specific appointment

**Endpoint**: `GET /api/appointments/:id`

**Request**:
```bash
curl -X GET http://localhost:3000/api/appointments/507f1f77bcf86cd799439020 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Response**:
```json
{
  "success": true,
  "data": {
    "_id": "507f1f77bcf86cd799439020",
    "patient": {...},
    "doctor": {...},
    "date": "2024-02-15",
    "time": "14:30",
    "reason": "General checkup",
    "status": "pending",
    "notes": "Follow-up needed",
    "consultationFee": 500
  }
}
```

---

### 4. Update Appointment
Update an existing appointment

**Endpoint**: `PUT /api/appointments/:id`

**Request**:
```bash
curl -X PUT http://localhost:3000/api/appointments/507f1f77bcf86cd799439020 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "date": "2024-02-20",
    "time": "15:00",
    "status": "confirmed"
  }'
```

**Response**:
```json
{
  "success": true,
  "message": "Appointment updated successfully",
  "data": {
    "_id": "507f1f77bcf86cd799439020",
    "date": "2024-02-20",
    "time": "15:00",
    "status": "confirmed"
  }
}
```

---

### 5. Delete Appointment
Cancel an appointment

**Endpoint**: `DELETE /api/appointments/:id`

**Request**:
```bash
curl -X DELETE http://localhost:3000/api/appointments/507f1f77bcf86cd799439020 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Response**:
```json
{
  "success": true,
  "message": "Appointment deleted successfully"
}
```

---

## 🏥 Service Endpoints

### Get All Services
Get list of available services

**Endpoint**: `GET /api/services`

**Request**:
```bash
curl -X GET http://localhost:3000/api/services
```

**Response**:
```json
{
  "success": true,
  "count": 6,
  "data": [
    {
      "id": 1,
      "name": "General Consultation",
      "description": "Comprehensive health checkup and consultation"
    },
    {
      "id": 2,
      "name": "Emergency Care",
      "description": "24/7 emergency medical services"
    }
  ]
}
```

---

## 📧 Contact Endpoints

### Submit Contact Message
Submit a contact form message

**Endpoint**: `POST /api/contact`

**Request**:
```bash
curl -X POST http://localhost:3000/api/contact \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "1234567890",
    "subject": "Inquiry about services",
    "message": "I would like to know more about your services"
  }'
```

**Response**:
```json
{
  "success": true,
  "message": "Contact message sent successfully"
}
```

---

## 🔑 Authentication Notes

### Getting Token
1. Call `/api/auth/login` or `/api/auth/signup`
2. Save the `token` from response
3. Use in header: `Authorization: Bearer {token}`

### Example with Postman
1. Set request method to POST
2. Enter URL: `http://localhost:3000/api/auth/login`
3. Go to Headers tab
4. Add: `Content-Type: application/json`
5. Go to Body tab, select raw JSON
6. Enter credentials
7. Click Send

### Token Expiration
- Default: 7 days
- Update in `.env`: `JWT_EXPIRE=7d`

---

## ❌ Common Errors

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Not authorized to access this route"
}
```
**Solution**: Check token is included in Authorization header

### 404 Not Found
```json
{
  "success": false,
  "message": "Doctor not found"
}
```
**Solution**: Check ID is correct

### 400 Bad Request
```json
{
  "success": false,
  "message": "All fields are required"
}
```
**Solution**: Check all required fields are provided

### 500 Server Error
```json
{
  "success": false,
  "message": "Error booking appointment"
}
```
**Solution**: Check server logs, ensure MongoDB is running

---

## 🧪 Postman Collection

**Import in Postman**:
1. Create new collection
2. Add requests as shown above
3. Set `{{baseUrl}}` variable to `http://localhost:3000/api`
4. Set `{{token}}` from login response
5. Use `{{token}}` in Authorization header

---

## 📊 Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 500 | Server Error |

---

## 🚀 Testing Tips

1. **Save Token**: Store token after login for subsequent requests
2. **Check Headers**: Ensure Content-Type is application/json
3. **Validate Data**: Check all required fields are provided
4. **Test Errors**: Try with invalid data to test error handling
5. **Monitor Logs**: Check server console for detailed errors

---

**Last Updated**: 2024
**API Version**: 1.0.0
