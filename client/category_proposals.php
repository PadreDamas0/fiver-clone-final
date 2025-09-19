<?php require_once 'classloader.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Proposals - Fiverr Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    if (!$userObj->isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
    
    include 'includes/navbar.php'; 
    
    $category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
    $subcategory_id = isset($_GET['subcategory_id']) ? (int)$_GET['subcategory_id'] : null;
    
    if (!$category_id) {
        header("Location: index.php");
        exit;
    }
    
    $category = $categoryObj->getCategories($category_id);
    $subcategory = $subcategory_id ? $subcategoryObj->getSubcategories($subcategory_id) : null;
    $proposals = $proposalObj->getProposalsByCategory($category_id, $subcategory_id);
    ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item">
                            <?php echo htmlspecialchars($category['category_name']); ?>
                        </li>
                        <?php if ($subcategory): ?>
                        <li class="breadcrumb-item active">
                            <?php echo htmlspecialchars($subcategory['subcategory_name']); ?>
                        </li>
                        <?php endif; ?>
                    </ol>
                </nav>
                
                <h2>
                    <i class="fas fa-folder-open"></i> 
                    <?php if ($subcategory): ?>
                        <?php echo htmlspecialchars($subcategory['subcategory_name']); ?>
                        <small class="text-muted">in <?php echo htmlspecialchars($category['category_name']); ?></small>
                    <?php else: ?>
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    <?php endif; ?>
                </h2>
                
                <?php if (empty($proposals)): ?>
                    <div class="alert alert-info mt-4">
                        <i class="fas fa-info-circle"></i> No proposals found in this category.
                    </div>
                <?php else: ?>
                    <div class="row mt-4">
                        <?php foreach ($proposals as $proposal): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <?php if (!empty($proposal['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($proposal['image']); ?>" class="card-img-top" alt="Proposal Image" style="height: 200px; object-fit: cover;">
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo htmlspecialchars($proposal['username']); ?></h5>
                                    <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($proposal['description'], 0, 100)) . '...'; ?></p>
                                    
                                    <div class="mb-2">
                                        <?php if ($proposal['category_name']): ?>
                                        <span class="badge badge-primary"><?php echo htmlspecialchars($proposal['category_name']); ?></span>
                                        <?php endif; ?>
                                        <?php if ($proposal['subcategory_name']): ?>
                                        <span class="badge badge-secondary"><?php echo htmlspecialchars($proposal['subcategory_name']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>$<?php echo number_format($proposal['min_price']); ?> - $<?php echo number_format($proposal['max_price']); ?></strong>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-eye"></i> <?php echo $proposal['view_count']; ?>
                                        </small>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <a href="proposal_details.php?proposal_id=<?php echo $proposal['proposal_id']; ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                        
                                        <?php if ($userObj->canActAsClient() && !$offerObj->hasUserSubmittedOffer($_SESSION['user_id'], $proposal['proposal_id'])): ?>
                                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#offerModal<?php echo $proposal['proposal_id']; ?>">
                                            <i class="fas fa-handshake"></i> Submit Offer
                                        </button>
                                        <?php elseif ($offerObj->hasUserSubmittedOffer($_SESSION['user_id'], $proposal['proposal_id'])): ?>
                                        <span class="badge badge-info">Offer Submitted</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Offer Modal -->
                        <div class="modal fade" id="offerModal<?php echo $proposal['proposal_id']; ?>">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="core/handleForms.php">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Submit Offer</h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                                            <div class="form-group">
                                                <label>Your Offer Description</label>
                                                <textarea class="form-control" name="description" rows="4" placeholder="Describe your offer..." required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <button type="submit" name="insertOfferBtn" class="btn btn-success">Submit Offer</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
