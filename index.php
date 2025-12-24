<?php
// Start session (for future login system)
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swapcell - Featured Deals</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <div class="logo-container">
            <img src="frontend/images/Screenshot_2025-11-17_090550-removebg-preview.png" alt="Swapcell Logo" class="logo-image">
        </div>
        
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="Search">
        </div>

        <div class="user-menu">
            <a href="userprofile.php" class="profile-link">
                <div class="profile-icon"></div>
            </a>
            
            <div class="menu-dropdown-container">
                <div class="menu-icon" id="moreOptionsBtn">
                    <div></div>
                    <div></div>
                    <div></div>
                </div>

                <!-- ONLY LOGOUT -->
                <div class="dropdown-content" id="myDropdown">
                    <a href="logout.php" class="logout-link">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content-container">

        <div class="main-card-area">
            
            <h2 class="section-title">Featured Deals</h2>

            <div class="featured-deals-container">

                <a href="#" class="deal-card-link"> 
                    <div class="deal-card deal-pixel-card">
                        <img src="frontend/images/Gemini_Generated_Image_l32u1xl32u1xl32u.png" 
                             alt="Pixel 7 Ad" class="deal-image">
                        <div class="deal-overlay">
                            <p class="deal-tagline">Superior Camera <br> Elegant Design</p>
                            <p class="deal-name">Pixel 7</p>
                            <div class="deal-info">
                                <span class="price-tag">Rs. 24,000</span>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="#" class="deal-card-link">
                    <div class="deal-card deal-iphone-card">
                        <img src="frontend/images/Gemini_Generated_Image_1kyfqf1kyfqf1kyf.png" 
                             alt="iPhone 13 Ad" class="deal-image">
                        <div class="deal-overlay">
                            <p class="deal-tagline-small">Best Price <br> Best Camera</p>
                            <p class="deal-name">iPhone 13</p>
                            <div class="deal-info">
                                <span class="price-tag">Starts From <br> 38,000</span>
                            </div>
                        </div>
                    </div>
                </a>

            </div>

            <h2 class="section-title">Categories</h2>

            <div class="categories-container">
                
                <a href="#" class="category-link">
                    <div class="category-card category-iphone">
                        <span class="category-icon">📱</span>
                        <p class="category-name">iPhone</p>
                    </div>
                </a>

                <a href="#" class="category-link">
                    <div class="category-card category-android">
                        <span class="category-icon">🤖</span>
                        <p class="category-name">Android</p>
                    </div>
                </a>

            </div>

        </div>

        <!-- SIDEBAR -->
        <div class="sidebar-area">

            <div class="sidebar-card recently-viewed-card">
                <h3 class="sidebar-title">Recently Viewed</h3>
                <a href="#" class="list-item-link">
                    <div class="list-item">
                        <div class="item-text">
                            <p class="item-name">iPhone 13</p>
                            <p class="item-user">John Rai</p>
                        </div>
                        <img src="frontend/images/651a9464fe61d662447e7661-straight-talk-apple-iphone-13-mini.jpg" class="item-image">
                    </div>
                </a>
            </div>

            <div class="sidebar-card recently-posted-card">
                <h3 class="sidebar-title">Recently Posted</h3>
                <a href="#" class="list-item-link">
                    <div class="list-item">
                        <div class="item-text">
                            <p class="item-name">Samsung</p>
                            <p class="item-user">Aryan Gurung</p>
                        </div>
                        <img src="frontend/images/dsc05222.jpg" class="item-image"> 
                    </div>
                </a>
            </div>

            <div class="sidebar-card sell-phone-card">
                <h3 class="sidebar-title">Sell Your Phone</h3>
                <div class="sell-phone-content">
                    <img src="frontend/images/new-sell-buy-via-smart-phone-icon-vector-illustration-eps-stock-image-307226401.jpg" class="sell-phone-icon">
                    <p class="sell-phone-text">Post your device <br> in minutes</p>
                    <a href="posting.php">
                        <button class="start-selling-btn">Start Selling</button>
                    </a>
                </div>
            </div>

        </div>

    </div>

    <!-- DROPDOWN SCRIPT -->
    <script>
        document.getElementById("moreOptionsBtn").addEventListener("click", function() {
            document.getElementById("myDropdown").classList.toggle("show");
        });

        window.onclick = function(event) {
            if (!event.target.closest('.menu-icon')) {
                var dropdown = document.getElementById("myDropdown");
                dropdown.classList.remove("show");
            }
        }
    </script>

</body>
</html>
