
<?php
include "db.php";

$conn = connect();

$show_results = false;
$user_search_string = "";

if (isset($_POST['search'])) {

    $show_results = true;

    $user_search_string = trim($_POST['search']);

    $result = find_pet($user_search_string, $conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search for a Pet</title>

    <link rel="stylesheet" href="display-all-pets.css">

</head>
<body>

    <?php include "menu.php"; ?>

    <main class="page-content">

        <h1>Search for a Pet</h1>

        <form action="search.php" method="POST" class="pet-form">

            <label>
                Enter part of a pet's name:

                <input
                    type="text"
                    name="search"
                    value="<?= htmlspecialchars($user_search_string) ?>"
                    required
                >
            </label>

            <div class="form-buttons">

                <button type="submit" class="form-button">
                    Find Pet
                </button>

            </div>

        </form>


        <?php if ($show_results): ?>

            <h2>Search Results</h2>

            <?php if ($result->num_rows > 0): ?>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Type</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php while ($row = $result->fetch_array(MYSQLI_ASSOC)): ?>

                                <tr>
                                    <td><?= (int) $row["id"] ?></td>

                                    <td><?= htmlspecialchars($row["name"]) ?></td>

                                    <td><?= (int) $row["age"] ?></td>

                                    <td><?= htmlspecialchars($row["type"]) ?></td>

                                    <td>
                                        <a href="edit.php?id=<?= (int) $row["id"] ?>"
                                           class="table-link">
                                            Edit
                                        </a>
                                    </td>

                                    <td>
                                        <a href="delete-action.php?id=<?= (int) $row["id"] ?>"
                                           class="table-link">
                                            Delete
                                        </a>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p class="notice">
                    No pets were found matching your search.
                </p>

            <?php endif; ?>

        <?php endif; ?>

    </main>

</body>
</html>
