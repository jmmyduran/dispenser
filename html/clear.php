<?php
$output = shell_exec('/usr/bin/sudo /home/jimmy/clear_containers.sh 2>&1');
echo "Clear Containers triggered. Output: " . trim($output);
?>

