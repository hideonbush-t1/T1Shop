<?php
include ("../model/control_product.php");
$model = new product();

$offset = isset($_POST['offset']) ? (int)$_POST['offset'] : 0;
$limit = 12;

$CategoryPro = "TEAM KIT";
$allProducts = $model->select_product_by_category($CategoryPro);
$products = array_slice(iterator_to_array($allProducts), $offset, $limit);
$productCount = count($products);

// In HTML sản phẩm
foreach ($products as $row) {
    echo '<div class="col-3 justify-content-center mb-4 px-2">';
echo '<a href="chitiet.php?id=' . $row['ID_Pro'] . '" class="d-flex justify-content-center" style="text-decoration: none;">';
echo '<div class="card card-hover text-center" style="width:100%; border: 1px solid #555; background-color: #2c2c2c; border-radius: 8px;">';
echo '<img class="card-img-top" src="../upload/' . $row['Picture'] . '" alt="' . $row['NamePro'] . '" style="border-bottom: 1px solid #444;">';
echo '<div class="card-body p-2">';
echo '<h6 class="card-title" style="color: white; font-size: 16px; text-align: left; margin-left: 10px;">' . $row['NamePro'] . '</h6>';
echo '<p class="card-text" style="color: white; font-size: 15px; font-weight: bold; text-align: left; margin-left: 10px;">' . number_format($row['PricePro'], 0, ',', '.') . '₫</p>';
echo '</div>';
echo '</div>';
echo '</a>';
echo '</div>';
}

// Nếu sản phẩm ít hơn limit thì gửi thêm dấu hiệu "END"
if ($productCount < $limit) {
    echo '<script>$("#load-more").hide();</script>';
}
?>
