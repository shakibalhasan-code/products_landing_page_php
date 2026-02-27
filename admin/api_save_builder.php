<?php
require_once '../inc/db.php';
require_once '../inc/functions.php';
secure_session_start();
header('Content-Type: application/json');

if (!is_admin_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($action === 'preview_state') {
    $_SESSION['preview_layout'] = $input['state'];
    echo json_encode(['success' => true]);
    exit();
}

if ($action === 'publish_v2') {
    $state = $input['state'] ?? [];
    
    // For now, we will store the entire layout in the 'header_banner' section 
    // and mark others as invisible, or we can create a better distribution logic.
    // Ideally, we move to a single row system if the builder is the primary source.
    
    $pdo->beginTransaction();
    try {
        // Clear old sections or archive them? 
        // Let's just update the first one with the full JSON and hide the rest.
        // This is a "destructive" publish towards the new system.
        
        $stmt = $pdo->prepare("UPDATE landing_page_sections SET layout_json = ?, is_visible = 1 WHERE section_name = 'header_banner'");
        $stmt->execute([json_encode($state)]);
        
        $pdo->query("UPDATE landing_page_sections SET is_visible = 0 WHERE section_name != 'header_banner'");
        
        $pdo->commit();
        echo json_encode(['success' => true]);
    } catch (\Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
