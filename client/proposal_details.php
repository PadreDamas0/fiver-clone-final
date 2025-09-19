<?php require_once 'classloader.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposal Details - Fiverr Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php 
    if (!$userObj->isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
    
    $proposal_id = isset($_GET['proposal_id']) ? (int)$_GET['proposal_id'] : null;
    if (!$proposal_id) {
        header("Location: index.php");
        exit;
    }
    
    $proposal = $proposalObj->getProposals($proposal_id);
    if (!$proposal) {
        header("Location: index.php");
        exit;
    }
    
    // Increment view count
    $proposalObj->addViewCount($proposal_id);
    
    include 'includes/navbar.php'; 
    ?>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Proposal Details</li>
                    </ol>
                </nav>
                
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h2><i class="fas fa-file-alt"></i> Proposal Details</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <h3><?php echo htmlspecialchars($proposal['username']); ?></h3>
                                    <span class="badge badge-primary"><?php echo ucfirst($proposal['user_role'] ?? 'Client'); ?></span>
                                </div>
                                
                                <?php if (!empty($proposal['category_name']) || !empty($proposal['subcategory_name'])): ?>
                                <div class="mb-3">
                                    <?php if (!empty($proposal['category_name'])): ?>
                                        <span class="badge badge-info mr-2">
                                            <i class="fas fa-folder"></i> <?php echo htmlspecialchars($proposal['category_name']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if (!empty($proposal['subcategory_name'])): ?>
                                        <span class="badge badge-secondary">
                                            <?php echo htmlspecialchars($proposal['subcategory_name']); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($proposal['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($proposal['image']); ?>" class="img-fluid rounded mb-3" alt="Proposal Image">
                                <?php endif; ?>
                                
                                <div class="mb-4">
                                    <h4>Description</h4>
                                    <p class="lead"><?php echo nl2br(htmlspecialchars($proposal['description'])); ?></p>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card bg-success text-white">
                                            <div class="card-body text-center">
                                                <h5><i class="fas fa-dollar-sign"></i> Price Range</h5>
                                                <h3><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-info text-white">
                                            <div class="card-body text-center">
                                                <h5><i class="fas fa-eye"></i> Views</h5>
                                                <h3><?php echo $proposal['view_count']; ?></h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header bg-secondary text-white">
                                        <h5><i class="fas fa-user"></i> Client Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Name:</strong> <?php echo htmlspecialchars($proposal['username']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($proposal['email']); ?></p>
                                        <p><strong>Contact:</strong> <?php echo htmlspecialchars($proposal['contact_number']); ?></p>
                                        <?php if (!empty($proposal['bio_description'])): ?>
                                        <p><strong>Bio:</strong> <?php echo htmlspecialchars($proposal['bio_description']); ?></p>
                                        <?php endif; ?>
                                        <p><strong>Posted:</strong> <?php echo date('M j, Y g:i A', strtotime($proposal['proposals_date_added'])); ?></p>
                                    </div>
                                </div>
                                
                                <?php if ($userObj->canActAsClient()): ?>
                                <div class="card mt-3">
                                    <div class="card-header bg-success text-white">
                                        <h5><i class="fas fa-handshake"></i> Submit Offer</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php 
                                        $hasSubmittedOffer = $offerObj->hasUserSubmittedOffer($_SESSION['user_id'], $proposal['proposal_id']);
                                        if ($hasSubmittedOffer) { 
                                        ?>
                                            <div class="alert alert-warning">
                                                <strong><i class="fas fa-exclamation-triangle"></i> Already Submitted</strong><br>
                                                You have already submitted an offer to this proposal.
                                            </div>
                                        <?php } else { ?>
                                            <form action="core/handleForms.php" method="POST">
                                                <div class="form-group">
                                                    <label>Your Offer</label>
                                                    <textarea class="form-control" name="description" rows="4" placeholder="Describe your offer..." required></textarea>
                                                    <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                                                </div>
                                                <button type="submit" name="insertOfferBtn" class="btn btn-success btn-block">
                                                    <i class="fas fa-paper-plane"></i> Submit Offer
                                                </button>
                                            </form>
                                        <?php } ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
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
