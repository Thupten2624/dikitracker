<?php
// save_note.php
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$id = intval($_POST['word_id'] ?? 0);
$content = $_POST['content'] ?? '';

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid word ID']);
    $conn->close();
    exit;
}

// Prepared statement para INSERT / UPDATE (ON DUPLICATE KEY)
$stmt = $conn->prepare("
  INSERT INTO word_notes (word_id, content)
  VALUES (?, ?)
  ON DUPLICATE KEY UPDATE
    content = VALUES(content),
    updated_at = CURRENT_TIMESTAMP
");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
    $conn->close();
    exit;
}

$stmt->bind_param("is", $id, $content);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error ?: $conn->error]);
}

$stmt->close();
$conn->close();
?>