<?php
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

echo "<h2>Hoşgeldin, " . $_SESSION['username'] . "!</h2>";

$sql = "SELECT p.id, p.product_name, p.product_price, p.product_description, c.category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id
        WHERE p.user_id = '$user_id'
        ORDER BY c.category_name";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>
            <tr>
                <th>ID</th>
                <th>Ürün Adı</th>
                <th>Fiyat</th>
                <th>Açıklama</th>
                <th>Kategori</th>
                <th>İşlemler</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['product_name']."</td>
                <td>".$row['product_price']."</td>
                <td>".$row['product_description']."</td>
                <td>".$row['category_name']."</td>
                <td>
                    <a href='edit_product.php?id=".$row['id']."'>Düzenle</a> | 
                    <a href='delete_product.php?id=".$row['id']."' onclick='return confirm(\"Silmek istediğinize emin misiniz?\");'>Sil</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>Henüz ürün eklenmemiş.</p>";
}

include 'footer.php';
?>
