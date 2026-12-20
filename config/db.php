<?php
declare(strict_types=1);

/**
 * Kaveesha Saloon — SQLite Database Connection & Auto-Seeder
 */

function get_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $storageDir = __DIR__ . '/../storage';
    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0775, true);
    }

    $dbPath = $storageDir . '/kaveesha_saloon.sqlite';
    $isNew = !file_exists($dbPath);

    $pdo = new PDO('sqlite:' . $dbPath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec('PRAGMA foreign_keys = ON;');
    $pdo->exec('PRAGMA journal_mode = WAL;');

    init_schema($pdo);
    if ($isNew || (int)$pdo->query('SELECT COUNT(*) FROM hairstyles')->fetchColumn() === 0) {
        seed_database($pdo);
    }

    return $pdo;
}

function init_schema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'admin',
            created_at TEXT NOT NULL DEFAULT (datetime('now'))
        );

        CREATE TABLE IF NOT EXISTS hairstyles (
            id TEXT PRIMARY KEY,
            name TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            gender TEXT NOT NULL CHECK (gender IN ('men', 'women')),
            length TEXT NOT NULL CHECK (length IN ('short', 'medium', 'long')),
            trending INTEGER NOT NULL DEFAULT 0,
            price_lkr INTEGER NOT NULL,
            duration_min INTEGER NOT NULL,
            description TEXT NOT NULL,
            image TEXT NOT NULL,
            face_shapes TEXT NOT NULL,
            maintenance TEXT NOT NULL,
            preset_3d TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS packages (
            id TEXT PRIMARY KEY,
            name TEXT NOT NULL,
            price_lkr INTEGER NOT NULL,
            duration_min INTEGER NOT NULL,
            popular INTEGER NOT NULL DEFAULT 0,
            includes_haircut INTEGER NOT NULL DEFAULT 1,
            compatible_gender TEXT NOT NULL DEFAULT 'all',
            image TEXT NOT NULL,
            description TEXT NOT NULL,
            features_json TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS services (
            id TEXT PRIMARY KEY,
            name TEXT NOT NULL,
            category TEXT NOT NULL,
            price_lkr INTEGER NOT NULL,
            duration_min INTEGER NOT NULL,
            description TEXT NOT NULL,
            image TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS stylists (
            id TEXT PRIMARY KEY,
            name TEXT NOT NULL,
            role TEXT NOT NULL,
            specialisation TEXT NOT NULL,
            experience_years INTEGER NOT NULL,
            available_slots_json TEXT NOT NULL,
            image TEXT NOT NULL,
            bio TEXT NOT NULL,
            is_demo INTEGER NOT NULL DEFAULT 1
        );

        CREATE TABLE IF NOT EXISTS time_slots (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slot_label TEXT NOT NULL UNIQUE,
            is_active INTEGER NOT NULL DEFAULT 1
        );

        CREATE TABLE IF NOT EXISTS appointments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            reference_code TEXT NOT NULL UNIQUE,
            customer_name TEXT NOT NULL,
            customer_phone TEXT NOT NULL,
            customer_email TEXT NOT NULL,
            service_id TEXT NULL,
            service_name TEXT NULL,
            package_id TEXT NULL,
            package_name TEXT NULL,
            hairstyle_id TEXT NULL,
            hairstyle_name TEXT NULL,
            hair_color TEXT NULL,
            stylist_id TEXT NOT NULL,
            stylist_name TEXT NOT NULL,
            appointment_date TEXT NOT NULL,
            time_slot TEXT NOT NULL,
            total_price_lkr INTEGER NOT NULL,
            estimated_duration_min INTEGER NOT NULL,
            special_requests TEXT NULL,
            status TEXT NOT NULL DEFAULT 'confirmed' CHECK (status IN ('confirmed', 'completed', 'cancelled', 'rescheduled')),
            created_at TEXT NOT NULL DEFAULT (datetime('now'))
        );

        CREATE UNIQUE INDEX IF NOT EXISTS idx_unique_active_booking
        ON appointments (stylist_id, appointment_date, time_slot)
        WHERE status IN ('confirmed', 'rescheduled');

        CREATE TABLE IF NOT EXISTS contact_messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            phone TEXT NULL,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT (datetime('now'))
        );

        CREATE TABLE IF NOT EXISTS feedbacks (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            customer_name TEXT NOT NULL,
            service_name TEXT NOT NULL,
            rating INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
            comment TEXT NOT NULL,
            is_sample INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL DEFAULT (datetime('now'))
        );
    ");
}

function seed_database(PDO $pdo): void
{
    // Admin account: admin@aureliasalon.lk / Aurelia@2026
    $adminStmt = $pdo->prepare('INSERT OR IGNORE INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
    $adminStmt->execute([
        'Aurelia Admin',
        'admin@aureliasalon.lk',
        password_hash('Aurelia@2026', PASSWORD_DEFAULT),
        'admin',
    ]);

    $hairstyles = [
        ['hs-low-taper-fade', 'Low Taper Fade', 'low-taper-fade', 'men', 'short', 1, 1800, 40, 'Clean temple and neckline taper with natural crown volume for effortless daily refinement.', '/assets/images/mens-cut.png', 'oval,square,diamond', 'Low', 'low-taper-fade'],
        ['hs-textured-crop', 'Textured Crop', 'textured-crop', 'men', 'short', 1, 1900, 40, 'Choppy layered top with a crisp tapered perimeter and natural matte movement.', '/assets/images/style-textured-crop.jpg', 'oval,round,oblong', 'Low', 'textured-crop'],
        ['hs-french-crop', 'French Crop', 'french-crop', 'men', 'short', 0, 1700, 35, 'Structured forward-swept fringe paired with tightly blended sides for a sharp European silhouette.', '/assets/images/style-textured-crop.jpg', 'oval,oblong,heart', 'Low', 'french-crop'],
        ['hs-mid-fade', 'Mid Fade', 'mid-fade', 'men', 'short', 1, 1850, 40, 'Balanced mid-level skin gradient transitioning smoothly into versatile top length.', '/assets/images/mens-cut.png', 'round,square,oval', 'Medium', 'mid-fade'],
        ['hs-modern-pompadour', 'Modern Pompadour', 'modern-pompadour', 'men', 'medium', 1, 2400, 50, 'Elevated sculpted front volume with tapered sides for a bold, executive finish.', '/assets/images/style-pompadour.jpg', 'round,oval,heart', 'High', 'modern-pompadour'],
        ['hs-classic-side-part', 'Classic Side Part', 'classic-side-part', 'men', 'medium', 0, 1750, 40, 'Timeless gentlemanly parting with precision scissor layering and natural shine.', '/assets/images/style-pompadour.jpg', 'square,oval,diamond', 'Medium', 'classic-side-part'],
        ['hs-buzz-cut', 'Buzz Cut', 'buzz-cut', 'men', 'short', 0, 1200, 25, 'Minimalist uniform clipper cut with razor-sharp hairline detailing.', '/assets/images/model-male.jpg', 'oval,square', 'Low', 'buzz-cut'],
        ['hs-curly-fade', 'Curly Fade', 'curly-fade', 'men', 'short', 1, 2100, 45, 'Defined natural curls on top contrasted against a seamless skin-tapered fade.', '/assets/images/style-curly-fade.jpg', 'oval,round,diamond', 'Medium', 'curly-fade'],
        ['hs-layered-haircut', 'Layered Haircut', 'layered-haircut', 'women', 'long', 1, 3200, 60, 'Soft cascading layers engineered to add lightness, bounce, and effortless movement.', '/assets/images/womens-cut.png', 'oval,round,square', 'Medium', 'layered-haircut'],
        ['hs-butterfly-cut', 'Butterfly Cut', 'butterfly-cut', 'women', 'long', 1, 3800, 70, 'Face-framing feathered layers paired with voluminous sweeping lengths.', '/assets/images/style-butterfly.jpg', 'oval,heart,oblong', 'Medium', 'butterfly-cut'],
        ['hs-bob-cut', 'Bob Cut', 'bob-cut', 'women', 'short', 1, 2900, 55, 'Chic jawline-skimming precision bob with sleek modern proportions.', '/assets/images/style-bob.jpg', 'oval,heart,oblong', 'Medium', 'bob-cut'],
        ['hs-wolf-cut', 'Wolf Cut', 'wolf-cut', 'women', 'medium', 1, 3500, 65, 'Edgy shaggy crown layers blended into wispy, textured collarbone-length ends.', '/assets/images/style-wolf.jpg', 'oval,diamond,heart', 'Medium', 'wolf-cut'],
        ['hs-curtain-bangs', 'Curtain Bangs', 'curtain-bangs', 'women', 'medium', 0, 2600, 45, 'Soft centre-parted fringe that frames the cheekbones and blends into long layers.', '/assets/images/style-wolf.jpg', 'round,square,oblong', 'Medium', 'curtain-bangs'],
        ['hs-long-layers', 'Long Layers', 'long-layers', 'women', 'long', 0, 3400, 65, 'Glossy, elongated salon layers that preserve length while maximizing natural flow.', '/assets/images/style-butterfly.jpg', 'oval,round,square', 'Low', 'long-layers'],
    ];

    $hsStmt = $pdo->prepare('INSERT OR IGNORE INTO hairstyles (id, name, slug, gender, length, trending, price_lkr, duration_min, description, image, face_shapes, maintenance, preset_3d) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($hairstyles as $hs) {
        $hsStmt->execute($hs);
    }

    $packages = [
        ['pkg-classic', 'Classic Grooming', 1500, 45, 0, 1, 'men', '/assets/images/mens-cut.png', 'Essential precision grooming designed for crisp everyday confidence.', json_encode(['Professional haircut', 'Hair wash', 'Basic styling', 'Finishing treatment'])],
        ['pkg-premium', 'Premium Grooming', 2500, 65, 1, 1, 'men', '/assets/images/mens-cut.png', 'Our signature grooming ritual combining precision fade work, beard sculpting, and nourishing care.', json_encode(['Premium haircut', 'Beard styling', 'Hair wash', 'Professional styling', 'Hair treatment'])],
        ['pkg-luxury', 'Luxury Experience', 4500, 95, 0, 1, 'men', '/assets/images/about-salon.png', 'Complete head-to-toe executive indulgence with personal style consultation and scalp therapy.', json_encode(['Personal style consultation', 'Premium haircut', 'Beard grooming', 'Deep hair treatment', 'Scalp massage', 'Professional styling'])],
        ['pkg-beauty', 'Beauty Transformation', 6500, 120, 0, 1, 'women', '/assets/images/womens-cut.png', 'Tailored women’s signature transformation with precision layering, restorative mask, and luxury blowout.', json_encode(['Personal consultation', "Professional women's haircut", 'Hair treatment', 'Blow-dry', 'Premium styling'])],
    ];

    $pkgStmt = $pdo->prepare('INSERT OR IGNORE INTO packages (id, name, price_lkr, duration_min, popular, includes_haircut, compatible_gender, image, description, features_json) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($packages as $pkg) {
        $pkgStmt->execute($pkg);
    }

    $services = [
        ['srv-mens-haircut', "Men's Haircuts", 'Haircuts', 1500, 40, 'Precision fades, scissor crops, and tailored gentleman cuts finished with matte or gloss styling.', '/assets/images/mens-cut.png'],
        ['srv-womens-haircut', "Women's Haircuts", 'Haircuts', 2800, 60, 'Customised layers, bobs, butterfly cuts, and face-framing silhouettes crafted for movement.', '/assets/images/womens-cut.png'],
        ['srv-hair-colouring', 'Hair Colouring', 'Colour', 5500, 120, 'Ammonia-free glosses, balayage, rich brunettes, copper tones, and dimensional highlights.', '/assets/images/womens-cut.png'],
        ['srv-beard-grooming', 'Beard Grooming', 'Grooming', 1000, 30, 'Hot-towel razor line-up, beard shaping, and conditioning beard oil ritual.', '/assets/images/mens-cut.png'],
        ['srv-hair-treatments', 'Hair Treatments', 'Care', 3500, 50, 'Deep keratin repair, hydration masks, and bond-building rituals for silky strength.', '/assets/images/about-salon.png'],
        ['srv-facial-treatments', 'Facial Treatments', 'Skin', 4200, 60, 'Purifying and brightening spa facials tailored to restore radiance and calm skin.', '/assets/images/about-salon.png'],
        ['srv-bridal-dressing', 'Bridal Dressing', 'Bridal', 25000, 180, 'Bespoke bridal hair artistry, saree/veil pinning, and luminous long-wear editorial finish.', '/assets/images/womens-cut.png'],
        ['srv-hair-straightening', 'Hair Straightening', 'Texture', 12000, 150, 'Sleek keratin smoothing and frizz-control straightening for mirror-like shine.', '/assets/images/womens-cut.png'],
        ['srv-hair-styling', 'Hair Styling', 'Styling', 2200, 45, 'Red-carpet blowouts, soft waves, and event-ready sculpted updos.', '/assets/images/womens-cut.png'],
        ['srv-scalp-treatments', 'Scalp Treatments', 'Care', 3000, 45, 'Detoxifying scalp exfoliation, steam therapy, and circulation-boosting massage.', '/assets/images/about-salon.png'],
    ];

    $srvStmt = $pdo->prepare('INSERT OR IGNORE INTO services (id, name, category, price_lkr, duration_min, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)');
    foreach ($services as $srv) {
        $srvStmt->execute($srv);
    }

    $stylists = [
        ['sty-kaveesha', 'Kavindi Perera (Demo Profile)', 'Creative Director & Master Stylist', "Precision Women's Cuts, Butterfly Layers & Bridal Artistry", 9, json_encode(['09:30 AM', '11:00 AM', '02:00 PM', '04:30 PM']), '/assets/images/about-salon.png', 'NVQ Level 4 Hairdressing · London Academy Diploma in Precision Hair Design', 1],
        ['sty-kavindu', 'Kavindu Silva (Demo Profile)', 'Senior Barber & Fade Specialist', 'Low Taper Fades, Textured Crops & Beard Sculpting', 7, json_encode(['09:30 AM', '10:30 AM', '01:00 PM', '03:30 PM', '05:30 PM']), '/assets/images/stylist-kavindu.jpg', 'Certified Master Barbering & Skin-Fade Academy · Men’s Grooming Specialist', 1],
        ['sty-nethmi', 'Nethmi Fernando (Demo Profile)', 'Colour & Texture Director', 'Balayage, Copper & Burgundy Glosses, Keratin Smoothing', 6, json_encode(['10:00 AM', '12:00 PM', '02:30 PM', '05:00 PM']), '/assets/images/stylist-nethmi.jpg', 'International Colourist Certification · Keratin & Bond-Repair Diploma', 1],
        ['sty-shehan', 'Shehan Jayawardena (Demo Profile)', 'Grooming & Scalp Therapist', 'Classic Side Parts, Pompadours & Deep Scalp Rituals', 5, json_encode(['09:30 AM', '11:30 AM', '03:00 PM', '06:00 PM']), '/assets/images/stylist-shehan.jpg', 'Trichology & Scalp Therapy Certificate · Classic Scissor & Razor Craft', 1],
    ];

    $styStmt = $pdo->prepare('INSERT OR IGNORE INTO stylists (id, name, role, specialisation, experience_years, available_slots_json, image, bio, is_demo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($stylists as $sty) {
        $styStmt->execute($sty);
    }

    $slots = ['09:30 AM', '10:30 AM', '11:30 AM', '01:00 PM', '02:30 PM', '04:00 PM', '05:30 PM', '07:00 PM'];
    $slotStmt = $pdo->prepare('INSERT OR IGNORE INTO time_slots (slot_label, is_active) VALUES (?, 1)');
    foreach ($slots as $slot) {
        $slotStmt->execute([$slot]);
    }

    // Seed sample appointments for demo dashboard
    $today = date('Y-m-d');
    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    $sampleAppointments = [
        ['KAV-8492A1', 'Dilshan Rajapaksa', '+94 77 123 4567', 'dilshan@example.com', 'srv-mens-haircut', "Men's Haircuts", 'pkg-premium', 'Premium Grooming', 'hs-low-taper-fade', 'Low Taper Fade', 'Natural Black', 'sty-kavindu', 'Kavindu Silva (Demo Profile)', $today, '10:30 AM', 2500, 65, 'Keep crown slightly textured', 'confirmed'],
        ['KAV-3910B4', 'Amaya Wickramasinghe', '+94 71 987 6543', 'amaya@example.com', 'srv-womens-haircut', "Women's Haircuts", 'pkg-beauty', 'Beauty Transformation', 'hs-butterfly-cut', 'Butterfly Cut', 'Dark Brown', 'sty-kaveesha', 'Kavindi Perera (Demo Profile)', $tomorrow, '02:30 PM', 6500, 120, 'Soft curtain framing', 'confirmed'],
    ];
    $appStmt = $pdo->prepare('INSERT OR IGNORE INTO appointments (reference_code, customer_name, customer_phone, customer_email, service_id, service_name, package_id, package_name, hairstyle_id, hairstyle_name, hair_color, stylist_id, stylist_name, appointment_date, time_slot, total_price_lkr, estimated_duration_min, special_requests, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($sampleAppointments as $app) {
        $appStmt->execute($app);
    }
}
