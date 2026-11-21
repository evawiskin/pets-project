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
    <title>Delete Pet</title>
    <link rel="stylesheet" href="display-all-pets.css">
</head>
<body>

    <?php include "menu.php"; ?>

    <main class="page-content">

        <h1>Delete <?= htmlspecialchars($pet['name']) ?></h1>

        <p>Are you sure you want to delete this pet?</p>

        <form action="delete-action.php" method="POST"
              class="pet-form"
              onsubmit="return confirm('Are you sure you want to delete this pet?');">

            <label>
                Name:
                <input type="text"
                       value="<?= htmlspecialchars($pet['name']) ?>"
                       readonly>
            </label>

            <label>
                Age:
                <input type="number"
                       value="<?= (int) $pet['age'] ?>"
                       readonly>
            </label>

            <label>
                Type:
                <input type="text"
                       value="<?= htmlspecialchars($pet['type']) ?>"
                       readonly>
            </label>

            <input type="hidden" name="id" value="<?= (int) $pet['id'] ?>">

            <div class="form-buttons">
                <button type="submit" class="form-button">Delete pet</button>

                <a href="display-all-pets-edit.php" class="form-button cancel-button">
                    Cancel
                </a>
            </div>

        </form>

    </main>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>