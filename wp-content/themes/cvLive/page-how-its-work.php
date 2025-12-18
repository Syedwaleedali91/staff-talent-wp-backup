<?php get_header(); ?>

    <!-- breadcrumbBanner Start -->
    <div class="breadcrumbBanner">
        <div class="container">
            <div class="breadcrumbBannerContent">
                <h3>How it works</h3>
                <ul class="list-unstyled">
                    <li>
                        <a href="<?php echo site_url(); ?>">Home</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" class="injected-svg" data-src="https://cdn.hugeicons.com/icons/arrow-right-01-stroke-standard.svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" color="#ffffff">
                            <path d="M9.00005 6L15 12L9 18" stroke="#ffffff" stroke-width="1.5" stroke-miterlimit="16" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </li>
                    <li class="pageTitle">How it works</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- breadcrumbBanner End -->

    <!-- howItsWorkSec Start -->
	<section class="howItsWorkSec">
		<div class="arrowImage">
			<img src="<?php bloginfo('template_directory')?>/images/secArrowImg.webp" alt="secArrowImg" />
		</div>
		<div class="container">
			<div class="headContent">
				<h3>How It Works?</h3>
				<p>Job for anyone, anywhere</p>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-12 col-sm-12 col-12">
					<div class="howItsWorkContentBox">
						<div class="imgWrap">
							<img src="<?php bloginfo('template_directory')?>/images/icon01.png" alt="icon" />
						</div>
						<h3>Register an account to start</h3>
					</div>
				</div>
				<div class="col-lg-4 col-md-12 col-sm-12 col-12">
					<div class="howItsWorkContentBox">
						<div class="imgWrap">
							<img src="<?php bloginfo('template_directory')?>/images/icon02.png" alt="icon" />
						</div>
						<h3>Explore over thousands of resumes</h3>
					</div>
				</div>
				<div class="col-lg-4 col-md-12 col-sm-12 col-12">
					<div class="howItsWorkContentBox">
						<div class="imgWrap">
							<img src="<?php bloginfo('template_directory')?>/images/icon03.png" alt="icon" />
						</div>
						<h3>Find the most suitable candidate</h3>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- howItsWorkSec End -->

<?php get_footer(); ?>