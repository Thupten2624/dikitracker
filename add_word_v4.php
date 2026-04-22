<?php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

if (isset($_POST['word']) && !empty(trim($_POST['word']))) {
    $word = trim($_POST['word']);
    $wordEsc = $conn->real_escape_string($word);
    
    // Verificar si ya existe
    $result = $conn->query("SELECT id FROM words_history WHERE word='$wordEsc'");
    if ($result && $result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Word already exists / Słowo już istnieje']);
        exit;
    }
    
    // Construir URL Diki
    $url = 'https://www.diki.pl/slownik-angielskiego?q=' . urlencode($word);
    
    // Verificar que existe (HTTP 200)
    $headers = @get_headers($url);
    if (!$headers || strpos($headers[0], '200') === false) {
        echo json_encode(['success' => false, 'message' => 'Word not found on Diki / Słowo nie istnieje w Diki']);
        exit;
    }
    
    // Insertar registro
    $stmt = $conn->prepare("INSERT INTO words_history (word, url, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("ss", $word, $url);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'url' => $url]);
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Missing word parameter']);
}
?>

