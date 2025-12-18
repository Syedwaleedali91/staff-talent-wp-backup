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
                    <li class="pageTitle">FAQ's</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- breadcrumbBanner End -->

    <!-- faqSection Start -->
    <section class="faqSection">
        <div class="container">
            <div class="row justify-content-center">
				<div class="col-lg-8">
					<div class="headContent">
						<?php the_content(''); ?>
					</div>
				</div>
			</div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="faqContentBox">
                        <ul class="list-unstyled">
							<?php
								if( have_rows('faqs') ):
									$first = true;
									while ( have_rows('faqs') ) : the_row(); ?>
										<li>
											<div class="accordianQuestion">
												<?php the_sub_field('faq_question'); ?>
												<div class="minusImg" style="display: <?php echo $first ? 'flex' : 'none'; ?>;">
													<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" class="injected-svg" data-src="https://cdn.hugeicons.com/icons/minus-sign-stroke-standard.svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" color="#000000">
														<path d="M20 12L4 12" stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
													</svg>
												</div>
												<div class="plusImg" style="display: <?php echo $first ? 'none' : 'flex'; ?>;">
													<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" class="injected-svg" data-src="https://cdn.hugeicons.com/icons/plus-sign-stroke-standard.svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" color="#000000">
														<path d="M12 4V20M20 12H4" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
													</svg>
												</div>
											</div>
											<div class="accordianAnswer" style="display: <?php echo $first ? 'block' : 'none'; ?>;">
												<?php the_sub_field('faq_answer'); ?>
											</div>
										</li>
									<?php 
										$first = false;
									endwhile;
								endif;
								?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- faqSection End -->

<?php get_footer(); ?>