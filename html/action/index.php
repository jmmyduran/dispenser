<?php
// Set response header to JSON
header("Content-Type: application/json");

// Read raw POST body
$rawData = file_get_contents("php://input");

// Try to decode JSON
$data = json_decode($rawData, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    // Invalid JSON
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON payload"
    ]);
    exit;
}

// process values
$event = $data['event'] ?? null;
$event_node  = $data['event_node'] ?? null;
$action  = $data['action'] ?? null;
$action_node  = $data['action_node'] ?? null;
$event_payload  = $data['event_payload'] ?? null;
$rule_payload  = $data['rule_payload'] ?? null;

if (isset($action)) {
    shell_exec("bash -c 'nohup /var/www/html/action/sudo_process_action.sh " . " \"$action\" "  . " \"$event_payload\" "  . " \"$rule_payload\" "  . " >> /var/www/html/action/process_action.log 2>&1 &'");
    echo "a:$action  ep:$event_payload  rp:$rule_payload" ;
} else {
    echo "Invalid action $action !";
}

// Respond back
echo json_encode([
    "status" => "success",
    "received" => $data,
]);
?>

