
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact | Hiwot</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <!-- Contact introduction -->
        <section class="contact-hero">

            <p class="welcome-text">LET'S CONNECT</p>

            <h1>Say Hello.</h1>

            <p>
                Have a thought, a question, or something beautiful to share?
                I'd love to hear from you.
            </p>

        </section>

        <!-- Contact form section -->
        <section class="contact-section">

            <div class="contact-message">

                <h2>Send Me a Message</h2>

                <p>
                    Every message is an opportunity to connect,
                    share ideas, and discover something new.
                </p>

            </div>

            <!-- The form sends information to process-contact.php -->
            <form class="contact-form" method="POST" action="process-contact.php">

                <label for="name">Your Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your name"
                    required
                >

                <label for="email">Your Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

                <label for="subject">Subject</label>

                <input
                    type="text"
                    id="subject"
                    name="subject"
                    placeholder="What is this about?"
                    required
                >

                <label for="message">Your Message</label>

                <textarea
                    id="message"
                    name="message"
                    rows="6"
                    placeholder="Write your message here..."
                    required
                ></textarea>

                <button type="submit" class="contact-button">
                    Send Message
                </button>

            </form>

        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/script.js"></script>

</body>
</html>
