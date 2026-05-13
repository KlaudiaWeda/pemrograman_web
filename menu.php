<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="images/wlppr.jpg" alt="Logo" width="40">
      My Web
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
<ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link text-dark active" href="index.php?hal=home">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-dark" href="index.php?hal=about">About</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-dark" href="index.php?hal=contact">Contact</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark" href="#" data-bs-toggle="dropdown">
            My Studies
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="index.php?hal=level_list">Level</a></li>
            <li><a class="dropdown-item" href="index.php?hal=studies_list">Studies</a></li>
          </ul>
        </li>

        <?php if (!isset($_SESSION['MEMBER'])) { ?>
          <li class="nav-item">
            <a class="nav-link text-dark" href="index.php?hal=login">Login</a>
          </li>
        <?php } else { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark" href="#" data-bs-toggle="dropdown">
              <?= $_SESSION['MEMBER']['username'] . ' - ' . $_SESSION['MEMBER']['role'] ?>
            </a>
            <ul class="dropdown-menu">
              <?php if ($_SESSION['MEMBER']['role'] == 'admin') { ?>
                <li><a class="dropdown-item" href="#">Kelola User</a></li>
              <?php } ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        <?php } ?>

      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="text" name="keyword" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>

        <input type="hidden" name="hal" value="studies_cari" />
      </form
        </div>
    </div>
</nav>