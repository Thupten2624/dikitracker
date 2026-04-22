<?php
require 'db.php';

$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
$search = isset($_GET['search']) ? $link->real_escape_string($_GET['search']) : '';

$sql = "SELECT * FROM words_history WHERE 1";
if($status=='pending' || $status=='reviewed'){
    $sql .= " AND status='$status'";
}
if($search != ''){
    $sql .= " AND word LIKE '%$search%'";
}
$sql .= " ORDER BY word $order";

$result = $link->query($sql);
$words = [];
while($row = $result->fetch_assoc()){
    $words[] = $row;
}

echo json_encode($words);
?>