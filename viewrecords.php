<?php
require_once "./db/conn.php";
require_once "./includes/header.php";

$result = $conn->query("SELECT * FROM client_info");
?>

<div class="w-75 mx-auto mt-5">
    <h2>Records</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Address</th>
                <th>City</th>
                <th>Province</th>
                <th>Area Code</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['client_id'] ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= htmlspecialchars($row['city']) ?></td>
                <td><?= htmlspecialchars($row['province']) ?></td>
                <td><?= htmlspecialchars($row['postalcode']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="index.php" class="btn btn-secondary">Back</a>
</div>

<?php require_once "./includes/footer.php" ?>
