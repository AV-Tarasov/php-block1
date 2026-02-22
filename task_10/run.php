<?php

declare(strict_types=1);

$usersCount = 200000;
$activeCount = 50000;

$users = [];
for ($i = 1; $i <= $usersCount; $i++) {
    $users[] = ['id' => $i, 'name' => 'User'.$i];
}

$activeIds = [];
while (count($activeIds) < $activeCount) {
    $id = rand(1, $usersCount);
    $activeIds[$id] = true; // чтобы уникальные
}
$activeIds = array_keys($activeIds);

$start = microtime(true);
$filteredSlow = [];
foreach ($users as $user) {
    if (in_array($user['id'], $activeIds)) {
        $filteredSlow[] = $user;
    }
}
$timeSlow = microtime(true) - $start;

$start = microtime(true);
$activeSet = array_flip($activeIds);
$filteredFast = [];
foreach ($users as $user) {
    if (isset($activeSet[$user['id']])) {
        $filteredFast[] = $user;
    }
}
$timeFast = microtime(true) - $start;

$equal = ($filteredSlow === $filteredFast)? 'true': 'false';

echo "медленная" . round($timeSlow, 4) . "\n";
echo "быстрая" . round($timeFast, 4) . "\n";
echo "совпадают? $equal";