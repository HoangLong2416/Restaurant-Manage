<?php

require_once 'config/connect.php';

header('Content-Type: application/json');

// =======================
// LẤY DANH SÁCH BÀN
// =======================

$sql = "

SELECT DISTINCT idBan

FROM donhang

WHERE DaThanhToan = 0

";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()){

    $idBan =
    (int)$row['idBan'];

    // =======================
    // CHECK MÓN ĐANG LÀM
    // =======================

    $check = $conn->query("

        SELECT COUNT(*) as total

        FROM chitietdonhang c

        INNER JOIN donhang d

        ON c.idDonHang = d.id

        WHERE d.idBan = $idBan

        AND d.DaThanhToan = 0

        AND c.TrangThai = 0
    ");

    $processing =
    $check->fetch_assoc();

    // còn món đang làm
    if($processing['total'] > 0){

        $data[$idBan] = 2;
    }

    // tất cả đã done
    else{

        $data[$idBan] = 1;
    }
}

echo json_encode($data);