<?php
define('DB_HOST', getenv('TAILORING_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('TAILORING_DB_NAME') ?: 'onlinetailoringservicesystem');
define('DB_USER', getenv('TAILORING_DB_USER') ?: 'root');
define('DB_PASS', getenv('TAILORING_DB_PASS') ?: '');
define('BASE_URL', '/OnlineTailoringServiceSystem/public/');
define('BUSINESS_NAME', getenv('TAILORING_BUSINESS_NAME') ?: 'Online Tailoring System');
define('BUSINESS_EMAIL', getenv('TAILORING_BUSINESS_EMAIL') ?: 'support@tailoring.com');
define('BUSINESS_PHONE', getenv('TAILORING_BUSINESS_PHONE') ?: '+250 788456630');
define('BUSINESS_ADDRESS', getenv('TAILORING_BUSINESS_ADDRESS') ?: 'NYAMATA-BUGESERA');
define('BUSINESS_WORKING_HOURS', getenv('TAILORING_BUSINESS_WORKING_HOURS') ?: 'Mon - Sat: 7:00 AM - 7:00 PM');
define('BUSINESS_WHATSAPP_URL', getenv('TAILORING_BUSINESS_WHATSAPP_URL') ?: 'https://wa.me/250788456630');