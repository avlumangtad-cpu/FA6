<?php
require_once 'db.php';
$conn = get_db_connection();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $breed = trim($_POST['breed'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $address = trim($_POST['address'] ?? '');
    $color = trim($_POST['color'] ?? '');
    $height = trim($_POST['height'] ?? '');
    $weight = trim($_POST['weight'] ?? '');

    if ($name === '' || $breed === '' || $age <= 0 || $address === '' || $color === '' || $height === '' || $weight === '') {
        $message = 'Please fill in all fields with valid values.';
    } else {
        $stmt = $conn->prepare('INSERT INTO dogs (name, breed, age, address, color, height, weight) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssissss', $name, $breed, $age, $address, $color, $height, $weight);
        if ($stmt->execute()) {
            $message = 'Dog information saved successfully. The pup is officially part of the crew!';
            $name = $breed = $address = $color = $height = $weight = '';
            $age = 0;
        } else {
            $message = 'Oops, something went wrong: ' . $stmt->error;
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dog Register</title>
</head>
<body style="margin:0;background:#2c1643;color:#fff8ff;font-family:Arial,Helvetica,sans-serif;min-height:100vh;">
    <div style="max-width:700px;margin:40px auto;padding:24px;border-radius:20px;background:rgba(104,53,152,0.95);box-shadow:0 24px 60px rgba(0,0,0,0.24);">
        <div style="text-align:center;margin-bottom:22px;">
            <div style="font-size:0.9rem;letter-spacing:0.32em;text-transform:uppercase;color:#e2d4ff;">Pup portal</div>
            <h1 style="margin:14px 0 0;font-size:2.2rem;color:#fff9ff;">Add a new dog</h1>
            <p style="margin:10px auto 0;max-width:560px;color:#f0e5ff;"></p>
        </div>
        <?php if ($message !== ''): ?>
            <div style="padding:14px 16px;margin-bottom:20px;border-radius:16px;background:#472b74;color:#fff8ff;line-height:1.5;"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post" action="dogregister.php" style="display:grid;gap:14px;">
            <label style="display:block;font-weight:700;color:#fff7ff;">Name
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required style="width:100%;margin-top:8px;padding:12px 14px;border:none;border-radius:14px;background:#4d2f7d;color:#fff;" />
            </label>
            <label style="display:block;font-weight:700;color:#fff7ff;">Breed
                <input type="text" id="breed" name="breed" value="<?php echo htmlspecialchars($breed ?? ''); ?>" required style="width:100%;margin-top:8px;padding:12px 14px;border:none;border-radius:14px;background:#4d2f7d;color:#fff;" />
            </label>
            <label style="display:block;font-weight:700;color:#fff7ff;">Age
                <input type="number" id="age" name="age" min="1" value="<?php echo htmlspecialchars($age ?? ''); ?>" required style="width:100%;margin-top:8px;padding:12px 14px;border:none;border-radius:14px;background:#4d2f7d;color:#fff;" />
            </label>
            <label style="display:block;font-weight:700;color:#fff7ff;">Address
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address ?? ''); ?>" required style="width:100%;margin-top:8px;padding:12px 14px;border:none;border-radius:14px;background:#4d2f7d;color:#fff;" />
            </label>
            <label style="display:block;font-weight:700;color:#fff7ff;">Color
                <input type="text" id="color" name="color" value="<?php echo htmlspecialchars($color ?? ''); ?>" required style="width:100%;margin-top:8px;padding:12px 14px;border:none;border-radius:14px;background:#4d2f7d;color:#fff;" />
            </label>
            <label style="display:block;font-weight:700;color:#fff7ff;">Height
                <input type="text" id="height" name="height" value="<?php echo htmlspecialchars($height ?? ''); ?>" required style="width:100%;margin-top:8px;padding:12px 14px;border:none;border-radius:14px;background:#4d2f7d;color:#fff;" />
            </label>
            <label style="display:block;font-weight:700;color:#fff7ff;">Weight
                <input type="text" id="weight" name="weight" value="<?php echo htmlspecialchars($weight ?? ''); ?>" required style="width:100%;margin-top:8px;padding:12px 14px;border:none;border-radius:14px;background:#4d2f7d;color:#fff;" />
            </label>
            <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:4px;">
                <button type="submit" style="flex:1;min-width:130px;padding:14px 18px;border:none;border-radius:14px;background:#c686ff;color:#12021f;font-weight:700;cursor:pointer;">Save</button>
                <a href="dogview.php" style="flex:1;min-width:130px;padding:14px 18px;border-radius:14px;background:#55308f;color:#f7e5ff;text-align:center;text-decoration:none;font-weight:700;">View Dogs</a>
            </div>
        </form>
    </div>
</body>
</html>