<?php
// Simple contact form handler for cPanel hosting (uses PHP mail()).
// Change $to if enquiries should go to a different mailbox.
$to = 'info@fraaccounting.ae';
$from = 'website@fraaccounting.ae'; // create this mailbox or forwarder in cPanel, or use info@

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /'); exit; }
if (!empty($_POST['website'])) { header('Location: /?sent=1#contact'); exit; } // spam trap

function clean($k, $max = 2000) {
  $v = isset($_POST[$k]) ? trim((string)$_POST[$k]) : '';
  $v = str_replace(["\r", "\n"], ' ', $k === 'message' ? str_replace("\r", '', $v) : $v);
  return mb_substr(strip_tags($v), 0, $max);
}
$name = clean('name', 120);
$company = clean('company', 160);
$phone = clean('phone', 60);
$email = clean('email', 160);
$message = isset($_POST['message']) ? mb_substr(strip_tags(trim($_POST['message'])), 0, 4000) : '';

if ($name === '' || $phone === '' || $message === '' || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
  header('Location: /?sent=0#contact'); exit;
}

$body = "New enquiry from fraaccounting.ae\n\n"
      . "Name: $name\nCompany: $company\nPhone/WhatsApp: $phone\nEmail: $email\n\nMessage:\n$message\n";
$headers = "From: FRA Website <$from>\r\n"
         . ($email !== '' ? "Reply-To: $email\r\n" : '')
         . "Content-Type: text/plain; charset=UTF-8\r\n";

$ok = @mail($to, "Website enquiry: $name", $body, $headers);
header('Location: /?sent=' . ($ok ? '1' : '0') . '#contact');
