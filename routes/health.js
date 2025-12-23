const express = require('express');
const router = express.Router();

// JSON health check
router.get('/', (req, res) => {
  res.json({
    status: 'ok',
    uptime: process.uptime(),
    timestamp: Date.now(),
    env: process.env.NODE_ENV || 'development'
  });
});

// Simple text health check for load balancers
router.get('/healthz', (req, res) => {
  res.status(200).send('OK');
});

module.exports = router;
