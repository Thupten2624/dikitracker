<?php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

if (isset($_POST['word']) && !empty(trim($_POST['word']))) {
    $word = trim($_POST['word']);
    $wordEsc = $conn->real_escape_string($word);
    
    // Verificar si ya existe en la base de datos
    $result = $conn->query("SELECT id FROM words_history WHERE word='$wordEsc'");
    if ($result && $result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Word already exists / Słowo już istnieje']);
        exit;
    }
    
    // Construir URL Diki (SIEMPRE se crea, sin verificar HTTP)
    $url = 'https://www.diki.pl/slownik-angielskiego?q=' . urlencode($word);
    
    // Insertar registro en la base de datos
    $stmt = $conn->prepare("INSERT INTO words_history (word, url, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("ss", $word, $url);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'url' => $url, 'message' => 'Word added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Missing word parameter']);
}
?>

