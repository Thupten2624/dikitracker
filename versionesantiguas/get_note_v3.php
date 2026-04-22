<?php
// get_note.php
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$id = intval($_GET['word_id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['content' => '']);
    $conn->close();
    exit;
}

$stmt = $conn->prepare("SELECT content FROM word_notes WHERE word_id = ?");
if (!$stmt) {
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    $conn->close();
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // devolvemos el contenido tal cual (puede contener HTML)
    echo json_encode(['content' => $row['content']]);
} else {
    echo json_encode(['content' => '']);
}

$stmt->close();
$conn->close();
?>