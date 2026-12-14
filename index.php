
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Set the page character encoding and responsive layout. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Load the landing page styles and unified lavender theme. -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/lavender-theme.css?v=1">
</head>
<body>

    <!-- Navigation bar containing the StockWise logo. -->
    <nav class="navbar">
        <a href="index.php" class="logo">
            <span class="logo-icon">S</span>
            StockWise
        </a>
    </nav>

    <!-- Hero section introducing StockWise and its main purpose. -->
    <section class="hero" id="home">
        <div class="hero-content">
            <span class="eyebrow">SMART INVENTORY MANAGEMENT</span>

            <h1>Take Control of Your <span>Inventory.</span></h1>

            <p>
                Manage your products, monitor stock levels, and keep
                your inventory organized with StockWise.
            </p>

            <!-- Link to the dashboard to start using the system. -->
            <a href="dashboard.php" class="primary-button">
                Get Started <span>→</span>
            </a>

            <div class="hero-note">
                <span class="status-dot"></span>
                Simple. Organized. Efficient.
            </div>
        </div>

        <!-- Visual preview showing an example of the inventory dashboard. -->
        <div class="hero-visual">
            <div class="visual-card">
                <div class="visual-header">
                    <div>
                        <small>INVENTORY OVERVIEW</small>
                        <h3>Stock Summary</h3>
                    </div>
                    <span class="visual-icon">▦</span>
                </div>

                <!-- Sample inventory statistics displayed in the preview. -->
                <div class="visual-stats">
                    <div>
                        <small>Total Products</small>
                        <h2>248</h2>
                        <span>Items registered</span>
                    </div>
                    <div>
                        <small>Stock Available</small>
                        <h2>1,840</h2>
                        <span>Units in inventory</span>
                    </div>
                </div>

                <!-- Sample product categories displayed as recent inventory. -->
                <div class="visual-list">
                    <div class="list-heading">
                        <strong>Recent Inventory</strong>
                        <small>Preview</small>
                    </div>

                    <div class="product-row">
                        <span class="product-symbol">▣</span>
                        <div>
                            <strong>Office Supplies</strong>
                            <small>Category</small>
                        </div>
                        <span class="stock-tag">In Stock</span>
                    </div>

                    <div class="product-row">
                        <span class="product-symbol">▤</span>
                        <div>
                            <strong>Electronics</strong>
                            <small>Category</small>
                        </div>
                        <span class="stock-tag">In Stock</span>
                    </div>

                    <div class="product-row">
                        <span class="product-symbol">▥</span>
                        <div>
                            <strong>Furniture</strong>
                            <small>Category</small>
                        </div>
                        <span class="stock-tag">In Stock</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features section presenting the main functions of StockWise. -->
    <section class="features" id="features">
        <div class="section-heading">
            <span class="eyebrow">WHAT STOCKWISE OFFERS</span>
            <h2>Everything you need to manage inventory.</h2>
            <p>Keep your inventory organized through simple and practical tools.</p>
        </div>

        <!-- Feature cards describing the system's capabilities. -->
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">▦</div>
                <h3>Product Management</h3>
                <p>Add, view, update, and delete inventory records easily.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">◷</div>
                <h3>Stock Monitoring</h3>
                <p>Keep track of available quantities and identify low-stock products.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">▤</div>
                <h3>Inventory Reports</h3>
                <p>Review inventory information and stock movement records.</p>
            </div>
        </div>
    </section>

    <!-- About section explaining the purpose of the StockWise system. -->
    <section class="about" id="about">
        <span class="eyebrow">ABOUT STOCKWISE</span>
        <h2>Better organization starts with better inventory management.</h2>
        <p>
            StockWise is an inventory management system designed to help
            users organize product records, monitor stock quantities,
            and manage inventory activities in one convenient place.
        </p>

        <!-- Link to the dashboard for exploring the system. -->
        <a href="dashboard.php" class="primary-button">Explore StockWise →</a>
    </section>

    <!-- Footer containing the StockWise logo and copyright information. -->
    <footer>
        <a href="index.php" class="logo">
            <span class="logo-icon">S</span>
            StockWise
        </a>
        <p>© 2026 StockWise. Inventory management made simple.</p>
    </footer>

    <!-- Load JavaScript for the sidebar and theme controls. -->
    <script src="assets/js/ui-controls.js?v=1"></script>
</body>
</html>
