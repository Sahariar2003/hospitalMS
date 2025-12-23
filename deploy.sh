#!/bin/bash

# Hospital Management System Production Deployment Script
# This script automates the deployment process for production

set -e  # Exit on any error

echo "🏥 Starting Hospital Management System Deployment..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if required commands exist
check_requirements() {
    print_status "Checking system requirements..."
    
    if ! command -v php &> /dev/null; then
        print_error "PHP is not installed"
        exit 1
    fi
    
    if ! command -v composer &> /dev/null; then
        print_error "Composer is not installed"
        exit 1
    fi
    
    if ! command -v npm &> /dev/null; then
        print_error "NPM is not installed"
        exit 1
    fi
    
    print_status "All requirements met ✓"
}

# Backup current installation
backup_current() {
    if [ -d "storage/app" ]; then
        print_status "Creating backup of current installation..."
        BACKUP_DIR="backups/$(date +%Y%m%d_%H%M%S)"
        mkdir -p $BACKUP_DIR
        cp -r storage/app $BACKUP_DIR/
        cp -r .env $BACKUP_DIR/ 2>/dev/null || true
        print_status "Backup created at $BACKUP_DIR ✓"
    fi
}

# Install dependencies
install_dependencies() {
    print_status "Installing PHP dependencies..."
    composer install --optimize-autoloader --no-dev --no-interaction
    
    print_status "Installing Node.js dependencies..."
    npm ci --production
    
    print_status "Compiling assets..."
    npm run production
}

# Environment setup
setup_environment() {
    print_status "Setting up environment..."
    
    if [ ! -f ".env" ]; then
        if [ -f ".env.example" ]; then
            cp .env.example .env
            print_warning ".env file created from .env.example. Please configure it."
        else
            print_error ".env.example file not found!"
            exit 1
        fi
    fi
    
    # Generate application key if not exists
    if ! grep -q "APP_KEY=" .env; then
        php artisan key:generate --force
    fi
}

# Database setup
setup_database() {
    print_status "Setting up database..."
    
    # Check if database is configured
    if ! grep -q "DB_DATABASE=" .env; then
        print_error "Database not configured in .env file"
        exit 1
    fi
    
    php artisan migrate:fresh --force
    php artisan db:seed --class=ProductionSeeder --force
}

# Optimize application
optimize_application() {
    print_status "Optimizing application..."
    
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan optimize
    
    # Clear any existing caches first
    php artisan cache:clear
}

# Set permissions
set_permissions() {
    print_status "Setting file permissions..."
    
    chmod -R 755 storage/
    chmod -R 755 bootstrap/cache/
    chmod 600 .env
    
    # Create storage link if not exists
    if [ ! -L "public/storage" ]; then
        php artisan storage:link
    fi
}

# Health check
health_check() {
    print_status "Performing health check..."
    
    # Check if application responds
    if command -v curl &> /dev/null; then
        if curl -f http://localhost/ > /dev/null 2>&1; then
            print_status "Application is responding ✓"
        else
            print_warning "Application may not be responding correctly"
        fi
    fi
    
    # Check Laravel health
    php artisan about
}

# Main deployment function
deploy() {
    print_status "Starting deployment process..."
    
    check_requirements
    backup_current
    install_dependencies
    setup_environment
    setup_database
    set_permissions
    optimize_application
    health_check
    
    print_status "🎉 Deployment completed successfully!"
    print_status "Default login: admin@hospital.com / admin123"
    print_status "Please change the default credentials after first login!"
}

# Handle script arguments
case "${1:-}" in
    "requirements")
        check_requirements
        ;;
    "backup")
        backup_current
        ;;
    "deps")
        install_dependencies
        ;;
    "env")
        setup_environment
        ;;
    "db")
        setup_database
        ;;
    "optimize")
        optimize_application
        ;;
    "permissions")
        set_permissions
        ;;
    "health")
        health_check
        ;;
    "help"|"-h"|"--help")
        echo "Hospital Management System Deployment Script"
        echo ""
        echo "Usage: $0 [command]"
        echo ""
        echo "Commands:"
        echo "  requirements   - Check system requirements"
        echo "  backup        - Backup current installation"
        echo "  deps          - Install dependencies"
        echo "  env           - Setup environment"
        echo "  db            - Setup database"
        echo "  optimize      - Optimize application"
        echo "  permissions   - Set file permissions"
        echo "  health        - Perform health check"
        echo "  help          - Show this help message"
        echo ""
        echo "If no command is provided, full deployment will be performed."
        ;;
    *)
        deploy
        ;;
esac
