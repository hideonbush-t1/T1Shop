<?php
// Guest/search_suggest.php
header('Content-Type: application/json; charset=utf-8');
include "../model/connect.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($q === '') {
    echo json_encode([]);
    exit;
}

// Lấy tối đa 5 sản phẩm có tên chứa từ khóa
$sql = "SELECT ID_Pro, NamePro 
        FROM product 
        WHERE NamePro LIKE ? 
        LIMIT 5";
$stmt = $conn->prepare($sql);
$like = "%{$q}%";
$stmt->bind_param("s", $like);
$stmt->execute();
$res = $stmt->get_result();

$suggestions = [];
while ($row = $res->fetch_assoc()) {
    $suggestions[] = [
        'id'   => $row['ID_Pro'],
        'name' => $row['NamePro'],
    ];
}

echo json_encode($suggestions);
