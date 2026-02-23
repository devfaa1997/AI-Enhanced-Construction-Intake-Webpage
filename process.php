<?php
session_start();
require_once 'config.php';

function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => ''];
    
    if (isset($_POST['action']) && $_POST['action'] === 'contact') {
        $name = sanitize($_POST['contact_name'] ?? '');
        $email = sanitize($_POST['contact_email'] ?? '');
        $message = sanitize($_POST['contact_message'] ?? '');
        
        if (empty($name) || empty($email) || empty($message)) {
            $response['message'] = 'Please fill in all fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['message'] = 'Please enter a valid email address.';
        } else {
            $to = COMPANY_EMAIL;
            $subject = "Contact Form Submission from $name";
            $headers = "From: $email\r\n";
            $headers .= "Reply-To: $email\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            
            $body = "
            <html>
            <head><title>Contact Form</title></head>
            <body>
                <h2>New Contact Form Submission</h2>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Message:</strong></p>
                <p>" . nl2br($message) . "</p>
            </body>
            </html>
            ";
            
            if (mail($to, $subject, $body, $headers)) {
                $response['success'] = true;
                $response['message'] = 'Thank you for your message! We will get back to you soon.';
            } else {
                $response['message'] = 'Failed to send message. Please try again.';
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    
    if (isset($_POST['full_name'])) {
        $data = [
            'full_name' => sanitize($_POST['full_name'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'phone' => sanitize($_POST['phone'] ?? ''),
            'contact_method' => sanitize($_POST['contact_method'] ?? ''),
            'project_type' => sanitize($_POST['project_type'] ?? ''),
            'timeline' => sanitize($_POST['timeline'] ?? ''),
            'property_address' => sanitize($_POST['property_address'] ?? ''),
            'budget' => sanitize($_POST['budget'] ?? ''),
            'sqft' => sanitize($_POST['sqft'] ?? ''),
            'bedrooms' => sanitize($_POST['bedrooms'] ?? ''),
            'bathrooms' => sanitize($_POST['bathrooms'] ?? ''),
            'style' => sanitize(implode(', ', $_POST['style'] ?? [])),
            'features' => sanitize($_POST['features'] ?? ''),
            'submitted_at' => date('Y-m-d H:i:s')
        ];
        
        $filename = 'submissions/projects_' . date('Ymd') . '.csv';
        $dir = dirname($filename);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        
        $file = fopen($filename, 'a');
        if (filesize($filename) === 0) {
            fputcsv($file, array_keys($data));
        }
        fputcsv($file, $data);
        fclose($file);
        
        $to = $data['email'];
        $subject = "Project Submission Received - " . SITE_NAME;
        $headers = "From: " . COMPANY_EMAIL . "\r\n";
        $headers .= "Reply-To: " . COMPANY_EMAIL . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        $body = "
        <html>
        <head><title>Project Submitted</title></head>
        <body>
            <h2>Thank you for your project submission!</h2>
            <p>Dear {$data['full_name']},</p>
            <p>We have received your project details. Here is a summary:</p>
            <ul>
                <li><strong>Project Type:</strong> {$data['project_type']}</li>
                <li><strong>Email:</strong> {$data['email']}</li>
                <li><strong>Phone:</strong> {$data['phone']}</li>
            </ul>
            <p>Our team will review your project and get back to you within 24-48 hours.</p>
            <p>Best regards,<br>" . SITE_NAME . " Team</p>
        </body>
        </html>
        ";
        
        mail($to, $subject, $body, $headers);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Project submitted successfully!']);
        exit;
    }
}
?>
