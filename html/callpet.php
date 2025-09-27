<?php
$output = shell_exec('/usr/bin/sudo /home/jimmy/play_recording.sh 2>&1');
echo "Call Pet Output: " . trim($output);
?>

