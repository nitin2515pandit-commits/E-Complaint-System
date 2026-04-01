<?php
// Database connection setup
$host = "localhost";
$user = "root";
$pass = "";
$db   = "local_seva";

$conn = new mysqli($host, $user, $pass, $db);

// Connection check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form se data lena
    $n = $_POST['naam'];
    $p = $_POST['phone'];
    $m = $_POST['msg'];

    // SQL Query
    $sql = "INSERT INTO complaints (Name, Mobile, Shikayat, Status) VALUES ('$n', '$p', '$m', 'Pending')";

    if ($conn->query($sql) === TRUE) {
        echo "<div style='text-align:center; margin-top:100px; font-family:Arial;'>";
        echo "<h1 style='color:#27ae60;'>✅ Safaltapurvak Darj Ho Gayi!</h1>";
        echo "<p>Aapki shikayat database mein save ho chuki hai.</p>";
        echo "<br><a href='index.php' style='padding:10px 20px; background:#3498db; color:white; text-decoration:none; border-radius:5px;'>Wapas Jayein</a>";
        echo "</div>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>