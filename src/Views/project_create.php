<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Project - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="main-content">
    <header class="dashboard-header">
        <h1>Submit New Project</h1>
    </header>

    <?php if (!empty($_SESSION['error'])): ?>
        <p class="error-message">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <section class="recent-projects">
        <form action="index.php?route=project-store" method="POST">
            <?= \App\Support\Csrf::field() ?>

            <div class="form-group">
                <label for="title">Project Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="Enter your project title"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Project Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Describe your project"
                    required
                ></textarea>
            </div>

            <div class="form-group">
                <label for="category_id">Project Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select a category</option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['category_id'] ?>">
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn">
                Submit Project
            </button>

            <a href="index.php?route=projects">
                Cancel
            </a>

        </form>
    </section>
</div>

</body>
</html>