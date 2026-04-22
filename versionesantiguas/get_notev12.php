<?php
// get_note.php — devuelve la nota de la palabra en JSON
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$word_id = isset($_GET['word_id']) ? intval($_GET['word_id']) : 0;
if(!$word_id){
    echo json_encode(['content'=>'']);
    exit;
}

$sql = "SELECT content FROM word_notes WHERE word_id = $word_id LIMIT 1";
$result = $conn->query($sql);

$content = '';
if($result && $row = $result->fetch_assoc()){
    $content = $row['content'];
}

echo json_encode(['content'=>$content], JSON_UNESCAPED_UNICODE);
$conn->close();
?>