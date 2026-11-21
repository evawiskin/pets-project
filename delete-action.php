
<?php

include "db.php";

$conn = connect();

// Check that the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request.");
}

// Get the pet ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid or missing pet ID.");
}

// Delete the pet
$query = "DELETE FROM new WHERE id=?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows == 1) {

        $stmt->close();
        $conn->close();

        header("Location: display-all-pets-edit.php?msg=success");
        exit;

    } else {

        $stmt->close();
        $conn->close();

        header("Location: display-all-pets-edit.php?msg=notfound");
        exit;

    }

} else {

    echo "Error deleting pet: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>
