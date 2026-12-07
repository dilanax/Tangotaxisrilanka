<?php
require_once __DIR__ . '/../../config/db.php';
if (!isLoggedIn() || !isAdmin()) redirect('/public/login.php');
