# Hospital Management System

This is a full-stack Hospital Management System built with Node.js, Express, and MongoDB.

## Project Structure

```
hospitalMS/
├── public/
│   ├── css/
│   ├── js/
│   └── images/
├── views/
│   ├── index.html
│   ├── home.html
│   ├── services.html
│   ├── doctors.html
│   ├── login.html
│   ├── signup.html
│   ├── about.html
│   └── contact.html
├── routes/
│   ├── web.js
│   └── api.js
├── models/
│   ├── User.js
│   └── Appointment.js
├── middleware/
│   └── auth.js
├── controllers/
│   ├── authController.js
│   └── appController.js
├── config/
│   └── database.js
├── app.js
├── server.js
└── package.json
```

## Installation

1. Clone the repository
2. Install dependencies: `npm install`
3. Set up MongoDB connection in `.env`
4. Run: `npm start`

## Features

- User authentication (Login/Signup)
- Doctor listings
- Service information
- Appointment booking
- Admin dashboard
