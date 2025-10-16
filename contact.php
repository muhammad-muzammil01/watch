<?php include 'header.php'; ?>

    <section class="contact-form parent">
        <h2>Get in Touch</h2>
        <form id="contactForm" action="contact_handler.php" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required />

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required />

            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </section>

    <?php include 'footer.php'; ?>
