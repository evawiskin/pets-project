<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add a Pet</title>

    <link rel="stylesheet" href="display-all-pets.css">
</head>

<body>

    <?php include "menu.php"; ?>

    <main class="page-content">

        <h1>Add a Pet</h1>

        <form action="add-a-pet-action.php" method="POST" class="pet-form">

            <label>
                Name:
                <input type="text" name="name" required>
            </label>

            <label>
                Age:
                <input type="number" name="age" min="0" required>
            </label>

            <label>
                Type:
                <input type="text" name="type" required>
            </label>

            <button type="submit" class="form-button">
                Add Pet Details
            </button>

        </form>

    </main>

</body>
</html>