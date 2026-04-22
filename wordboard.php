<?php
// wordboard.php — devuelve listado combinado JSON (para debug)
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$sql = "
SELECT 
    wh.id,
    wh.word,
    wh.url,
    wh.status,
    DATE_FORMAT(wh.created_at, '%Y-%m-%d %H:%i:%s') AS created_at,
    COALESCE(wn.content, '') AS note,
    DATE_FORMAT(wn.updated_at, '%Y-%m-%d %H:%i:%s') AS updated_at
FROM 
    words_history wh
LEFT JOIN 
    word_notes wn ON wh.id = wn.word_id
ORDER BY 
    wh.created_at DESC
LIMIT 200
";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['error' => 'SQL Error: ' . $conn->error]);
    $conn->close();
    exit;
}

$rows = [];
while ($r = $result->fetch_assoc()) $rows[] = $r;

echo json_encode($rows, JSON_UNESCAPED_UNICODE);
$conn->close();
?>