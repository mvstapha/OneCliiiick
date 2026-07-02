<?php
session_start();
require("config/db.php");

if (isset($_SESSION["role"]) and $_SESSION["role"] == "admin") {
    header("Location: admin/dashboard.php");
    exit;
}

if (isset($_SESSION["role"]) and $_SESSION["role"] == "student") {
    header("Location: etudiant/dashboard.php");
    exit;
}

$search = $_GET['search'] ?? '';
function getLivres($search = null){
  global $cnx;

  $sql = "
    SELECT 
      l.TitreLivre,
      a.NomAuteur,
      t.IntituleTheme,
      l.AnneeEdition,
      l.Photo
    FROM livre l
    JOIN auteur a ON l.NumAuteur = a.NumAuteur
    JOIN theme t ON l.NumTheme = t.NumTheme 
  ";

  $params = [];

  

  if (!empty($search)) {
    $sql .= "
      WHERE l.TitreLivre LIKE ?
      OR a.NomAuteur LIKE ?
      OR t.IntituleTheme LIKE ?
    ";

    $params = ["%$search%", "%$search%", "%$search%"];
  }

  $request = $cnx->prepare($sql." ORDER BY RAND()");
  $request->execute($params);

  return $request->fetchAll(PDO::FETCH_NUM);
}

$TousLivres = getLivres($search);


$error=null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["psswd"];

    //1 Check Admin:
    $request = $cnx->prepare("Select * from  admin where login= ? and psswd= ?");
    $request->execute([$username,$password]); //referes to the symbols ? , each one fills in a placeholder
    $admin = $request->fetch(); //returns object has all the db columns and their values (numAdmin,login,psswd,email...)

    if ($admin){
        $_SESSION["user"] = $admin;
        $_SESSION["role"] = "admin";
        header("Location: admin/dashboard.php");
        exit;
    }

    //2 check student
    $request = $cnx->prepare("Select * from  etudiant where login= ? and psswd= ?");
    $request->execute([$username,$password]);
    $student = $request->fetch();

    if ($student){
        $_SESSION["user"] = $student;
        $_SESSION["role"] = "student";
        header("Location: etudiant/dashboard.php");
        exit;
    }
    $error = "Invalid Login Credentials";


}
?>


<!DOCTYPE html>
<html lang="en">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/loginstyle.css">

  <!-- Google Font -->
</head>

<body>
 
<nav>
  <div class="nav-logo">One<span class="accent-word">Cliiick</span> <sup>®</sup></div>
  <ul class="nav-links">
    <li><a href="#catalogue">Catalogue</a></li>
    <li><a href="#genres">Themes</a></li>
    <li><a href="#about">About</a></li>
  </ul>
  <form class="nav-login-form" method="POST" action="">
    <input class="nav-input" type="text" name="username" placeholder="Username" required>
    <input class="nav-input" type="password" name="psswd" placeholder="Password" required>
    <div class="nav-divider"></div>
    <button type="submit" class="nav-btn nav-btn-solid">Sign in</button>
    <a href="registerStudent.php" class="nav-btn nav-btn-ghost">Register</a>
    <?php if ($error): ?>
      <span class="nav-error"><?php echo $error; ?></span>
    <?php endif; ?>
  </form>
  <button class="burger" id="burger" aria-label="Toggle menu">
    <span></span><span></span><span></span>
  </button>
</nav>
 
<div class="mobile-panel" id="mobile-panel">
  <div class="mobile-nav-links">
    <a href="#catalogue">Catalogue</a>
    <a href="#genres">Themes</a>
    <a href="#about">About</a>
  </div>
  <form class="mobile-login-form" method="POST" action="">
    <input class="mobile-input" type="text" name="username" placeholder="Username" required>
    <input class="mobile-input" type="password" name="psswd" placeholder="Password" required>
    <button type="submit" class="mobile-btn">Sign in →</button>
    <?php if ($error): ?>
      <p class="mobile-error"><?php echo $error; ?></p>
    <?php endif; ?>
    <a href="registerStudent.php" class="mobile-register">Create a student account</a>
  </form>
</div>
 
<section class="hero">
  <div class="hero-left">
    <div style="display:flex;flex-direction:column;gap:28px">
      <div class="hero-kicker">
      </div>
      <h1 class="hero-h1">
        Borrow<br>
        <span class="outline-word">+1K Books</span><br>
        <span class="accent-word">With One</span><br>
        Cliiick.<sup class="supTitle">®</sup>
      </h1>
      <p class="hero-body">Discover, borrow, and explore thousands of books across every discipline. Your academic journey begins with the right book.</p>
      <div class="hero-ctas">
        <a href="#catalogue" class="btn-big btn-filled">Browse catalogue</a>
        <a href="#genres" class="btn-big btn-outlined">Explore themes</a>
      </div>
    </div>
    <div class="hero-stats">
      <div class="stat">
        <div class="stat-n">12k+</div>
        <div class="stat-l">Books available</div>
      </div>
      <div class="stat">
        <div class="stat-n">48</div>
        <div class="stat-l">Themes & genres</div>
      </div>
      <div class="stat">
        <div class="stat-n">840</div>
        <div class="stat-l">Active students</div>
      </div>
    </div>
  </div>
 
  <div class="hero-right" id="catalogue">

  <div class="hero-login-card">
    
    <h2 class="login-title">Sign in</h2>
    <p class="login-subtitle">Access your library dashboard</p>

    <form method="POST" action="" class="hero-login-form">

      <input type="text" name="username" placeholder="Username" required>

      <input type="password" name="psswd" placeholder="Password" required>

      <button type="submit" class="hero-login-btn">
        Login
      </button>

      <div class="login-meta">
        <a href="#" class="forgot">Forgot password?</a>
        <a href="registerStudent.php" class="register">Create account</a>
      </div>

      <?php if ($error): ?>
        <div class="login-error">
          <?php echo $error; ?>
        </div>
      <?php endif; ?>

    </form>

  </div>

</div>
</section>
 
<div class="marquee-strip">
  <div class="marquee-inner">
    <span class="marquee-item">Borrow</span>
    <span class="marquee-item">Discover</span>
    <span class="marquee-item">Learn</span>
    <span class="marquee-item">Explore</span>
    <span class="marquee-item">Reserve</span>
    <span class="marquee-item">Research</span>
    <span class="marquee-item">Read</span>
    <span class="marquee-item">Borrow</span>
    <span class="marquee-item">Discover</span>
    <span class="marquee-item">Learn</span>
    <span class="marquee-item">Explore</span>
    <span class="marquee-item">Reserve</span>
    <span class="marquee-item">Research</span>
    <span class="marquee-item">Read</span>
  </div>
</div>
<h2 class="section-title booksTitle">Explore Our Books</h2>
  <div class="booklistSection" id="books">
  <form method="GET" action="#books">
  <div class="search-bar">
    <input 
      type="text" 
      class="inputSearch"
      name="search" 
      placeholder="Search books, authors, themes..."
      value="<?= htmlspecialchars($search ?? '') ?>"
    >

    <button type="submit" class="searchBtn">
      Search
    </button>
  </div>
</form>

<div class="book-grid">
  <?php
    foreach ($TousLivres as $livre){

      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->buffer($livre[4]);

      echo "
      <div class='book-card'>
        <img class='BookCoverDahboard'
             src='data:{$mime};base64," . base64_encode($livre[4]) . "'
             alt='' class='cover'>

        <hr>

        <h4>{$livre[0]}</h4>
        <p>By {$livre[1]}</p>
        <p>Category: {$livre[2]}</p>
        <p>Published in {$livre[3]}</p>
      </div>
      ";
    }
  ?>
</div>


<div class="below" id="about">
  <div class="below-cell">
    <div class="cell-num numOne">01</div>
    <h3 class="cell-title">Search anything</h3>
    <p class="cell-desc">Find books by title, author, year, or theme. Results in milliseconds across our entire catalogue.</p>
  </div>
  <div class="below-cell">
    <div class="cell-num numTwo">02</div>
    <h3 class="cell-title">Borrow in one click</h3>
    <p class="cell-desc">Request a loan instantly. Track due dates and renewals from your personal dashboard.</p>
  </div>
  <div class="below-cell">
    <div class="cell-num numThree">03</div>
    <h3 class="cell-title">Stay organised</h3>
    <p class="cell-desc">Your entire borrowing history, active loans, and upcoming returns — always in one place.</p>
  </div>
</div>
 
<div class="genres-row" id="genres">
  <p class="genres-label">Browse by theme</p>
  <div class="genres-grid">
    <a href="#" class="genre-chip active">All</a>
    <a href="#" class="genre-chip">Computer Science</a>
    <a href="#" class="genre-chip">Mathematics</a>
    <a href="#" class="genre-chip">Philosophy</a>
    <a href="#" class="genre-chip">Literature</a>
    <a href="#" class="genre-chip">History</a>
    <a href="#" class="genre-chip">Biology</a>
    <a href="#" class="genre-chip">Economics</a>
    <a href="#" class="genre-chip">Psychology</a>
    <a href="#" class="genre-chip">Physics</a>
    <a href="#" class="genre-chip">Law</a>
    <a href="#" class="genre-chip">Sociology</a>
    <a href="#" class="genre-chip">Arts & Design</a>
    <a href="#" class="genre-chip">Engineering</a>
    <a href="#" class="genre-chip">Medicine</a>
  </div>
</div>
 
<div class="quote-block">
  <div class="qb-text">
    Knowledge<br>is the only<br><span class="hl">resource</span><br>that grows<br>when shared.
  </div>
  <div class="qb-right">
    <div class="qb-stat">
      <div class="qb-stat-n c1">12,400</div>
      <div class="qb-stat-l">Books in our collection</div>
    </div>
    <div class="qb-stat">
      <div class="qb-stat-n c2">3,200+</div>
      <div class="qb-stat-l">Active loans this semester</div>
    </div>
    <div class="qb-stat">
      <div class="qb-stat-n c3">48</div>
      <div class="qb-stat-l">Academic themes covered</div>
    </div>
  </div>
</div>


 
<footer>
  <div class="footer-logo">One<span class="accent-word">Cliiick</span> <sup>®</sup></div>
  <div class="footer-links">
    <a href="#">Privacy</a>
    <a href="#">Terms</a>
    <a href="#">Contact</a>
  </div>
</footer>
 
<script>
const burger=document.getElementById('burger');
const panel=document.getElementById('mobile-panel');
burger.addEventListener('click',()=>{
  panel.classList.toggle('open');
  const spans=burger.querySelectorAll('span');
  if(panel.classList.contains('open')){
    spans[0].style.transform='rotate(45deg) translate(5px,5px)';
    spans[1].style.opacity='0';
    spans[2].style.transform='rotate(-45deg) translate(5px,-5px)';
  }else{
    spans.forEach(s=>{s.style.transform='';s.style.opacity=''});
  }
});
document.querySelectorAll('.genre-chip').forEach(chip=>{
  chip.addEventListener('click',e=>{
    e.preventDefault();
    document.querySelectorAll('.genre-chip').forEach(c=>c.classList.remove('active'));
    chip.classList.add('active');
  });
});
</script>
 
</body>


</html>