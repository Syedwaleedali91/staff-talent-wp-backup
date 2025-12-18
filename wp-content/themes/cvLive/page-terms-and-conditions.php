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
                    <li class="pageTitle">Terms and conditions</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- breadcrumbBanner End -->

    <!-- termOfUse Start -->
    <section class="termOfUse">
        <div class="container">
            <?php the_content(''); ?>
        </div>
    </section>
    <!-- termOfUse End -->

<?php get_footer(); ?>