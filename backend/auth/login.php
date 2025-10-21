<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email']) || !isset($data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'اطلاعات ناقص است']);
    exit;
}

$users = json_decode(file_get_contents('../users.json'), true);

foreach ($users as $user) {
    if ($user['email'] === $data['email'] && password_verify($data['password'], $user['password'])) {
        $token = base64_encode($user['email'] . ':' . uniqid());
        echo json_encode(['token' => $token, 'user' => ['name' => $user['name'], 'email' => $user['email']]]);
        exit;
    }
}

http_response_code(401);
echo json_encode(['error' => 'ایمیل یا رمز عبور اشتباه است']);
