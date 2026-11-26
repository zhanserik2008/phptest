<?php
$visitCounter = 0;
$lastVisit = '';

$today = date('d-m-Y');
$shouldUpdateCookie = true;

if (isset($_COOKIE['lastVisit']) && is_numeric($_COOKIE['lastVisit'])) {
    $lastTimestamp = (int) $_COOKIE['lastVisit'];
    $lastVisit = date('d-m-Y H:i:s', $lastTimestamp);

    // Куки тек күніне бір рет жаңартылады
    if (date('d-m-Y', $lastTimestamp) === $today) {
        $shouldUpdateCookie = false;
    }
}

if (isset($_COOKIE['visitCounter']) && is_numeric($_COOKIE['visitCounter'])) {
    $visitCounter = (int) $_COOKIE['visitCounter'];
}

if ($shouldUpdateCookie) {
    $visitCounter++;
    $now = time();
    $expires = $now + 365 * 24 * 60 * 60; // 1 жылға

    setcookie('visitCounter', (string) $visitCounter, $expires, '/');
    setcookie('lastVisit', (string) $now, $expires, '/');

    // Ағымдағы сұраныста да жаңа мәндер көрінуі үшін
    $_COOKIE['visitCounter'] = (string) $visitCounter;
    $_COOKIE['lastVisit'] = (string) $now;
}