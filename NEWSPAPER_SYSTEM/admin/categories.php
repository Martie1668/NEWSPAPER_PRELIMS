<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn() || !$userObj->isAdmin()) { header("Location: login.php"); }
$categories = $articleObj->getCategories();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Manage Categories - School Newspaper</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body {
      font-family: 'Inter','Segoe UI',sans-serif;
      background: linear-gradient(135deg, #582188ff 0%, #1ac5c2ff 100%);
      color: #2d3748;
      min-height: 100vh;
    }
    .wrap {
      max-width: 900px;
      margin: 3rem auto;
    }
    .card-ui {
      background: linear-gradient(135deg, #fffbe6 0%, #ffe259 100%);
      backdrop-filter: blur(6px);
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(255, 174, 51, 0.10), 0 1.5px 6px rgba(0,0,0,0.07);
      border: 2px solid #ffe59e;
    }
    .btn-grad {
      background: linear-gradient(135deg, #ffe259 0%, #ffa751 100%);
      color: #7c5e10;
      border: none;
      box-shadow: 0 4px 15px rgba(255, 174, 51, 0.18);
      font-weight: 700;
      transition: all 0.3s cubic-bezier(.4,2,.6,1);
    }
    .btn-grad:hover {
      box-shadow: 0 8px 25px rgba(255, 174, 51, 0.28);
      color: #b85c00;
    }
    .cat-list {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }
    .badge-cat {
      background: linear-gradient(135deg, #ffa751 0%, #ffe259 100%);
      color: #7c5e10;
      border-radius: 14px;
      padding: 5px 14px;
      font-weight: 700;
      font-size: 0.95rem;
      line-height: 1;
      display: inline-flex;
      align-items: center;
      box-shadow: 0 2px 8px rgba(255, 174, 51, 0.08);
      border: 1px solid #ffe59e;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="wrap">
    <div class="card-ui p-4 mb-4">
      <h3 class="mb-3">🗂️ Manage Categories</h3>
      <form action="core/handleForms.php" method="POST" class="form-inline">
        <input type="text" name="name" class="form-control mr-2 mb-2" placeholder="New category name" required>
        <button type="submit" class="btn btn-grad mb-2" name="createCategoryBtn">Submit</button>
      </form>
    </div>

    <div class="card-ui p-4">
      <h5 class="mb-3">Existing Categories</h5>
      <?php if (empty($categories)) { ?>
        <p class="text-muted mb-0">No categories yet. Add the first one above.</p>
      <?php } else { ?>
        <div class="cat-list">
          <?php foreach ($categories as $cat) { ?>
            <span class="badge-cat"><?php echo htmlspecialchars($cat['name']); ?></span>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </div>
</body>
</html>

