<?php
$title = "View Records";
require_once './includes/header.php';
require_once './db/conn.php';

$sql = "SELECT * FROM client_info";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-5">
    <h2 class="mb-4">Client Records</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Address</th>
                <th>City</th>
                <th>Province</th>
                <th>Postal Code</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {

                // SAFETY CHECK
                if (!isset($row['Client_id'])) continue;

                echo "<tr>";
                echo "<td>{$row['Client_id']}</td>";
                echo "<td>{$row['email']}</td>";
                echo "<td>{$row['address']}</td>";
                echo "<td>{$row['city']}</td>";
                echo "<td>{$row['province']}</td>";
                echo "<td>{$row['postalcode']}</td>";
                echo "<td><a href='delete.php?id={$row['Client_id']}' class='btn btn-danger btn-sm'>Delete</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>No Records Found</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-primary">Add New</a>
</div>

<?php require_once './includes/footer.php'; ?>
