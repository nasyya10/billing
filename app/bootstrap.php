<?php
// Load Config
require_once __DIR__ . '/config/config.php';

// Load Libraries
require_once __DIR__ . '/libraries/Core.php';
require_once __DIR__ . '/libraries/Controller.php';
require_once __DIR__ . '/libraries/Database.php';
require_once __DIR__ . '/libraries/MikrotikService.php';
require_once __DIR__ . '/libraries/WhatsappService.php';

// Load Middlewares
require_once __DIR__ . '/middlewares/AuthAdminMiddleware.php';
require_once __DIR__ . '/middlewares/AuthCustomerMiddleware.php';

// Start Session
session_start();
