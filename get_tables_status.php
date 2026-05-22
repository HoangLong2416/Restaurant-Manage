<?php

require_once 'config/connect.php';

$sql = "

SELECT
    id,
    TrangThai

FROM ban
";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){

    $data[] = [

        "id" => (int)$row['id'],

        "TrangThai" => (int)$row['TrangThai']
    ];
}

echo json_encode($data);