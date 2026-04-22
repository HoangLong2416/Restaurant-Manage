<?php
require_once 'config/connect.php';

$sql = "
    SELECT d1.idBan, d1.TrangThai
    FROM donhang d1
    INNER JOIN (
        SELECT idBan, MAX(id) as maxId
        FROM donhang
        GROUP BY idBan
    ) d2
    ON d1.id = d2.maxId
";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){
    $data[$row['idBan']] = (int)$row['TrangThai'];
}

echo json_encode($data);