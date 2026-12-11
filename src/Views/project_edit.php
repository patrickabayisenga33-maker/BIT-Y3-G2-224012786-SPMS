<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project - SPMS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="main-content">

    <header class="dashboard-header">
        <h1>Edit Project</h1>
    </header>

    <section class="recent-projects">

        <form action="index.php?route=project-update" method="POST">
            <?= \App\Support\Csrf::field() ?>

            <input
                type="hidden"
                name="project_id"
                value="<?= (int) $project['project_id'] ?>"
            >

            <div class="form-group">
                <label for="title">Project Title</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= htmlspecialchars($project['title']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Project Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    required
                ><?= htmlspecialchars($project['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="category_id">Project Category</label>

                <select id="category_id" name="category_id" required>

                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int) $category['category_id'] ?>"
                            <?= (int) $category['category_id'] === (int) $project['category_id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn">
                Update Project
            </button>

            <a href="index.php?route=projects">Cancel</a>

        </form>

    </section>

</div>

</body>
</html>