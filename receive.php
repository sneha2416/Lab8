    <?php
    $title = "Received";
    require_once './includes/header.php';
    require_once './db/conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Read input values
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $city = mysqli_real_escape_string($conn, $_POST['city']);
        $province = mysqli_real_escape_string($conn, $_POST['province']);
        $postal = mysqli_real_escape_string($conn, $_POST['postal_code']);

        // SQL Insert Query
        $sql = "INSERT INTO client_info (email, address, city, province, postalcode)
                VALUES ('$email', '$address', '$city', '$province', '$postal')";

        // Execute query
        if (mysqli_query($conn, $sql)) {
            echo "<div class='container mt-5'><h2>Record added successfully!</h2></div>";
        } else {
            echo "<div class='container mt-5'><h2>Error: " . mysqli_error($conn) . "</h2></div>";
        }
    }

    require_once './includes/footer.php';
    ?>
