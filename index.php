
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>A Little World of My Own</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <section class="hero">
            <div class="hero-content">
                <p class="welcome-text">WELCOME TO MY LITTLE WORLD</p>

                <h1>A little world of my own.</h1>

                <p class="introduction">
                    Hello! I'm Hiwot. I love nature, music, books,
                    and discovering beautiful things.
                    This is my little corner of the internet,
                    where I share the things that inspire me.
                </p>
                <p class="hero-note">
                    ✿ little moments, beautiful memories ✿
                </p>
                <a href="about.php" class="discover-button">
                    Discover More
                </a>
            </div>

            <div class="hero-artwork">
                <img
                    src="images/illustrations/hiwot-watercolor-artwork.png"
                    alt="Watercolor illustration of books, flowers, coffee and music">
                    
            </div>
        </section>

        <section class="favourites-preview">

            <h2>A Few Things I Love</h2>

            <p>Little things that make life beautiful.</p>
            <div class="favourite-items">
                <div class="favourite-card">
                    <img src="images/favourites/nature.png"
                    alt="Green mountains, forest and peaceful lake">
                    <div class="card-content">
                        <h3>Nature & Flowers</h3>
                        <p>Finding beauty in the natural world.</p>
                    </div>
                </div>

                <div class="favourite-card">
                    <img src="images/favourites/music2.png"
                    alt="Colorful vintage cassette tape">
                    <div class="card-content">
                        <h3>Music & Melodies</h3>
                        <p>Sounds that make ordinary moments special.</p>
                    </div>
                </div>

                <div class="favourite-card">
                    <img src="images/favourites/book1.png"
                    alt="Vintage books, maps and an open journal">
                    <div class="card-content">
                        <h3>Books & Stories</h3>
                        <p>Getting lost in different worlds.</p>
                    </div>
                </div>

                <div class="favourite-card">
                    <img src="images/favourites/para1.png"
                    alt="A paraglider flying at sunset">
                    <div class="card-content">
                        <h3>Exploring</h3>
                        <p>Discovering new things and places.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="inspiration">
            <p class="inspiration-label">✿ A THOUGHT TO KEEP ✿</p>

            <h2>A Little Inspiration</h2>
            <div class="inspiration-decoration">❝</div>
            <p class="inspiration-quote">
                "There is beauty in the little things,
                if we take the time to notice."
            </p>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/script.js"></script>

</body>
</html>
