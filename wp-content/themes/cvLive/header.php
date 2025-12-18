<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width" />
	<link rel="stylesheet" type="text/css" href="style.css">
	<!-- Font awesome link -->
	<link rel="stylesheet" type="text/css"
		href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<!-- Slick CSS -->
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
	<link rel="stylesheet" type="text/css"
		href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<link rel="icon" type="image/x-icon" href="/wp-content/uploads/2025/12/cropped-Staff_Talent-logo-2.png">
	<title>Staff Talent | <?php the_title(); ?>  </title>
<!-- 	<link rel="stylesheet" type="text/css" href="style.css"> -->
    <?php wp_head(); ?>
</head>
<body>
	<!-- header Start -->
	<header>
		<div class="container">
			<div class="headerContentWrapper">
				<div class="row align-items-center">
					<div class="col-xl-3 col-lg-2 col-sm6 col-6">
						<div class="headerLeftContentBox">
							<div class="headerLogo">
								<a href="<?php echo site_url(); ?>">
									<img src="<?php the_field('header_logo','options'); ?>" alt="siteLogo" />
								</a>
							</div>
						</div>
					</div>
					<div class="col-xl-6 col-lg-10 col-sm6 col-6">
						<div class="headerRightContentWrap">
							<div class="accountNavigation">
								<?php 
									$args = array(
									'theme_location' => 'primary',
									'container' => 'ul',
									'menu_class'=> 'list-unstyled '
									);
									?>
								<?php wp_nav_menu( $args ); ?>
							</div>
							<div class="mobileNavigationOpen">
								<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24" fill="none" class="injected-svg" data-src="https://cdn.hugeicons.com/icons/menu-11-solid-rounded.svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" color="#ffffff">
									<path fill-rule="evenodd" clip-rule="evenodd" d="M21 12C21 11.4477 20.5523 11 20 11L10 11C9.44771 11 9 11.4477 9 12C9 12.5523 9.44771 13 10 13L20 13C20.5523 13 21 12.5523 21 12Z" fill="#ffffff"></path>
									<path fill-rule="evenodd" clip-rule="evenodd" d="M21 5C21 4.44772 20.5523 4 20 4L4 4C3.44772 4 3 4.44772 3 5C3 5.55229 3.44772 6 4 6L20 6C20.5523 6 21 5.55228 21 5Z" fill="#ffffff"></path>
									<path fill-rule="evenodd" clip-rule="evenodd" d="M21 19C21 18.4477 20.5523 18 20 18L4 18C3.44772 18 3 18.4477 3 19C3 19.5523 3.44772 20 4 20L20 20C20.5523 20 21 19.5523 21 19Z" fill="#ffffff"></path>
								</svg>
							</div>
						</div>
					</div>
					<div class="col-xl-3 d-none d-lg-block">
						<div class="btn-secondry" style="justify-content: flex-end;">
							<a href="/contact-us/" >Get in Touch</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	<!-- header End -->

	<!-- mobileNavigation Start -->
	<div class="mobileNavigation">
		<div class="mobileNavigationBox">
			<div class="mobileNavigationClose">
				<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24" fill="none" class="injected-svg" data-src="https://cdn.hugeicons.com/icons/multiplication-sign-solid-standard.svg" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" color="#ffffff">
					<path fill-rule="evenodd" clip-rule="evenodd" d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z" fill="#ffffff"></path>
				</svg>
			</div>
			<div class="mobileNavigationContent">
				<div class="mobileNavigationLogo">
					<a href="<?php echo site_url(); ?>">
						<img src="<?php the_field('header_logo','options'); ?>" alt="siteLogo" />
					</a>
				</div>
				<?php 
					$args = array(
					'theme_location' => 'primary',
					'container' => 'ul',
					'menu_class'=> 'list-unstyled '
					);
					?>
				<?php wp_nav_menu( $args ); ?>
				<div class="navSocialLinks">
					<h3>Let's connect</h3>
					<div class="socialIConBox">
						<div class="iconWrap">
							<a href="javascript:;">
								<svg data-genesis-element="SocialTwitterIcon" aria-hidden="true" role="presentation" width="48" height="48" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path fill="#000000" d="M13.0805 13.1259H12.3456L7.54693 6.85181H8.33636L13.0805 13.1259Z"></path><path fill="#000000" fill-rule="evenodd" clip-rule="evenodd" d="M10.0049 2.42004C5.81602 2.42004 2.41992 5.81602 2.41992 10.0049C2.41992 14.1941 5.81602 17.59 10.0049 17.59C14.1941 17.59 17.5899 14.1941 17.5899 10.0049C17.5899 5.81602 14.1941 2.42004 10.0049 2.42004ZM14.1387 6.09998H12.8117L10.6257 8.59796L8.73672 6.09998H6L9.26865 10.3761L6.16917 13.9191H7.49805L9.88893 11.1862L11.9809 13.9191H14.65L11.2404 9.41183L14.1387 6.09998Z"></path>
								</svg>
							</a>
						</div>
						<div class="iconWrap">
							<a href="javascript:;">
								<svg data-genesis-element="SocialInstagramIcon" aria-hidden="true" role="presentation" width="48" height="48" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path fill="#000000" fill-rule="evenodd" clip-rule="evenodd" d="M10.0049 2.42C14.1912 2.42 17.5899 5.81873 17.5899 10.005C17.5899 14.1913 14.1912 17.59 10.0049 17.59C5.81865 17.59 2.41992 14.1913 2.41992 10.005C2.41992 5.81873 5.81865 2.42 10.0049 2.42ZM10.0049 5.26437C8.71746 5.26437 8.55601 5.26982 8.05036 5.29291C7.54578 5.31593 7.20117 5.39607 6.8996 5.51326C6.58788 5.63441 6.3235 5.79651 6.05995 6.06006C5.7964 6.32361 5.6343 6.58799 5.51315 6.89971C5.39597 7.20124 5.31585 7.54586 5.2928 8.05044C5.26975 8.55609 5.2643 8.71753 5.2643 10.005C5.2643 11.2925 5.26975 11.4539 5.2928 11.9596C5.31585 12.4641 5.39597 12.8088 5.51315 13.1103C5.6343 13.422 5.7964 13.6864 6.05995 13.95C6.3235 14.2135 6.58788 14.3756 6.8996 14.4968C7.20117 14.6139 7.54578 14.6941 8.05036 14.7171C8.55601 14.7402 8.71746 14.7456 10.0049 14.7456C11.2924 14.7456 11.4538 14.7402 11.9595 14.7171C12.4641 14.6941 12.8087 14.6139 13.1102 14.4968C13.4219 14.3756 13.6863 14.2135 13.9499 13.95C14.2134 13.6864 14.3755 13.422 14.4967 13.1103C14.6138 12.8088 14.694 12.4641 14.717 11.9596C14.7401 11.4539 14.7455 11.2925 14.7455 10.005C14.7455 8.71753 14.7401 8.55609 14.717 8.05044C14.694 7.54586 14.6138 7.20124 14.4967 6.89971C14.3755 6.58799 14.2134 6.32361 13.9499 6.06006C13.6863 5.79651 13.4219 5.63441 13.1102 5.51326C12.8087 5.39607 12.4641 5.31593 11.9595 5.29291C11.4538 5.26982 11.2924 5.26437 10.0049 5.26437ZM10.0049 6.11855C11.2707 6.11855 11.4207 6.12337 11.9205 6.14619C12.3828 6.16728 12.6337 6.2445 12.8008 6.30941C13.0221 6.3954 13.18 6.49815 13.3459 6.66404C13.5118 6.82991 13.6145 6.98786 13.7005 7.20913C13.7654 7.37617 13.8427 7.62716 13.8637 8.08937C13.8865 8.58927 13.8914 8.73919 13.8914 10.005C13.8914 11.2708 13.8865 11.4207 13.8637 11.9206C13.8427 12.3828 13.7654 12.6338 13.7005 12.8009C13.6145 13.0222 13.5118 13.1801 13.3459 13.346C13.18 13.5119 13.0221 13.6146 12.8008 13.7006C12.6337 13.7655 12.3828 13.8427 11.9205 13.8638C11.4207 13.8866 11.2708 13.8915 10.0049 13.8915C8.73903 13.8915 8.58913 13.8866 8.08929 13.8638C7.62708 13.8427 7.3761 13.7655 7.20905 13.7006C6.98775 13.6146 6.82983 13.5119 6.66394 13.346C6.49804 13.1801 6.39532 13.0222 6.30934 12.8009C6.24442 12.6338 6.16718 12.3828 6.14608 11.9206C6.12327 11.4207 6.11847 11.2708 6.11847 10.005C6.11847 8.73919 6.12327 8.58927 6.14608 8.08937C6.16718 7.62716 6.24442 7.37617 6.30934 7.20913C6.39532 6.98786 6.49804 6.82991 6.66394 6.66404C6.82983 6.49815 6.98775 6.3954 7.20905 6.30941C7.3761 6.2445 7.62708 6.16728 8.08929 6.14619C8.58919 6.12337 8.73912 6.11855 10.0049 6.11855ZM10.0049 7.57063C8.66045 7.57063 7.57055 8.66053 7.57055 10.005C7.57055 11.3495 8.66045 12.4394 10.0049 12.4394C11.3494 12.4394 12.4393 11.3495 12.4393 10.005C12.4393 8.66053 11.3494 7.57063 10.0049 7.57063ZM10.0049 11.5852C9.1322 11.5852 8.42472 10.8777 8.42472 10.005C8.42472 9.13228 9.1322 8.4248 10.0049 8.4248C10.8776 8.4248 11.5851 9.13228 11.5851 10.005C11.5851 10.8777 10.8776 11.5852 10.0049 11.5852ZM13.1044 7.47445C13.1044 7.78864 12.8497 8.0433 12.5355 8.0433C12.2213 8.0433 11.9666 7.78864 11.9666 7.47445C11.9666 7.16027 12.2213 6.90558 12.5355 6.90558C12.8497 6.90558 13.1044 7.16027 13.1044 7.47445Z"></path>
								</svg>
							</a>
						</div>
						<div class="iconWrap">
							<a href="javascript:;">
								<svg data-genesis-element="SocialYoutubeIcon" aria-hidden="true" role="presentation" width="48" height="48" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path fill="#000000" fill-rule="evenodd" clip-rule="evenodd" d="M10.0049 2.42C14.1912 2.42 17.5899 5.81873 17.5899 10.005C17.5899 14.1913 14.1912 17.59 10.0049 17.59C5.81865 17.59 2.41992 14.1913 2.41992 10.005C2.41992 5.81873 5.81865 2.42 10.0049 2.42ZM14.5475 7.72292C14.4384 7.31496 14.1172 6.99375 13.7093 6.88472C12.9698 6.68656 10.0049 6.68656 10.0049 6.68656C10.0049 6.68656 7.04005 6.68656 6.30057 6.88472C5.89273 6.99375 5.5714 7.31496 5.46237 7.72292C5.2643 8.46231 5.2643 10.0051 5.2643 10.0051C5.2643 10.0051 5.2643 11.5477 5.46237 12.2871C5.5714 12.695 5.89273 13.0164 6.30057 13.1254C7.04005 13.3234 10.0049 13.3234 10.0049 13.3234C10.0049 13.3234 12.9698 13.3234 13.7093 13.1254C14.1172 13.0164 14.4384 12.695 14.5475 12.2871C14.7455 11.5477 14.7455 10.0051 14.7455 10.0051C14.7455 10.0051 14.7455 8.46231 14.5475 7.72292ZM9.05677 11.4273V8.58284L11.52 10.0051L9.05677 11.4273Z"></path>
								</svg>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- mobileNavigation End -->