<?php
// contact.php - Handles form submissions and database insertion

// Enable error reporting for debugging (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Local MySQL Database configuration
$host = 'localhost';
$username = 'root'; // Adjust to your MySQL username
$password = ''; // Adjust to your MySQL password
$database = 'cyber_portfolio';
$admin_email = 'contact@cyberportfolio.test'; // Admin email

// Define custom styling for the output page
$responseHTML_Start = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TRANSMISSION STATUS</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; height: 100vh; text-align: center; }
        .msg-box { background: var(--glass-bg); padding: 40px; border: var(--border-cyan); box-shadow: 0 0 20px rgba(0,243,255,0.2); }
        .success { color: var(--neon-green); text-shadow: 0 0 10px var(--neon-green); }
        .error { color: var(--neon-magenta); text-shadow: 0 0 10px var(--neon-magenta); }
    </style>
</head>
<body>
    <div class="msg-box">
';
$responseHTML_End = '
        <br><br>
        <a href="contact.html" class="cyber-btn">RETURN_TO_SYSTEM</a>
    </div>
    <script src="script.js"></script>
</body>
</html>
';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $name = htmlspecialchars(strip_tags(trim($_POST["name"])));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(strip_tags(trim($_POST["message"])));

    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo $responseHTML_Start . '<h1 class="error">TRANSMISSION_FAILED</h1><p>Invalid data packets received. Please verify your input.</p>' . $responseHTML_End;
        exit;
    }

    // Connect to MySQL
    $conn = new mysqli($host, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        echo $responseHTML_Start . '<h1 class="error">SYSTEM_OFFLINE</h1><p>Could not connect to the databanks.</p>' . $responseHTML_End;
        exit;
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sss", $name, $email, $message);
        
        if ($stmt->execute()) {
            
            // Optional: Send email to Admin
            $subject = "New Cyber Portfolio Transmission from $name";
            $email_content = "Name: $name\n";
            $email_content .= "Email: $email\n\n";
            $email_content .= "Message:\n$message\n";
            $email_headers = "From: $name <$email>";
            
            // mail($admin_email, $subject, $email_content, $email_headers);

            echo $responseHTML_Start . '<h1 class="success">TRANSMISSION_SUCCESS</h1><p>Your message has been encrypted and stored in the databanks.</p>' . $responseHTML_End;
        } else {
            echo $responseHTML_Start . '<h1 class="error">DATABASE_ERROR</h1><p>Failed to write data.</p>' . $responseHTML_End;
        }
        $stmt->close();
    } else {
        echo $responseHTML_Start . '<h1 class="error">QUERY_ERROR</h1><p>Internal system malfunction.</p>' . $responseHTML_End;
    }
    
    $conn->close();
} else {
    // Not a POST request
    header("Location: contact.html");
    exit;
}
?>
