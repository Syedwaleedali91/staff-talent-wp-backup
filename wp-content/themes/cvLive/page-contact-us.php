<?php get_header(); ?>

	<!-- breadcrumbBanner Start -->
    <div class="breadcrumbBanner">
        <div class="container">
            <div class="breadcrumbBannerContent">
                <h3> <?php the_title(''); ?> </h3>
                <ul class="list-unstyled">
                    <li>
                        <a href="<?php echo site_url(); ?>">Home</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" class="injected-svg" data-src="https://cdn.hugeicons.com/icons/arrow-right-01-stroke-standard.svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" color="#ffffff">
                            <path d="M9.00005 6L15 12L9 18" stroke="#ffffff" stroke-width="1.5" stroke-miterlimit="16" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </li>
                    <li class="pageTitle">Contact us</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- breadcrumbBanner End -->

	<!-- trialFormSec Start -->
	<section class="trialFormSec" id="trialFormSec">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-md-6 col-sm-12 col-12">
					<div class="trialFormSecContent">
						<?php the_content(''); ?>
					</div>
				</div>
				<div class="col-md-6 col-sm-12 col-12">
					<div class="trialFormBox contactForm">
						<?php echo do_shortcode('[contact-form-7 id="2aa1b9e" title="Contact form 1"]'); ?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- trialFormSec End -->

	<!-- jobSearchAppSec Start -->
	<section class="jobSearchAppSec">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-5 col-sm-12 col-12">
					<div class="jobSearchAppSecContent">
						<?php the_field('job_search_content', 22); ?>
					</div>
				</div>
				<div class="col-md-7 col-sm-12 col-12">
					<div class="jobSearchAppSecImg">
						<img src="<?php the_field('job_search_image', 22); ?>" alt="desktopMobileMockup" />
					</div>
				</div>
			</div>	
		</div>
	</section>
	<!-- jobSearchAppSec End -->

<?php get_footer(); ?>