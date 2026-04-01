<?php
$conn = new mysqli("localhost", "root", "", "local_seva");
$sql = "SELECT * FROM complaints ORDER BY Id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Shikayat List</title>
    <style>
        body { font-family: Arial; background-color: #f4f7f6; padding: 40px; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { background: #f39c12; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>

<div class="table-container">
    <h2>Sabhi Shikayaten</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Naam</th>
            <th>Mobile</th>
            <th>Shikayat</th>
            <th>Status</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['Id'] . "</td>";
                echo "<td>" . $row['Name'] . "</td>";
                echo "<td>" . $row['Mobile'] . "</td>";
                echo "<td>" . $row['Shikayat'] . "</td>";
                echo "<td><span class='badge'>" . $row['Status'] . "</span></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>Abhi koi shikayat nahi hai.</td></tr>";
        }
        ?>
    </table>
    <br>
    <a href="index.php">← Nayi Shikayat Darj Karein</a>
</div>

</body>
</html>