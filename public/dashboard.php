<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
Auth::requireLogin();
redirect(dashboard_url());
