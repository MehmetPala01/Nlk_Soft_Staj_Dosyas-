<?php
session_start();
include 'config.php';
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $description = $_POST['product_description'];
    $category_id = $_POST['category_id'];

    $sql = "INSERT INTO products (user_id, product_name, product_price, product_description, category_id)
            VALUES ('$user_id', '$name', '$price', '$description', '$category_id')";

    if ($conn->query($sql) === TRUE) {
        echo "Ürün başarıyla eklendi! <a href='dashboard.php'>Panele dön</a>";
    } else {
        echo "Hata: " . $conn->error;
    }
}

?>

<h2>Ürün Ekle</h2>
<form method="post" action="">
    Ürün Adı: <input type="text" name="product_name" required><br>
    Fiyat: <input type="number" step="0.01" name="product_price" required><br>
    Açıklama: <textarea name="product_description"></textarea><br>
    Kategori: 
    <select name="category_id" required>
        <?php
        $sql = "SELECT * FROM categories";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo "<option value='".$row['id']."'>".$row['category_name']."</option>";
        }
        ?>
    </select><br>
    <button type="submit">Ekle</button>
</form>
<a href="dashboard.php">Geri Dön</a>
<?php
include 'footer.php';
?>