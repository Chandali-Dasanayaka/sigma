<?php $pageTitle = "Products - Sigma Healthcare"; ?>
<?php include 'includes/header.php'; ?>

<style>
/* Products Overview Page Styles */
.products-hero-section {
    background: url('images/products/product-hero.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding-top: 120px;
}

.products-hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1;
}

.products-hero-content {
    position: relative;
    z-index: 2;
    text-align: left;
    max-width: 600px;
}

.products-hero-title {
    color: #07427D;
    font-size: 4rem;
    font-weight: 700;
    line-height: 1.1;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.products-hero-subtitle {
    color: #1B4763;
    font-size: 1.2rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
}

.products-hero-description {
    color: #1B4763;
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 0;
    opacity: 0.9;
}

.category-section {
    padding: 80px 0;
    background: #ffffff;
    margin-top: -100px;
    position: relative;
    z-index: 3;
}

.category-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    color: inherit;
    margin-bottom: 30px;
    height: 100%;
}

.category-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    text-decoration: none;
    color: inherit;
}

.category-image {
    height: 200px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
    overflow: hidden;
}

.category-image::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(transparent 60%, rgba(0,0,0,0.3));
    opacity: 0;
    transition: opacity 0.3s ease;
}

.category-card:hover .category-image::before {
    opacity: 1;
}

.category-info {
    padding: 30px 25px;
    text-align: center;
}

.category-info h4 {
    color: #333;
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 15px;
    transition: color 0.3s ease;
}

.category-card:hover .category-info h4 {
    color: #FE4600;
}

.category-info p {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.6;
    margin: 0;
}

/* Animation Classes */
.slide-in-up {
    animation: slideInUp 0.8s ease-out;
}

@keyframes slideInUp {
    from { 
        opacity: 0; 
        transform: translateY(50px);
    }
    to { 
        opacity: 1; 
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 1200px) {
    .products-hero-title {
        font-size: 3.5rem;
    }
}

@media (max-width: 992px) {
    .products-hero-title {
        font-size: 3rem;
    }
    
    .products-hero-section {
        min-height: 80vh;
        padding-top: 100px;
    }
}

@media (max-width: 768px) {
    .products-hero-title {
        font-size: 2.5rem;
        text-align: center;
    }
    
    .products-hero-subtitle {
        font-size: 1rem;
        text-align: center;
    }
    
    .products-hero-description {
        text-align: center;
    }
    
    .products-hero-content {
        text-align: center;
    }
    
    .products-hero-section {
        min-height: 70vh;
        padding: 100px 0 60px; /* Increased top padding */
        margin-top: 15px; /* Added margin for spacing */
    }
    
    .category-section {
        padding: 60px 0;
        margin-top: -80px;
    }

    .category-image {
        height: 180px;
    }
}

@media (max-width: 576px) {
    .products-hero-title {
        font-size: 2rem;
        text-align: center;
    }
    
    .products-hero-description {
        font-size: 0.9rem;
        text-align: center;
    }
    
    .products-hero-section {
        padding: 90px 0 50px; /* Adjusted padding for mobile */
        margin-top: 15px; /* Added margin for mobile spacing */
    }
}

/* iPhone SE and similar small devices */
@media (max-width: 375px) {
    .products-hero-section {
        min-height: 60vh;
        padding: 100px 0 40px; /* Increased top padding */
        margin-top: 15px; /* Margin for smaller devices */
    }
    
    .products-hero-title {
        font-size: 1.8rem;
        line-height: 1.2;
        margin-bottom: 15px;
        text-align: center;
    }
    
    .products-hero-subtitle {
        font-size: 0.9rem;
        margin-bottom: 15px;
        text-align: center;
    }
    
    .products-hero-description {
        font-size: 0.85rem;
        line-height: 1.5;
        text-align: center;
        br {
            display: none;
        }
    }

    .category-section {
        padding: 50px 0;
    }
}
</style>

<!-- Products Hero Section -->
<section class="products-hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="products-hero-content slide-in-left">
                    <h1 class="products-hero-title">PRODUCTS</h1>
                    <p class="products-hero-subtitle">COMPREHENSIVE MEDICAL SOLUTIONS</p>
                    <p class="products-hero-description">
                        Discover Our Complete Range Of High-Quality Medical<br>
                        And Laboratory Products For Healthcare Professionals
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Categories Section -->
<section class="category-section">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-12 text-center">
                <h2>Product Categories</h2>
                <p>Explore our comprehensive range of medical and laboratory products</p>
            </div>
        </div>
        
        <div class="row">
            <!-- Forensic -->
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="laboratory-glassware.php?category=forensic" class="category-card">
                    <div class="category-image" style="background-image: url('images/products/c1.png');"></div>
                    <div class="category-info">
                        <h4>Forensic</h4>
                        <p>Specialized forensic analysis equipment and tools for criminal investigation and evidence processing</p>
                    </div>
                </a>
            </div>
            
            
            <!-- Virology -->
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="laboratory-glassware.php?category=virology" class="category-card">
                    <div class="category-image" style="background-image: url('images/products/c2.png');"></div>
                    <div class="category-info">
                        <h4>Virology</h4>
                        <p>Advanced viral testing kits and equipment for accurate diagnosis and research applications</p>
                    </div>
                </a>
            </div>

            
            <!-- Histology -->
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="laboratory-glassware.php?category=histology" class="category-card">
                    <div class="category-image" style="background-image: url('images/products/c3.jpg');"></div>
                    <div class="category-info">
                        <h4>Histology</h4>
                        <p>Comprehensive histological stains, reagents, and equipment for tissue examination</p>
                    </div>
                </a>
            </div>
        
            
            <!-- Cardiac -->
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="laboratory-glassware.php?category=cardiac" class="category-card">
                    <div class="category-image" style="background-image: url('images/products/c4.jpg');"></div>
                    <div class="category-info">
                        <h4>Cardiac</h4>
                        <p>Cardiac markers and diagnostic tools for heart disease detection and monitoring</p>
                    </div>
                </a>
            </div>
            

            <!-- Transport Media -->
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="laboratory-glassware.php?category=transport-media" class="category-card">
                    <div class="category-image" style="background-image: url('images/products/c5.jpg');"></div>
                    <div class="category-info">
                        <h4>Transport Media</h4>
                        <p>Specialized transport media for specimen preservation and safe sample handling</p>
                    </div>
                </a>
            </div>
            
            <!-- Laboratory Glassware -->
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="laboratory-glassware.php?category=laboratory-glassware" class="category-card">
                    <div class="category-image" style="background-image: url('images/products/c6.jpg');"></div>
                    <div class="category-info">
                        <h4>Laboratory Glassware</h4>
                        <p>High-quality laboratory glassware including beakers, flasks, test tubes, and measuring equipment</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>


<?php include 'includes/footer.php'; ?>