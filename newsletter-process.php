<?php
header('Content-Type: application/json');

$email = filter_input(INPUT_POST, 'EMAIL', FILTER_VALIDATE_EMAIL);
$fname = filter_input(INPUT_POST, 'FNAME', FILTER_UNSAFE_RAW);
$lname = filter_input(INPUT_POST, 'LNAME', FILTER_UNSAFE_RAW);

if (!$email) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

$mailchimp_api_key = getenv('MAILCHIMP_API_KEY') ?: '';
$mailchimp_list_id = getenv('MAILCHIMP_LIST_ID') ?: '';
$data_center = substr($mailchimp_api_key, strpos($mailchimp_api_key, '-') + 1);

$member_id = md5(strtolower($email));

$mailchimp_url = "https://{$data_center}.api.mailchimp.com/3.0/lists/{$mailchimp_list_id}/members/";

$data = [
    'email_address' => $email,
    'status' => 'subscribed'
];

if ($fname || $lname) {
    $data['merge_fields'] = [];
    if ($fname) {
        $data['merge_fields']['FNAME'] = $fname;
    }
    if ($lname) {
        $data['merge_fields']['LNAME'] = $lname;
    }
}

$ch = curl_init($mailchimp_url);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Basic ' . base64_encode('user:' . $mailchimp_api_key),
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200) {
    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
} else {
    http_response_code(500);
    $response_data = json_decode($response, true);
    error_log('Mailchimp Error: ' . json_encode($response_data));
    echo json_encode([
        'success' => false, 
        'message' => $response_data['title'] ?? 'Error subscribing. Please try again.'
    ]);
}