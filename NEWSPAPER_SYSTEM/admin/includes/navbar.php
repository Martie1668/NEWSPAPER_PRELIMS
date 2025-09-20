
<nav class="navbar navbar-expand-lg navbar-light p-4" style="background: rgba(255, 255, 255, 0.45); backdrop-filter: blur(10px); box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); border-radius: 0 0 20px 20px;">
  <style>
    .navbar-nav .nav-link {
      font-size: 1.8rem;
    transition: color 0.3s, text-decoration 0.3s;
    }
    .navbar-nav .nav-link:hover {
      color: #e71135ff !important; /* orange/yellow highlight */
      text-decoration: underline;
    }
  </style>
  <a class="navbar-brand" href="index.php" style="font-weight: 700; font-size: 1.5rem; color: #2d3748 !important;">👨 Admin Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse justify-content-center w-100" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="index.php" style="color: #2d3748; font-weight: 500; transition: color 0.3s ease;"> Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="articles_submitted.php" style="color: #2d3748; font-weight: 500; transition: color 0.3s ease;"> My Articles</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="categories.php" style="color: #2d3748; font-weight: 500; transition: color 0.3s ease;"> Categories</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1" style="color: #2d3748; font-weight: 500; transition: color 0.3s ease;"> Logout</a>
      </li>
    </ul>
  </div>
</nav>