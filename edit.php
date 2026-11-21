<?php
include "db.php";

$conn = connect();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("Invalid pet ID.");
}

$stmt = $conn->prepare("SELECT id, name, age, type FROM `new` WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$pet = $stmt->get_result()->fetch_assoc();

if (!$pet) {
    exit("Pet not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet</title>
    <link rel="stylesheet" href="display-all-pets.css">
</head>
<body>

    <?php include "menu.php"; ?>

    <main class="page-content">
        <h1>Edit <?= htmlspecialchars($pet['name']) ?></h1>

        <form action="edit-action.php" method="POST" class="pet-form">

            <label>
                Name:
                <input type="text" name="name"
                       value="<?= htmlspecialchars($pet['name']) ?>" required>
            </label>

            <label>
                Age:
                <input type="number" name="age" min="0"
                       value="<?= (int) $pet['age'] ?>" required>
            </label>

            <label>
                Type:
                <input type="text" name="type"
                       value="<?= htmlspecialchars($pet['type']) ?>" required>
            </label>

            <input type="hidden" name="id" value="<?= (int) $pet['id'] ?>">

            <button type="submit" class="form-button">Update pet</button>

        </form>
    </main>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>