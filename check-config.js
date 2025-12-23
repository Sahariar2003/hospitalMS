const fs = require('fs');
const path = require('path');

// Configuration Checker
const checkConfig = () => {
  console.log('\n🔍 Checking Hospital Management System Configuration...\n');

  let errors = [];
  let warnings = [];

  // Check .env file
  if (!fs.existsSync(path.join(__dirname, '.env'))) {
    errors.push('❌ .env file not found. Copy .env.example to .env and update values.');
  } else {
    console.log('✅ .env file exists');
  }

  // Check required directories
  const dirs = ['public', 'public/css', 'public/js', 'views', 'routes', 'controllers', 'models', 'middleware', 'config'];
  dirs.forEach(dir => {
    if (!fs.existsSync(path.join(__dirname, dir))) {
      errors.push(`❌ Directory missing: ${dir}`);
    } else {
      console.log(`✅ Directory exists: ${dir}`);
    }
  });

  // Check required files
  const files = [
    'server.js',
    'package.json',
    'routes/web.js',
    'routes/api.js',
    'controllers/authController.js',
    'controllers/appController.js',
    'models/User.js',
    'models/Appointment.js',
    'middleware/auth.js',
    'config/database.js'
  ];

  files.forEach(file => {
    if (!fs.existsSync(path.join(__dirname, file))) {
      errors.push(`❌ File missing: ${file}`);
    } else {
      console.log(`✅ File exists: ${file}`);
    }
  });

  // Check environment variables
  require('dotenv').config();
  if (!process.env.MONGODB_URI) {
    warnings.push('⚠️  MONGODB_URI not set in .env');
  } else {
    console.log('✅ MONGODB_URI configured');
  }

  if (!process.env.JWT_SECRET) {
    warnings.push('⚠️  JWT_SECRET not set in .env (using default)');
  } else {
    console.log('✅ JWT_SECRET configured');
  }

  // Summary
  console.log('\n' + '='.repeat(50));
  if (errors.length === 0 && warnings.length === 0) {
    console.log('✅ All checks passed! System is ready.');
  } else {
    if (errors.length > 0) {
      console.log('\n❌ ERRORS:');
      errors.forEach(err => console.log('  ' + err));
    }
    if (warnings.length > 0) {
      console.log('\n⚠️  WARNINGS:');
      warnings.forEach(warn => console.log('  ' + warn));
    }
  }
  console.log('='.repeat(50) + '\n');

  return errors.length === 0;
};

module.exports = checkConfig;

// Run if executed directly
if (require.main === module) {
  const isValid = checkConfig();
  process.exit(isValid ? 0 : 1);
}
