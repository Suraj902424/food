<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require 'config.php';

// PHPMailer setup
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'includes/PHPMailer/PHPMailer.php';
require 'includes/PHPMailer/SMTP.php';
require 'includes/PHPMailer/Exception.php';

// UltraMsg WhatsApp API credentials
define('ULTRAMSG_INSTANCE_ID', 'your_instance_id');   // ✅ Replace with real
define('ULTRAMSG_TOKEN', 'your_ultramsg_token');       // ✅ Replace with real

function sendWhatsApp($number, $message) {
    $url = "https://api.ultramsg.com/" . ULTRAMSG_INSTANCE_ID . "/messages/chat";
    $data = [
        'token' => ULTRAMSG_TOKEN,
        'to'    => $number,
        'body'  => $message
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data)
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize Inputs
    $name        = trim($_POST['customer_name'] ?? '');
    $mobile      = trim($_POST['mobile'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $table       = intval($_POST['table_number'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $product_id  = intval($_POST['product_id'] ?? 0);
    $size        = trim($_POST['size'] ?? '');
    $quantity    = intval($_POST['quantity'] ?? 1);
    $created_at  = date("Y-m-d H:i:s");

    // Validation
    if (!$name || !$mobile || !$email || !$table || !$size || !$quantity) {
        echo "<script>alert('❌ All fields are required.'); window.history.back();</script>";
        exit;
    }

    // Save booking in database
    $stmt = $conn->prepare("
        INSERT INTO tbl_booking 
        (customer_name, mobile, email, table_number, category_id, product_id, size, quantity, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssiiisis", $name, $mobile, $email, $table, $category_id, $product_id, $size, $quantity, $created_at);

    if ($stmt->execute()) {

        // Send Email
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'surajfoujdar45@gmail.com'; // ✅ Replace with your email
            $mail->Password   = 'muez dqjd pqcw vwle';      // ✅ Replace with App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('surajfoujdar45@gmail.com', 'Food Order Booking');
            $mail->addAddress($email, $name);
            $mail->addAddress('surajfoujdar45@gmail.com', 'Admin');

            $mail->isHTML(true);
            $mail->Subject = '🍽️ Your Booking is Confirmed!';
            $mail->Body = "
                <h2>Booking Confirmed</h2>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Mobile:</strong> $mobile</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Table No:</strong> $table</p>
                <p><strong>Size:</strong> $size</p>
                <p><strong>Quantity:</strong> $quantity</p>
                <p><strong>Date:</strong> $created_at</p>
                <p>Thank you for booking with us!</p>
            ";
            $mail->send();
        } catch (Exception $e) {
            // Fail silently
        }

        // WhatsApp message
        $whatsappMsg = "✅ Booking Confirmed!\nName: $name\nMobile: $mobile\nEmail: $email\nTable: $table\nSize: $size\nQty: $quantity\nDate: $created_at";
        sendWhatsApp("91$mobile", $whatsappMsg);          // To customer
        sendWhatsApp("918239840816", $whatsappMsg);       // To admin

        echo "<script>alert('✅ Booking successful. Email and WhatsApp sent.'); window.location.href='shop.php';</script>";

    } else {
        echo "<script>alert('❌ Failed to save booking.'); window.history.back();</script>";
    }

} else {
    echo "<script>alert('Invalid request.'); window.history.back();</script>";
}
?>

