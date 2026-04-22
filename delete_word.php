<?php
require 'db.php';

if(isset($_POST['id'])){
    $id = intval($_POST['id']);
    $link->query("DELETE FROM words_history WHERE id=$id");
    echo json_encode(['success'=>true]);
}
?>