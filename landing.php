<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Debt Management System</title>
    <link rel="stylesheet" href="landing.css">
</head>
<body>


    <header class="site-nav">
        <div class="container nav-container">
            <a href="#" class="nav-brand">Debt Management System</a>
            <nav class="nav-menu">
                <ul class="nav-links">
                    <li><a href="#features" class="nav-link">Features</a></li>
                    <li><a href="#about" class="nav-link">About</a></li>
                </ul>
                <a href="login.php" class="btn btn-primary btn-small">Get Started</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">Keep track of who owes you, and how much.</h1>
                    <p class="hero-text">
                        Record borrowers, log their payments, and see every outstanding balance in one organized place.
                    </p>
                    <div class="hero-actions">
                        <a href="index.php" class="btn btn-primary">Get Started</a>
                        <a href="#features" class="btn btn-secondary">See features</a>
                    </div>
                </div>
            </div>
        </section>

       
        <section class="features" id="features">
            <div class="container">
                <div class="section-heading">
                    <h2 class="section-title">Everything you need to manage debts</h2>
                </div>
                <ul class="feature-list">
                    <li class="feature-item">
                        <h3 class="feature-name">Borrower management</h3>
                        <p class="feature-text">Keep each borrower’s details and debt records together.</p>
                    </li>
                    <li class="feature-item">
                        <h3 class="feature-name">Payment tracking</h3>
                        <p class="feature-text">Record every payment so balances stay accurate.</p>
                    </li>
                    <li class="feature-item">
                        <h3 class="feature-name">Debt monitoring</h3>
                        <p class="feature-text">See what is still owed and who owes it.</p>
                    </li>
                    <li class="feature-item">
                        <h3 class="feature-name">Organized financial records</h3>
                        <p class="feature-text">Find any record quickly, without paper notes or spreadsheets.</p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="about" id="about">
            <div class="container about-content">
                <h2 class="section-title">About the system</h2>
                <div>
                    <p class="about-text">
                        The Debt Management System helps you manage borrower records, payments, and outstanding balances in one place.
                    </p>
                    <p class="about-text">
                        Instead of tracking debts by hand, you keep a clear, up-to-date record of every account.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-container">
            <span class="footer-brand">Debt Management System</span>
            <ul class="footer-links">
                <li><a href="#features" class="footer-link">Features</a></li>
                <li><a href="#about" class="footer-link">About</a></li>
                <li><a href="index.php" class="footer-link">Get Started</a></li>
            </ul>
            <p class="footer-copy">&copy; <?php echo date('Y'); ?> Debt Management System</p>
        </div>
    </footer>

</body>
</html>