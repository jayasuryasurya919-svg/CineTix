#!/bin/bash

# 🚀 EVENTIX DEPLOYMENT SCRIPT

echo "=========================================="
echo "🎭 EVENTIX DEPLOYMENT SCRIPT"
echo "=========================================="

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print status
print_status() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

# Check if running as root
if [ "$EUID" -eq 0 ]; then 
    print_error "Jangan jalankan sebagai root!"
    exit 1
fi

echo ""
echo "📋 Step 1: Checking Requirements..."
echo "------------------------------------------"

# Check PHP version
PHP_VERSION=$(php -v | head -n 1 | cut -d " " -f 2 | cut -d "." -f 1,2)
if (( $(echo "$PHP_VERSION >= 8.1" | bc -l) )); then
    print_status "PHP version: $PHP_VERSION"
else
    print_error "PHP version harus >= 8.1 (current: $PHP_VERSION)"
    exit 1
fi

# Check Composer
if command -v composer &> /dev/null; then
    print_status "Composer terinstall"
else
    print_error "Composer tidak ditemukan!"
    exit 1
fi

# Check Node.js
if command -v node &> /dev/null; then
    NODE_VERSION=$(node -v | cut -d "v" -f 2)
    print_status "Node.js version: $NODE_VERSION"
else
    print_warning "Node.js tidak ditemukan (skip build assets)"
fi

echo ""
echo "📦 Step 2: Installing Dependencies..."
echo "------------------------------------------"

# Install PHP dependencies
composer install --no-dev --optimize-autoloader --no-interaction
if [ $? -eq 0 ]; then
    print_status "PHP dependencies installed"
else
    print_error "Gagal install PHP dependencies"
    exit 1
fi

# Install Node.js dependencies (if package.json exists)
if [ -f "package.json" ] && command -v npm &> /dev/null; then
    npm ci --production
    if [ $? -eq 0 ]; then
        print_status "Node.js dependencies installed"
        
        # Build assets
        npm run build
        if [ $? -eq 0 ]; then
            print_status "Assets built successfully"
        else
            print_warning "Gagal build assets"
        fi
    else
        print_warning "Gagal install Node.js dependencies"
    fi
fi

echo ""
echo "🔧 Step 3: Environment Setup..."
echo "------------------------------------------"

# Check if .env exists
if [ ! -f ".env" ]; then
    if [ -f ".env.example" ]; then
        cp .env.example .env
        print_warning "File .env dibuat dari .env.example"
        print_warning "⚠️  JANGAN LUPA: Edit .env dan isi konfigurasi yang diperlukan!"
    else
        print_error "File .env tidak ditemukan!"
        exit 1
    fi
else
    print_status "File .env sudah ada"
fi

# Generate APP_KEY if not set
if grep -q "APP_KEY=" .env && ! grep -q "APP_KEY=$" .env; then
    print_status "APP_KEY sudah di-set"
else
    php artisan key:generate
    print_status "APP_KEY generated"
fi

echo ""
echo "🗄️  Step 4: Database Setup..."
echo "------------------------------------------"

# Run migrations
php artisan migrate --force
if [ $? -eq 0 ]; then
    print_status "Migrations completed"
else
    print_error "Gagal menjalankan migrations"
    exit 1
fi

# Run seeders (optional)
read -p "Jalankan database seeders? (y/N): " run_seeders
if [[ $run_seeders =~ ^[Yy]$ ]]; then
    php artisan db:seed --force
    if [ $? -eq 0 ]; then
        print_status "Seeders completed"
    else
        print_warning "Gagal menjalankan seeders"
    fi
fi

echo ""
echo "⚡ Step 5: Optimization..."
echo "------------------------------------------"

# Clear all cache
php artisan optimize:clear
print_status "Cache cleared"

# Cache configuration
php artisan config:cache
print_status "Config cached"

# Cache routes
php artisan route:cache
print_status "Routes cached"

# Cache views
php artisan view:cache
print_status "Views cached"

# Cache events
php artisan event:cache
print_status "Events cached"

echo ""
echo "🔒 Step 6: Security Setup..."
echo "------------------------------------------"

# Set proper permissions
chmod -R 755 storage bootstrap/cache
print_status "Permissions set (755)"

# Create storage link if not exists
if [ ! -L "public/storage" ]; then
    php artisan storage:link
    print_status "Storage link created"
else
    print_status "Storage link already exists"
fi

echo ""
echo "🧪 Step 7: Testing..."
echo "------------------------------------------"

# Run unit tests
php artisan test --testsuite=Unit
if [ $? -eq 0 ]; then
    print_status "Unit tests passed"
else
    print_warning "Beberapa unit tests gagal"
fi

echo ""
echo "📊 Step 8: Health Check..."
echo "------------------------------------------"

# Check if application is responding
php artisan route:list > /dev/null 2>&1
if [ $? -eq 0 ]; then
    print_status "Application routes valid"
else
    print_error "Application routes error"
fi

# Check storage permissions
if [ -w "storage/logs" ]; then
    print_status "Storage writable"
else
    print_error "Storage tidak writable!"
fi

echo ""
echo "=========================================="
echo "🎉 DEPLOYMENT SELESAI!"
echo "=========================================="
echo ""
echo "📋 Next Steps:"
echo "   1. Konfigurasi web server (Apache/Nginx)"
echo "   2. Setup SSL certificate (Let's Encrypt)"
echo "   3. Konfigurasi queue worker (php artisan queue:work)"
echo "   4. Setup cron job untuk scheduler"
echo "   5. Konfigurasi monitoring"
echo ""
echo "🌐 Akses aplikasi di: $(grep APP_URL .env | cut -d '=' -f 2)"
echo ""
echo "⚠️  Jangan lupa:"
echo "   - Set APP_DEBUG=false di production"
echo "   - Konfigurasi mail server"
echo "   - Setup Redis/Memcached untuk cache"
echo "   - Konfigurasi backup database"
echo ""
