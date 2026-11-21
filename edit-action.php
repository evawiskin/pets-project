<?php
include "db.php";
$conn = connect();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$name = trim($_POST['name'] ?? '');
$age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
$type = trim($_POST['type'] ?? '');

if (!$id || $id < 1 || $name === '' || $age === false || $age === null || $age < 0 || $type === '') {
    exit("Please provide a valid pet ID, name, non-negative age and type.");
}

// Save the changed details and record when the edit happened.
$stmt = $conn->prepare("UPDATE `new` SET name = ?, age = ?, type = ?, last_edited = NOW() WHERE id = ?");
$stmt->bind_param("sisi", $name, $age, $type, $id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: display-all-pets-edit.php?msg=updated");
exit;
?>
