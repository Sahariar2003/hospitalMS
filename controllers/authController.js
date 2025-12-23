const User = require('../models/User');
const jwt = require('jsonwebtoken');

// Get login page
exports.getLoginPage = (req, res) => {
  try {
    res.render('login', {
      title: 'Login',
      message: req.query.message || null
    });
  } catch (error) {
    console.error('Error rendering login page:', error);
    res.status(500).render('error', { message: 'Error loading login page' });
  }
};

// Get signup page
exports.getSignupPage = (req, res) => {
  try {
    res.render('signup', {
      title: 'Sign Up',
      message: req.query.message || null
    });
  } catch (error) {
    console.error('Error rendering signup page:', error);
    res.status(500).render('error', { message: 'Error loading signup page' });
  }
};

// Login user (Web form)
exports.login = async (req, res) => {
  try {
    const { email, password } = req.body;

    // Validation
    if (!email || !password) {
      return res.status(400).render('login', {
        title: 'Login',
        message: 'Please provide email and password'
      });
    }

    // Check for user
    const user = await User.findOne({ email }).select('+password');
    if (!user) {
      return res.status(401).render('login', {
        title: 'Login',
        message: 'Invalid email or password'
      });
    }

    // Check password
    const isMatch = await user.matchPassword(password);
    if (!isMatch) {
      return res.status(401).render('login', {
        title: 'Login',
        message: 'Invalid email or password'
      });
    }

    // Create session
    req.session.userId = user._id;
    req.session.userRole = user.role;

    // Redirect based on role
    const redirectUrl = user.role === 'admin' ? '/admin/dashboard' : '/dashboard';
    res.redirect(redirectUrl);
  } catch (error) {
    console.error('Login error:', error);
    res.status(500).render('login', {
      title: 'Login',
      message: 'An error occurred during login'
    });
  }
};

// Signup user (Web form)
exports.signup = async (req, res) => {
  try {
    const { firstName, lastName, email, phone, password, passwordConfirm, role } = req.body;

    // Validation
    if (!firstName || !lastName || !email || !phone || !password || !passwordConfirm) {
      return res.status(400).render('signup', {
        title: 'Sign Up',
        message: 'All fields are required'
      });
    }

    if (password !== passwordConfirm) {
      return res.status(400).render('signup', {
        title: 'Sign Up',
        message: 'Passwords do not match'
      });
    }

    // Check if user exists
    const userExists = await User.findOne({ email });
    if (userExists) {
      return res.status(400).render('signup', {
        title: 'Sign Up',
        message: 'Email is already in use'
      });
    }

    // Create user
    const user = await User.create({
      firstName,
      lastName,
      email,
      phone,
      password,
      role: role || 'patient'
    });

    // Create session
    req.session.userId = user._id;
    req.session.userRole = user.role;

    res.status(201).redirect('/dashboard');
  } catch (error) {
    console.error('Signup error:', error);
    res.status(500).render('signup', {
      title: 'Sign Up',
      message: 'An error occurred during signup'
    });
  }
};

// API Login
exports.apiLogin = async (req, res) => {
  try {
    const { email, password } = req.body;

    if (!email || !password) {
      return res.status(400).json({ success: false, message: 'Please provide email and password' });
    }

    const user = await User.findOne({ email }).select('+password');
    if (!user) {
      return res.status(401).json({ success: false, message: 'Invalid email or password' });
    }

    const isMatch = await user.matchPassword(password);
    if (!isMatch) {
      return res.status(401).json({ success: false, message: 'Invalid email or password' });
    }

    const token = jwt.sign({ id: user._id }, process.env.JWT_SECRET || 'your-secret-key', {
      expiresIn: process.env.JWT_EXPIRE || '7d'
    });

    res.status(200).json({
      success: true,
      token,
      user: {
        id: user._id,
        firstName: user.firstName,
        lastName: user.lastName,
        email: user.email,
        role: user.role
      }
    });
  } catch (error) {
    console.error('API Login error:', error);
    res.status(500).json({ success: false, message: 'Login failed' });
  }
};

// API Signup
exports.apiSignup = async (req, res) => {
  try {
    const { firstName, lastName, email, phone, password, role } = req.body;

    if (!firstName || !lastName || !email || !phone || !password) {
      return res.status(400).json({ success: false, message: 'All fields are required' });
    }

    const userExists = await User.findOne({ email });
    if (userExists) {
      return res.status(400).json({ success: false, message: 'Email is already in use' });
    }

    const user = await User.create({
      firstName,
      lastName,
      email,
      phone,
      password,
      role: role || 'patient'
    });

    const token = jwt.sign({ id: user._id }, process.env.JWT_SECRET || 'your-secret-key', {
      expiresIn: process.env.JWT_EXPIRE || '7d'
    });

    res.status(201).json({
      success: true,
      token,
      user: {
        id: user._id,
        firstName: user.firstName,
        lastName: user.lastName,
        email: user.email,
        role: user.role
      }
    });
  } catch (error) {
    console.error('API Signup error:', error);
    res.status(500).json({ success: false, message: 'Signup failed' });
  }
};

// Logout
exports.logout = (req, res) => {
  req.session.destroy((error) => {
    if (error) {
      return res.status(500).render('error', { message: 'Could not log out' });
    }
    res.redirect('/');
  });
};

// API Logout
exports.apiLogout = (req, res) => {
  res.status(200).json({ success: true, message: 'Logged out successfully' });
};

// Get current user
exports.getCurrentUser = (req, res) => {
  res.status(200).json({
    success: true,
    user: {
      id: req.user._id,
      firstName: req.user.firstName,
      lastName: req.user.lastName,
      email: req.user.email,
      phone: req.user.phone,
      role: req.user.role
    }
  });
};
