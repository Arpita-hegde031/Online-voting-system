<?php
// functions.php - Contains shared helpers, NO ROUTER LOGIC

// CRITICAL: Session must be started safely once.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- CONSTANTS & FILE PATHS ---
define('USER_FILE', 'users.json');
define('UPLOAD_DIR', 'uploads/');

// Ensure the upload directory exists
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

// --- CORE USER FUNCTIONS ---

function load_users() {
    if (!file_exists(USER_FILE)) {
        return [];
    }
    $data = file_get_contents(USER_FILE);
    // Use json_decode with true to get an associative array
    return json_decode($data, true) ?: [];
}

function save_users(array $users) {
    file_put_contents(USER_FILE, json_encode($users, JSON_PRETTY_PRINT));
}

// --- FILE OPERATION HELPERS ---

function get_file_list() {
    // SECURITY NOTE: In a real app, you would filter files by the logged-in user's ID/username.
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        return [];
    }
    
    $files = [];
    // scandir returns an array of files and directories in the path
    $items = scandir(UPLOAD_DIR);

    foreach ($items as $item) {
        // Skip current directory (.), parent directory (..), and hidden files/directories
        if ($item === '.' || $item === '..' || substr($item, 0, 1) === '.') {
            continue;
        }

        $filepath = UPLOAD_DIR . $item;
        
        // Ensure it is a file before listing
        if (is_file($filepath)) {
            $files[] = [
                'name' => $item,
                'size' => round(filesize($filepath) / 1024, 2) . ' KB', // Size in KB
                'date' => date('Y-m-d H:i:s', filemtime($filepath)),
            ];
        }
    }

    return $files;
}


function handle_file_upload() {
    // Security check
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        return ['success' => false, 'message' => 'Upload failed: Unauthorized access.'];
    }

    // Check if file was uploaded
    if (!isset($_FILES['fileToUpload']) || $_FILES['fileToUpload']['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed: No file selected or file error.'];
    }

    $file = $_FILES['fileToUpload'];
    
    // Sanitize filename to prevent directory traversal and other issues
    $filename = basename($file['name']);
    $target_file = UPLOAD_DIR . $filename;
    
    // Check file size (5MB limit, 5 * 1024 * 1024 bytes)
    if ($file['size'] > 5242880) {
        return ['success' => false, 'message' => 'Upload failed: File is too large (Max 5MB).'];
    }

    // Attempt to move the file
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'message' => "The file {$filename} has been uploaded."];
    } else {
        return ['success' => false, 'message' => 'Upload failed: Could not move file to destination.'];
    }
}

// --- NEW FUNCTION: FILE DOWNLOAD HANDLER ---
function handle_file_download() {
    // We expect the file name in a GET parameter for direct linking
    $filename = basename($_GET['file'] ?? '');

    // Security Check
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        http_response_code(403); 
        die("Error: Access denied.");
    }
    
    // Construct the full file path
    $filepath = UPLOAD_DIR . $filename; 

    // File existence check
    if (file_exists($filepath) && is_file($filepath)) {
        // Headers to force a download
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        
        // Clear output buffer before reading file (crucial for clean downloads)
        if (ob_get_level()) {
            ob_end_clean();
        }
        
        readfile($filepath);
        exit;
    } else {
        http_response_code(404); 
        die("Error: File not found.");
    }
}

// --- NEW FUNCTION: FILE REMOVAL HANDLER ---
function handle_file_removal() {
    // Security check
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        return ['success' => false, 'message' => 'Error: Not authorized to delete files.'];
    }

    // We expect the filename from a POST request body
    $filename = trim($_POST['file'] ?? '');
    
    // Sanitize filename for security
    $filename = basename($filename); 

    if (empty($filename)) {
        return ['success' => false, 'message' => 'Error: No file specified for removal.'];
    }

    // Construct the full file path
    $filepath = UPLOAD_DIR . $filename; 

    // File existence check
    if (!file_exists($filepath) || !is_file($filepath)) {
        return ['success' => false, 'message' => 'Error: File not found on the server.'];
    }

    // Attempt to delete the file
    if (unlink($filepath)) {
        return ['success' => true, 'message' => "File '{$filename}' successfully removed."];
    } else {
        return ['success' => false, 'message' => "Error: Failed to remove file '{$filename}'. Check folder permissions."];
    }
}

// NOTE: No closing ?> 