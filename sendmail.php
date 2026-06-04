<?php
declare(strict_types=1);

const INQUIRY_RECIPIENT = 'ryandev@yopmail.com';
const INQUIRY_FROM_EMAIL = 'noreply@demo-dvs.online';
const INQUIRY_FROM_NAME = 'Sky Capital Inquiry';

date_default_timezone_set('America/New_York');

require_once __DIR__ . '/includes/inquiry-email-template.php';

function send_json_response(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload);
    exit;
}

function post_value(string $key): string
{
    return trim((string)($_POST[$key] ?? ''));
}

function clean_single_line(string $value): string
{
    $value = strip_tags($value);
    $value = preg_replace('/[\r\n]+/', ' ', $value) ?? '';
    $value = preg_replace('/\s+/', ' ', $value) ?? '';

    return trim($value);
}

function clean_message(string $value): string
{
    $value = strip_tags($value);
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace("/[ \t]+/", ' ', $value) ?? '';
    $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? '';

    return trim($value);
}

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    send_json_response(405, [
        'success' => false,
        'message' => 'Invalid request method.',
    ]);
}

if (post_value('hp_token') !== '') {
    send_json_response(200, [
        'success' => true,
        'message' => 'Thank you. Your inquiry has been received.',
    ]);
}

$firstName = clean_single_line(post_value('first_name'));
$lastName = clean_single_line(post_value('last_name'));
$email = clean_single_line(post_value('email'));
$phone = clean_single_line(post_value('phone'));
$loanGoal = clean_single_line(post_value('loan_goal'));
$message = clean_message(post_value('message'));

$errors = [];
$nameRegex = "/^[\p{L}][\p{L}\p{M} .'-]{1,49}$/u";
$emailRegex = '/^[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}$/i';
$phoneRegex = '/^\+?[0-9][0-9\s().-]{8,20}$/';
$messageRegex = '/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u';
$allowedLoanGoals = [
    'Purchase',
    'Refinance',
    'Investment Property',
    'Construction',
    'Commercial Loans',
    'No-Ratio Programs',
    'Construction Loans',
    'DSCR Loans',
    'Bridge Loans',
    'Fast Closing Mortgage Loans',
    'Fix and Flip Loans',
    'Hard Money Loans',
    'No Income Verification Mortgage Loans',
    'Short-Term Rental & Airbnb Loans',
    'Jumbo & Super Jumbo',
    'Cash-Out Refinancing',
];

if (!preg_match($nameRegex, $firstName)) {
    $errors['first_name'] = 'Enter a valid first name using 2-50 letters.';
}

if (!preg_match($nameRegex, $lastName)) {
    $errors['last_name'] = 'Enter a valid last name using 2-50 letters.';
}

if (!preg_match($emailRegex, $email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address.';
}

$phoneDigits = preg_replace('/\D+/', '', $phone) ?? '';
if (!preg_match($phoneRegex, $phone) || strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15) {
    $errors['phone'] = 'Enter a valid phone number with 10-15 digits.';
}

if (!in_array($loanGoal, $allowedLoanGoals, true)) {
    $errors['loan_goal'] = 'Select a loan goal.';
}

$messageLength = text_length($message);
if ($messageLength < 10 || $messageLength > 1000 || !preg_match($messageRegex, $message) || !preg_match('/[\p{L}\p{N}]/u', $message)) {
    $errors['message'] = 'Enter a message between 10 and 1000 characters.';
}

if ($errors !== []) {
    send_json_response(422, [
        'success' => false,
        'message' => 'Please review the highlighted fields and try again.',
        'errors' => $errors,
    ]);
}

$submittedAt = date('Y-m-d H:i:s T');
$ipAddress = clean_single_line((string)($_SERVER['REMOTE_ADDR'] ?? 'Unknown'));
$subject = 'New Sky Capital Inquiry';
$mailBody = render_inquiry_email([
    'first_name' => $firstName,
    'last_name' => $lastName,
    'email' => $email,
    'phone' => $phone,
    'loan_goal' => $loanGoal,
    'message' => $message,
    'submitted_at' => $submittedAt,
    'ip_address' => $ipAddress,
]);

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
    'From: ' . INQUIRY_FROM_NAME . ' <' . INQUIRY_FROM_EMAIL . '>',
    'X-Mailer: PHP/' . phpversion(),
];

$mailSent = function_exists('mail') && @mail(
    INQUIRY_RECIPIENT,
    $subject,
    $mailBody,
    implode("\r\n", $headers)
);

if (!$mailSent) {
    send_json_response(500, [
        'success' => false,
        'message' => 'We could not send your message right now. Please call us at (919) 720-5875 or try again later.',
    ]);
}

send_json_response(200, [
    'success' => true,
    'message' => 'Thank you. Your inquiry has been sent successfully. We will contact you shortly.',
]);
