<?php
$output = shell_exec('/usr/bin/sudo /home/jimmy/dispense2.sh 2>&1');
echo "Dispenser 2 triggered. Output: " . trim($output);
?>

