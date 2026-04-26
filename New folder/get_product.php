<?php
include "admin_config.php";

$id = intval($_POST['id']);
$q = "SELECT * FROM products WHERE id = $id LIMIT 1";
$r = mysqli_query($conn, $q);

if(mysqli_num_rows($r)){
    echo json_encode(mysqli_fetch_assoc($r));
} else {
    echo json_encode([]);
}
