<?php
/**
 * Asks Packagist for the advisories of egulias/email-validator, the package this fork stands for, and ends with an
 * error when there is one that .github/advisories-fixed.json does not name as fixed or not applicable here.
 */
$name = 'egulias/email-validator';
$json = file_get_contents('https://packagist.org/api/security-advisories/?packages[]=' . $name, false, stream_context_create(['http' => ['user_agent' => 'advisory-check', 'timeout' => 60]]));
$answer = $json === false ? null : json_decode($json, true);
if (!isset($answer['advisories'][$name]) || count($answer['advisories'][$name]) === 0) {
    fwrite(STDERR, "Packagist gave no list of advisories for $name\n");
    exit(2);
}
$fixed = json_decode(file_get_contents(dirname(__DIR__) . '/advisories-fixed.json'), true);
$new = 0;
foreach ($answer['advisories'][$name] as $advisory) {
    $known = isset($fixed[$advisory['advisoryId']]);
    $new += $known ? 0 : 1;
    printf("%s %s %s: %s\n", $known ? 'known' : 'NEW  ', $advisory['advisoryId'], $advisory['affectedVersions'], $known ? $fixed[$advisory['advisoryId']] : $advisory['title'] . ' ' . $advisory['link']);
}
exit($new > 0 ? 1 : 0);
