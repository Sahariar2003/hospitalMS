const User = require('../models/User');
const Appointment = require('../models/Appointment');
const Contact = require('../models/Contact');

// Get home page
exports.getHome = (req, res) => {
  try {
    res.render('index', {
      title: 'Home',
      user: req.user || null
    });
  } catch (error) {
    console.error('Error rendering home page:', error);
    res.status(500).render('error', { message: 'Error loading home page' });
  }
};

// Get services page
exports.getServices = (req, res) => {
  try {
    const services = [
      { id: 1, name: 'General Consultation', description: 'Comprehensive health checkup and consultation' },
      { id: 2, name: 'Emergency Care', description: '24/7 emergency medical services' },
      { id: 3, name: 'Laboratory Tests', description: 'Advanced diagnostic laboratory services' },
      { id: 4, name: 'Surgery', description: 'Specialized surgical procedures' },
      { id: 5, name: 'Dental Care', description: 'Complete dental and orthodontic services' },
      { id: 6, name: 'Pharmacy', description: 'Full-service pharmacy with prescription fulfillment' }
    ];

    res.render('services', {
      title: 'Services',
      services,
      user: req.user || null
    });
  } catch (error) {
    console.error('Error rendering services page:', error);
    res.status(500).render('error', { message: 'Error loading services page' });
  }
};

// Get doctors page
exports.getDoctors = async (req, res) => {
  try {
    const doctors = await User.find({ role: 'doctor', isActive: true }).select('-password');

    res.render('doctors', {
      title: 'Doctors',
      doctors,
      user: req.user || null
    });
  } catch (error) {
    console.error('Error rendering doctors page:', error);
    res.status(500).render('error', { message: 'Error loading doctors page' });
  }
};

// Get about page
exports.getAbout = (req, res) => {
  try {
    res.render('about', {
      title: 'About Us',
      user: req.user || null
    });
  } catch (error) {
    console.error('Error rendering about page:', error);
    res.status(500).render('error', { message: 'Error loading about page' });
  }
};

// Get contact page
exports.getContact = (req, res) => {
  try {
    res.render('contact', {
      title: 'Contact Us',
      user: req.user || null
    });
  } catch (error) {
    console.error('Error rendering contact page:', error);
    res.status(500).render('error', { message: 'Error loading contact page' });
  }
};

// Submit contact form
exports.submitContact = async (req, res) => {
  try {
    const { name, email, phone, subject, message } = req.body;

    if (!name || !email || !phone || !subject || !message) {
      return res.status(400).render('contact', {
        title: 'Contact Us',
        message: 'All fields are required',
        user: req.user || null
      });
    }

    await Contact.create({
      name,
      email,
      phone,
      subject,
      message
    });

    res.status(201).render('contact', {
      title: 'Contact Us',
      message: 'Thank you! We will get back to you soon.',
      user: req.user || null
    });
  } catch (error) {
    console.error('Contact form error:', error);
    res.status(500).render('contact', {
      title: 'Contact Us',
      message: 'An error occurred. Please try again.',
      user: req.user || null
    });
  }
};

// API: Get doctors
exports.getDoctorsAPI = async (req, res) => {
  try {
    const doctors = await User.find({ role: 'doctor', isActive: true }).select('-password');

    res.status(200).json({
      success: true,
      count: doctors.length,
      data: doctors
    });
  } catch (error) {
    console.error('Error fetching doctors:', error);
    res.status(500).json({ success: false, message: 'Error fetching doctors' });
  }
};

// API: Get single doctor
exports.getDoctorAPI = async (req, res) => {
  try {
    const doctor = await User.findById(req.params.id).select('-password');

    if (!doctor || doctor.role !== 'doctor') {
      return res.status(404).json({ success: false, message: 'Doctor not found' });
    }

    res.status(200).json({
      success: true,
      data: doctor
    });
  } catch (error) {
    console.error('Error fetching doctor:', error);
    res.status(500).json({ success: false, message: 'Error fetching doctor' });
  }
};

// API: Get services
exports.getServicesAPI = (req, res) => {
  try {
    const services = [
      { id: 1, name: 'General Consultation', description: 'Comprehensive health checkup and consultation' },
      { id: 2, name: 'Emergency Care', description: '24/7 emergency medical services' },
      { id: 3, name: 'Laboratory Tests', description: 'Advanced diagnostic laboratory services' },
      { id: 4, name: 'Surgery', description: 'Specialized surgical procedures' },
      { id: 5, name: 'Dental Care', description: 'Complete dental and orthodontic services' },
      { id: 6, name: 'Pharmacy', description: 'Full-service pharmacy with prescription fulfillment' }
    ];

    res.status(200).json({
      success: true,
      count: services.length,
      data: services
    });
  } catch (error) {
    console.error('Error fetching services:', error);
    res.status(500).json({ success: false, message: 'Error fetching services' });
  }
};

// Get user dashboard
exports.getDashboard = async (req, res) => {
  try {
    const appointments = await Appointment.find({ patient: req.user._id })
      .sort({ date: -1 })
      .limit(10);

    res.render('dashboard', {
      title: 'Dashboard',
      user: req.user,
      appointments
    });
  } catch (error) {
    console.error('Error rendering dashboard:', error);
    res.status(500).render('error', { message: 'Error loading dashboard' });
  }
};

// Book appointment (Web form)
exports.bookAppointment = async (req, res) => {
  try {
    const { doctorId, date, time, reason } = req.body;

    if (!doctorId || !date || !time || !reason) {
      return res.status(400).json({ success: false, message: 'All fields are required' });
    }

    const doctor = await User.findById(doctorId);
    if (!doctor || doctor.role !== 'doctor') {
      return res.status(404).json({ success: false, message: 'Doctor not found' });
    }

    const appointment = await Appointment.create({
      patient: req.user._id,
      doctor: doctorId,
      date,
      time,
      reason,
      consultationFee: doctor.consultationFee
    });

    res.status(201).json({
      success: true,
      message: 'Appointment booked successfully',
      data: appointment
    });
  } catch (error) {
    console.error('Error booking appointment:', error);
    res.status(500).json({ success: false, message: 'Error booking appointment' });
  }
};

// API: Book appointment
exports.bookAppointmentAPI = async (req, res) => {
  try {
    const { doctorId, date, time, reason } = req.body;

    if (!doctorId || !date || !time || !reason) {
      return res.status(400).json({ success: false, message: 'All fields are required' });
    }

    const doctor = await User.findById(doctorId);
    if (!doctor || doctor.role !== 'doctor') {
      return res.status(404).json({ success: false, message: 'Doctor not found' });
    }

    const appointment = await Appointment.create({
      patient: req.user._id,
      doctor: doctorId,
      date,
      time,
      reason,
      consultationFee: doctor.consultationFee
    });

    res.status(201).json({
      success: true,
      message: 'Appointment booked successfully',
      data: appointment
    });
  } catch (error) {
    console.error('Error booking appointment:', error);
    res.status(500).json({ success: false, message: 'Error booking appointment' });
  }
};

// Get user appointments
exports.getUserAppointments = async (req, res) => {
  try {
    const appointments = await Appointment.find({ patient: req.user._id }).sort({ date: -1 });

    res.status(200).json({
      success: true,
      count: appointments.length,
      data: appointments
    });
  } catch (error) {
    console.error('Error fetching appointments:', error);
    res.status(500).json({ success: false, message: 'Error fetching appointments' });
  }
};

// API: Get user appointments
exports.getUserAppointmentsAPI = async (req, res) => {
  try {
    const appointments = await Appointment.find({ patient: req.user._id }).sort({ date: -1 });

    res.status(200).json({
      success: true,
      count: appointments.length,
      data: appointments
    });
  } catch (error) {
    console.error('Error fetching appointments:', error);
    res.status(500).json({ success: false, message: 'Error fetching appointments' });
  }
};

// API: Get single appointment
exports.getAppointmentAPI = async (req, res) => {
  try {
    const appointment = await Appointment.findById(req.params.id);

    if (!appointment) {
      return res.status(404).json({ success: false, message: 'Appointment not found' });
    }

    if (appointment.patient.toString() !== req.user._id.toString() && req.user.role !== 'doctor' && req.user.role !== 'admin') {
      return res.status(403).json({ success: false, message: 'Not authorized' });
    }

    res.status(200).json({
      success: true,
      data: appointment
    });
  } catch (error) {
    console.error('Error fetching appointment:', error);
    res.status(500).json({ success: false, message: 'Error fetching appointment' });
  }
};

// API: Update appointment
exports.updateAppointmentAPI = async (req, res) => {
  try {
    let appointment = await Appointment.findById(req.params.id);

    if (!appointment) {
      return res.status(404).json({ success: false, message: 'Appointment not found' });
    }

    if (appointment.patient.toString() !== req.user._id.toString() && req.user.role !== 'doctor' && req.user.role !== 'admin') {
      return res.status(403).json({ success: false, message: 'Not authorized' });
    }

    appointment = await Appointment.findByIdAndUpdate(req.params.id, req.body, {
      new: true,
      runValidators: true
    });

    res.status(200).json({
      success: true,
      message: 'Appointment updated successfully',
      data: appointment
    });
  } catch (error) {
    console.error('Error updating appointment:', error);
    res.status(500).json({ success: false, message: 'Error updating appointment' });
  }
};

// API: Delete appointment
exports.deleteAppointmentAPI = async (req, res) => {
  try {
    const appointment = await Appointment.findById(req.params.id);

    if (!appointment) {
      return res.status(404).json({ success: false, message: 'Appointment not found' });
    }

    if (appointment.patient.toString() !== req.user._id.toString() && req.user.role !== 'admin') {
      return res.status(403).json({ success: false, message: 'Not authorized' });
    }

    await Appointment.findByIdAndDelete(req.params.id);

    res.status(200).json({
      success: true,
      message: 'Appointment deleted successfully'
    });
  } catch (error) {
    console.error('Error deleting appointment:', error);
    res.status(500).json({ success: false, message: 'Error deleting appointment' });
  }
};

// API: Submit contact
exports.submitContactAPI = async (req, res) => {
  try {
    const { name, email, phone, subject, message } = req.body;

    if (!name || !email || !phone || !subject || !message) {
      return res.status(400).json({ success: false, message: 'All fields are required' });
    }

    await Contact.create({
      name,
      email,
      phone,
      subject,
      message
    });

    res.status(201).json({
      success: true,
      message: 'Contact message sent successfully'
    });
  } catch (error) {
    console.error('Contact form error:', error);
    res.status(500).json({ success: false, message: 'Error sending contact message' });
  }
};
