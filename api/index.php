<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

$pdo = get_db();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$body = json_decode(file_get_contents('php://input') ?: '{}', true) ?: [];

if ($path === '/api/health') {
    json_response(['ok' => true, 'brand' => SALON_CONTACT['brand']]);
}

if ($path === '/api/salon-data' && $method === 'GET') {
    $hairstyles = $pdo->query('SELECT * FROM hairstyles ORDER BY trending DESC, name ASC')->fetchAll();
    $packages = $pdo->query('SELECT * FROM packages ORDER BY price_lkr ASC')->fetchAll();
    $services = $pdo->query('SELECT * FROM services ORDER BY name ASC')->fetchAll();
    $stylists = $pdo->query('SELECT * FROM stylists ORDER BY experience_years DESC')->fetchAll();
    $slots = $pdo->query('SELECT * FROM time_slots WHERE is_active = 1 ORDER BY id ASC')->fetchAll();

    foreach ($packages as &$p) {
        $p['features'] = json_decode($p['features_json'], true) ?: [];
    }
    foreach ($stylists as &$s) {
        $s['available_slots'] = json_decode($s['available_slots_json'], true) ?: [];
    }

    json_response([
        'hairstyles' => $hairstyles,
        'packages' => $packages,
        'services' => $services,
        'stylists' => $stylists,
        'slots' => $slots,
    ]);
}

if ($path === '/api/availability' && $method === 'GET') {
    $stylistId = trim((string)($_GET['stylist_id'] ?? ''));
    $date = trim((string)($_GET['date'] ?? ''));
    if ($stylistId === '' || $date === '') {
        json_response(['booked_slots' => []]);
    }
    $stmt = $pdo->prepare("SELECT time_slot FROM appointments WHERE stylist_id = ? AND appointment_date = ? AND status IN ('confirmed', 'rescheduled')");
    $stmt->execute([$stylistId, $date]);
    $booked = array_column($stmt->fetchAll(), 'time_slot');
    json_response(['booked_slots' => $booked]);
}

if ($path === '/api/booked-dates' && $method === 'GET') {
    $stylistId = trim((string)($_GET['stylist_id'] ?? ''));
    $today = date('Y-m-d');
    if ($stylistId === '') {
        json_response(['dates' => []]);
    }
    $totalSlots = (int)$pdo->query('SELECT COUNT(*) FROM time_slots WHERE is_active = 1')->fetchColumn();
    $stmt = $pdo->prepare("SELECT appointment_date, COUNT(*) as booked_count FROM appointments WHERE stylist_id = ? AND appointment_date >= ? AND status IN ('confirmed', 'rescheduled') GROUP BY appointment_date");
    $stmt->execute([$stylistId, $today]);
    $rows = $stmt->fetchAll();
    $map = [];
    foreach ($rows as $r) {
        $map[$r['appointment_date']] = [
            'booked' => (int)$r['booked_count'],
            'total' => $totalSlots,
        ];
    }
    json_response(['dates' => $map, 'total_slots' => $totalSlots]);
}

if ($path === '/api/appointments' && $method === 'POST') {
    $customerName = trim((string)($body['customer_name'] ?? ''));
    $customerPhone = trim((string)($body['customer_phone'] ?? ''));
    $customerEmail = trim((string)($body['customer_email'] ?? ''));
    $stylistId = trim((string)($body['stylist_id'] ?? ''));
    $appointmentDate = trim((string)($body['appointment_date'] ?? ''));
    $timeSlot = trim((string)($body['time_slot'] ?? ''));
    $serviceId = trim((string)($body['service_id'] ?? ''));
    $packageId = trim((string)($body['package_id'] ?? ''));
    $hairstyleId = trim((string)($body['hairstyle_id'] ?? ''));
    $hairColor = trim((string)($body['hair_color'] ?? 'Natural Black'));
    $specialRequests = trim((string)($body['special_requests'] ?? ''));

    if ($customerName === '' || $customerPhone === '' || !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
        json_response(['error' => 'Please enter a valid full name, phone number, and email address.'], 422);
    }
    if ($stylistId === '' || $appointmentDate === '' || $timeSlot === '') {
        json_response(['error' => 'Please select a stylist, appointment date, and time slot.'], 422);
    }
    if ($appointmentDate < date('Y-m-d')) {
        json_response(['error' => 'Appointment date cannot be in the past.'], 422);
    }

    $styStmt = $pdo->prepare('SELECT * FROM stylists WHERE id = ?');
    $styStmt->execute([$stylistId]);
    $stylist = $styStmt->fetch();
    if (!$stylist) {
        json_response(['error' => 'Selected stylist was not found.'], 404);
    }

    $totalPrice = 0;
    $totalDuration = 0;
    $serviceName = null;
    $packageName = null;
    $hairstyleName = null;

    if ($packageId !== '') {
        $stmt = $pdo->prepare('SELECT * FROM packages WHERE id = ?');
        $stmt->execute([$packageId]);
        $pkg = $stmt->fetch();
        if ($pkg) {
            $packageName = $pkg['name'];
            $totalPrice += (int)$pkg['price_lkr'];
            $totalDuration += (int)$pkg['duration_min'];
        }
    }

    if ($serviceId !== '') {
        $stmt = $pdo->prepare('SELECT * FROM services WHERE id = ?');
        $stmt->execute([$serviceId]);
        $srv = $stmt->fetch();
        if ($srv) {
            $serviceName = $srv['name'];
            if ($packageId === '') {
                $totalPrice += (int)$srv['price_lkr'];
                $totalDuration += (int)$srv['duration_min'];
            }
        }
    }

    if ($hairstyleId !== '') {
        $stmt = $pdo->prepare('SELECT * FROM hairstyles WHERE id = ?');
        $stmt->execute([$hairstyleId]);
        $hs = $stmt->fetch();
        if ($hs) {
            $hairstyleName = $hs['name'];
            if ($packageId === '' && $serviceId === '') {
                $totalPrice += (int)$hs['price_lkr'];
                $totalDuration += (int)$hs['duration_min'];
            }
        }
    }

    if ($totalPrice === 0) {
        $totalPrice = 1800;
        $totalDuration = 45;
    }

    // Server-side duplicate / conflict prevention
    $conflictStmt = $pdo->prepare("SELECT id FROM appointments WHERE stylist_id = ? AND appointment_date = ? AND time_slot = ? AND status IN ('confirmed', 'rescheduled')");
    $conflictStmt->execute([$stylistId, $appointmentDate, $timeSlot]);
    if ($conflictStmt->fetch()) {
        json_response(['error' => 'This time slot with ' . $stylist['name'] . ' is already booked. Please choose another slot.'], 409);
    }

    $ref = generate_booking_ref();
    $insert = $pdo->prepare('INSERT INTO appointments (reference_code, customer_name, customer_phone, customer_email, service_id, service_name, package_id, package_name, hairstyle_id, hairstyle_name, hair_color, stylist_id, stylist_name, appointment_date, time_slot, total_price_lkr, estimated_duration_min, special_requests, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    try {
        $insert->execute([
            $ref,
            $customerName,
            $customerPhone,
            $customerEmail,
            $serviceId ?: null,
            $serviceName,
            $packageId ?: null,
            $packageName,
            $hairstyleId ?: null,
            $hairstyleName,
            $hairColor ?: null,
            $stylistId,
            $stylist['name'],
            $appointmentDate,
            $timeSlot,
            $totalPrice,
            $totalDuration,
            $specialRequests ?: null,
            'confirmed',
        ]);
    } catch (PDOException $e) {
        json_response(['error' => 'Slot conflict detected. Please select another time slot.'], 409);
    }

    json_response([
        'ok' => true,
        'appointment' => [
            'id' => (int)$pdo->lastInsertId(),
            'reference_code' => $ref,
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'customer_email' => $customerEmail,
            'service_name' => $serviceName,
            'package_name' => $packageName,
            'hairstyle_name' => $hairstyleName,
            'hair_color' => $hairColor,
            'stylist_name' => $stylist['name'],
            'appointment_date' => $appointmentDate,
            'time_slot' => $timeSlot,
            'total_price_lkr' => $totalPrice,
            'estimated_duration_min' => $totalDuration,
            'status' => 'confirmed',
        ],
    ], 201);
}

if ($path === '/api/contact' && $method === 'POST') {
    $name = trim((string)($body['name'] ?? ''));
    $email = trim((string)($body['email'] ?? ''));
    $phone = trim((string)($body['phone'] ?? ''));
    $subject = trim((string)($body['subject'] ?? 'General Inquiry'));
    $message = trim((string)($body['message'] ?? ''));

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        json_response(['error' => 'Please complete your name, valid email, and message.'], 422);
    }

    $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$name, $email, $phone ?: null, $subject, $message]);
    json_response(['ok' => true, 'message' => 'Thank you for reaching out. Our concierge will respond shortly.'], 201);
}

if ($path === '/api/feedback' && $method === 'POST') {
    $name = trim((string)($body['customer_name'] ?? ''));
    $service = trim((string)($body['service_name'] ?? 'General Salon Visit'));
    $rating = max(1, min(5, (int)($body['rating'] ?? 5)));
    $comment = trim((string)($body['comment'] ?? ''));

    if ($name === '' || $comment === '') {
        json_response(['error' => 'Please enter your name and feedback message.'], 422);
    }

    $stmt = $pdo->prepare('INSERT INTO feedbacks (customer_name, service_name, rating, comment, is_sample) VALUES (?, ?, ?, ?, 0)');
    $stmt->execute([$name, $service, $rating, $comment]);
    json_response([
        'ok' => true,
        'feedback' => [
            'id' => (int)$pdo->lastInsertId(),
            'customer_name' => $name,
            'service_name' => $service,
            'rating' => $rating,
            'comment' => $comment,
            'is_sample' => 0,
        ],
    ], 201);
}

if ($path === '/api/admin/login' && $method === 'POST') {
    $email = trim((string)($body['email'] ?? ''));
    $password = (string)($body['password'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) {
        json_response(['error' => 'Invalid email or password.'], 401);
    }
    $_SESSION['admin_user_id'] = $user['id'];
    $_SESSION['admin_name'] = $user['name'];
    $_SESSION['admin_email'] = $user['email'];
    $_SESSION['admin_role'] = $user['role'];
    json_response(['ok' => true, 'user' => ['name' => $user['name'], 'email' => $user['email']]]);
}

if ($path === '/api/admin/logout' && $method === 'POST') {
    session_destroy();
    json_response(['ok' => true]);
}

if ($path === '/api/admin/overview' && $method === 'GET') {
    require_admin_api();
    $appointments = $pdo->query('SELECT * FROM appointments ORDER BY appointment_date DESC, id DESC')->fetchAll();
    $services = $pdo->query('SELECT * FROM services ORDER BY name ASC')->fetchAll();
    $packages = $pdo->query('SELECT * FROM packages ORDER BY price_lkr ASC')->fetchAll();
    $hairstyles = $pdo->query('SELECT * FROM hairstyles ORDER BY name ASC')->fetchAll();
    $stylists = $pdo->query('SELECT * FROM stylists ORDER BY name ASC')->fetchAll();
    $slots = $pdo->query('SELECT * FROM time_slots ORDER BY id ASC')->fetchAll();
    $messages = $pdo->query('SELECT * FROM contact_messages ORDER BY id DESC LIMIT 25')->fetchAll();

    $totalRevenue = (int)$pdo->query("SELECT COALESCE(SUM(total_price_lkr), 0) FROM appointments WHERE status IN ('confirmed', 'completed', 'rescheduled')")->fetchColumn();
    $todayCount = (int)$pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND status != 'cancelled'")->execute([date('Y-m-d')]) ? 0 : 0;
    $stmtToday = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND status != 'cancelled'");
    $stmtToday->execute([date('Y-m-d')]);
    $todayCount = (int)$stmtToday->fetchColumn();

    $stmtMonth = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE substr(appointment_date, 1, 7) = ? AND status != 'cancelled'");
    $stmtMonth->execute([date('Y-m')]);
    $monthCount = (int)$stmtMonth->fetchColumn();

    $customers = $pdo->query("SELECT customer_name, customer_email, customer_phone, COUNT(*) as visits, SUM(total_price_lkr) as spent, MAX(appointment_date) as last_visit FROM appointments GROUP BY customer_email ORDER BY visits DESC")->fetchAll();

    json_response([
        'stats' => [
            'total_revenue_lkr' => $totalRevenue,
            'today_bookings' => $todayCount,
            'month_bookings' => $monthCount,
            'total_appointments' => count($appointments),
        ],
        'appointments' => $appointments,
        'customers' => $customers,
        'services' => $services,
        'packages' => $packages,
        'hairstyles' => $hairstyles,
        'stylists' => $stylists,
        'slots' => $slots,
        'messages' => $messages,
    ]);
}

if (preg_match('#^/api/admin/appointments/(\d+)$#', $path, $m) && $method === 'PATCH') {
    require_admin_api();
    $id = (int)$m[1];
    $status = trim((string)($body['status'] ?? ''));
    $newDate = trim((string)($body['appointment_date'] ?? ''));
    $newSlot = trim((string)($body['time_slot'] ?? ''));

    if (!in_array($status, ['confirmed', 'completed', 'cancelled', 'rescheduled'], true)) {
        json_response(['error' => 'Invalid appointment status.'], 422);
    }

    if ($newDate !== '' && $newSlot !== '') {
        $stmt = $pdo->prepare('UPDATE appointments SET status = ?, appointment_date = ?, time_slot = ? WHERE id = ?');
        $stmt->execute([$status, $newDate, $newSlot, $id]);
    } else {
        $stmt = $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }
    json_response(['ok' => true]);
}

if ($path === '/api/admin/packages' && $method === 'PATCH') {
    require_admin_api();
    $id = trim((string)($body['id'] ?? ''));
    $price = (int)($body['price_lkr'] ?? 0);
    if ($id === '' || $price <= 0) {
        json_response(['error' => 'Valid package ID and price required.'], 422);
    }
    $stmt = $pdo->prepare('UPDATE packages SET price_lkr = ? WHERE id = ?');
    $stmt->execute([$price, $id]);
    json_response(['ok' => true]);
}

if ($path === '/api/admin/services' && $method === 'PATCH') {
    require_admin_api();
    $id = trim((string)($body['id'] ?? ''));
    $price = (int)($body['price_lkr'] ?? 0);
    if ($id === '' || $price <= 0) {
        json_response(['error' => 'Valid service ID and price required.'], 422);
    }
    $stmt = $pdo->prepare('UPDATE services SET price_lkr = ? WHERE id = ?');
    $stmt->execute([$price, $id]);
    json_response(['ok' => true]);
}

if ($path === '/api/admin/slots' && $method === 'PATCH') {
    require_admin_api();
    $id = (int)($body['id'] ?? 0);
    $isActive = !empty($body['is_active']) ? 1 : 0;
    $stmt = $pdo->prepare('UPDATE time_slots SET is_active = ? WHERE id = ?');
    $stmt->execute([$isActive, $id]);
    json_response(['ok' => true]);
}

json_response(['error' => 'Endpoint not found'], 404);
