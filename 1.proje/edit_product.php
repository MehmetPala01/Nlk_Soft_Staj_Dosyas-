<?php
session_start();
include 'config.php';
include 'header.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    
    $sql = "SELECT * FROM products WHERE id='$product_id' AND user_id='$user_id'";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        echo "Ürün bulunamadı!";
        exit();
    }

    $row = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $description = $_POST['product_description'];

    $sql = "UPDATE products SET 
                product_name='$name',
                product_price='$price',
                product_description='$description'
            WHERE id='$product_id' AND user_id='$user_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Hata: " . $conn->error;
    }
}

?>

<h2>Ürünü Düzenle</h2>
<form method="post" action="">
    Ürün Adı: <input type="text" name="product_name" value="<?php echo $row['product_name']; ?>" required><br>
    Fiyat: <input type="number" step="0.01" name="product_price" value="<?php echo $row['product_price']; ?>" required><br>
    Açıklama: <textarea name="product_description"><?php echo $row['product_description']; ?></textarea><br>
    <button type="submit">Güncelle</button>
</form>
<a href="dashboard.php">Geri Dön</a>
<?php
include 'footer.php';
?>