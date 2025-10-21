<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email']) || !isset($data['password']) || !isset($data['name'])) {
    http_response_code(400);
    echo json_encode(['error' => 'اطلاعات ناقص است']);
    exit;
}

$users = json_decode(file_get_contents('../users.json'), true);

// چک کردن ایمیل تکراری
foreach ($users as $user) {
    if ($user['email'] === $data['email']) {
        http_response_code(409);
        echo json_encode(['error' => 'ایمیل قبلاً ثبت شده']);
        exit;
    }
}

// ذخیره کاربر
$newUser = [
    'id' => uniqid(),
    'name' => $data['name'],
    'email' => $data['email'],
    'password' => password_hash($data['password'], PASSWORD_DEFAULT),
];

$users[] = $newUser;
file_put_contents('../users.json', json_encode($users, JSON_PRETTY_PRINT));

// ساخت توکن جعلی (در دنیای واقعی باید JWT باشه)
$token = base64_encode($newUser['email'] . ':' . uniqid());

echo json_encode(['token' => $token, 'user' => ['name' => $newUser['name'], 'email' => $newUser['email']]]);
