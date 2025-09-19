<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

$categoryObj = new Category();
$subcategoryObj = new Subcategory();
?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <!-- Added Bootstrap JavaScript bundle for dropdown functionality -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <style>
      body {
        font-family: "Arial", sans-serif;
        background-color: #f8f9fa;
      }
      
      /* Enhanced UI styling */
      .welcome-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      }
      
      .proposal-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
      }
      
      .proposal-card:hover {
        transform: translateY(-5px);
      }
      
      .offers-section {
        background: #f8f9fa;
        border-radius: 10px;
      }
      
      .offer-item {
        background: white;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        border-left: 4px solid #007bff;
      }
      
      .price-badge {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: bold;
      }
      
      .error-alert {
        background: linear-gradient(45deg, #dc3545, #e74c3c);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 1rem;
        margin: 1rem 0;
      }
      
      .success-alert {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 1rem;
        margin: 1rem 0;
      }
      
      .category-badge {
        background: linear-gradient(45deg, #007bff, #0056b3);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.875rem;
        margin-right: 0.5rem;
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <!-- Enhanced welcome header with better styling -->
      <div class="welcome-header text-center">
        <h1 class="display-4"><i class="fas fa-handshake"></i> Welcome to FreelanceHub!</h1>
        <p class="lead">Hello <span class="font-weight-bold"><?php echo $_SESSION['username']; ?></span>, explore projects and submit your offers</p>
        <?php if ($userObj->isFiverrAdministrator()): ?>
        <div class="alert alert-info mt-3">
          <i class="fas fa-crown"></i> <strong>Administrator Access:</strong> You can manage categories and submit offers as a client.
        </div>
        <?php endif; ?>
        <small class="text-light"><i class="fas fa-lightbulb"></i> Tip: Double click on your offers to edit them, then press enter to save!</small>
      </div>
      
      <!-- Enhanced message display with better styling -->
      <div class="text-center">
        <?php  
          if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
            if ($_SESSION['status'] == "200") {
              echo "<div class='success-alert'><h4><i class='fas fa-check-circle'></i> {$_SESSION['message']}</h4></div>";
            } else {
              echo "<div class='error-alert'><h4><i class='fas fa-exclamation-triangle'></i> {$_SESSION['message']}</h4></div>"; 
            }
          }
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        ?>
      </div>
      
      <div class="row justify-content-center">
        <div class="col-md-12">
          <?php $getProposals = $proposalObj->getProposals(); ?>
          <?php if (empty($getProposals)): ?>
            <div class="alert alert-info text-center">
              <i class="fas fa-info-circle"></i> No proposals available at the moment. Check back later!
            </div>
          <?php endif; ?>
          
          <?php foreach ($getProposals as $proposal) { ?>
          <!-- Enhanced proposal card styling -->
          <div class="card proposal-card shadow-lg mt-4 mb-4">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="d-flex align-items-center mb-3">
                    <h2 class="mb-0"><a href="other_profile_view.php?user_id=<?php echo $proposal['user_id'] ?>" class="text-decoration-none"><?php echo htmlspecialchars($proposal['username']); ?></a></h2>
                    <span class="badge badge-primary ml-2">
                      <?php echo ucfirst($proposal['user_role'] ?? 'Client'); ?>
                    </span>
                  </div>
                  
                  <!-- Added category and subcategory display -->
                  <?php if (!empty($proposal['category_name']) || !empty($proposal['subcategory_name'])): ?>
                  <div class="mb-3">
                    <?php if (!empty($proposal['category_name'])): ?>
                      <span class="category-badge">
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
                  <img src="<?php echo 'uploads/'.htmlspecialchars($proposal['image']); ?>" class="img-fluid rounded mb-3" alt="Project Image" style="max-height: 300px; object-fit: cover;">
                  <?php endif; ?>
                  
                  <p class="lead"><?php echo htmlspecialchars($proposal['description']); ?></p>
                  <div class="price-badge">
                    <i class="fas fa-dollar-sign"></i> <?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']);?> PHP
                  </div>
                  <div class="mt-2">
                    <small class="text-muted">
                      <i class="fas fa-eye"></i> <?php echo $proposal['view_count']; ?> views | 
                      <i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($proposal['proposals_date_added'])); ?>
                    </small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="offers-section" style="height: 600px;">
                    <div class="card-header bg-primary text-white">
                      <h3 class="mb-0"><i class="fas fa-clipboard-list"></i> All Offers</h3>
                    </div>
                    <div class="card-body overflow-auto" style="height: 450px;">
                      <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
                      <?php if (empty($getOffersByProposalID)): ?>
                        <div class="text-center text-muted py-4">
                          <i class="fas fa-inbox fa-3x mb-3"></i>
                          <p>No offers submitted yet. Be the first!</p>
                        </div>
                      <?php endif; ?>
                      
                      <?php foreach ($getOffersByProposalID as $offer) { ?>
                      <!-- Enhanced offer display styling -->
                      <div class="offer offer-item">
                        <div class="d-flex justify-content-between align-items-center">
                          <h5 class="mb-1"><i class="fas fa-user"></i> <?php echo htmlspecialchars($offer['username']); ?></h5>
                          <small class="text-muted"><?php echo date('M j, Y g:i A', strtotime($offer['offer_date_added'])); ?></small>
                        </div>
                        <p class="text-primary mb-1"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($offer['contact_number']); ?></p>
                        <p class="mb-2"><?php echo htmlspecialchars($offer['description']); ?></p>

                        <?php if ($offer['user_id'] == $_SESSION['user_id']) { ?>
                          <form action="core/handleForms.php" method="POST" class="d-inline">
                            <input type="hidden" value="<?php echo $offer['offer_id']; ?>" name="offer_id">
                            <input type="submit" class="btn btn-danger btn-sm" value="Delete" name="deleteOfferBtn" onclick="return confirm('Are you sure you want to delete this offer?')">
                          </form>

                          <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none mt-2">
                            <div class="form-group">
                              <label>Update Description</label>
                              <input type="text" class="form-control" value="<?php echo htmlspecialchars($offer['description']); ?>" name="description">
                              <input type="hidden" value="<?php echo $offer['offer_id']; ?>" name="offer_id">
                              <input type="submit" class="btn btn-success btn-sm mt-2" value="Save Changes" name="updateOfferBtn">
                            </div>
                          </form>
                        <?php } ?>
                      </div>
                      <?php } ?>
                    </div>
                    
                    <!-- Enhanced offer submission form with duplicate check -->
                    <div class="card-footer bg-light">
                      <?php 
                      if ($userObj->canActAsClient()) {
                        $hasSubmittedOffer = $offerObj->hasUserSubmittedOffer($_SESSION['user_id'], $proposal['proposal_id']);
                        if ($hasSubmittedOffer) { 
                      ?>
                        <div class="alert alert-warning text-center">
                          <strong><i class="fas fa-exclamation-triangle"></i> Already Submitted</strong><br>
                          You have already submitted an offer to this proposal. Only one offer per proposal is allowed.
                        </div>
                      <?php } else { ?>
                        <form action="core/handleForms.php" method="POST">
                          <div class="form-group">
                            <label for="description" class="font-weight-bold"><i class="fas fa-comment"></i> Submit Your Offer</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Describe your offer and why you're the best fit for this project..." required></textarea>
                            <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                            <input type="submit" class="btn btn-success btn-block mt-3" value="Submit Offer" name="insertOfferBtn"> 
                          </div>
                        </form>
                      <?php } 
                      } else { ?>
                        <div class="alert alert-info text-center">
                          <i class="fas fa-info-circle"></i> Only clients and administrators can submit offers.
                        </div>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
    <script>
       $('.offer').on('dblclick', function (event) {
          var updateOfferForm = $(this).find('.updateOfferForm');
          updateOfferForm.toggleClass('d-none');
        });
    </script>
  </body>
</html>
