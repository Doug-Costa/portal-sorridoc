#!/bin/bash

# Portal Sorrimed - Production Build Script
# This script prepares the application for production deployment

echo "🚀 Starting Portal Sorrimed Production Build..."

# Set environment to production
export NODE_ENV=production

# Clear caches
echo "🧹 Clearing Laravel caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Install production dependencies
echo "📦 Installing production dependencies..."
npm ci --production

# Clean previous build
echo "🗑️ Cleaning previous build..."
rm -rf public/build
rm -rf public/css
rm -rf public/js

# Build assets for production
echo "🔨 Building assets for production..."
npm run build:prod

# Optimize Composer autoloader
echo "🎵 Optimizing Composer autoloader..."
composer dump-autoload --optimize --no-dev

# Cache configuration for production
echo "💾 Caching configuration for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
echo "🔐 Setting proper permissions..."
chmod -R 755 public/
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/

echo "✅ Production build completed successfully!"
echo "📁 Build files are in: public/build/"
echo "🌐 Application is ready for deployment!"
