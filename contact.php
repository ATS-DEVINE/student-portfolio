<?php
/**
 * Contact Form Handler
 * Portfolio Website - Sunand Kumar Gupta
 */

require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/json');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and sanitize form data
    $name = isset($_POST['name']) ? $database->sanitize($_POST['name']) : '';
    $email = isset($_POST['email']) ? $database->sanitize($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? $database->sanitize($_POST['subject']) : '';
    $message = isset($_POST['message']) ? $database->sanitize($_POST['message']) : '';
    
    // Validation
    $errors = array();
    
    // Validate name
    if (empty($name)) {
        $errors[] = 'Name is required';
    } elseif (strlen($name) < 2) {
        $errors[] = 'Name must be at least 2 characters';
    } elseif (strlen($name) > 100) {
        $errors[] = 'Name must not exceed 100 characters';
    }
    
    // Validate email
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    } elseif (strlen($email) > 255) {
        $errors[] = 'Email must not exceed 255 characters';
    }
    
    // Validate subject
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    } elseif (strlen($subject) < 3) {
        $errors[] = 'Subject must be at least 3 characters';
    } elseif (strlen($subject) > 200) {
        $errors[] = 'Subject must not exceed 200 characters';
    }
    
    // Validate message
    if (empty($message)) {
        $errors[] = 'Message is required';
    } elseif (strlen($message) < 10) {
        $errors[] = 'Message must be at least 10 characters';
    } elseif (strlen($message) > 5000) {
        $errors[] = 'Message must not exceed 5000 characters';
    }
    
    // If there are errors, return them
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'message' => implode(', ', $errors)
        ]);
        exit;
    }
    
    // Insert into database using prepared statement
    try {
        $database->query("INSERT INTO contacts (name, email, subject, message, created_at) VALUES (:name, :email, :subject, :message, NOW())");
        
        $database->bind(':name', $name);
        $database->bind(':email', $email);
        $database->bind(':subject', $subject);
        $database->bind(':message', $message);
        
        $result = $database->execute();
        
        if ($result) {
            // Send email notification (optional - configure your email settings)
            // $to = SITE_EMAIL;
            // $subject = "New Contact Form Submission from $name";
            // $emailBody = "Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message";
            // $headers = "From: $email";
            // mail($to, $subject, $emailBody, $headers);
            
            echo json_encode([
                'success' => true,
                'message' => 'Thank you! Your message has been sent successfully.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to save your message. Please try again.'
            ]);
        }
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error occurred. Please try again.'
        ]);
    }
    
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>
