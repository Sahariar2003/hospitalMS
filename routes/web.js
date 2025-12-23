const express = require('express');
const router = express.Router();
const authController = require('../controllers/authController');
const appController = require('../controllers/appController');
const { protect } = require('../middleware/auth');

// Public routes
router.get('/', appController.getHome);
router.get('/home', appController.getHome);
router.get('/services', appController.getServices);
router.get('/doctors', appController.getDoctors);
router.get('/about', appController.getAbout);
router.get('/contact', appController.getContact);

// Auth routes
router.get('/login', authController.getLoginPage);
router.post('/login', authController.login);
router.get('/signup', authController.getSignupPage);
router.post('/signup', authController.signup);
router.get('/logout', authController.logout);

// Protected routes
router.get('/dashboard', protect, appController.getDashboard);
router.get('/appointments', protect, appController.getUserAppointments);
router.get('/profile', protect, (req, res) => {
  res.render('profile', {
    title: 'My Profile',
    user: req.user
  });
});

// Contact form submission
router.post('/contact', appController.submitContact);

// Profile routes
router.post('/profile/update', protect, async (req, res) => {
  try {
    const { firstName, lastName, phone } = req.body;
    
    const user = await require('../models/User').findByIdAndUpdate(
      req.user._id,
      { firstName, lastName, phone },
      { new: true, runValidators: true }
    );

    req.session.userId = user._id;
    res.redirect('/profile?message=Profile updated successfully');
  } catch (error) {
    console.error('Profile update error:', error);
    res.redirect('/profile?error=Error updating profile');
  }
});

router.post('/profile/change-password', protect, async (req, res) => {
  try {
    const { currentPassword, newPassword, confirmPassword } = req.body;
    
    if (newPassword !== confirmPassword) {
      return res.redirect('/profile?error=Passwords do not match');
    }

    const user = await require('../models/User').findById(req.user._id).select('+password');
    
    if (!user || !await user.matchPassword(currentPassword)) {
      return res.redirect('/profile?error=Current password is incorrect');
    }

    user.password = newPassword;
    await user.save();

    res.redirect('/profile?message=Password changed successfully');
  } catch (error) {
    console.error('Password change error:', error);
    res.redirect('/profile?error=Error changing password');
  }
});

module.exports = router;
