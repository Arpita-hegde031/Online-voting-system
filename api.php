<?php
// api.php - ONLY handles AJAX requests and exits.

// 1. Include the functions and session logic
include 'functions.php'; 

// 2. Set header for API response
header('Content-Type: application/json');

// 3. Router logic
if (!isset($_GET['action'])) {
    http_response_code(400);
    echo json_encode(['error' => 'No action specified.']);
    exit; // Crucial to exit here
}

$action = $_GET['action'];

switch ($action) {
    case 'list_files':
        // get_file_list() is now responsible for handling the real file list
        echo json_encode(get_file_list());
        break;
        
    case 'upload_file':
        echo json_encode(handle_file_upload());
        break;
        
    case 'download_file': // <-- NEW ACTION
        // This function handles all headers and exits itself
        handle_file_download(); 
        break;
        
    case 'remove_file': // <-- NEW ACTION
        echo json_encode(handle_file_removal());
        break;
        
    case 'logout':
        session_destroy();
        echo json_encode(['success' => true]);
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown API action.']);
        break;
}

exit;
// NOTE: No closing ?> 