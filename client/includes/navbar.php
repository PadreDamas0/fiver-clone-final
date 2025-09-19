<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #023E8A;">
  <a class="navbar-brand" href="index.php">Client Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <!-- Added error handling for category objects and improved dropdown structure -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Categories
        </a>
        <div class="dropdown-menu" aria-labelledby="categoriesDropdown">
          <?php 
          if (isset($categoryObj) && isset($subcategoryObj)) {
            $categories = $categoryObj->getCategories();
            if (!empty($categories)) {
              foreach ($categories as $category): 
                $subcategories = $subcategoryObj->getSubcategories(null, $category['category_id']);
              ?>
                <h6 class="dropdown-header"><?php echo htmlspecialchars($category['category_name']); ?></h6>
                <?php if (!empty($subcategories)): ?>
                  <?php foreach ($subcategories as $subcategory): ?>
                    <a class="dropdown-item pl-4" href="category_proposals.php?category_id=<?php echo $category['category_id']; ?>&subcategory_id=<?php echo $subcategory['subcategory_id']; ?>">
                      <?php echo htmlspecialchars($subcategory['subcategory_name']); ?>
                    </a>
                  <?php endforeach; ?>
                <?php else: ?>
                  <a class="dropdown-item pl-4 text-muted" href="category_proposals.php?category_id=<?php echo $category['category_id']; ?>">
                    View All in <?php echo htmlspecialchars($category['category_name']); ?>
                  </a>
                <?php endif; ?>
                <?php if ($category !== end($categories)): ?>
                  <div class="dropdown-divider"></div>
                <?php endif; ?>
              <?php 
              endforeach;
            } else {
              echo '<a class="dropdown-item text-muted" href="#">No categories available</a>';
            }
          } else {
            echo '<a class="dropdown-item text-muted" href="#">Categories loading...</a>';
          }
          ?>
        </div>
      </li>
      
      <li class="nav-item">
        <a class="nav-link" href="project_offers_submitted.php">Project Offers Submitted </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>
      
      <!-- Added error handling for user object -->
      <?php if (isset($userObj) && $userObj->isFiverrAdministrator()): ?>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-cog"></i> Admin
        </a>
        <div class="dropdown-menu" aria-labelledby="adminDropdown">
          <a class="dropdown-item" href="admin_categories.php">
            <i class="fas fa-folder"></i> Manage Categories
          </a>
        </div>
      </li>
      <?php endif; ?>
    </ul>
    
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>
