
<?php
// Connect to the database
include "db.php";
$conn = connect();


// ------------------------------------
// 1. PAGINATION
// ------------------------------------

$results_per_page = 20;

// Find how many pets are in the database
$count_query = "SELECT COUNT(*) FROM `new`";
$count_result = $conn->query($count_query);
$total_records = (int) $count_result->fetch_row()[0];

// Calculate how many pages are needed
$total_pages = (int) ceil($total_records / $results_per_page);

// Get the page number from the URL
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

// If no valid page is provided, use page 1
if (!$page || $page < 1) {
    $page = 1;
}

// Make sure the page number is not greater than the last page
$total_pages = max(1, $total_pages);
$page = min($page, $total_pages);

// Calculate which record to start displaying
$offset = ($page - 1) * $results_per_page;


// ------------------------------------
// 2. GET PETS FROM THE DATABASE
// ------------------------------------

// Display the most recently viewed or edited pets first
$sql = "SELECT * FROM `new`
        ORDER BY GREATEST(
            COALESCE(last_viewed, '1000-01-01 00:00:00'),
            COALESCE(last_edited, '1000-01-01 00:00:00')
        ) DESC, id DESC
        LIMIT ?, ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $offset, $results_per_page);
$stmt->execute();

$result = $stmt->get_result();


// ------------------------------------
// 3. SUCCESS AND ERROR MESSAGES
// ------------------------------------

$message = $_GET['msg'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registered Pets</title>

    <link rel="stylesheet" href="display-all-pets.css">
</head>

<body>

    <?php include "menu.php"; ?>

    <main class="page-content">

        <h1>Registered Pets</h1>


        <!-- Success and error messages -->

        <?php if ($message === 'success'): ?>

            <p class="success">Pet successfully deleted.</p>

        <?php elseif ($message === 'updated'): ?>

            <p class="success">Pet successfully updated.</p>

        <?php elseif ($message === 'notfound'): ?>

            <p class="notice">
                Pet could not be found. It may already have been deleted.
            </p>

        <?php endif; ?>
        <!-- Activity colour key -->

        <div class="activity-key" aria-label="Row colour key">

            <span>
                <i class="key-swatch edited"></i>
                Last activity: edited
            </span>

            <span>
                <i class="key-swatch viewed"></i>
                Last activity: viewed
            </span>

            <span>
                <i class="key-swatch untouched"></i>
                Not yet viewed or edited
            </span>

        </div>


        <!-- Pets table -->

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
                        <th>View</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <?php
                        // Check whether the pet has been viewed or edited
                        $viewed = !empty($row['last_viewed']);
                        $edited = !empty($row['last_edited']);

                        // Decide which colour the row should have
                        if ($edited && (!$viewed || $row['last_edited'] >= $row['last_viewed'])) {
                            $activity_class = "recently-edited";

                        } elseif ($viewed) {
                            $activity_class = "recently-viewed";

                        } else {
                            $activity_class = "not-yet-active";
                        }
                        ?>

                        <tr class="<?= $activity_class ?>">

                            <td><?= (int) $row['id'] ?></td>

                            <td><?= htmlspecialchars($row['name']) ?></td>

                            <td><?= htmlspecialchars($row['age']) ?></td>

                            <td><?= htmlspecialchars($row['type']) ?></td>

                            <td>
                                <a class="table-link"
                                   href="edit.php?id=<?= (int) $row['id'] ?>">
                                    Edit
                                </a>
                            </td>

                            <td>
                                <a class="table-link"
                                   href="delete.php?id=<?= (int) $row['id'] ?>">
                                    Delete
                                </a>
                            </td>

                            <td>
                                <a class="table-link"
                                   href="view-action.php?id=<?= (int) $row['id'] ?>">
                                    View
                                </a>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>


        <!-- Pagination -->

        <?php if ($total_pages > 1): ?>

            <nav class="pagination" aria-label="Pet list pages">

                <!-- Previous page -->

                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>">Previous</a>
                <?php endif; ?>


                <?php
                // Show two page numbers either side of the current page
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                ?>


                <!-- First page -->

                <?php if ($start_page > 1): ?>

                    <a href="?page=1">1</a>

                    <?php if ($start_page > 2): ?>
                        <span class="pagination-dots">...</span>
                    <?php endif; ?>

                <?php endif; ?>


                <!-- Page numbers -->

                <?php for ($i = $start_page; $i <= $end_page; $i++): ?>

                    <a href="?page=<?= $i ?>"
                       class="<?= $i === $page ? 'active' : '' ?>"
                       <?= $i === $page ? 'aria-current="page"' : '' ?>>

                        <?= $i ?>

                    </a>

                <?php endfor; ?>


                <!-- Last page -->

                <?php if ($end_page < $total_pages): ?>

                    <?php if ($end_page < $total_pages - 1): ?>
                        <span class="pagination-dots">...</span>
                    <?php endif; ?>

                    <a href="?page=<?= $total_pages ?>">
                        <?= $total_pages ?>
                    </a>

                <?php endif; ?>


                <!-- Next page -->

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?>">Next</a>
                <?php endif; ?>

            </nav>

        <?php endif; ?>


        <!-- Page information -->

        <p class="page-count">
            Showing page <?= $page ?> of <?= $total_pages ?>
            (<?= $total_records ?> pets total).
        </p>

    </main>

</body>
</html>

<?php

// Close the database resources
$result->free();
$stmt->close();
$conn->close();

?>
