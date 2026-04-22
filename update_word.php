<?php
require 'db.php';

if(isset($_POST['id'], $_POST['status'])){
    $id = intval($_POST['id']);
    $status = $link->real_escape_string($_POST['status']);
    $link->query("UPDATE words_history SET status='$status' WHERE id=$id");
    echo json_encode(['success'=>true]);
}
?>