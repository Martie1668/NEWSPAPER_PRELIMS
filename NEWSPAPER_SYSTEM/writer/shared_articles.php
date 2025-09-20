<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Shared Articles - School Newspaper</title>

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

    .card.article-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      margin-bottom: 2rem;
      transition: all 0.3s ease;
    }

    .card.article-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .card.article-card h4 {
      font-weight: 600;
      color: #2d3748;
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }

    .admin-badge {
      background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
      color: white;
      font-size: 0.8rem;
      border-radius: 20px;
      padding: 4px 12px;
      font-weight: 600;
      display: inline-block;
      margin-bottom: 1rem;
    }

    .shared-badge {
      background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
      color: white;
      font-size: 0.8rem;
      border-radius: 20px;
      padding: 4px 12px;
      font-weight: 600;
      display: inline-block;
      margin-bottom: 1rem;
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

    .edit-btn {
      background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
      border: none;
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(107, 114, 128, 0.3);
      text-decoration: none;
      display: inline-block;
    }

    .edit-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 15px rgba(107, 114, 128, 0.5);
      color: white;
      text-decoration: none;
    }

    .article-image {
      border-radius: 12px;
      margin-bottom: 1rem;
      transition: transform 0.3s ease;
    }

    .article-image:hover {
      transform: scale(1.02);
    }

    .no-articles {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 3rem;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      text-align: center;
      margin: 2rem 0;
    }

    .no-articles h4 {
      color: #2d3748;
      font-size: 1.5rem;
      margin-bottom: 1rem;
    }

    .no-articles p {
      color: #718096;
      font-size: 1rem;
    }

    @media (max-width: 768px) {
      .welcome-box {
        margin: 1rem;
        padding: 2rem;
      }
      
      .welcome-box h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-5">
    <div class="welcome-box">
      <h1>Shared Articles with 
        <span class="text-success"><?php echo $_SESSION['username']; ?></span> 👥
      </h1>
      <p class="text-muted mb-0">Articles you have edit access to from other writers.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <!-- Shared Articles -->
        <?php $sharedArticles = $articleObj->getSharedArticles($_SESSION['user_id']); ?>
        <?php if (empty($sharedArticles)) { ?>
          <div class="no-articles">
            <h4>📭 No Shared Articles</h4>
            <p>You don't have edit access to any articles yet. Other writers can share their articles with you for collaboration.</p>
          </div>
        <?php } else { ?>
          <div class="mb-4">
            <h2 class="text-center mb-4" style="color: #2d3748; font-weight: 600;">👥 Shared Articles</h2>
          </div>
          
          <?php foreach ($sharedArticles as $article) { ?>
          <div class="card article-card">
            <div class="card-body">
              <h4><?php echo htmlspecialchars($article['title']); ?></h4> 

              <span class="shared-badge">👥 Shared by <?php echo htmlspecialchars($article['shared_by_name']); ?></span>

              <?php if ($article['is_admin'] == 1) { ?>
                <span class="admin-badge">📢 Message From Admin</span>
              <?php } ?>

              <div class="article-meta">
                <strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
                <br>Shared on: <?php echo date('F j, Y', strtotime($article['shared_at'])); ?>
              </div>

              <?php if (!empty($article['image_path'])) { ?>
                <div class="mb-3">
                  <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" class="img-fluid article-image" alt="Article Image" style="max-height: 300px; width: 100%; object-fit: cover;">
                </div>
              <?php } ?>

              <div class="article-content">
                <?php echo nl2br(htmlspecialchars($article['content'])); ?>
              </div>
              
              <div class="mt-3">
                <a href="articles_submitted.php?edit=<?php echo $article['article_id']; ?>" class="edit-btn">
                  ✏️ Edit Article
                </a>
              </div>
            </div>
          </div>  
          <?php } ?> 
        <?php } ?>

      </div>
    </div>
  </div>
</body>
</html>