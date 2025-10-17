<header class="header">
    <div class="container">
        <div class="header__content">
            <div class="header__logo">
                <a href="index.php" class="logo">
                    <img src="assets/images/logo.svg" alt="Logo" class="logo__image">
                    <span class="logo__text">My App</span>
                </a>
            </div>
            
            <nav class="header__nav">
                <ul class="nav__list">
                    <li class="nav__item">
                        <a href="index.php" class="nav__link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'nav__link--active' : ''; ?>">
                            Home
                        </a>
                    </li>
                    <li class="nav__item">
                        <a href="about.php" class="nav__link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'nav__link--active' : ''; ?>">
                            About
                        </a>
                    </li>
                    <li class="nav__item">
                        <a href="contact.php" class="nav__link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'nav__link--active' : ''; ?>">
                            Contact
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="header__actions">
                <a href="signin.php" class="btn btn--primary" id="loginBtn">Login</a>
                <a href="signup.php" class="btn btn--secondary" id="signupBtn">Sign Up</a>
                <a href="logout.php" class="btn btn--secondary d-none" id="logoutBtn">Logout</a>
            </div>
            
            <!-- Mobile menu toggle -->
            <button class="header__menu-toggle" id="mobileMenuToggle">
                <span class="hamburger"></span>
                <span class="hamburger"></span>
                <span class="hamburger"></span>
            </button>
        </div>
    </div>
</header>
