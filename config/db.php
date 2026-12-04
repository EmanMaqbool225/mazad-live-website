<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = 'mysql-eman-pro.alwaysdata.net';
$DB_USER = 'eman-pro';
$DB_PASS = '736313293';
$DB_NAME = 'eman-pro_mazad-live_db';

try {
    $pdoRoot = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            wallet_balance DECIMAL(12,2) DEFAULT 50000.00,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS hero_slides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            subtitle TEXT,
            button_text VARCHAR(100) DEFAULT 'ادخل قاعة المزاد',
            button_link VARCHAR(255) DEFAULT 'auctions.php',
            image_path VARCHAR(255) NOT NULL,
            sort_order INT DEFAULT 1,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS auctions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            seller_id INT NULL,
            lot_code VARCHAR(30) NOT NULL UNIQUE,
            title VARCHAR(220) NOT NULL,
            category VARCHAR(100) NOT NULL,
            description TEXT,
            image_url VARCHAR(255) NOT NULL,
            starting_price DECIMAL(12,2) NOT NULL,
            current_price DECIMAL(12,2) NOT NULL,
            min_increment DECIMAL(10,2) DEFAULT 100.00,
            bids_count INT DEFAULT 0,
            highest_bidder_name VARCHAR(150) DEFAULT 'لا توجد مزايدات بعد',
            ends_at DATETIME NOT NULL,
            status ENUM('live', 'ended') DEFAULT 'live',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS bids (
            id INT AUTO_INCREMENT PRIMARY KEY,
            auction_id INT NOT NULL,
            user_id INT NULL,
            bidder_name VARCHAR(150) NOT NULL,
            amount DECIMAL(12,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX (auction_id)
        ) ENGINE=InnoDB;

        CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB;
    ");

    // Default Admin (admin / admin123)
    if ((int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)")
            ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'مدير دار المزادات']);
    }

    // Demo Bidder Account (bidder@mazad.io / demo1234)
    $chkUser = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chkUser->execute(['bidder@mazad.io']);
    $demoUserId = $chkUser->fetchColumn();
    if (!$demoUserId) {
        $pdo->prepare("INSERT INTO users (full_name, email, password_hash, wallet_balance) VALUES (?, ?, ?, ?)")
            ->execute(['طارق العبدالله — مزايد معتمد', 'bidder@mazad.io', password_hash('demo1234', PASSWORD_DEFAULT), 85000.00]);
        $demoUserId = (int)$pdo->lastInsertId();
    }

    // Seed 5 Rich Hero Slides (As requested: more welcoming images!)
    if ((int)$pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn() === 0) {
        $insS = $pdo->prepare("INSERT INTO hero_slides (title, subtitle, button_text, button_link, image_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $slidesSeed = [
            [
                'مزادات حصرية وموثقة للتحف والساعات النادرة',
                'زايد لحظة بلحظة في بيئة شفافة ومؤمنة بالكامل مع عداد تنازلي مباشر وتحديث فوري للأسعار.',
                'تصفح المزادات الحية',
                'auctions.php',
                'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?auto=format&fit=crop&w=1400&q=80',
                1
            ],
            [
                'مقتنيات فاخرة وسيارات كلاسيكية بأعلى معايير الفحص',
                'كل معروض يخضع لتدقيق فني وشهادة أصالة قبل طرحه في قاعة المزايدة الرقمية.',
                'اطرح معروضك للمزاد',
                'create-auction.php',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1400&q=80',
                2
            ],
            [
                'لوحات فنية ومخطوطات نادرة لهواة الاقتناء',
                'انضم إلى نخبة المزايدين وتابع سجل العروض المباشرة بشفافية تامة دون وسطاء.',
                'سجل مزايداتي',
                'my-bids.php',
                'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=1400&q=80',
                3
            ],
            [
                'أجهزة تقنية وإصدارات محدودة لهواة التميز',
                'عروض حصرية تنتهي خلال ساعات — كن صاحب العرض الأعلى قبل إغلاق المزاد.',
                'ادخل المزاد الآن',
                'auctions.php',
                'https://images.unsplash.com/photo-1511370235399-1802cae1d32f?auto=format&fit=crop&w=1400&q=80',
                4
            ],
            [
                'أحجار كريمة ومجوهرات مصاغة يدوياً',
                'تقييمات معتمدة وشحن مؤمّن بالكامل حتى باب منزلك فور ترسية المزاد.',
                'جرّب المزايدة بحساب Demo',
                'login.php?demo=1',
                'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1400&q=80',
                5
            ]
        ];
        foreach ($slidesSeed as $sl) {
            $insS->execute($sl);
        }
    }

    // Seed Live Auctions with Active Countdowns
    if ((int)$pdo->query("SELECT COUNT(*) FROM auctions")->fetchColumn() === 0) {
        $insA = $pdo->prepare("
            INSERT INTO auctions (seller_id, lot_code, title, category, description, image_url, starting_price, current_price, min_increment, bids_count, highest_bidder_name, ends_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? HOUR))
        ");

        $insA->execute([
            $demoUserId, 'LOT-801',
            'ساعة كرونوغراف سويسرية إصدار محدود 1978',
            'ساعات فاخرة',
            'ساعة ميكانيكية أصلية بحالة ممتازة مع العلبة وشهادة الفحص السويسرية المعتمدة.',
            'https://images.unsplash.com/photo-1524592094714-0f0654e20314?auto=format&fit=crop&w=900&q=80',
            8500.00, 12400.00, 250.00, 9, 'فيصل القحطاني', 6
        ]);
        $a1 = (int)$pdo->lastInsertId();

        $insA->execute([
            $demoUserId, 'LOT-802',
            'كاميرا لايكا كلاسيكية عدسة 50mm فائقة النقاء',
            'مقتنيات نادرة',
            'كاميرا فيلمية كلاسيكية لهواة التصوير الاحترافي والاقتناء بحالة نادرة.',
            'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=80',
            4200.00, 6100.00, 200.00, 6, 'نورة الدوسري', 14
        ]);
        $a2 = (int)$pdo->lastInsertId();

        $insA->execute([
            null, 'LOT-803',
            'لوحة زيتية أصلية — غروب الصحراء العربية',
            'فنون ولوحات',
            'عمل فني مرسوم باليد مقاس 120×80 سم مع إطار خشبي فاخر وشهادة توثيق من الفنان.',
            'https://images.unsplash.com/photo-1578301978693-85fa9c0320b9?auto=format&fit=crop&w=900&q=80',
            3000.00, 4750.00, 150.00, 7, 'طارق العبدالله', 22
        ]);
        $a3 = (int)$pdo->lastInsertId();

        $insA->execute([
            null, 'LOT-804',
            'حاسوب محمول مخصص للمصممين بمعالج فائق الأداء',
            'إلكترونيات مميزة',
            'جهاز مفتوح للتجربة فقط مع كامل الملحقات وضمان دولي سارٍ لمدة سنتين.',
            'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=900&q=80',
            5000.00, 6800.00, 200.00, 5, 'سلمان الحربي', 9
        ]);
        $a4 = (int)$pdo->lastInsertId();

        // Seed Bid History
        $insB = $pdo->prepare("INSERT INTO bids (auction_id, user_id, bidder_name, amount, created_at) VALUES (?, ?, ?, ?, DATE_SUB(NOW(), INTERVAL ? MINUTE))");
        $insB->execute([$a1, null, 'فيصل القحطاني', 12400.00, 4]);
        $insB->execute([$a1, $demoUserId, 'طارق العبدالله', 12150.00, 18]);
        $insB->execute([$a1, null, 'خالد المنصور', 11900.00, 42]);
        $insB->execute([$a2, null, 'نورة الدوسري', 6100.00, 11]);
        $insB->execute([$a3, $demoUserId, 'طارق العبدالله', 4750.00, 25]);
    }

    $defaults = [
        'site_name' => 'دار المزاد | منصة المزادات الرقمية المباشرة',
        'hero_badge' => 'مزادات حية وموثقة — تحديث لحظي للعروض والعد التنازلي',
        'slider_interval_ms' => '4000'
    ];
    $setStmt = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setStmt->execute([$k, $v]);
    }

} catch (PDOException $e) {
    die("خطأ في الاتصال بقاعدة البيانات: " . htmlspecialchars($e->getMessage()));
}

function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false ? (string)$val : $default;
}
