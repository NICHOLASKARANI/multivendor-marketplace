# Multi-Vendor Marketplace System

A complete multi-vendor e-commerce platform built with Laravel 11 and Livewire.

## Features

- ✅ Vendor Registration & Approval System
- ✅ Product Management with Images
- ✅ Automated Commission System
- ✅ Order Tracking & Management
- ✅ Virtual Wallet & Payout System
- ✅ Ratings & Reviews
- ✅ Admin Dashboard
- ✅ Responsive Design

## Quick Start

```bash
# Clone repository
git clone https://github.com/NICHOLASKARANI/multivendor-marketplace.git

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env file
php artisan migrate --seed

# Create storage link
php artisan storage:link

# Build assets
npm run build

# Start server
php artisan serve