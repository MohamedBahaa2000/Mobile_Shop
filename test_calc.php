<?php
$totalDue = 7000 * 1.3;
$months = 3;
$monthly = round($totalDue / $months, 2);
$last = $totalDue - $monthly * ($months - 1);
echo "Total: $totalDue, Monthly: $monthly, Last: $last, Sum: " . ($monthly * ($months - 1) + $last) . PHP_EOL;
?>
