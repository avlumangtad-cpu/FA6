<?php
require_once 'db.php';
$conn = get_db_connection();

$result = $conn->query('SELECT * FROM dogs ORDER BY created_at DESC');
$dogs = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $dogs[] = $row;
    }
    $result->free();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dog View</title>
</head>
<body style="margin:0;background:#321a5f;color:#fff9ff;font-family:Arial,Helvetica,sans-serif;min-height:100vh;">
    <div style="max-width:980px;margin:40px auto;padding:24px;border-radius:20px;background:rgba(110,61,168,0.95);box-shadow:0 24px 60px rgba(0,0,0,0.24);">
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:18px;">
            <div>
                <div style="font-size:0.8rem;letter-spacing:0.25em;text-transform:uppercase;color:#f0e1ff;">Dog roster</div>
                <h1 style="margin:8px 0 0;font-size:2.2rem;color:#fff9ff;">Pack list</h1>
            </div>
            <a href="dogregister.php" style="padding:12px 18px;border-radius:14px;background:#b99dff;color:#12021f;text-decoration:none;font-weight:700;">Add a pup</a>
        </div>
        <p style="margin:0 0 24px;color:#f2e7ff;">A compact, cheerful view of every furry friend stored in the database.</p>
        <?php if (count($dogs) === 0): ?>
            <div style="padding:18px;border-radius:16px;background:#4f2b81;color:#fff9ff;text-align:center;">No dogs yet — let’s add one and make this list sparkle.</div>
        <?php else: ?>
            <table style="width:100%;border-collapse:separate;border-spacing:0 10px;">
                <thead>
                    <tr style="color:#dac0ff;font-size:0.85rem;text-transform:uppercase;letter-spacing:0.12em;">
                        <th style="text-align:left;padding:14px 12px;">#</th>
                        <th style="text-align:left;padding:14px 12px;">Name</th>
                        <th style="text-align:left;padding:14px 12px;">Breed</th>
                        <th style="text-align:left;padding:14px 12px;">Age</th>
                        <th style="text-align:left;padding:14px 12px;">Address</th>
                        <th style="text-align:left;padding:14px 12px;">Color</th>
                        <th style="text-align:left;padding:14px 12px;">Height</th>
                        <th style="text-align:left;padding:14px 12px;">Weight</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dogs as $dog): ?>
                        <tr style="background:rgba(255,255,255,0.05);border-radius:14px;">
                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($dog['id']); ?></td>
                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($dog['name']); ?></td>
                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($dog['breed']); ?></td>
                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($dog['age']); ?></td>
                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($dog['address']); ?></td>
                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($dog['color']); ?></td>
                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($dog['height']); ?></td>
                            <td style="padding:14px 12px;"><?php echo htmlspecialchars($dog['weight']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>