<?php

// Facebook Pixel and Access Token
$pixel_id = "3129477917185737";  // Replace with your actual Pixel ID
$access_token = "EAAGGhPhZBG4QBO5HdbRWaI3Mnh940EeGCexVEYBrMUpNhlnsJuZCjSCyWDoxj3cu9eCHMvnAGN7ltYFISPnPRTbDENTpARY0d9Ft9O2EHsCajusjVzX5LMPlcHyC40P4eHwWxyTuqdjiIZBjMIPaNYWwLU67nX1ZAVs73guuC1kyey36I0kDt3k3Hc1fzZCA6uAZDZD";  // Replace with your actual Access Token

// Get visitor details
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : "/";
$page_url = "https://hillshiremedia.co" . $request_uri;
$fbclid = isset($_GET['fbclid']) ? $_GET['fbclid'] : null; // Captures Facebook Click ID (if any)

// Function to hash data (SHA256 for Facebook)
function hashData($value) {
    return hash('sha256', strtolower(trim($value)));
}

// Prepare user data (Ensure all events receive full data)
$user_data = [
    "client_ip_address" => $ip_address,
    "client_user_agent" => $user_agent
];

if ($fbclid) {
    $user_data["fbclid"] = $fbclid; // Attach Facebook Click ID if available
}

// **Always trigger PageView on all pages**
$event_data = [
    "data" => [
        [
            "event_name" => "PageView",
            "event_time" => time(),
            "action_source" => "website",
            "event_source_url" => $page_url,
            "user_data" => $user_data
        ]
    ]
];

// **If visitor is on Thank You page, also trigger Lead event**
if (strpos($request_uri, 'thank-you.html') !== false) {
    $event_data["data"][] = [
        "event_name" => "Lead",
        "event_time" => time(),
        "action_source" => "website",
        "event_source_url" => $page_url,
        "user_data" => $user_data
    ];
}

// Convert to JSON
$json_payload = json_encode($event_data);

// Send the event to Facebook API
$url = "https://graph.facebook.com/v18.0/$pixel_id/events?access_token=$access_token";
$options = [
    "http" => [
        "header" => "Content-Type: application/json",
        "method" => "POST",
        "content" => $json_payload
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);

// **Log the response to check what Facebook receives**
file_put_contents("facebook_api_log.txt", date('Y-m-d H:i:s') . " - Sent: " . $json_payload . "\nResponse: " . $response . "\n", FILE_APPEND);

echo "Facebook CAPI Response: " . $response;

?>

