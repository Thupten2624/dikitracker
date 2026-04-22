<?php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

$word_id = isset($_POST['word_id']) ? intval($_POST['word_id']) : 0;
$content = isset($_POST['content']) ? trim($_POST['content']) : '';

if (!$word_id) {
    echo json_encode(['success' => false, 'message' => 'Missing word ID']);
    exit;
}

// Verificar si ya existe nota
$result = $conn->query("SELECT id FROM word_notes WHERE word_id = $word_id");
if ($result && $result->num_rows > 0) {
    $stmt = $conn->prepare("UPDATE word_notes SET content=? WHERE word_id=?");
    $stmt->bind_param("si", $content, $word_id);
} else {
    $stmt = $conn->prepare("INSERT INTO word_notes (word_id, content) VALUES (?, ?)");
    $stmt->bind_param("is", $word_id, $content);
}
$stmt->execute();

echo json_encode(['success' => true, 'message' => 'Note saved']);
$stmt->close();
$conn->close();
?>
