<?php
/*Template name: services */
get_header();
?>

<main>
    <div class="services-top-background">
        <div class="services-text-area">
            <h2>Services</h2>
            <p>
                <a href="index.html">Home</a>
                <span class="greaterthansign-for-services">> </span>
                <strong>Services</strong>
            </p>
        </div>
    </div>

    <div class="specialization-container">
        <p class="specialization">- OUR SPECIALIZATION -</p>
        <h3>We Provide Awesome Services</h3>
        <p class="specialization-paragraph">
            We have introduced the principle of family medicine, which means that
            the family practitioner will handle the majority of medical requests,
            with a specialists involved only if necessary.
        </p>
        <div class="service-info-cards-container">
            <div class="service-info-card">
                <div class="service-info-icon-group">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/service/cardiogram.png" />
                </div>
                <p>Cardiology</p>
            </div>

            <div class="service-info-card">
                <div class="service-info-icon-group">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/service/lungs1.png" />
                </div>
                <p>Pulmonology</p>
            </div>

            <div class="service-info-card">
                <div class="service-info-icon-group">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/service/brain1.png" />
                </div>
                <p>Neurology</p>
            </div>

            <div class="service-info-card">
                <div class="service-info-icon-group">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/service/witness.png" />
                </div>
                <p>Ophthalmology</p>
            </div>

            <div class="service-info-card">
                <div class="service-info-icon-group">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/service/stomach.png" />
                </div>
                <p>Gastroenterology</p>
            </div>

            <div class="service-info-card">
                <div class="service-info-icon-group">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/service/womb.png" />
                </div>
                <p>Ginecology</p>
            </div>

            <div class="service-info-card">
                <div class="service-info-icon-group">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/service/baby-boy.png" />
                </div>
                <p>Pediatrics</p>
            </div>

            <div class="service-info-card">
                <div class="service-info-icon-group">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/service/molecule.png" />
                </div>
                <p>Immunology</p>
            </div>
        </div>
    </div>

    <div class="call-center-background">
        <div class="call-center-container">
            <img
                class="call-center-logo"
                src="<?php bloginfo('template_directory'); ?>/assets/images/common/24-hours1.png" />
            <p>Need a Doctor for Check-up? Call for an Emergency Service!</p>
            <h3>+8 (123) 456 789 12</h3>
        </div>
    </div>

    <div class="plan-container-wrapper">
        <div class="plan-container">
            <p class="pricing-plan">- PRICING PLAN -</p>
            <h3>Choose Your Optimal Plan</h3>
            <p class="plan-paragraph">
                We have introduced the principle of family medicine, which means that
                the family practitioner will handle the majority of medical requests,
                with a specialists involved only if necessary.
            </p>
            <div class="plan-cards-container">
                <div class="standard-plan-card">
                    <h4>Standard</h4>
                    <p class="standard-price-tag"><sup>$</sup>199<span>/ month</span></p>
                    <div class="standard-plan-line"></div>
                    <div class="standard-plan-text">
                        <p>Medical Specilties</p>
                        <p>Investigations</p>
                        <p>Medical Consultation</p>
                        <p>Home Visits</p>
                        <p>Treatments</p>
                    </div>
                    <a class="standard-buy-plan">Buy Now</a>
                </div>

                <div class="professional-plan-card">
                    <h4>Standard</h4>
                    <p class="professional-price-tag"><sup>$</sup>199<span>/ month</span></p>
                    <div class="professional-plan-line"></div>
                    <div class="professional-plan-text">
                        <p>Medical Specilties</p>
                        <p>Investigations</p>
                        <p>Medical Consultation</p>
                        <p>Home Visits</p>
                        <p>Treatments</p>
                    </div>
                    <a class="professional-buy-plan">Buy Now</a>
                </div>

                <div class="prestige-plan-card">
                    <h4>Prestige</h4>
                    <p class="prestige-price-tag"><sup>$</sup>399<span>/ month</span></p>
                    <div class="prestige-plan-line"></div>
                    <div class="prestige-plan-text">
                        <p>Medical Specilties</p>
                        <p>Investigations</p>
                        <p>Medical Consultation</p>
                        <p>Home Visits</p>
                        <p>Treatments</p>
                    </div>
                    <a class="prestige-buy-plan">Buy Now</a>
                </div>
            </div>
        </div>
</main>

<?php
get_footer();
?>