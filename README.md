# KiwiCommerce Testimonials Module

**Author:** Sachin Kumar 
**Version:** 1.0.0  
**Magento Version:** 2.4.x  
**Date:** October 29, 2025

## Description

This module provides complete testimonial management for Magento 2, with admin panel CRUD, CLI/REST API integration, mass actions, and frontend display.

## Features

- Admin testimonials grid & form with permissions
- Frontend testimonials slider
- Advanced CLI CSV import with progress & validation
- Full REST API for CRUD operations
- CSV sample data included

## Installation

cp -r KiwiCommerce app/code/
php bin/magento module:enable KiwiCommerce_Testimonials
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy -f
php bin/magento cache:flush