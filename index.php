<!DOCTYPE html>
<html>
<head>
    <title>Local Seva Mathura</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #eef2f3; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        input, textarea { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        button { width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #219150; }
        .admin-link { display: block; text-align: center; margin-top: 15px; color: #3498db; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Shikayat Darj Karein</h2>
    <form action="submit.php" method="POST">
        <input type="text" name="naam" placeholder="Aapka Naam" required>
        <input type="text" name="phone" placeholder="Mobile Number" required title="10 digit number">
        <textarea name="msg" rows="4" placeholder="Apni Samasya Likhein..." required></textarea>
        <button type="submit">Submit Karein</button>
    </form>
    <a href="view_complaints.php" class="admin-link">Admin View (Saari Shikayaten)</a>
</div>

</body>
</html>