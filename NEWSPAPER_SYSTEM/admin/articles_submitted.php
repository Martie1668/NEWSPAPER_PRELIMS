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
  <title>Admin Articles - School Newspaper</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(135deg, #582188ff 0%, #1ac5c2ff 100%);
      color: #2d3748;
      line-height: 1.7;
      min-height: 100vh;
    }

    .welcome-box {
      background: linear-gradient(135deg, #fffbe6 0%, #ffe259 100%);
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
    .welcome-box h1 {
      font-size: 2.5rem;
      font-weight: 800;
      color: #b85c00;
      margin-bottom: 1rem;
      text-shadow: 0 2px 8px rgba(255, 174, 51, 0.08);
    }
    .welcome-box p {
      font-size: 1.1rem;
      color: #7c5e10;
      margin-bottom: 0;
      font-weight: 500;
    }

    .form-box, .article-card {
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

    .submit-btn {
      background: linear-gradient(135deg, #ffe259 0%, #ffa751 100%);
      border: none;
      color: #7c5e10;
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
      transform: translateY(-2px) scale(1.03);
      box-shadow: 0 8px 32px rgba(255, 174, 51, 0.28);
      color: #b85c00;
    }

    .delete-btn {
      background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
      border: none;
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 700;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(245, 101, 101, 0.3);
    }
    .delete-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 15px rgba(245, 101, 101, 0.5);
      color: #fffbe6;
    }

    .edit-btn {
      background: linear-gradient(135deg, #ffa751 0%, #ffe259 100%);
      border: none;
      color: #7c5e10;
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 700;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      box-shadow: 0 2px 10px rgba(255, 174, 51, 0.13);
    }
    .edit-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 15px rgba(255, 174, 51, 0.18);
      color: #b85c00;
    }

    .article-meta {
      color: #b0851a;
      font-size: 1rem;
      margin-bottom: 1rem;
    }

    .article-content {
      color: #3d3d3d !important;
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

    .update-form {
      background: #fffbe6;
      border-radius: 16px;
      padding: 1.5rem;
      margin-top: 1rem;
      box-shadow: 0 10px 30px rgba(255, 174, 51, 0.10);
    }

    .edit-label {
      font-size: 1rem;
      font-weight: 700;
      color: #b85c00;
      margin-bottom: 1rem;
    }

    .request-card {
      background: linear-gradient(135deg, #fffbe6 0%, #ffe259 100%);
      border-radius: 16px;
      padding: 1.5rem;
      margin-bottom: 1rem;
      box-shadow: 0 10px 30px rgba(255, 174, 51, 0.10);
    }

    .accept-btn {
      background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
      border: none;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 0.85rem;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(72, 187, 120, 0.3);
    }
    .accept-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(72, 187, 120, 0.5);
      color: #fffbe6;
    }

    .reject-btn {
      background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
      border: none;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 0.85rem;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
    }
    .reject-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(245, 101, 101, 0.5);
      color: #fffbe6;
    }

    @media (max-width: 768px) {
      .welcome-box {
        margin: 1rem;
        padding: 1.2rem;
      }
      .welcome-box h1 {
        font-size: 1.4rem;
      }
      .form-box, .article-card {
        padding: 1.2rem 0.7rem;
      }
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container mt-5">
    <div class="welcome-box">
      <h1>My Admin Articles 👨‍💼</h1>
      <p class="text-muted mb-0">Manage your admin articles and handle edit requests from writers.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <!-- New Article Form -->
        <div class="form-box">
          <h3>📝 Submit New Article</h3>
          <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
              <input type="text" class="form-control" name="title" placeholder="Article title" required>
            </div>
            <div class="form-group">
              <textarea name="description" class="form-control" placeholder="Write your article..." rows="4" required></textarea>
            </div>
            <div class="form-group">
              <label for="image" class="form-label">Article Image (Optional)</label>
              <input type="file" class="form-control-file" name="image" id="image" accept="image/*">
            </div>
            <button type="submit" class="submit-btn" name="insertAdminArticleBtn">Post Article</button>
          </form>
        </div>

        <!-- Edit Requests Section -->
        <?php $editRequests = $articleObj->getPendingEditRequests($_SESSION['user_id']); ?>
        <?php if (!empty($editRequests)) { ?>
        <div class="form-box">
          <h3>📋 Pending Edit Requests</h3>
          <?php foreach ($editRequests as $request) { ?>
            <div class="request-card">
              <h6><?php echo htmlspecialchars($request['title']); ?></h6>
              <div class="article-meta">
                Requested by: <strong><?php echo htmlspecialchars($request['requester_name']); ?></strong><br>
                Date: <?php echo date('F j, Y', strtotime($request['created_at'])); ?>
              </div>
              
              <div class="mt-3">
                <form action="core/handleForms.php" method="POST" style="display: inline;">
                  <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                  <input type="hidden" name="status" value="accepted">
                  <button type="submit" class="accept-btn" name="respondToEditRequest">✅ Accept</button>
                </form>
                
                <form action="core/handleForms.php" method="POST" style="display: inline;">
                  <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                  <input type="hidden" name="status" value="rejected">
                  <button type="submit" class="reject-btn" name="respondToEditRequest">❌ Reject</button>
                </form>
              </div>
            </div>
          <?php } ?>
        </div>
        <?php } ?>

        <!-- Instructions -->
        <div class="text-center mb-4">
          <p class="text-muted">Double click an article to edit it</p>
        </div>

        <!-- Articles List -->
        <div class="mb-4">
          <h2 class="text-center mb-4" style="color: #2d3748; font-weight: 600;">📚 Your Articles</h2>
        </div>
        
        <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
        <?php foreach ($articles as $article) { ?>
          <div class="article-card articleCard">
            <h4><?php echo htmlspecialchars($article['title']); ?></h4>
            
            <div class="article-meta">
              <strong><?php echo htmlspecialchars($article['username']); ?></strong> • <?php echo date('F j, Y', strtotime($article['created_at'])); ?>
            </div>
            
            <?php if (!empty($article['image_path'])) { ?>
              <div class="mb-3">
                <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" class="img-fluid article-image" alt="Article Image" style="max-height: 300px; width: 100%; object-fit: cover;">
              </div>
            <?php } ?>
            
            <div class="article-content">
              <?php echo nl2br(htmlspecialchars($article['content'])); ?>
            </div>

            <!-- Delete Form -->
            <div class="mt-3">
              <form class="deleteArticleForm d-inline">
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
                <button type="submit" class="delete-btn">🗑️ Delete Article</button>
              </form>
            </div>

            <!-- Edit Form (hidden until dblclick) -->
            <div class="updateArticleForm d-none">
              <div class="update-form">
                <h6 class="edit-label">✏️ Edit Article</h6>
                <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                  <div class="form-group">
                    <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($article['title']); ?>">
                  </div>
                  <div class="form-group">
                    <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($article['content']); ?></textarea>
                  </div>
                  <div class="form-group">
                    <label for="edit_image">Update Image (Optional)</label>
                    <input type="file" class="form-control-file" name="image" id="edit_image" accept="image/*">
                  </div>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <button type="submit" class="edit-btn" name="editArticleBtn">💾 Save Changes</button>
                </form>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <script>
    // Toggle edit form on double click
    $('.articleCard').on('dblclick', function () {
      $(this).find('.updateArticleForm').toggleClass('d-none');
    });

    // Handle delete with AJAX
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
    })
  </script>
</body>
</html>