#!/bin/bash

# HMS - Dual Server Startup Script
# Starts both Node.js (port 3000) and Laravel (port 8000)

echo "🏥 Hospital Management System - Starting both servers..."
echo ""

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Check if Node is installed
if ! command -v node &> /dev/null; then
    echo "❌ Node.js not found. Please install Node.js first."
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP not found. Please install PHP first."
    exit 1
fi

echo -e "${BLUE}1. Starting Node.js Express Server (Port 3000)...${NC}"
npm run dev &
NODE_PID=$!
echo -e "${GREEN}✓ Node.js server started (PID: $NODE_PID)${NC}"
echo ""

sleep 2

echo -e "${BLUE}2. Starting Laravel Development Server (Port 8000)...${NC}"
php artisan serve --port=8000 &
LARAVEL_PID=$!
echo -e "${GREEN}✓ Laravel server started (PID: $LARAVEL_PID)${NC}"
echo ""

echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}✓ Both servers are running!${NC}"
echo -e "${GREEN}========================================${NC}"
echo ""
echo "📍 Node.js API:    http://localhost:3000"
echo "📍 Laravel Web:    http://localhost:8000"
echo ""
echo "Press Ctrl+C to stop both servers"
echo ""

# Handle shutdown
trap "kill $NODE_PID $LARAVEL_PID 2>/dev/null; exit" SIGINT SIGTERM

# Wait for both processes
wait $NODE_PID $LARAVEL_PID
