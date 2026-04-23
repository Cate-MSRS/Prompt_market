<?php
// ===== Prompts API =====
require_once __DIR__ . '/db_config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        $userId = requireAuth();
        $data = getJsonBody();
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $prompt_text = trim($data['prompt_text'] ?? '');
        $instructions = trim($data['instructions'] ?? '');
        $price = floatval($data['price'] ?? 0);
        $model_id = intval($data['model_id'] ?? 0);
        $tagIds = $data['tag_ids'] ?? [];
        $imageDataUrls = $data['image_data_urls'] ?? [];

        if (!$title || !$prompt_text || $price <= 0 || !$model_id)
            jsonResponse(['error' => 'Title, prompt text, valid price, and model are required'], 400);

        // Verify model exists
        $stmt = $conn->prepare("SELECT model_id FROM AI_Models WHERE model_id = ?");
        $stmt->bind_param('i', $model_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) jsonResponse(['error' => 'Invalid model'], 400);

        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO Prompts (seller_id, model_id, title, description, prompt_text, instructions, price, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param('iissssd', $userId, $model_id, $title, $description, $prompt_text, $instructions, $price);
            $stmt->execute();
            $promptId = $stmt->insert_id;

            // Tags
            if (!empty($tagIds)) {
                $stmtTag = $conn->prepare("INSERT IGNORE INTO Prompt_Tags (prompt_id, tag_id) VALUES (?, ?)");
                foreach ($tagIds as $tid) {
                    $tid = intval($tid);
                    $stmtTag->bind_param('ii', $promptId, $tid);
                    $stmtTag->execute();
                }
            }

            // Images (store base64 data URLs or save to file)
            if (!empty($imageDataUrls)) {
                $stmtImg = $conn->prepare("INSERT INTO Prompt_Images (prompt_id, image_url, is_cover) VALUES (?, ?, ?)");
                foreach ($imageDataUrls as $i => $dataUrl) {
                    // Save to file
                    $imgPath = '';
                    if (preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $matches)) {
                        $ext = $matches[1];
                        $imgData = base64_decode(preg_replace('/^data:image\/\w+;base64,/', '', $dataUrl));
                        $filename = 'prompt_' . $promptId . '_' . $i . '_' . time() . '.' . $ext;
                        $filepath = __DIR__ . '/../uploads/' . $filename;
                        file_put_contents($filepath, $imgData);
                        $imgPath = 'uploads/' . $filename;
                    } else {
                        $imgPath = $dataUrl; // fallback
                    }
                    $isCover = ($i === 0) ? 1 : 0;
                    $stmtImg->bind_param('isi', $promptId, $imgPath, $isCover);
                    $stmtImg->execute();
                }
            }

            $conn->commit();
            jsonResponse(['success' => true, 'prompt_id' => $promptId]);
        } catch (Exception $e) {
            $conn->rollback();
            jsonResponse(['error' => 'Failed to create prompt: ' . $e->getMessage()], 500);
        }
        break;

    case 'my_listings':
        $userId = requireAuth();
        $status = $_GET['status'] ?? '';
        $sql = "SELECT p.*, m.name as model_name,
                (SELECT COUNT(*) FROM Transactions t WHERE t.prompt_id = p.prompt_id AND t.status = 'success') as total_sales,
                (SELECT COALESCE(SUM(t.amount),0) FROM Transactions t WHERE t.prompt_id = p.prompt_id AND t.status = 'success') as total_revenue
                FROM Prompts p LEFT JOIN AI_Models m ON p.model_id = m.model_id WHERE p.seller_id = ?";
        if ($status && in_array($status, ['Pending','Approved','Rejected'])) $sql .= " AND p.status = '$status'";
        $sql .= " ORDER BY p.created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $prompts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($prompts as &$p) {
            $p['total_sales'] = intval($p['total_sales']);
            $p['total_revenue'] = floatval($p['total_revenue']);
            $p['price'] = floatval($p['price']);
        }
        jsonResponse($prompts);
        break;

    case 'seller_stats':
        $userId = requireAuth();
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM Prompts WHERE seller_id = ?");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $totalPrompts = $stmt->get_result()->fetch_assoc()['total'];

        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM Prompts WHERE seller_id = ? AND status = 'Approved'");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $approved = $stmt->get_result()->fetch_assoc()['total'];

        $stmt = $conn->prepare("SELECT COUNT(*) as cnt, COALESCE(SUM(t.amount),0) as rev FROM Transactions t JOIN Prompts p ON t.prompt_id = p.prompt_id WHERE p.seller_id = ? AND t.status = 'success'");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        jsonResponse(['totalPrompts' => intval($totalPrompts), 'approvedPrompts' => intval($approved), 'totalSales' => intval($row['cnt']), 'totalRevenue' => floatval($row['rev'])]);
        break;

    case 'detail':
        $promptId = intval($_GET['id'] ?? 0);
        if (!$promptId) jsonResponse(['error' => 'Invalid ID'], 400);

        $stmt = $conn->prepare("SELECT p.*, m.name as model_name, u.username as seller_name FROM Prompts p LEFT JOIN AI_Models m ON p.model_id = m.model_id LEFT JOIN Users u ON p.seller_id = u.user_id WHERE p.prompt_id = ?");
        $stmt->bind_param('i', $promptId);
        $stmt->execute();
        $prompt = $stmt->get_result()->fetch_assoc();
        if (!$prompt) jsonResponse(['error' => 'Prompt not found'], 404);
        $prompt['price'] = floatval($prompt['price']);
        $prompt['purchase_count'] = intval($prompt['purchase_count']);

        // Tags
        $stmt = $conn->prepare("SELECT t.* FROM Tags t JOIN Prompt_Tags pt ON t.tag_id = pt.tag_id WHERE pt.prompt_id = ?");
        $stmt->bind_param('i', $promptId);
        $stmt->execute();
        $prompt['tags'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Images
        $stmt = $conn->prepare("SELECT * FROM Prompt_Images WHERE prompt_id = ? ORDER BY is_cover DESC");
        $stmt->bind_param('i', $promptId);
        $stmt->execute();
        $prompt['images'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Reviews
        $stmt = $conn->prepare("SELECT r.*, u.username as reviewer_name FROM Reviews r LEFT JOIN Users u ON r.reviewer_id = u.user_id WHERE r.prompt_id = ? ORDER BY r.created_at DESC");
        $stmt->bind_param('i', $promptId);
        $stmt->execute();
        $prompt['reviews'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($prompt['reviews'] as &$r) $r['rating'] = intval($r['rating']);

        $prompt['avg_rating'] = 0;
        if (count($prompt['reviews'])) {
            $prompt['avg_rating'] = array_sum(array_column($prompt['reviews'], 'rating')) / count($prompt['reviews']);
        }

        // Check ownership
        $prompt['is_owner'] = false;
        $prompt['is_purchased'] = false;
        if (isset($_SESSION['user_id'])) {
            $prompt['is_owner'] = ($_SESSION['user_id'] == $prompt['seller_id']);
            $stmt = $conn->prepare("SELECT transaction_id FROM Transactions WHERE buyer_id = ? AND prompt_id = ? AND status = 'success' LIMIT 1");
            $stmt->bind_param('ii', $_SESSION['user_id'], $promptId);
            $stmt->execute();
            $prompt['is_purchased'] = $stmt->get_result()->num_rows > 0;
            $prompt['is_admin'] = ($_SESSION['role'] ?? '') === 'admin';
        }

        // Hide prompt_text if not authorized
        if (!$prompt['is_owner'] && !$prompt['is_purchased'] && !($prompt['is_admin'] ?? false)) {
            $prompt['prompt_text'] = null;
        }

        jsonResponse($prompt);
        break;

    case 'search':
        $keyword = trim($_GET['keyword'] ?? '');
        $modelId = intval($_GET['model_id'] ?? 0);
        $tagId = intval($_GET['tag_id'] ?? 0);
        $minPrice = floatval($_GET['min_price'] ?? 0);
        $maxPrice = floatval($_GET['max_price'] ?? 0);

        $sql = "SELECT DISTINCT p.*, m.name as model_name,
                (SELECT AVG(r.rating) FROM Reviews r WHERE r.prompt_id = p.prompt_id) as avg_rating,
                (SELECT COUNT(*) FROM Reviews r WHERE r.prompt_id = p.prompt_id) as review_count
                FROM Prompts p
                LEFT JOIN AI_Models m ON p.model_id = m.model_id
                LEFT JOIN Prompt_Tags pt ON p.prompt_id = pt.prompt_id
                WHERE p.status = 'Approved'";
        $params = [];
        $types = '';

        if ($keyword) { $sql .= " AND (p.title LIKE ? OR p.description LIKE ?)"; $kw = "%$keyword%"; $params[] = &$kw; $params[] = &$kw; $types .= 'ss'; }
        if ($modelId) { $sql .= " AND p.model_id = ?"; $params[] = &$modelId; $types .= 'i'; }
        if ($tagId) { $sql .= " AND pt.tag_id = ?"; $params[] = &$tagId; $types .= 'i'; }
        if ($minPrice > 0) { $sql .= " AND p.price >= ?"; $params[] = &$minPrice; $types .= 'd'; }
        if ($maxPrice > 0) { $sql .= " AND p.price <= ?"; $params[] = &$maxPrice; $types .= 'd'; }

        $sql .= " ORDER BY p.created_at DESC";
        $stmt = $conn->prepare($sql);
        if ($types) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Add tags and images
        foreach ($results as &$p) {
            $p['price'] = floatval($p['price']);
            $p['avg_rating'] = floatval($p['avg_rating'] ?? 0);
            $p['review_count'] = intval($p['review_count'] ?? 0);
            $stT = $conn->prepare("SELECT t.* FROM Tags t JOIN Prompt_Tags pt ON t.tag_id = pt.tag_id WHERE pt.prompt_id = ?");
            $stT->bind_param('i', $p['prompt_id']);
            $stT->execute();
            $p['tags'] = $stT->get_result()->fetch_all(MYSQLI_ASSOC);
            $stI = $conn->prepare("SELECT * FROM Prompt_Images WHERE prompt_id = ? ORDER BY is_cover DESC LIMIT 1");
            $stI->bind_param('i', $p['prompt_id']);
            $stI->execute();
            $p['images'] = $stI->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        jsonResponse($results);
        break;

    case 'pending':
        requireAdmin();
        $stmt = $conn->prepare("SELECT p.*, m.name as model_name, u.username as seller_name FROM Prompts p LEFT JOIN AI_Models m ON p.model_id = m.model_id LEFT JOIN Users u ON p.seller_id = u.user_id WHERE p.status = 'Pending' ORDER BY p.created_at ASC");
        $stmt->execute();
        $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($results as &$p) $p['price'] = floatval($p['price']);
        jsonResponse($results);
        break;

    case 'approve':
        requireAdmin();
        $data = getJsonBody();
        $promptId = intval($data['prompt_id'] ?? 0);
        $stmt = $conn->prepare("SELECT status FROM Prompts WHERE prompt_id = ?");
        $stmt->bind_param('i', $promptId);
        $stmt->execute();
        $p = $stmt->get_result()->fetch_assoc();
        if (!$p) jsonResponse(['error' => 'Prompt not found'], 404);
        if ($p['status'] !== 'Pending') jsonResponse(['error' => 'Prompt already moderated'], 400);
        $stmt = $conn->prepare("UPDATE Prompts SET status = 'Approved', rejection_reason = NULL WHERE prompt_id = ?");
        $stmt->bind_param('i', $promptId);
        $stmt->execute();
        jsonResponse(['success' => true]);
        break;

    case 'reject':
        requireAdmin();
        $data = getJsonBody();
        $promptId = intval($data['prompt_id'] ?? 0);
        $reason = trim($data['rejection_reason'] ?? '');
        if (!$reason) jsonResponse(['error' => 'Rejection reason required'], 400);
        $stmt = $conn->prepare("SELECT status FROM Prompts WHERE prompt_id = ?");
        $stmt->bind_param('i', $promptId);
        $stmt->execute();
        $p = $stmt->get_result()->fetch_assoc();
        if (!$p) jsonResponse(['error' => 'Prompt not found'], 404);
        if ($p['status'] !== 'Pending') jsonResponse(['error' => 'Prompt already moderated'], 400);
        $stmt = $conn->prepare("UPDATE Prompts SET status = 'Rejected', rejection_reason = ? WHERE prompt_id = ?");
        $stmt->bind_param('si', $reason, $promptId);
        $stmt->execute();
        jsonResponse(['success' => true]);
        break;

    default:
        jsonResponse(['error' => 'Invalid action'], 400);
}
?>
