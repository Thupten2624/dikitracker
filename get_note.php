<?php
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$word_id = isset($_GET['word_id']) ? intval($_GET['word_id']) : 0;
if (!$word_id) {
    echo json_encode(['content' => '']);
    exit;
}

$stmt = $conn->prepare("SELECT content FROM word_notes WHERE word_id = ? LIMIT 1");
$stmt->bind_param("i", $word_id);
$stmt->execute();
$stmt->bind_result($content);
$stmt->fetch();

echo json_encode(['content' => $content ?? ''], JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>
