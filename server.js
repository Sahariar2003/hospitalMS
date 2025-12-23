const express = require('express');
const path = require('path');
const dotenv = require('dotenv');
const session = require('express-session');
const helmet = require('helmet');
const cors = require('cors');
const morgan = require('morgan');
const connectDB = require('./config/database');
const webRoutes = require('./routes/web');
const apiRoutes = require('./routes/api');

// Load environment variables
dotenv.config();

// Optional config checker
try {
  const checkConfig = require('./check-config');
  if (!checkConfig()) {
    console.error('❌ Configuration validation failed. Please fix the errors above.');
    process.exit(1);
  }
} catch (err) {
  // If check-config is missing or errors, continue but log
  console.warn('⚠️  check-config not available or failed to run.');
}

// Connect to MongoDB
connectDB();

const app = express();

// Security & misc middleware
app.use(helmet());
app.use(cors({
  origin: (process.env.CORS_ORIGIN || 'http://localhost:3000').split(','),
  credentials: true
}));

if (process.env.NODE_ENV !== 'test') {
  app.use(morgan('combined'));
}

app.use(express.json({ limit: '50mb' }));
app.use(express.urlencoded({ extended: true, limit: '50mb' }));
app.use(express.static(path.join(__dirname, 'public')));
app.use('/uploads', express.static(path.join(__dirname, 'uploads')));

// Session
app.use(session({
  secret: process.env.SESSION_SECRET || 'hospital-ms-secret-key',
  resave: false,
  saveUninitialized: false,
  cookie: {
    secure: process.env.NODE_ENV === 'production',
    httpOnly: true,
    maxAge: parseInt(process.env.SESSION_TIMEOUT || 3600000)
  }
}));

// View engine
app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

// Middleware to attach user to views if session exists
app.use((req, res, next) => {
  if (req.session && req.session.userId) {
    const User = require('./models/User');
    User.findById(req.session.userId).select('-password').then(user => {
      res.locals.user = user;
      req.user = user;
      next();
    }).catch(err => {
      // clear invalid session
      try { req.session.destroy(() => {}); } catch (e) {}
      res.locals.user = null;
      next();
    });
  } else {
    res.locals.user = null;
    next();
  }
});

// Routes
app.use('/', webRoutes);
app.use('/api', apiRoutes);
app.use('/health', require('./routes/health'));

// 404 handler
app.use((req, res) => {
  // If API route expects JSON, return JSON
  if (req.path.startsWith('/api') || req.headers.accept === 'application/json') {
    return res.status(404).json({ success: false, message: 'Not Found' });
  }

  res.status(404).render('404', { url: req.originalUrl, user: res.locals.user });
});

// Global error handler
app.use((err, req, res, next) => {
  console.error('Unhandled error:', err && (err.stack || err));

  const status = err.status || err.statusCode || 500;
  const message = err.message || 'Internal Server Error';

  if (req.path.startsWith('/api')) {
    return res.status(status).json({ success: false, message, ...(process.env.NODE_ENV !== 'production' ? { stack: err.stack } : {}) });
  }

  res.status(status).render('error', { message, error: process.env.NODE_ENV === 'production' ? {} : err, user: res.locals.user });
});

// Start server with graceful handling
const PORT = process.env.PORT || 3000;
const server = app.listen(PORT, () => {
  console.log(`Server running on http://localhost:${PORT}`);
  console.log(`Environment: ${process.env.NODE_ENV || 'development'}`);
});

process.on('unhandledRejection', (reason, promise) => {
  console.error('Unhandled Rejection at:', promise, 'reason:', reason);
});

process.on('uncaughtException', (err) => {
  console.error('Uncaught Exception thrown:', err);
  // try graceful shutdown
  try {
    server.close(() => process.exit(1));
  } catch (e) {
    process.exit(1);
  }
});

module.exports = app;
