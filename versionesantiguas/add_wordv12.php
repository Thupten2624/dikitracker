<?php
require 'db.php';

if(isset($_POST['word']) && !empty($_POST['word'])){
    $word = trim($_POST['word']);
    $wordEsc = $link->real_escape_string($word);
    
    // Verificar si ya existe
    $result = $link->query("SELECT id FROM words_history WHERE word='$wordEsc'");
    if($result->num_rows > 0){
        echo json_encode(['success'=>false,'message'=>'Word already exists / Słowo już istnieje']);
        exit;
    }
    
    // Construir URL
    $url = 'https://www.diki.pl/slownik-angielskiego?q=' . urlencode($word);
    
    // Verificar que la URL existe (código 200)
    $headers = @get_headers($url);
    if(!$headers || strpos($headers[0], '200') === false){
        echo json_encode(['success'=>false,'message'=>'Word not found on Diki / Słowo nie istnieje w Diki']);
        exit;
    }
    
    // Insertar
    $link->query("INSERT INTO words_history (word,url,status) VALUES ('$wordEsc','$url','pending')");
    echo json_encode(['success'=>true,'url'=>$url]);
}
?>
