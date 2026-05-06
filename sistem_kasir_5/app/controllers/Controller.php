<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
class Controller {
    protected function view($view, $data = []) {
        // Extract data to variables
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Include the view file
        $viewPath = "app/views/{$view}.php";
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            // If view doesn't exist, show error
            die("View not found: {$viewPath}");
        }
        
        // Get the content and clean buffer
        $content = ob_get_clean();
        
        // Output the content
        echo $content;
    }
    
    protected function redirect($url) {
        header("Location: " . $url);
        exit();
    }
    
    protected function checkLogin() {
        if (!isset($_SESSION['user'])) {
            $this->redirect('index.php?page=login');
        }
    }
}
?>