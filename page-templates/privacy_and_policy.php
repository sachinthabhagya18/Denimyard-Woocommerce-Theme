<?php
/**
 * Template Name: Privacy Policy
 *
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>

<section class="dy-page-banner">
    <div class="container-fluid px-3 px-lg-5">
        <span class="dy-page-eyebrow">Customer Trust &amp; Data Protection</span>
        <h1 class="dy-page-title"><?php the_title(); ?></h1>
        <div class="dy-page-breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<main class="py-5">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row g-4">

            <!-- Left Sticky Navigation -->
            <div class="col-lg-3">
                <aside class="dy-policy-sidebar">
                    <h2 class="dy-policy-nav-title">Policy Sections</h2>
                    <ul class="dy-policy-nav">
                        <li><a href="#who-we-are">1. Who We Are</a></li>
                        <li><a href="#comments-data">2. Comments &amp; Reviews</a></li>
                        <li><a href="#media-uploads">3. Media &amp; Images</a></li>
                        <li><a href="#cookies-policy">4. Cookies &amp; Sessions</a></li>
                        <li><a href="#embedded-content">5. Embedded Content</a></li>
                        <li><a href="#data-sharing">6. Who We Share Data With</a></li>
                        <li><a href="#data-retention">7. Data Retention</a></li>
                        <li><a href="#your-rights">8. Your Data Rights</a></li>
                        <li><a href="#contact-privacy">9. Contact Us</a></li>
                    </ul>
                </aside>
            </div>

            <!-- Right Policy Content -->
            <div class="col-lg-9">
                <div class="dy-policy-card">

                    <div id="who-we-are" class="dy-policy-section">
                        <h2>1. Who We Are</h2>
                        <p>Our website address is: <strong>https://denimyard.com</strong>. Denimyard is an online women's denim store based in Sri Lanka, committed to protecting your personal privacy and shopping data.</p>
                    </div>

                    <div id="comments-data" class="dy-policy-section">
                        <h2>2. Comments &amp; Product Reviews</h2>
                        <p>When visitors leave product reviews or comments on the site, we collect the data shown in the comments form, and also the visitor's IP address and browser user agent string to help spam detection.</p>
                        <p class="mb-0">An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. After approval of your comment or review, your profile picture is visible to the public in the context of your comment.</p>
                    </div>

                    <div id="media-uploads" class="dy-policy-section">
                        <h2>3. Media</h2>
                        <p class="mb-0">If you upload images to the website (such as review photos), you should avoid uploading images with embedded location data (EXIF GPS) included. Visitors to the website can download and extract any location data from images on the website.</p>
                    </div>

                    <div id="cookies-policy" class="dy-policy-section">
                        <h2>4. Cookies</h2>
                        <ul>
                            <li>If you leave a comment on our site, you may opt-in to saving your name, email address, and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for <strong>one year</strong>.</li>
                            <li>If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies. This cookie contains no personal data and is discarded when you close your browser.</li>
                            <li>When you log in, we will also set up several cookies to save your login information and your screen display choices. Login cookies last for <strong>two days</strong>, and screen options cookies last for a <strong>year</strong>. If you select "Remember Me", your login will persist for <strong>two weeks</strong>. If you log out of your account, the login cookies will be removed.</li>
                            <li>If you edit or publish an article, an additional cookie will be saved in your browser. This cookie includes no personal data and simply indicates the post ID of the article you just edited. It expires after <strong>1 day</strong>.</li>
                        </ul>
                    </div>

                    <div id="embedded-content" class="dy-policy-section">
                        <h2>5. Embedded Content From Other Websites</h2>
                        <p class="mb-0">Pages on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website. These websites may collect data about you, use cookies, embed additional third-party tracking, and monitor your interaction with that embedded content.</p>
                    </div>

                    <div id="data-sharing" class="dy-policy-section">
                        <h2>6. Who We Share Your Data With</h2>
                        <p class="mb-0">If you request a password reset, your IP address will be included in the reset email. Order delivery details (name, shipping address, and contact number) are shared strictly with our trusted Sri Lankan courier partners solely to deliver your Denimyard order.</p>
                    </div>

                    <div id="data-retention" class="dy-policy-section">
                        <h2>7. How Long We Retain Your Data</h2>
                        <p>If you leave a comment or review, the comment and its metadata are retained indefinitely so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue.</p>
                        <p class="mb-0">For users that register on our website, we also store the personal information they provide in their user profile. All users can see, edit, or delete their personal information at any time (except they cannot change their username). Website administrators can also see and edit that information.</p>
                    </div>

                    <div id="your-rights" class="dy-policy-section">
                        <h2>8. What Rights You Have Over Your Data</h2>
                        <p class="mb-0">If you have an account on this site, or have left comments, you can request to receive an exported file of the personal data we hold about you, including any data you have provided to us. You can also request that we erase any personal data we hold about you. This does not include any data we are obliged to keep for administrative, legal, or security purposes. Visitor comments may be checked through an automated spam detection service.</p>
                    </div>

                    <div id="contact-privacy" class="dy-policy-section">
                        <h2>9. Contact Us Regarding Your Privacy</h2>
                        <div class="dy-policy-contact-box">
                            <p class="mb-1"><strong>WhatsApp / Hotline:</strong> +94 77 484 6302 (Fastest response)</p>
                            <p class="mb-1"><strong>Email:</strong> support@denimyard.com</p>
                            <p class="mb-1"><strong>Address:</strong> 4/19B, Seethagama Avissawella Sri Lanka</p>
                            <p class="mb-0"><strong>Hours:</strong> Monday to Saturday, 9:00 AM – 6:00 PM</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>