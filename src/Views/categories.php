<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?route=login');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Categories - SPMS</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .category-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        .category-table th,
        .category-table td {
            padding: 15px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .category-table th {
            background: #1e3a8a;
            color: white;
        }

        .category-table tr:hover {
            background: #f1f5f9;
        }
    </style>
</head>
<body>

<div class="main-content">

    <h1>Project Categories</h1>

    <p>Explore the different categories of academic projects.</p>

    <?php if (empty($categories)): ?>

        <p>No categories have been added yet.</p>

    <?php else: ?>

        <table class="category-table">
            <thead>
                <tr>
                    <th>Category ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= (int) $category['category_id'] ?></td>

                        <td>
                            <?= htmlspecialchars($category['category_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($category['description'] ?? 'No description') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

    <br>

    <a href="index.php?route=dashboard">Back to Dashboard</a>

</div>

</body>
</html>