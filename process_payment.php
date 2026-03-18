<?php
include 'Admin/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = intval($_POST['student_id']);
    $transaction_id = $conn->real_escape_string($_POST['transaction_id']);
    
    // File upload handling
    $target_dir = "uploads/receipts/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = pathinfo($_FILES["receipt"]["name"], PATHINFO_EXTENSION);
    $target_file = $target_dir . "receipt_" . $student_id . "_" . time() . "." . $file_extension;
    $upload_ok = 1;
    
    if (move_uploaded_file($_FILES["receipt"]["tmp_name"], $target_file)) {
        // Here you would typically update a 'payments' table or update the student status
        // For now, we'll just show a success message
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <title>Payment Successful</title>
            <link rel='stylesheet' href='CSS/payment.css'>
            <style>
                .success-container {
                    text-align: center;
                    padding: 5rem 2rem;
                    max-width: 600px;
                    margin: 0 auto;
                    background: white;
                    border-radius: 16px;
                    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
                    margin-top: 5rem;
                }
                .success-icon {
                    font-size: 4rem;
                    color: #28a745;
                    margin-bottom: 2rem;
                }
                .btn-home {
                    display: inline-block;
                    margin-top: 2rem;
                    padding: 1rem 2rem;
                    background: #5b42f3;
                    color: white;
                    text-decoration: none;
                    border-radius: 8px;
                    font-weight: 600;
                }
            </style>
        </head>
        <body style='background-color: #f0f2f5;'>
            <div class='success-container'>
                <div class='success-icon'>✅</div>
                <h1>Payment Details Submitted!</h1>
                <p>Thank you for your enrollment. Our team will verify your payment and contact you shortly.</p>
                <p>Transaction ID: " . htmlspecialchars($transaction_id) . "</p>
                <a href='home.php' class='btn-home'>Back to Home</a>
            </div>
        </body>
        </html>";
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
} else {
    header("Location: course_catalog.php");
    exit();
}
?>
