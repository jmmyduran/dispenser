<?php
$allowed_actions = [
    "dispense_right", "dispense_left", "play_recording", "capture_video",
    "led_on", "led_off", "led_blink1", "led_blink2"
];

$action = $_GET['action'] ?? '';

if (!in_array($action, $allowed_actions)) {
    http_response_code(400);
    echo "Invalid action";
    exit;
}

// Path to your processing script
$script = "/var/www/html/process_action.sh";
$cmd = escapeshellcmd("$script $action");
exec($cmd . " 2>&1", $output, $status);

if ($status === 0) {
    echo "Action '$action' executed successfully:\n";
    echo implode("\n", $output);
} else {
    http_response_code(500);
    echo "Failed to execute action '$action':\n";
    echo implode("\n", $output);
}
?>

