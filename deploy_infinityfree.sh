#!/bin/bash

# BloodLink - InfinityFree Deployment Script
# Run this: bash deploy_infinityfree.sh

echo "🩸 BloodLink - InfinityFree Deployment Preparation"
echo "=================================================="

# 1. Create deploy folder
rm -rf deploy_build
mkdir -p deploy_build

echo "📦 Copying Laravel files..."

# Copy all Laravel files except unnecessary ones
rsync -a --exclude='deploy_build' \
         --exclude='.git' \
         --exclude='node_modules' \
         --exclude='.env' \
         --exclude='storage/logs/*.log' \
         --exclude='storage/framework/cache/*' \
         --exclude='storage/framework/sessions/*' \
         --exclude='storage/framework/views/*' \
         --exclude='tests' \
         --exclude='nixpacks.toml' \
         --exclude='Procfile' \
         . deploy_build/

echo "🔄 Moving public/ contents to root (shared hosting setup)..."

# Move public/ contents to root
cp deploy_build/public/index_shared_hosting.php deploy_build/index.php
cp deploy_build/public/.htaccess deploy_build/.htaccess

# Keep build assets
if [ -d "deploy_build/public/build" ]; then
    cp -r deploy_build/public/build deploy_build/build
fi

# Create .env for production
cat > deploy_build/.env << 'EOF'
APP_NAME=BloodLink
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://YOURSITE.infinityfreeapp.com

DB_CONNECTION=mysql
DB_HOST=YOUR_INFINITYFREE_DB_HOST
DB_PORT=3306
DB_DATABASE=YOUR_DATABASE_NAME
DB_USERNAME=YOUR_DB_USERNAME
DB_PASSWORD=YOUR_DB_PASSWORD

SESSION_DRIVER=file
QUEUE_CONNECTION=sync
CACHE_STORE=file

BROADCAST_CONNECTION=pusher
PUSHER_APP_ID=2147308
PUSHER_APP_KEY=e71c8f94729424b60950
PUSHER_APP_SECRET=5558c4c06328ee2d8d0d
PUSHER_APP_CLUSTER=ap2

VITE_PUSHER_APP_KEY=e71c8f94729424b60950
VITE_PUSHER_APP_CLUSTER=ap2

MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@bloodlink.com
MAIL_FROM_NAME=BloodLink
EOF

echo "✅ .env template created - EDIT IT before uploading!"

# Create writable directories
mkdir -p deploy_build/storage/logs
mkdir -p deploy_build/storage/framework/cache
mkdir -p deploy_build/storage/framework/sessions
mkdir -p deploy_build/storage/framework/views
mkdir -p deploy_build/bootstrap/cache

# Create zip
echo "🗜️  Creating deployment zip..."
cd deploy_build
zip -r ../bloodlink_deploy.zip . -x "*.git*"
cd ..

echo ""
echo "✅ Done! bloodlink_deploy.zip created."
echo ""
echo "📋 Next steps:"
echo "  1. Edit deploy_build/.env with your InfinityFree database credentials"
echo "  2. Upload bloodlink_deploy.zip contents to htdocs/ via FTP"
echo "  3. Visit: yourdomain.com/migrate_helper.php?secret=BLOODLINK_DEPLOY_2024&action=key"
echo "  4. Visit: yourdomain.com/migrate_helper.php?secret=BLOODLINK_DEPLOY_2024&action=migrate"
echo "  5. DELETE migrate_helper.php from server!"
echo ""
echo "📁 Deploy folder: ./deploy_build/"
