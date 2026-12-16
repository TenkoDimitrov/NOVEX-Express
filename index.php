
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NOVEX Express - Shipment Tracking</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- NAVIGATION -->
    <nav class="navbar">

        <div class="logo">
            📦 NOVEX Express
        </div>

        <div>
            <a href="index.php">Home</a>
            <a href="#features">Services</a>
            <a href="login.php">Employee Login</a>
        </div>

    </nav>


    <!-- HERO SECTION -->
    <section class="hero">

        <h1>Track Your Shipment</h1>

        <p>
            Fast, reliable and secure delivery.
            Know where your package is at any time.
        </p>

        <!-- TRACKING FORM -->
        <div class="tracking-box">

            <h2>Where Is My Package?</h2>

            <form action="track.php" method="GET" class="tracking-form">

                <input
                    type="text"
                    name="tracking_number"
                    placeholder="Enter your tracking number"
                    required
                >

                <button type="submit">
                    Track Package
                </button>

            </form>

        </div>

    </section>


    <!-- FEATURES SECTION -->
    <section class="features" id="features">

        <h2>Why Choose NOVEX Express?</h2>

        <div class="feature-container">

            <div class="feature-card">

                <div class="icon">🚚</div>

                <h3>Fast Delivery</h3>

                <p>
                    We work hard to deliver your packages
                    safely and on time.
                </p>

            </div>


            <div class="feature-card">

                <div class="icon">📍</div>

                <h3>Live Tracking</h3>

                <p>
                    Follow your shipment through every
                    stage of its delivery journey.
                </p>

            </div>


            <div class="feature-card">

                <div class="icon">🔒</div>

                <h3>Secure Service</h3>

                <p>
                    Your packages and personal
                    information are important to us.
                </p>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <p>
            &copy; 2026 NOVEX Express.
            All Rights Reserved.
        </p>

        <p>
            Courier Tracking System - Information Systems Project
        </p>

    </footer>

</body>
</html>
