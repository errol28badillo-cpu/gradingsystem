<?php
/**
 * Multi-Device Reset Code Delivery
 */

function sendPasswordResetEmail($toEmail, $toName, $resetCode) {
    // Store in session for display
    $_SESSION['display_reset_code'] = $resetCode;
    $_SESSION['display_reset_email'] = $toEmail;
    $_SESSION['display_reset_name'] = $toName;
    
    // Create multiple delivery options
    $_SESSION['delivery_options'] = [
        'sms' => generateSMSLink($resetCode),
        'whatsapp' => generateWhatsAppLink($resetCode),
        'telegram' => generateTelegramLink($resetCode),
        'email_alt' => generateEmailLink($resetCode, $toEmail, $toName),
        'copy_code' => $resetCode
    ];
    
    // Log the attempt
    error_log("Password reset requested for $toEmail. Reset code: $resetCode");
    
    return true;
}

function generateSMSLink($resetCode) {
    // Create SMS link (works with most carriers)
    $phone = 'YOUR_PHONE_NUMBER'; // Replace with your phone
    $message = "Reset Code: $resetCode";
    return "sms:$phone?body=" . urlencode($message);
}

function generateWhatsAppLink($resetCode) {
    // Create WhatsApp link
    $phone = 'YOUR_PHONE_NUMBER'; // Replace with your phone (with country code)
    $message = "Password Reset Code: $resetCode";
    return "https://wa.me/$phone?text=" . urlencode($message);
}

function generateTelegramLink($resetCode) {
    // Create Telegram link
    $botUsername = 'YOUR_BOT_USERNAME'; // Replace with your bot username
    $message = "Password Reset Code: $resetCode";
    return "https://t.me/$botUsername?start=" . urlencode($message);
}

function generateEmailLink($resetCode, $toEmail, $toName) {
    // Create mailto link with pre-filled subject and body
    $subject = "Password Reset Code - Elementary Grading System";
    $body = "Hello,\n\nPassword reset code for $toEmail ($toName):\n\n$resetCode\n\nThis code will expire in 1 hour.";
    return "mailto:?subject=" . urlencode($subject) . "&body=" . urlencode($body);
}

function sendPushNotification($resetCode) {
    // Simple browser push notification
    if (function_exists('push_notification')) {
        push_notification("Password Reset Code: $resetCode");
    }
}
?>
