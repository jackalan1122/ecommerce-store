<?php
require_once '../config.php';

if (!isAdminLoggedIn()) {
    redirect('admin/login.php');
}

// Handle category addition
if (isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if (!empty($name)) {
        mysqli_query($conn, "INSERT INTO categories (name, description) VALUES ('$name', '$description')");
        setAlert('Category added successfully');
    }
    redirect('admin/categories.php');
}

// Handle category deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
    setAlert('Category deleted successfully');
    redirect('admin/categories.php');
}

// Handle category editing
if (isset($_POST['edit_category'])) {
    $id = (int)$_POST['category_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    mysqli_query($conn, "UPDATE categories SET name = '$name', description = '$description' WHERE id = $id");
    setAlert('Category updated successfully');
    redirect('admin/categories.php');
}

// Get all categories
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Tech Store Admin</title>
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <?php include 'includes/sidebar.php'; ?>

        <main class="main-content">
            <div class="page-header">
                <h1>Categories</h1>
                <button class="btn btn-primary" onclick="showAddForm()">Add New Category</button>
            </div>

            <?php displayAlert(); ?>

            <!-- Add Category Form -->
            <div id="add-form" class="card" style="display: none;">
                <h2>Add New Category</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Category Name *</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                        <button type="button" class="btn btn-secondary" onclick="hideAddForm()">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Categories List -->
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($categories) > 0): ?>
                            <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                                <tr>
                                    <td><?php echo $category['id']; ?></td>
                                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                                    <td><?php echo htmlspecialchars($category['description']); ?></td>
                                    <td>
                                        <button class="btn-action btn-edit" onclick="editCategory(<?php echo $category['id']; ?>, '<?php echo addslashes($category['name']); ?>', '<?php echo addslashes($category['description']); ?>')">Edit</button>
                                        <a href="categories.php?delete=<?php echo $category['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No categories found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Edit Category Modal -->
            <div id="edit-modal" class="modal" style="display: none;">
                <div class="modal-content">
                    <h2>Edit Category</h2>
                    <form method="POST">
                        <input type="hidden" name="category_id" id="edit-category-id">
                        <div class="form-group">
                            <label>Category Name *</label>
                            <input type="text" name="name" id="edit-name" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" id="edit-description" rows="3"></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="submit" name="edit_category" class="btn btn-primary">Update Category</button>
                            <button type="button" class="btn btn-secondary" onclick="hideEditModal()">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('add-form').style.display = 'block';
        }

        function hideAddForm() {
            document.getElementById('add-form').style.display = 'none';
        }

        function editCategory(id, name, description) {
            document.getElementById('edit-category-id').value = id;
            document.getElementById('edit-name').value = name;
            document.getElementById('edit-description').value = description;
            document.getElementById('edit-modal').style.display = 'block';
        }

        function hideEditModal() {
            document.getElementById('edit-modal').style.display = 'none';
        }
    </script>

    <style>
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</body>
</html>