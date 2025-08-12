<? 

session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background: linear-gradient(to right, #f8cdda, #1d2b64);">
    
    <div class="box">
        <h1>Welcome to the Admin Page</h1>
        <h4>Hello, <span><?= $_SESSION['name']; ?>!</span></h4>
        <h4>Your email: <span><?= $_SESSION['email']; ?></span></h4>
        <button onclick="window.location.href='logout.php'">Logout</button>
    </div>
</body>
</html>

