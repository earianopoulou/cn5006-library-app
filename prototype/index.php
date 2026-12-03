<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="home.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
<script src="map.js" defer></script>

</head>
<body>
    <header class="site-header">
        <a class="site-name" href="index.php">Βιβλιοθήκη</a>
        <a href="login.php">Σύνδεση</a>
    </header>

    <main>
        <section class="library-hero">
            <div class="hero-content">
                <h1>Δημοτική Βιβλιοθήκη</h1>
                <p>Γίνε μέλος για να δανείζεσαι βιβλία από τη συλλογή μας
                   ή έλα να διαβάσεις στο αναγνωστήριο.</p>
                <a class="register-button" href="register.php">Εγγραφή</a>
            </div>
        </section>

        <section class="location-section">
    <h2>Πού θα μας βρεις</h2>
    <p>Εθνικής Αμύνης 27, Θεσσαλονίκη</p>

    <div id="library-map" style="height: clamp(260px, 40vw, 380px);" role="region" aria-label="Χάρτης της βιβλιοθήκης"></div>

    </section>
    </main>
</body>
</html>

