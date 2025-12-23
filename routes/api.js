const express = require('express');
const router = express.Router();
const authController = require('../controllers/authController');
const appController = require('../controllers/appController');
const { protect } = require('../middleware/auth');

// API Authentication endpoints
router.post('/auth/login', authController.apiLogin);
router.post('/auth/signup', authController.apiSignup);
router.post('/auth/logout', protect, authController.apiLogout);
router.get('/auth/me', protect, authController.getCurrentUser);

// API Doctor endpoints
router.get('/doctors', appController.getDoctorsAPI);
router.get('/doctors/:id', appController.getDoctorAPI);

// API Service endpoints
router.get('/services', appController.getServicesAPI);

// API Appointment endpoints
router.post('/appointments', protect, appController.bookAppointmentAPI);
router.get('/appointments', protect, appController.getUserAppointmentsAPI);
router.get('/appointments/:id', protect, appController.getAppointmentAPI);
router.put('/appointments/:id', protect, appController.updateAppointmentAPI);
router.delete('/appointments/:id', protect, appController.deleteAppointmentAPI);

// API Contact endpoints
router.post('/contact', appController.submitContactAPI);

module.exports = router;
