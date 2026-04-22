<?php
require 'db.php';

if(isset($_POST['word']) && !empty($_POST['word'])){
    $word = $link->real_escape_string(trim($_POST['word']));
    
    // Verificar si ya existe
    $result = $link->query("SELECT id FROM words_history WHERE word='$word'");
    if($result->num_rows > 0){
        echo json_encode(['success'=>false,'message'=>'Word already exists / Słowo już istnieje']);
        exit;
    }
    
    $url = 'https://www.diki.pl/slownik-angielskiego?q=' . urlencode($word);
    $link->query("INSERT INTO words_history (word,url,status) VALUES ('$word','$url','pending')");
    echo json_encode(['success'=>true,'url'=>$url]);
}
?>