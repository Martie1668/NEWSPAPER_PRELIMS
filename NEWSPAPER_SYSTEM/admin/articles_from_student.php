<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Admin - Manage Articles - School Newspaper</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(135deg, #6b7280 0%, #ffffff 100%);
      color: #2d3748;
      line-height: 1.6;
      min-height: 100vh;
    }

    .welcome-box {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 3rem;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      margin: 2rem auto;
      text-align: center;
      max-width: 900px;
    }

    .welcome-box h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #2d3748;
      margin-bottom: 1rem;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .welcome-box p {
      font-size: 1.1rem;
      color: #718096;
      margin-bottom: 0;
    }

    .form-box, .article-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      margin-bottom: 2rem;
      padding: 2rem;
      transition: all 0.3s ease;
    }

    .article-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .article-card h4 {
      font-weight: 600;
      color: #2d3748;
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }

    .form-control {
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      padding: 12px 16px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
    }

    .form-control:focus {
      border-color: #6b7280;
      box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.1);
      background: white;
    }

    /* Category select sizing */
    select#category_id {
      font-size: 0.9rem;
      padding: 8px 12px;
      height: 40px;
      line-height: 1.2;
      border-radius: 12px;
    }

    .submit-btn {
      background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
      border: none;
      color: white;
      padding: 12px 32px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1rem;
      width: 100%;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(107, 114, 128, 0.4);
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(107, 114, 128, 0.6);
      color: white;
    }

    .status-badge {
      font-size: 0.85rem;
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: 600;
      display: inline-block;
      margin-bottom: 1rem;
    }

    .status-pending {
      background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
      color: white;
    }

    .status-active {
      background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
      color: white;
    }

    .article-meta {
      color: #718096;
      font-size: 0.9rem;
      margin-bottom: 1rem;
    }

    .article-content {
      color: #4a5568;
      line-height: 1.7;
      font-size: 1rem;
    }

    .delete-btn {
      background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
      border: none;
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(245, 101, 101, 0.3);
    }

    .delete-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 15px rgba(245, 101, 101, 0.5);
      color: white;
    }

    .article-image {
      border-radius: 12px;
      margin-bottom: 1rem;
      transition: transform 0.3s ease;
    }

    .article-image:hover {
      transform: scale(1.02);
    }

    .status-select {
      background: rgba(255, 255, 255, 0.9);
      border: 2px solid #e2e8f0;
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 0.9rem;
      transition: all 0.3s ease;
    }

    .status-select:focus {
      border-color: #6b7280;
      box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.1);
      background: white;
    }

    @media (max-width: 768px) {
      .welcome-box {
        margin: 1rem;
        padding: 2rem;
      }
      
      .welcome-box h1 {
        font-size: 2rem;
      }
      
      .form-box, .article-card {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-5">
    <div class="welcome-box">
      <h1>Manage Articles 👨‍💼</h1>
      <p class="text-muted mb-0">Review and manage all articles from students and other writers.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <!-- Add New Article -->
        <div class="form-box">
          <h3>📝 Add Article (as Admin)</h3>
          <form action="core/handleForms.php" method="POST">
            <div class="form-group">
              <input type="text" class="form-control" name="title" placeholder="Article title" required>
            </div>
            <?php $categories = $articleObj->getCategories(); ?>
            <div class="form-group">
              <label for="category_id" class="form-label">Category</label>
              <select class="form-control" id="category_id" name="category_id">
                <option value="">Select a category...</option>
                <?php foreach ($categories as $cat) { ?>
                  <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group">
              <textarea name="description" class="form-control" placeholder="Write content here..." rows="4" required></textarea>
            </div>
            <button type="submit" class="submit-btn" name="insertArticleBtn">Post Article</button>
          </form>
        </div>

        <!-- Articles Management -->
        <div class="mb-4">
          <h2 class="text-center mb-4" style="color: #2d3748; font-weight: 600;">📚 All Articles</h2>
        </div>
        
        <?php $articles = $articleObj->getArticles(); ?>
        <?php foreach ($articles as $article) { ?>
          <div class="article-card">
            <h4><?php echo htmlspecialchars($article['title']); ?></h4>
            
            <div class="article-meta">
              <strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
              <?php if (!empty($article['category_name'])) { ?>
                • <span class="status-active" style="padding:2px 10px;"># <?php echo htmlspecialchars($article['category_name']); ?></span>
              <?php } ?>
            </div>
            
            <!-- Status -->
            <?php if ($article['is_active'] == 0) { ?>
              <span class="status-badge status-pending">⏳ Pending</span>
            <?php } else { ?>
              <span class="status-badge status-active">✅ Active</span>
            <?php } ?>

            <!-- Content -->
            <div class="article-content">
              <?php echo nl2br(htmlspecialchars($article['content'])); ?>
            </div>

            <?php if (!empty($article['image_path'])) { ?>
              <div class="mb-3">
                <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" class="img-fluid article-image" alt="Article Image" style="max-height: 300px; width: 100%; object-fit: cover;">
              </div>
            <?php } ?>

            <!-- Status Update -->
            <div class="mt-3">
              <select name="is_active" class="status-select is_active_select" article_id="<?php echo $article['article_id']; ?>">
                <option value="">Change status...</option>
                <option value="0">⏳ Pending</option>
                <option value="1">✅ Active</option>
              </select>
            </div>

            <!-- Delete -->
            <div class="mt-3">
              <form class="deleteArticleForm d-inline">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <button type="submit" class="delete-btn">🗑️ Delete Article</button>
              </form>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <script>
    // Update article status
    $('.is_active_select').on('change', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).attr('article_id'),
        status: $(this).val(),
        updateArticleVisibility: 1
      }
      if (formData.article_id !== "" && formData.status !== "") {
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: formData,
          success: function (data) {
            if (data) {
              location.reload();
            } else {
              alert("Visibility update failed");
            }
          }
        })
      }
    });

    // Delete article
    $('.deleteArticleForm').on('submit', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).find('.article_id').val(),
        deleteArticleBtn: 1
      }
      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type: "POST",
          url: "core/handleForms.php",
          data: formData,
          success: function (data) {
            if (data) {
              location.reload();
            } else {
              alert("Deletion failed");
            }
          }
        })
      }
    });
  </script>
</body>
</html>