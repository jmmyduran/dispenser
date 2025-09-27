<?php
$output = shell_exec('/usr/bin/sudo /home/jimmy/dispense1.sh 2>&1');
echo "Dispenser 1 triggered. Output: " . trim($output);
?>

