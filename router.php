<?php
// router.php - Main routing file for Tax Refund System

// Get the current URI and remove query string
$request_uri = strtok($_SERVER['REQUEST_URI'], '?');
$request_uri = trim($request_uri, '/');

// Split the URI into segments
$uri_segments = explode('/', $request_uri);
$route = $uri_segments[0] ?? 'home';
$action = $uri_segments[1] ?? 'index';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Authentication check function
function requireAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /login');
        exit();
    }
}

// Admin authentication check
function requireAdmin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        header('Location: /login');
        exit();
    }
}

// Main router switch
switch ($route) {
    // Public routes
    case '':
    case 'home':
    case 'index':
        include_once 'index.php';
        break;

    case 'login':
        include_once 'login.php';
        break;

    case 'register':
        include_once 'register.php';
        break;

    case 'reset-password':
    case 'reset_password':
        include_once 'reset_password.php';
        break;

    case 'about':
        include_once 'about.php';
        break;

    case 'contact':
        include_once 'contact.php';
        break;

    case 'services':
        include_once 'services.php';
        break;

    // Dashboard routes (require authentication)
    case 'dashboard':
        requireAuth();
        switch ($action) {
            case 'index':
            case '':
                include_once 'dashboard/index.php';
                break;

            case 'file-tax':
            case 'filetax':
                include_once 'dashboard/filetax.php';
                break;

            case 'tax-calculation':
            case 'tax_calculation':
                include_once 'dashboard/tax-calculation.php';
                break;

            case 'process-tax-filing':
            case 'process_tax_filing':
                include_once 'dashboard/process_tax_filing.php';
                break;

            case 'refund-status':
            case 'refund_status':
                include_once 'dashboard/refund-status.php';
                break;

            case 'success':
                include_once 'dashboard/success.php';
                break;

            case 'profile':
            case 'users-profile':
            case 'users_profile':
                include_once 'dashboard/users-profile.php';
                break;

            case 'logout':
                include_once 'dashboard/logout.php';
                break;

            default:
                include_once '404.php';
                break;
        }
        break;

    // Admin routes (require admin authentication)
    case 'admin':
        requireAdmin();
        switch ($action) {
            case 'index':
            case '':
                include_once 'admin/admin.php';
                break;

            case 'users':
            case 'allusers':
                include_once 'admin/allusers.php';
                break;

            case 'config':
                include_once 'admin/config.php';
                break;

            case 'update-refund':
            case 'update_refund':
                include_once 'admin/update_refund.php';
                break;

            case 'update-user-status':
            case 'update_user_status':
                include_once 'admin/update_user_status.php';
                break;

            case 'view-files':
            case 'view_files':
                include_once 'admin/view_files.php';
                break;

            case 'view-refunds':
            case 'view_refunds':
                include_once 'admin/view_refunds.php';
                break;

            default:
                include_once '404.php';
                break;
        }
        break;

    // API routes (for AJAX calls)
    case 'api':
        switch ($action) {
            case 'file-tax':
                requireAuth();
                include_once 'dashboard/process_tax_filing.php';
                break;

            case 'update-refund':
                requireAdmin();
                include_once 'admin/update_refund.php';
                break;

            case 'update-user-status':
                requireAdmin();
                include_once 'admin/update_user_status.php';
                break;

            case 'tax-calculation':
                requireAuth();
                include_once 'dashboard/tax-calculation.php';
                break;

            default:
                http_response_code(404);
                echo json_encode(['error' => 'API endpoint not found']);
                break;
        }
        break;

    // Asset routes (CSS, JS, images)
    case 'assets':
        $file_path = 'assets/' . implode('/', array_slice($uri_segments, 1));
        if (file_exists($file_path)) {
            // Set appropriate content type
            $extension = pathinfo($file_path, PATHINFO_EXTENSION);
            switch ($extension) {
                case 'css':
                    header('Content-Type: text/css');
                    break;
                case 'js':
                    header('Content-Type: application/javascript');
                    break;
                case 'png':
                    header('Content-Type: image/png');
                    break;
                case 'jpg':
                case 'jpeg':
                    header('Content-Type: image/jpeg');
                    break;
                case 'gif':
                    header('Content-Type: image/gif');
                    break;
                case 'svg':
                    header('Content-Type: image/svg+xml');
                    break;
            }
            readfile($file_path);
        } else {
            http_response_code(404);
            include_once '404.php';
        }
        break;

    // Upload routes (protected)
    case 'uploads':
        requireAuth();
        $file_path = 'dashboard/uploads/' . implode('/', array_slice($uri_segments, 1));
        if (file_exists($file_path)) {
            // Security check: only allow access to user's own files
            // You might want to add additional security checks here
            $extension = pathinfo($file_path, PATHINFO_EXTENSION);
            switch ($extension) {
                case 'pdf':
                    header('Content-Type: application/pdf');
                    break;
                case 'doc':
                    header('Content-Type: application/msword');
                    break;
                case 'docx':
                    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
                    break;
                case 'jpg':
                case 'jpeg':
                    header('Content-Type: image/jpeg');
                    break;
                case 'png':
                    header('Content-Type: image/png');
                    break;
                default:
                    header('Content-Type: application/octet-stream');
            }
            readfile($file_path);
        } else {
            http_response_code(404);
            include_once '404.php';
        }
        break;

    // Logout route
    case 'logout':
        session_destroy();
        header('Location: /');
        exit();
        break;

    // 404 - Page not found
    default:
        http_response_code(404);
        include_once '404.php';
        break;
}

// Helper function to generate URLs
function url($path = '') {
    $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') 
                . '://' . $_SERVER['HTTP_HOST'];
    return $base_url . '/' . ltrim($path, '/');
}

// Helper function to check if current route matches
function isActiveRoute($route) {
    global $route as $current_route;
    return $current_route === $route;
}
?>