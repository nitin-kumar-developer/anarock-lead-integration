<?php
include_once('api/anarock_api.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $campaign_id = $_POST['campaign_id'] ?? '';
    $country_code = $_POST['country_code'] ?? 'in';

    $response = hit_api($name, $phone, $email, $campaign_id, $country_code);

    echo "<script>alert('Form submitted successfully!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Anarock Lead Form</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Anarock Lead Form</h2>
        <form method="POST" action="">
            <label>Full Name:</label>
            <input type="text" name="name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Phone:</label>
            <input type="text" name="phone" required>

            <label>Campaign ID:</label>
            <input type="text" name="campaign_id" required>

            <label>Country Code:</label>
            <input type="text" name="country_code" value="in">

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
