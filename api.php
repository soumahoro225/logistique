<?php
require __DIR__ . '/common.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!logged_in()) { http_response_code(401); echo '{"error":"auth"}'; exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

$in = json_decode(file_get_contents('php://input'), true);
$cols = ['items', 'moves', 'salles'];
$a = $in['a'] ?? '';

try {
    if ($a === 'list') {
        $out = ['items' => new stdClass, 'moves' => new stdClass, 'salles' => new stdClass];
        foreach (db()->query('SELECT col, id, data FROM docs') as $r) {
            if (in_array($r['col'], $cols, true)) $out[$r['col']]->{$r['id']} = json_decode($r['data']);
        }
        echo json_encode($out, JSON_UNESCAPED_UNICODE);
        exit;
    }
    $col = $in['col'] ?? '';
    $id = $in['id'] ?? '';
    if (!in_array($col, $cols, true) || !preg_match('/^[A-Za-z0-9_-]{1,64}$/', $id)) {
        http_response_code(400); echo '{"error":"bad"}'; exit;
    }
    if ($a === 'put' && is_array($in['data'] ?? null)) {
        $json = json_encode($in['data'], JSON_UNESCAPED_UNICODE);
        if (strlen($json) > 20000) { http_response_code(413); exit; }
        db()->prepare('INSERT INTO docs (col, id, data) VALUES (?, ?, ?) ON CONFLICT(col, id) DO UPDATE SET data = excluded.data')
            ->execute([$col, $id, $json]);
        echo '{"ok":true}';
    } elseif ($a === 'del') {
        db()->prepare('DELETE FROM docs WHERE col = ? AND id = ?')->execute([$col, $id]);
        echo '{"ok":true}';
    } else {
        http_response_code(400); echo '{"error":"bad"}';
    }
} catch (Throwable $e) {
    http_response_code(500); echo '{"error":"server"}';
}
