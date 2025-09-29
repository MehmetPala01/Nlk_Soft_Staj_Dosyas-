<?php
include 'config.php';
include 'header.php';
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Kayıt başarılı. <a href='login.php'>Giriş yap</a>";
    } else {
        echo "Hata: " . $sql . "<br>" . $conn->error;
    }
}


?>

<form method="post" action="">
    Kullanıcı Adı: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Şifre: <input type="password" name="password" required><br>
    <button type="submit">Kayıt Ol</button>
</form>
<?php
include 'footer.php';
?>