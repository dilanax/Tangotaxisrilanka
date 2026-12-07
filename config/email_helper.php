<?php
function sendOrderConfirmationEmail(PDO $pdo, array $order): bool {
    $siteName = getSetting($pdo, 'site_name', 'Tango Taxi Sri Lanka');
    $currency = getSetting($pdo, 'currency_symbol', '$');
    $template = getSetting($pdo, 'order_email_template', "Hello {{customer_name}},\n\nYour booking #{{order_number}} ({{total_amount}}) is confirmed.");
    $body = str_replace(
        ['{{customer_name}}', '{{order_number}}', '{{total_amount}}'],
        [$order['customer_name'], $order['order_number'], $currency . number_format((float)$order['total_amount'], 2)],
        $template
    );
    $subject = "{$siteName} - Booking Confirmation #{$order['order_number']}";
    $logEntry = sprintf("[%s] TO: %s | SUBJECT: %s\n%s\n%s\n", date('Y-m-d H:i:s'), $order['customer_email'], $subject, $body, str_repeat('-', 50));
    @file_put_contents(__DIR__ . '/../storage/emails.log', $logEntry, FILE_APPEND);
    return @mail($order['customer_email'], $subject, $body, "From: " . getSetting($pdo, 'site_email', 'bookings@tangotaxisrilanka.com') . "\r\n");
}
