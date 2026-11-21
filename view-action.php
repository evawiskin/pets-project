
<?php

// Connect to the database
include "db.php";
$conn = connect();


// ------------------------------------
// 1. GET AND VALIDATE PET ID
// ------------------------------------

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid pet ID.");
}


// ------------------------------------
// 2. UPDATE LAST VIEWED
// ------------------------------------

$sql = "UPDATE `new` SET last_viewed = NOW() WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    http_response_code(500);
    $stmt->close();
    $conn->close();
    exit("Unable to update pet viewing information.");
}

$stmt->close();


// ------------------------------------
// 3. RETRIEVE PET DETAILS
// ------------------------------------

$sql = "SELECT id, name, age, type FROM `new` WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$pet = $result->fetch_assoc();

if (!$pet) {
    http_response_code(404);
    $stmt->close();
    $conn->close();
    exit("Pet not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pet Details</title>

    <link rel="stylesheet" href="display-all-pets.css">
</head>

<body>

    <?php include "menu.php"; ?>

    <main class="page-content">

        <h1>Pet Details</h1>

        <!-- Display pet information -->

        <form action="display-all-pets-edit.php" method="GET" class="pet-form">

            <label>
                ID:
                <input type="text"
                       value="<?= (int) $pet['id'] ?>"
                       readonly>
            </label>

            <label>
                Name:
                <input type="text"
                       value="<?= htmlspecialchars($pet['name']) ?>"
                       readonly>
            </label>

            <label>
                Age:
                <input type="text"
                       value="<?= (int) $pet['age'] ?>"
                       readonly>
            </label>

            <label>
                Type:
                <input type="text"
                       value="<?= htmlspecialchars($pet['type']) ?>"
                       readonly>
            </label>

            <!-- Return to registered pets -->

            <button type="submit" class="form-button">
                Back to Registered Pets
            </button>

        </form>

    </main>

</body>
</html>

<?php

// Close database resources
$stmt->close();
$conn->close();

?>
