<?php
/*Template name: contacts */
get_header();
?>



<main>
  <div class="contacts-top-background">
    <div class="contacts-text-area">
      <h2>Contacts</h2>
      <p>
        <a href="index.html">Home </a> <span class="greaterthansign-for-contacts">> </span><strong>Contacts</strong>
      </p>
    </div>
  </div>

  <div class="contacts-content-container">
    <div class="contacts-quick-support">
      <p class="quick-support">- QUICK SUPPORT -</p>
      <h3>Contact Us</h3>
      <p class="quick-support-paragraph">
        Private patients, international organizations and corporate
        businesses feel safe and softing establishing relationships.
      </p>
      <div class="contacts-buttons-container">
        <div class="contacts-button-container">
          <img src="<?php bloginfo('template_directory'); ?>/assets/images/contact-us/call.png" />
          <div class="contacts-button-right-container">
            <a class="contacts-button-label">CALL US 24/7</a>
            <p class="contacts-button-link">+8 (123) 456 789 12</p>
          </div>
        </div>

        <div class="contacts-button-container">
          <img src="<?php bloginfo('template_directory'); ?>/assets/images/contact-us/email.png" />
          <div class="contacts-button-right-container">
            <a class="contacts-button-label">EMAIL ADDRESS</a>
            <p class="contacts-button-link">medify.clinic@gmail.com</p>
          </div>
        </div>

        <div class="contacts-button-container">
          <img src="<?php bloginfo('template_directory'); ?>/assets/images/contact-us/location.png" />
          <div class="contacts-button-right-container">
            <a class="contacts-button-label">OUR LOCATION</a>
            <p class="contacts-button-link">
              27 Division St, New York<br />NY 10002, USA
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="contacts-input-container">
      <p class="write-to-us">WRITE TO US -</p>
      <h2 class="get-in-touch">Get in Touch</h2>
      <?php the_content(); ?>
    </div>

    <div class="contacts-write-us"></div>
  </div>

  <div class="contacts-main-img-container">
    <img src="<?php bloginfo('template_directory'); ?>/assets/images/contact-us/women.jpg" />
  </div>
</main>

<?php
get_footer();
?>