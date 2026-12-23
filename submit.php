<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

function field($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

$data = [
    'Full name'     => field('name'),
    'Email'         => field('email'),
    'Mobile number' => field('phone'),
    'Date of birth' => field('dob'),
    'Gender'        => field('gender'),
    'Course'        => field('course'),
    'Address'       => field('address'),
];

// Server-side validation: browser checks can be bypassed
$errors = [];
if (!preg_match("/^[A-Za-z][A-Za-z .'-]{1,59}$/", $data['Full name'])) $errors[] = 'Invalid name.';
if (!filter_var($data['Email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
if (!preg_match('/^[6-9]\d{9}$/', $data['Mobile number'])) $errors[] = 'Invalid mobile number.';
$dob = DateTime::createFromFormat('Y-m-d', $data['Date of birth']);
if (!$dob || $dob->format('Y-m-d') !== $data['Date of birth'] || $dob > new DateTime()) $errors[] = 'Invalid date of birth.';
if (!in_array($data['Gender'], ['Female', 'Male', 'Other'], true)) $errors[] = 'Invalid gender.';
if (!in_array($data['Course'], ['B.Tech', 'M.Tech', 'BCA', 'MCA'], true)) $errors[] = 'Invalid course.';
if ($data['Address'] === '' || strlen($data['Address']) > 1200) $errors[] = 'Invalid address.';

if ($errors) {
    http_response_code(422);
    echo "<p class='fail'>" . implode('<br>', $errors) . "</p>";
    exit;
}

echo "<h2 class='success'>Registration successful</h2><table>";
foreach ($data as $label => $value) {
    // htmlspecialchars prevents script injection (XSS)
    echo "<tr><th>$label</th><td>" . nl2br(htmlspecialchars($value, ENT_QUOTES, 'UTF-8')) . "</td></tr>";
}
echo "</table>";
