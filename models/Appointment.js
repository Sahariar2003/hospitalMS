const mongoose = require('mongoose');

const appointmentSchema = new mongoose.Schema(
  {
    patient: {
      type: mongoose.Schema.Types.ObjectId,
      ref: 'User',
      required: [true, 'Appointment must have a patient']
    },
    doctor: {
      type: mongoose.Schema.Types.ObjectId,
      ref: 'User',
      required: [true, 'Appointment must have a doctor']
    },
    date: {
      type: Date,
      required: [true, 'Please provide an appointment date']
    },
    time: {
      type: String,
      required: [true, 'Please provide an appointment time'],
      match: [/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/, 'Please provide a valid time format (HH:MM)']
    },
    reason: {
      type: String,
      required: [true, 'Please provide reason for appointment'],
      maxlength: [500, 'Reason cannot be more than 500 characters']
    },
    status: {
      type: String,
      enum: ['pending', 'confirmed', 'completed', 'cancelled'],
      default: 'pending'
    },
    notes: {
      type: String,
      maxlength: [1000, 'Notes cannot be more than 1000 characters']
    },
    prescription: {
      type: String,
      maxlength: [2000, 'Prescription cannot be more than 2000 characters']
    },
    consultationFee: {
      type: Number,
      default: 0
    },
    paymentStatus: {
      type: String,
      enum: ['pending', 'completed', 'refunded'],
      default: 'pending'
    }
  },
  { timestamps: true }
);

// Populate user references
appointmentSchema.pre(/^find/, function(next) {
  this.populate('patient', 'firstName lastName email phone profileImage');
  this.populate('doctor', 'firstName lastName specialization profileImage consultationFee');
  next();
});

module.exports = mongoose.model('Appointment', appointmentSchema);
