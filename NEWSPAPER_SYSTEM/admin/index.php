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
  <title>Admin Dashboard - School Newspaper</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <style>
    body {
    font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
    background: 
      linear-gradient(135deg, #582188ff 0%, #1ac5c2ff 100%), /* yellow-orange gradient */
      repeating-linear-gradient(45deg, rgba(239, 50, 50, 0.07) 0 10px, transparent 10px 20px);
    color: #22223b;
    line-height: 1.7;
    min-height: 100vh;
    background-attachment: fixed;
    } 

    .welcome-box {
      background: linear-gradient(135deg, #ffe259 0%, #ffa751 100%);
      border-radius: 28px;
      padding: 2.5rem 2rem;
      box-shadow: 0 8px 32px rgba(255, 174, 51, 0.15), 0 1.5px 6px rgba(0,0,0,0.07);
      margin: 2.5rem auto 2rem auto;
      text-align: center;
      max-width: 900px;
      border: 2px solid #fffbe6;
      position: relative;
      overflow: hidden;
    }
    .welcome-box::before {
      content: "";
      position: absolute;
      inset: 0;
      background: url('https://www.transparenttextures.com/patterns/diamond-upholstery.png');
      opacity: 0.07;
      pointer-events: none;
    }
    .welcome-box h2 {
      color: #2d3748;
      font-weight: 800;
      font-size: 2.7rem;
      margin-bottom: 1rem;
      text-shadow: 0 2px 8px rgba(255, 174, 51, 0.08);
    }
    .welcome-box p {
      color: #7c5e10;
      font-size: 1.15rem;
      margin-bottom: 0;
      font-weight: 500;
    }

    .form-box {
      background: linear-gradient(135deg, #fffbe6 0%, #ffe259 100%);
      border-radius: 24px;
      padding: 2.5rem 2rem;
      box-shadow: 0 8px 32px rgba(255, 174, 51, 0.13), 0 1.5px 6px rgba(0,0,0,0.07);
      margin-bottom: 2.5rem;
      border: 2px solid #ffe59e;
      position: relative;
      overflow: hidden;
    }

    .form-box h3 {
      font-size: 1.7rem;
      font-weight: 700;
      color: #b85c00;
      margin-bottom: 1.5rem;
      letter-spacing: 0.5px;
    }

    .form-control {
      border: 2px solid #ffe59e;
      border-radius: 14px;
      padding: 14px 18px;
      font-size: 1.08rem;
      transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
      background: rgba(255, 255, 255, 0.97);
      box-shadow: 0 2px 8px rgba(255, 174, 51, 0.04);
    }

    .form-control:focus {
      border-color: #ffa751;
      box-shadow: 0 0 0 3px rgba(255, 174, 51, 0.13);
      background: #fffbe6;
    }

    /* Category select sizing */
    select#category_id {
      font-size: 1rem;
      padding: 10px 16px;
      height: 44px;
      line-height: 1.3;
      border-radius: 14px;
      border: 2px solid #ffe59e;
      background: #fffbe6;
      transition: border-color 0.3s, box-shadow 0.3s;
    }
    select#category_id:focus {
      border-color: #ffa751;
      box-shadow: 0 0 0 2px #ffe25955;
    }

    .submit-btn {
      background: linear-gradient(135deg, #ffe259 0%, #ffa751 100%);
      border: none;
      color: #2d3748; /* Darker text for better contrast */
      padding: 14px 36px;
      border-radius: 14px;
      font-weight: 700;
      font-size: 1.08rem;
      width: 100%;
      transition: all 0.3s cubic-bezier(.4,2,.6,1);
      box-shadow: 0 4px 18px rgba(255, 174, 51, 0.18);
      letter-spacing: 0.5px;
    }
    .submit-btn:hover {
      color: #b85c00; /* Still visible on hover */
    }

    .article-card {
      background: linear-gradient(135deg, #fffbe6 0%, #ffe259 100%);
      border-radius: 24px;
      box-shadow: 0 12px 32px rgba(255, 174, 51, 0.10), 0 1.5px 6px rgba(0,0,0,0.07);
      border: 2px solid #ffe59e;
      margin-bottom: 2.5rem;
      padding: 2.2rem 2rem;
      transition: all 0.3s cubic-bezier(.4,2,.6,1);
      position: relative;
    }
    .article-card:hover {
      transform: translateY(-5px) scale(1.01);
      box-shadow: 0 24px 56px rgba(255, 174, 51, 0.18);
    }

    .article-card h4 {
      font-weight: 700;
      color: #b85c00;
      font-size: 1.6rem;
      margin-bottom: 1rem;
      letter-spacing: 0.5px;
    }

    .admin-badge {
      background: linear-gradient(135deg, #ffa751 0%, #ffe259 100%);
      color: #2d3748 !important;
      font-size: 0.95rem;
      border-radius: 20px;
      padding: 4px 16px;
      font-weight: 700;
      display: inline-block;
      margin-bottom: 1rem;
      box-shadow: 0 2px 8px rgba(255, 174, 51, 0.08);
    }

    .article-meta {
      color: #b0851a;
      font-size: 1rem;
      margin-bottom: 1rem;
    }

    .article-content {
      color: #3d3d3d !important; /* Even darker for content */
      line-height: 1.8;
      font-size: 1.08rem;
    }

    .article-image {
      border-radius: 16px;
      margin-bottom: 1.2rem;
      transition: transform 0.3s cubic-bezier(.4,2,.6,1);
      box-shadow: 0 2px 12px rgba(255, 174, 51, 0.08);
    }
    .article-image:hover {
      transform: scale(1.04);
    }

    @media (max-width: 768px) {
      .welcome-box {
        margin: 1rem;
        padding: 1.2rem;
      }
      .welcome-box h2 {
        font-size: 1.4rem;
      }
      .form-box {
        padding: 1rem;
      }
      .article-card {
        padding: 1.2rem 0.7rem;
      }
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-5">
    <div class="welcome-box">
      <h2>Welcome, <span class="text-success"><?php echo $_SESSION['username']; ?></span>! 👨‍💼</h2>
      <p class="text-muted">Manage articles and oversee the school newspaper from the admin panel.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <!-- Form -->
        <div class="form-box">
          <h3>📝 Post Admin Article</h3>
          <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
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
              <textarea name="description" class="form-control" placeholder="Message as admin" rows="4" required></textarea>
            </div>
            <div class="form-group">
              <label for="image" class="form-label">Article Image (Optional)</label>
              <input type="file" class="form-control-file" name="image" id="image" accept="image/*">
            </div>
            <button type="submit" class="submit-btn" name="insertAdminArticleBtn">Post Article</button>
          </form>
        </div>

        <!-- Articles -->
        <div class="mb-4">
          <h2 class="text-center mb-4" style="color: #2d3748; font-weight: 600;">📚 All Articles</h2>
        </div>
        
        <?php $articles = $articleObj->getActiveArticles(); ?>
        <?php foreach ($articles as $article) { ?>
          <div class="article-card">
            <h4><?php echo htmlspecialchars($article['title']); ?></h4>
            <?php if ($article['is_admin'] == 1) { ?>
              <span class="admin-badge">📢 Admin Message</span>
            <?php } ?>
            
            <div class="article-meta">
              <strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
              <?php if (!empty($article['category_name'])) { ?>
                • <span class="admin-badge" style="padding:2px 10px;"># <?php echo htmlspecialchars($article['category_name']); ?></span>
              <?php } ?>
            </div>
            
            <?php if (!empty($article['image_path'])) { ?>
              <div class="mb-3">
                <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" class="img-fluid article-image" alt="Article Image" style="max-height: 300px; width: 100%; object-fit: cover;">
              </div>
            <?php } ?>
            
            <div class="article-content">
              <?php echo nl2br(htmlspecialchars($article['content'])); ?>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</body>
</html>