<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Méthode non autorisée.'], 405);
}

$input = json_decode(file_get_contents('php://input') ?: '{}', true);
if (!is_array($input)) {
    jsonResponse(['error' => 'Données invalides.'], 422);
}

$required = ['budget', 'connection', 'people', 'devices', 'priority', 'uses'];
foreach ($required as $field) {
    if (!isset($input[$field]) || $input[$field] === '' || ($field === 'uses' && !is_array($input[$field]))) {
        jsonResponse(['error' => 'Veuillez répondre à toutes les questions.'], 422);
    }
}

$budgetCaps = ['under30' => 30, '30to50' => 50, '50to80' => 80, 'over80' => 999];
$peopleNeed = ['1' => 15, '2-3' => 30, '4-6' => 80, '6+' => 150];
$deviceNeed = ['1-2' => 15, '3-5' => 50, '5+' => 120];
$usageNeed = ['browse' => 5, 'social' => 10, 'streaming' => 60, 'gaming' => 80, 'remote' => 50, 'video' => 60, 'download' => 100];
$usageGb = ['browse' => 15, 'social' => 25, 'streaming' => 120, 'gaming' => 30, 'remote' => 20, 'video' => 35, 'download' => 80];

$neededSpeed = max($peopleNeed[$input['people']] ?? 20, $deviceNeed[$input['devices']] ?? 20);
$consumption = 0;
foreach ($input['uses'] as $use) {
    $neededSpeed = max($neededSpeed, $usageNeed[$use] ?? 0);
    $consumption += $usageGb[$use] ?? 0;
}

$cap = $budgetCaps[$input['budget']] ?? 999;
$scored = [];
foreach (offers() as $offer) {
    $score = 100;
    $reasons = [];
    $price = (float) $offer['prix'];
    $speed = (int) $offer['debit'];
    $technology = strtolower((string) $offer['technologie']);

    if ($price <= $cap) {
        $score += 25;
        $reasons[] = 'respecte votre budget';
    } else {
        $score -= min(70, ($price - $cap) * 4);
    }
    if ($speed >= $neededSpeed) {
        $score += 30 - min(15, ($speed - $neededSpeed) / 30);
        $reasons[] = 'offre un débit adapté à vos usages';
    } else {
        $score -= min(80, ($neededSpeed - $speed) * 0.8);
    }
    if ($input['connection'] !== 'any') {
        $wanted = $input['connection'] === 'fibre' ? 'fibre' : 'adsl';
        $score += str_contains($technology, $wanted) ? 35 : -35;
        if (str_contains($technology, $wanted)) {
            $reasons[] = 'correspond à la technologie souhaitée';
        }
    }
    if ($input['priority'] === 'price') {
        $score -= $price * 0.5;
    } elseif ($input['priority'] === 'speed') {
        $score += min(35, $speed / 12);
    } elseif ($input['priority'] === 'stability' && $technology === 'fibre') {
        $score += 30;
        $reasons[] = 'privilégie une connexion stable';
    } elseif ($input['priority'] === 'unlimited') {
        $score += 10;
    }
    $offer['score'] = round($score, 1);
    $offer['reasons'] = $reasons;
    $scored[] = $offer;
}

usort($scored, fn(array $a, array $b) => $b['score'] <=> $a['score']);
$best = $scored[0];
$reason = 'Cette offre ' . implode(', ', array_slice($best['reasons'], 0, 3)) . '. Elle convient à un foyer de ' . str_replace('-', ' à ', $input['people']) . ' personne(s).';

jsonResponse([
    'recommended' => $best,
    'alternatives' => array_slice($scored, 1, 2),
    'consumption' => $consumption,
    'neededSpeed' => $neededSpeed,
    'explanation' => $reason,
]);

