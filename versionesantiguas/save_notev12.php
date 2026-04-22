<?php
// save_note.php — guarda nota de palabra
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$word_id = isset($_POST['word_id']) ? intval($_POST['word_id']) : 0;
$content = isset($_POST['content']) ? $_POST['content'] : '';

if(!$word_id){
    echo json_encode(['success'=>false,'message'=>'Invalid word ID']);
    exit;
}

// verifica si ya existe
$sql_check = "SELECT id FROM word_notes WHERE word_id = $word_id LIMIT 1";
$result = $conn->query($sql_check);

if($result && $result->num_rows){
    // actualizar
    $stmt = $conn->prepare("UPDATE word_notes SET content=?, updated_at=NOW() WHERE word_id=?");
    $stmt->bind_param('si', $content, $word_id);
    $stmt->execute();
} else {
    // insertar
    $stmt = $conn->prepare("INSERT INTO word_notes(word_id, content, updated_at) VALUES(?,?,NOW())");
    $stmt->bind_param('is', $word_id, $content);
    $stmt->execute();
}

$stmt->close();
$conn->close();

echo json_encode(['success'=>true]);
?>