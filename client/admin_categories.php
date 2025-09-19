<?php require_once 'classloader.php'; ?>

<?php 
// Check if user is logged in and is fiverr administrator
if (!$userObj->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

if (!$userObj->isFiverrAdministrator()) {
    $_SESSION['message'] = "Access denied. Only administrators can access this page.";
    $_SESSION['status'] = '403';
    header("Location: index.php");
    exit;
}

$categoryObj = new Category();
$subcategoryObj = new Subcategory();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management - Fiverr Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <?php
    $categories = $categoryObj->getCategories();
    $subcategories = $subcategoryObj->getSubcategories();
    ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h2><i class="fas fa-cogs"></i> Category & Subcategory Management</h2>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?php echo $_SESSION['status'] == '200' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                        <?php echo $_SESSION['message']; ?>
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                    <?php unset($_SESSION['message'], $_SESSION['status']); ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Categories Section -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4><i class="fas fa-folder"></i> Categories</h4>
                    </div>
                    <div class="card-body">
                        <!-- Add Category Form -->
                        <form method="POST" action="core/handleForms.php" class="mb-4">
                            <div class="form-group">
                                <label for="category_name">Category Name</label>
                                <input type="text" class="form-control" id="category_name" name="category_name" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                            </div>
                            <button type="submit" name="insertCategoryBtn" class="btn btn-success">
                                <i class="fas fa-plus"></i> Add Category
                            </button>
                        </form>

                        <!-- Categories List -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($category['category_name']); ?></td>
                                        <td><?php echo htmlspecialchars($category['description']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editCategoryModal<?php echo $category['category_id']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form method="POST" action="core/handleForms.php" style="display: inline;">
                                                <input type="hidden" name="category_id" value="<?php echo $category['category_id']; ?>">
                                                <button type="submit" name="deleteCategoryBtn" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Category Modal -->
                                    <div class="modal fade" id="editCategoryModal<?php echo $category['category_id']; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="core/handleForms.php">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Category</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="category_id" value="<?php echo $category['category_id']; ?>">
                                                        <div class="form-group">
                                                            <label>Category Name</label>
                                                            <input type="text" class="form-control" name="category_name" value="<?php echo htmlspecialchars($category['category_name']); ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Description</label>
                                                            <textarea class="form-control" name="description" rows="2"><?php echo htmlspecialchars($category['description']); ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="updateCategoryBtn" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subcategories Section -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4><i class="fas fa-folder-open"></i> Subcategories</h4>
                    </div>
                    <div class="card-body">
                        <!-- Add Subcategory Form -->
                        <form method="POST" action="core/handleForms.php" class="mb-4">
                            <div class="form-group">
                                <label for="subcategory_category_id">Category</label>
                                <select class="form-control" id="subcategory_category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['category_id']; ?>">
                                            <?php echo htmlspecialchars($category['category_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="subcategory_name">Subcategory Name</label>
                                <input type="text" class="form-control" id="subcategory_name" name="subcategory_name" required>
                            </div>
                            <div class="form-group">
                                <label for="subcategory_description">Description</label>
                                <textarea class="form-control" id="subcategory_description" name="description" rows="2"></textarea>
                            </div>
                            <button type="submit" name="insertSubcategoryBtn" class="btn btn-success">
                                <i class="fas fa-plus"></i> Add Subcategory
                            </button>
                        </form>

                        <!-- Subcategories List -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subcategories as $subcategory): ?>
                                    <tr>
                                        <td><span class="badge badge-primary"><?php echo htmlspecialchars($subcategory['category_name']); ?></span></td>
                                        <td><?php echo htmlspecialchars($subcategory['subcategory_name']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editSubcategoryModal<?php echo $subcategory['subcategory_id']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form method="POST" action="core/handleForms.php" style="display: inline;">
                                                <input type="hidden" name="subcategory_id" value="<?php echo $subcategory['subcategory_id']; ?>">
                                                <button type="submit" name="deleteSubcategoryBtn" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Subcategory Modal -->
                                    <div class="modal fade" id="editSubcategoryModal<?php echo $subcategory['subcategory_id']; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="core/handleForms.php">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Subcategory</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="subcategory_id" value="<?php echo $subcategory['subcategory_id']; ?>">
                                                        <div class="form-group">
                                                            <label>Category</label>
                                                            <select class="form-control" name="category_id" required>
                                                                <?php foreach ($categories as $category): ?>
                                                                    <option value="<?php echo $category['category_id']; ?>" 
                                                                        <?php echo $category['category_id'] == $subcategory['category_id'] ? 'selected' : ''; ?>>
                                                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Subcategory Name</label>
                                                            <input type="text" class="form-control" name="subcategory_name" value="<?php echo htmlspecialchars($subcategory['subcategory_name']); ?>" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Description</label>
                                                            <textarea class="form-control" name="description" rows="2"><?php echo htmlspecialchars($subcategory['description']); ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" name="updateSubcategoryBtn" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
