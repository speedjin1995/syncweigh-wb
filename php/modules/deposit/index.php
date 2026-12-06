<?php
session_start();
require_once '../../db_connect.php';
require_once '../../classes/DepositController.php';

if (!isset($_SESSION['id'])) {
    echo json_encode(['status' => 'failed', 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'history') {
    require_once '../../requires/permissions.php';
    $historyModules = ['CUSTOMER' => 'Customer', 'SUPPLIER' => 'Supplier'];
    $partyType = $_POST['partyType'] ?? '';
    if (!isset($historyModules[$partyType]) || !hasModulePermission('Master Data', $historyModules[$partyType], ['deposit_history'])) {
        echo json_encode(['status' => 'failed', 'message' => 'You do not have permission to do this']);
        exit;
    }
}

$controller = new DepositController($db);

try {
    switch ($action) {
        case 'check': $controller->check(); break;
        case 'history': $controller->history(); break;
        default:
            echo json_encode(['status' => 'failed', 'message' => 'Invalid action']);
    }
} catch (Throwable $e) {
    error_log('deposit/index.php - ' . $e->getMessage());
    echo json_encode(['status' => 'failed', 'message' => 'Something went wrong']);
}
?>
