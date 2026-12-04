<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

// Real-time AJAX Polling for Live Auction Room
if ($method === 'GET' && ($_GET['action'] ?? '') === 'poll') {
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT current_price, min_increment, bids_count, highest_bidder_name FROM auctions WHERE id = ?");
    $stmt->execute([$id]);
    $auc = $stmt->fetch();

    $bStmt = $pdo->prepare("SELECT bidder_name, amount, created_at FROM bids WHERE auction_id = ? ORDER BY amount DESC, id DESC LIMIT 12");
    $bStmt->execute([$id]);
    $bids = $bStmt->fetchAll();

    echo json_encode([
        'success' => true,
        'auction' => $auc,
        'min_next' => $auc ? ((float)$auc['current_price'] + (float)$auc['min_increment']) : 0,
        'bids' => $bids
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $action = $input['action'] ?? '';
    $userId = $_SESSION['user_id'] ?? null;

    if ($action === 'bid') {
        $auctionId  = (int)($input['auction_id'] ?? 0);
        $bidderName = trim($input['bidder_name'] ?? '');
        $amount     = (float)($input['amount'] ?? 0);

        if ($auctionId <= 0 || $bidderName === '' || $amount <= 0) {
            echo json_encode(['success' => false, 'message' => 'يرجى إدخال اسم المزايد وقيمة العرض.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("SELECT current_price, min_increment, ends_at, status FROM auctions WHERE id = ? FOR UPDATE");
            $stmt->execute([$auctionId]);
            $auc = $stmt->fetch();

            if (!$auc || $auc['status'] !== 'live' || strtotime($auc['ends_at']) < time()) {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => 'عذراً، انتهى وقت هذا المزاد.'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $minRequired = (float)$auc['current_price'] + (float)$auc['min_increment'];
            if ($amount < $minRequired) {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => "يجب أن لا يقل عرضك عن {$minRequired} ر.س."], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $pdo->prepare("INSERT INTO bids (auction_id, user_id, bidder_name, amount) VALUES (?, ?, ?, ?)")
                ->execute([$auctionId, $userId, $bidderName, $amount]);

            $pdo->prepare("UPDATE auctions SET current_price = ?, bids_count = bids_count + 1, highest_bidder_name = ? WHERE id = ?")
                ->execute([$amount, $bidderName, $auctionId]);

            $pdo->commit();
            echo json_encode(['success' => true]);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء تسجيل المزايدة.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    if ($action === 'create') {
        $title    = trim($input['title'] ?? '');
        $cat      = trim($input['category'] ?? 'مقتنيات نادرة');
        $hours    = max(1, (int)($input['duration_hours'] ?? 24));
        $startP   = (float)($input['starting_price'] ?? 500);
        $minInc   = max(10, (float)($input['min_increment'] ?? 100));
        $imgUrl   = trim($input['image_url'] ?? '');
        $desc     = trim($input['description'] ?? '');

        if ($title === '' || $imgUrl === '') {
            echo json_encode(['success' => false, 'message' => 'يرجى إدخال عنوان المعروض ورابط الصورة.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $lotCode = 'LOT-' . random_int(810, 999);
        $ins = $pdo->prepare("
            INSERT INTO auctions (seller_id, lot_code, title, category, description, image_url, starting_price, current_price, min_increment, ends_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? HOUR))
        ");
        $ins->execute([$userId, $lotCode, $title, $cat, $desc, $imgUrl, $startP, $startP, $minInc, $hours]);
        echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
        exit;
    }
}
