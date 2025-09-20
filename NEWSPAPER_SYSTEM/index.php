<?php require_once 'writer/classloader.php'; ?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(135deg, #6b7280 0%, #ffffff 100%);
        color: #2d3748;
        line-height: 1.6;
        min-height: 100vh;
      }
      
      .hero-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        margin: 2rem 0;
        padding: 3rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      }
      
      .hero-title {
        font-size: 3.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      }
      
      .hero-subtitle {
        font-size: 1.25rem;
        color: #718096;
        margin-bottom: 2rem;
      }
      
      .role-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
      }
      
      .role-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
      }
      
      .role-title {
        font-size: 2rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 1rem;
      }
      
      .role-description {
        font-size: 1rem;
        color: #4a5568;
        margin-bottom: 1.5rem;
        line-height: 1.7;
      }
      
      .role-image {
        border-radius: 12px;
        margin-bottom: 1.5rem;
        transition: transform 0.3s ease;
      }
      
      .role-image:hover {
        transform: scale(1.02);
      }
      
      .login-btn {
        background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(107, 114, 128, 0.4);
      }
      
      .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(107, 114, 128, 0.6);
        color: white;
        text-decoration: none;
      }
      
      .articles-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        margin: 2rem 0;
        padding: 3rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      }
      
      .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2d3748;
        text-align: center;
        margin-bottom: 2rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      }
      
      .article-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
      }
      
      .article-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
      }
      
      .article-title {
        font-size: 1.75rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 1rem;
        line-height: 1.3;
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
      
      .admin-badge {
        background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 1rem;
      }
      
      .navbar-custom {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        border-radius: 0 0 20px 20px;
      }
      
      .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: #2d3748 !important;
      }
      
      @media (max-width: 768px) {
        .hero-title {
          font-size: 2.5rem;
        }
        
        .hero-section, .articles-section {
          margin: 1rem;
          padding: 2rem;
        }
        
        .role-card {
          padding: 1.5rem;
        }
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light p-4 navbar-custom">
      <a class="navbar-brand" href="#">📰 School Newspaper</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </nav>
    <div class="container-fluid px-4">
      <!-- Hero Section -->
      <div class="hero-section">
        <h1 class="hero-title text-center">Welcome to Our School's Newspaper Homepage</h1>
        <p class="hero-subtitle text-center">Discover stories, share your voice, and stay informed with our vibrant community of writers and readers.</p>
        
        <div class="row">
          <div class="col-md-6">
            <div class="role-card">
              <h2 class="role-title">Writer</h2>
              <img src="https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1169&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="img-fluid role-image" alt="Writer">
              <p class="role-description">Content writers create engaging content to build brand authority, attract customers, and drive conversions.</p>
              <a href="writer/login.php" class="login-btn">Login as Writer</a>
            </div>
          </div>
          <div class="col-md-6">
            <div class="role-card">
              <h2 class="role-title">Admin</h2>
              <img src="https://images.unsplash.com/photo-1474377207190-a7d8b3334068?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="img-fluid role-image" alt="Admin">
              <p class="role-description">Admin writers oversee the editorial process, ensuring all content aligns with the publication’s vision and strategy.</p>
              <a href="admin/login.php" class="login-btn">Login as Admin</a>
            </div>
          </div>
        </div>
      </div>
      <!-- Articles Section -->
      <div class="articles-section">
        <h2 class="section-title">📚 Latest Articles</h2>
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <?php $articles = $articleObj->getActiveArticles(); ?>
            <?php foreach ($articles as $article) { ?>
            <div class="article-card">
              <h3 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h3> 
              
              <?php if ($article['is_admin'] == 1) { ?>
                <span class="admin-badge">📢 Message From Admin</span>
              <?php } ?>
              
              <div class="article-meta">
                <strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
              </div>
              
              <?php if (!empty($article['image_path'])) { ?>
                <div class="mb-3">
                  <img src="<?php echo htmlspecialchars($article['image_path']); ?>" class="img-fluid rounded" alt="Article Image" style="max-height: 300px; width: 100%; object-fit: cover;">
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
    </div>
  </body>
  </html> 