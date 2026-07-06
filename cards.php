
<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">
	<head>

		<!-- Meta Data -->
        <meta charset="UTF-8">
        <meta name='viewport' content='width=device-width, initial-scale=1'>
        <meta name="Description" content="Sparic - Laravel Multipurpose Responsive Bootstrap5 Dashboard Template">
        <meta name="Author" content="Spruko Technologies Private Limited">
        <meta name="keywords" content="admin dashboard, admin dashboard laravel, admin panel template, blade template, blade template laravel, bootstrap template, dashboard laravel, laravel admin, laravel admin dashboard, laravel admin panel, laravel admin template, laravel bootstrap admin template, laravel bootstrap template, laravel template, vite laravel template, vite admin template, vite laravel admin, vite laravel admin dashboard, vite laravel bootstrap admin template.">

        <!-- Title -->
		<title> Sparic - Laravel Multipurpose Responsive Bootstrap5 Dashboard Template</title>

        <!-- Favicon -->
        <link rel="icon" href="./images/favicon.ico" type="image/x-icon">

        <!-- Choices JS -->
        <script src="./js/choices.min.js"></script>

        <!-- Main Theme Js -->
        <script src="./js/main.js"></script>

        <!-- Bootstrap Css -->
        <link id="style" href="./bootstrap/css/bootstrap.min.css" rel="stylesheet" >

        <!-- APP SCSS -->
        <link rel="preload" as="style" href="./css/app.css" />
        <link rel="stylesheet" href="./css/app.css" />
        <!-- icons CSS -->
        <link href="./css/icons.css" rel="stylesheet">

        <!-- Node Waves Css -->
        <link href="./css/waves.min.css" rel="stylesheet" >

        <!-- Simplebar Css -->
        <link href="./css/simplebar.min.css" rel="stylesheet" >

        <!-- Swiper Css -->
        <link rel="stylesheet" href="./css/swiper-bundle.min.css">

        <!-- Color Picker Css -->
        <link rel="stylesheet" href="./css/flatpickr.min.css">
        <link rel="stylesheet" href="./css/nano.min.css">

        <!-- Choices Css -->
        <link rel="stylesheet" href="./css/choices.min.css">

        

	</head>

	<body class="">

        <!-- Start::main-switcher -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="switcher-canvas" aria-labelledby="offcanvasRightLabel">
			<div class="offcanvas-header border-bottom">
				<h5 class="offcanvas-title text-default" id="offcanvasRightLabel">Switcher</h5>
				<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
			</div>
			<div class="offcanvas-body">
				<nav class="border-bottom border-block-end-dashed">
					<div class="nav nav-tabs nav-justified" id="switcher-main-tab" role="tablist">
						<button class="nav-link active" id="switcher-home-tab" data-bs-toggle="tab" data-bs-target="#switcher-home"
							type="button" role="tab" aria-controls="switcher-home" aria-selected="true">Theme Styles</button>
						<button class="nav-link" id="switcher-profile-tab" data-bs-toggle="tab" data-bs-target="#switcher-profile"
							type="button" role="tab" aria-controls="switcher-profile" aria-selected="false">Theme Colors</button>
					</div>
				</nav>
				<div class="tab-content" id="nav-tabContent">
					<div class="tab-pane fade show active border-0" id="switcher-home" role="tabpanel" aria-labelledby="switcher-home-tab"
						tabindex="0">
						<div class="">
							<p class="switcher-style-head">Theme Color Mode:</p>
							<div class="row switcher-style gx-0">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-light-theme">
											Light
										</label>
										<input class="form-check-input" type="radio" name="theme-style" id="switcher-light-theme"
											checked>
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-dark-theme">
											Dark
										</label>
										<input class="form-check-input" type="radio" name="theme-style" id="switcher-dark-theme">
									</div>
								</div>
							</div>
						</div>
						<div class="">
							<p class="switcher-style-head">Directions:</p>
							<div class="row switcher-style gx-0">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-ltr">
											LTR
										</label>
										<input class="form-check-input" type="radio" name="direction" id="switcher-ltr" checked>
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-rtl">
											RTL
										</label>
										<input class="form-check-input" type="radio" name="direction" id="switcher-rtl">
									</div>
								</div>
							</div>
						</div>
						<div class="">
							<p class="switcher-style-head">Navigation Styles:</p>
							<div class="row switcher-style gx-0">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-vertical">
											Vertical
										</label>
										<input class="form-check-input" type="radio" name="navigation-style" id="switcher-vertical"
											checked>
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-horizontal">
											Horizontal
										</label>
										<input class="form-check-input" type="radio" name="navigation-style"
											id="switcher-horizontal">
									</div>
								</div>
							</div>
						</div>
						<div class="navigation-menu-styles">
							<p class="switcher-style-head">Vertical & Horizontal Menu Styles:</p>
							<div class="row switcher-style gx-0 pb-2 gy-2">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-menu-click">
											Menu Click
										</label>
										<input class="form-check-input" type="radio" name="navigation-menu-styles"
											id="switcher-menu-click">
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-menu-hover">
											Menu Hover
										</label>
										<input class="form-check-input" type="radio" name="navigation-menu-styles"
											id="switcher-menu-hover">
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-icon-click">
											Icon Click
										</label>
										<input class="form-check-input" type="radio" name="navigation-menu-styles"
											id="switcher-icon-click">
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-icon-hover">
											Icon Hover
										</label>
										<input class="form-check-input" type="radio" name="navigation-menu-styles"
											id="switcher-icon-hover">
									</div>
								</div>
							</div>
						</div>
						<div class="sidemenu-layout-styles">
							<p class="switcher-style-head">Sidemenu Layout Styles:</p>
							<div class="row switcher-style gx-0 pb-2 gy-2">
								<div class="col-sm-6">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-default-menu">
											Default Menu
										</label>
										<input class="form-check-input" type="radio" name="sidemenu-layout-styles"
											id="switcher-default-menu" checked>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-closed-menu">
											Closed Menu
										</label>
										<input class="form-check-input" type="radio" name="sidemenu-layout-styles"
											id="switcher-closed-menu">
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-icontext-menu">
											Icon Text
										</label>
										<input class="form-check-input" type="radio" name="sidemenu-layout-styles"
											id="switcher-icontext-menu">
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-icon-overlay">
											Icon Overlay
										</label>
										<input class="form-check-input" type="radio" name="sidemenu-layout-styles"
											id="switcher-icon-overlay">
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-detached">
											Detached
										</label>
										<input class="form-check-input" type="radio" name="sidemenu-layout-styles"
											id="switcher-detached">
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-double-menu">
											Double Menu
										</label>
										<input class="form-check-input" type="radio" name="sidemenu-layout-styles"
											id="switcher-double-menu">
									</div>
								</div>
							</div>
						</div>
						<div class="">
							<p class="switcher-style-head">Page Styles:</p>
							<div class="row switcher-style gx-0">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-regular">
											Regular
										</label>
										<input class="form-check-input" type="radio" name="page-styles" id="switcher-regular"
											checked>
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-classic">
											Classic
										</label>
										<input class="form-check-input" type="radio" name="page-styles" id="switcher-classic">
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-modern">
											Modern
										</label>
										<input class="form-check-input" type="radio" name="page-styles" id="switcher-modern">
									</div>
								</div>
							</div>
						</div>
						<div class="">
							<p class="switcher-style-head">Layout Width Styles:</p>
							<div class="row switcher-style gx-0">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-full-width">
											Full Width
										</label>
										<input class="form-check-input" type="radio" name="layout-width" id="switcher-full-width"
											checked>
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-boxed">
											Boxed
										</label>
										<input class="form-check-input" type="radio" name="layout-width" id="switcher-boxed">
									</div>
								</div>
							</div>
						</div>
						<div class="">
							<p class="switcher-style-head">Menu Positions:</p>
							<div class="row switcher-style gx-0">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-menu-fixed">
											Fixed
										</label>
										<input class="form-check-input" type="radio" name="menu-positions" id="switcher-menu-fixed"
											checked>
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-menu-scroll">
											Scrollable
										</label>
										<input class="form-check-input" type="radio" name="menu-positions" id="switcher-menu-scroll">
									</div>
								</div>
							</div>
						</div>
						<div class="">
							<p class="switcher-style-head">Header Positions:</p>
							<div class="row switcher-style gx-0">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-header-fixed">
											Fixed
										</label>
										<input class="form-check-input" type="radio" name="header-positions"
											id="switcher-header-fixed" checked>
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-header-scroll">
											Scrollable
										</label>
										<input class="form-check-input" type="radio" name="header-positions"
											id="switcher-header-scroll">
									</div>
								</div>
							</div>
						</div>
						<div class="">
							<p class="switcher-style-head">Loader:</p>
							<div class="row switcher-style gx-0">
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-loader-enable">
											Enable
										</label>
										<input class="form-check-input" type="radio" name="page-loader"
											id="switcher-loader-enable">
									</div>
								</div>
								<div class="col-4">
									<div class="form-check switch-select">
										<label class="form-check-label" for="switcher-loader-disable">
											Disable
										</label>
										<input class="form-check-input" type="radio" name="page-loader"
											id="switcher-loader-disable" checked>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane fade border-0" id="switcher-profile" role="tabpanel" aria-labelledby="switcher-profile-tab" tabindex="0">
						<div>
							<div class="theme-colors">
								<p class="switcher-style-head">Menu Colors:</p>
								<div class="d-flex switcher-style pb-2">
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-white" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Light Menu" type="radio" name="menu-colors"
											id="switcher-menu-light" checked>
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-dark" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Dark Menu" type="radio" name="menu-colors"
											id="switcher-menu-dark" >
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-primary" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Color Menu" type="radio" name="menu-colors"
											id="switcher-menu-primary">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-gradient" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Gradient Menu" type="radio" name="menu-colors"
											id="switcher-menu-gradient">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-transparent"
											data-bs-toggle="tooltip" data-bs-placement="top" title="Transparent Menu"
											type="radio" name="menu-colors" id="switcher-menu-transparent">
									</div>
								</div>
								<div class="px-4 pb-3 text-muted fs-11">Note:If you want to change color Menu dynamically change from below Theme Primary color picker</div>
							</div>
							<div class="theme-colors">
								<p class="switcher-style-head">Header Colors:</p>
								<div class="d-flex switcher-style pb-2">
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-white" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Light Header" type="radio" name="header-colors"
											id="switcher-header-light" checked>
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-dark" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Dark Header" type="radio" name="header-colors"
											id="switcher-header-dark">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-primary" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Color Header" type="radio" name="header-colors"
											id="switcher-header-primary">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-gradient" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Gradient Header" type="radio" name="header-colors"
											id="switcher-header-gradient">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-transparent" data-bs-toggle="tooltip"
											data-bs-placement="top" title="Transparent Header" type="radio" name="header-colors"
											id="switcher-header-transparent">
									</div>
								</div>
								<div class="px-4 pb-3 text-muted fs-11">Note:If you want to change color Header dynamically change from below Theme Primary color picker</div>
							</div>
							<div class="theme-colors">
								<p class="switcher-style-head">Theme Primary:</p>
								<div class="d-flex flex-wrap align-items-center switcher-style">
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-primary-1" type="radio"
											name="theme-primary" id="switcher-primary">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-primary-2" type="radio"
											name="theme-primary" id="switcher-primary1">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-primary-3" type="radio" name="theme-primary"
											id="switcher-primary2">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-primary-4" type="radio" name="theme-primary"
											id="switcher-primary3">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-primary-5" type="radio" name="theme-primary"
											id="switcher-primary4">
									</div>
									<div class="form-check switch-select ps-0 mt-1 color-primary-light">
										<div class="theme-container-primary"></div>
										<div class="pickr-container-primary"></div>
									</div>
								</div>
							</div>
							<div class="theme-colors">
								<p class="switcher-style-head">Theme Background:</p>
								<div class="d-flex flex-wrap align-items-center switcher-style">
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-bg-1" type="radio"
											name="theme-background" id="switcher-background">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-bg-2" type="radio"
											name="theme-background" id="switcher-background1">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-bg-3" type="radio" name="theme-background"
											id="switcher-background2">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-bg-4" type="radio"
											name="theme-background" id="switcher-background3">
									</div>
									<div class="form-check switch-select me-3">
										<input class="form-check-input color-input color-bg-5" type="radio"
											name="theme-background" id="switcher-background4">
									</div>
									<div class="form-check switch-select ps-0 mt-1 tooltip-static-demo color-bg-transparent">
										<div class="theme-container-background"></div>
										<div class="pickr-container-background"></div>
									</div>
								</div>
							</div>
							<div class="menu-image mb-3">
								<p class="switcher-style-head">Menu With Background Image:</p>
								<div class="d-flex flex-wrap align-items-center switcher-style">
									<div class="form-check switch-select m-2">
										<input class="form-check-input bgimage-input bg-img1" type="radio"
											name="theme-bg" id="switcher-bg-img">
									</div>
									<div class="form-check switch-select m-2">
										<input class="form-check-input bgimage-input bg-img2" type="radio"
											name="theme-bg" id="switcher-bg-img1">
									</div>
									<div class="form-check switch-select m-2">
										<input class="form-check-input bgimage-input bg-img3" type="radio" name="theme-bg"
											id="switcher-bg-img2">
									</div>
									<div class="form-check switch-select m-2">
										<input class="form-check-input bgimage-input bg-img4" type="radio"
											name="theme-bg" id="switcher-bg-img3">
									</div>
									<div class="form-check switch-select m-2">
										<input class="form-check-input bgimage-input bg-img5" type="radio"
											name="theme-bg" id="switcher-bg-img4">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="d-flex justify-content-between canvas-footer"> 
						<!-- <a href="https://1.envato.market/APkro7" target="_blank" class="btn btn-primary">Buy Now</a> 
						<a href="https://1.envato.market/MGEaN" class="btn btn-secondary" target="_blank">Our Portfolio</a>  -->
						<a href="javascript:void(0);" id="reset-all" class="btn btn-danger">Reset</a> 
					</div>
				</div>
			</div>
		</div>        <!-- End::main-switcher -->

        <!-- Loader -->
        <div id="loader" >
            <img src="./images/loader.svg" alt="">
        </div>
        <!-- Loader -->

        <!-- page -->
		<div class="page">

            <!-- Start::main-header -->
			 <?php
                include('common/header.php');

                ?>
             

            <!-- Start::main-sidebar -->
            <aside class="app-sidebar sticky" id="sidebar">
					<!-- End::main-sidebar-header -->

					<!-- Start::main-sidebar -->
				     <?php
                        @include('common/sidebar.php');
					 ?>

					 	</aside>  
				<!-- End::main-sidebar -->

            <!-- Start::main-news-ticker -->
			  <?php
                  @include('common/header-news-container.php');
			  ?>
            
			 <!-- End::main-news-ticker -->


			<!-- Start::app-content -->
               <div class="main-content app-content">
                <div class="container-fluid">
                    <!-- Page Header -->
                    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                        <div class="ms-md-1 mb-1 mb-md-0 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item active" aria-current="page">Apps</li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Cards Dessign</a></li>
                                </ol>
                            </nav>
                        </div>
                        <div class="page-title fw-semibold fs-18 mb-0">
                            <div>
                                <a href="javascript:void(0);" class="btn bg-secondary-transparent text-secondary btn-sm" data-bs-toggle="tooltip" title="" data-bs-placement="bottom" data-bs-original-title="Rating">
                                    <span>
                                        <i class="fa fa-star"></i>
                                    </span>
                                </a>
                                <a href="https://laravelui.spruko.com/sparic/lockscreen" class="btn bg-primary-transparent text-primary mx-2 btn-sm" data-bs-toggle="tooltip" title="" data-bs-placement="bottom" data-bs-original-title="lock">
                                    <span>
                                        <i class="fa fa-lock"></i>
                                    </span>
                                </a>
                                <a href="javascript:void(0);" class="btn bg-warning-transparent text-warning btn-sm" data-bs-toggle="tooltip" title="" data-bs-placement="bottom" data-bs-original-title="Add New">
                                    <span>
                                        <i class="fa fa-plus"></i>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- Page Header Close -->

                    <!-- Start::row-1 -->
                    <div class="row">
                        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <div class="card custom-card">
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-22.jpg" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold">Card title</h6>
                                    <p class="card-text text-muted">when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
                                    <a href="javascript:void(0);" class="btn btn-primary">Read More</a>
                                </div>
                                <div class="card-footer">
                                    <span class="card-text">Last updated 3 mins ago</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold mb-2">Card title</h6>
                                    <p class="card-subtitle mb-3 text-muted">Card subtitle</p>
                                    <p class="card-text">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration many variations of passages of Lorem Ipsum available there are so many ways to solve but the majority have suffered.</p>
                                </div>
                                <div class="card-footer">
                                    <a href="javascript:void(0);" class="card-link text-danger m-1">Buy Now</a>
                                    <a href="javascript:void(0);" class="card-link text-success m-1"><u>Review</u></a>
                                </div>
                            </div>
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Featured</div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold">Special title treatment</h6>
                                    <p class="card-text">Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage</p>
                                    <a href="javascript:void(0);" class="btn btn-primary">Read More</a>
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <h6 class="mb-3">Only Card Body:</h6>
                            <div class="card custom-card">
                                <div class="card-body">
                                    <div class="card-text">
                                        <p class="mb-0">It is a long established fact that a reader will be distracted by the readable content.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card custom-card">
                                
                                <div class="card-body">
                                    <p class="card-text">Some quick example text to build on the card title and
                                        make up the bulk of the card's content.</p>
                                </div>
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-23.jpg" class="card-img-bottom" alt="...">
                            </div>
                            
                        </div>
                        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <div class="card custom-card">
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-24.jpg" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold">Card title</h6>
                                    <p class="card-text">Some quick example text to build on the card title and
                                        make up the bulk of the card's content.</p>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">An item</li>
                                    <li class="list-group-item">A second item</li>
                                </ul>
                                <div class="card-body">
                                    <a href="javascript:void(0);" class="card-link text-primary">Card link</a>
                                    <a href="javascript:void(0);" class="card-link text-secondary d-inline-block">Another link</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-1 -->

                    <!-- Start::row-2 -->
                    <h6 class="mb-3">Using Grid Markups:</h6>
                    <div class="row">
                        <div class="col-xl-2">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-4.jpg" class="card-img mb-3" alt="...">
                                    <h6 class="card-title fw-semibold mb-3">Mountains<span class="badge bg-primary float-end fs-10">New</span></h6>
                                    <p class="card-text">With supporting text below as a natural
                                        lead-in to additional content.</p>
                                    <a href="javascript:void(0);" class="btn btn-primary text-center w-100">View More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-9.jpg" class="card-img mb-3" alt="...">
                                    <h6 class="card-title fw-semibold mb-3">Hills<span class="badge bg-secondary float-end fs-10">Hot</span></h6>
                                    <p class="card-text">With supporting text below as a natural
                                        lead-in to additional content.</p>
                                    <a href="javascript:void(0);" class="btn btn-secondary text-center w-100">View More</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-15.jpg" class="card-img mb-3" alt="...">
                                    <h6 class="card-title fw-semibold mb-3">Nature<span class="badge bg-light text-dark float-end fs-10">Offer</span></h6>
                                    <p class="card-text">With supporting text below as a natural
                                        lead-in to additional content.</p>
                                    <a href="javascript:void(0);" class="btn btn-light text-center w-100">View More</a>   
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-25.jpg" class="card-img mb-3" alt="...">
                                    <h6 class="card-title fw-semibold mb-3">Product A</h6>
                                    <p class="card-text">With supporting text below as a natural
                                        lead-in to additional content.</p>
                                    <a href="javascript:void(0);" class="btn btn-primary">Purchase</a>  
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-26.jpg" class="card-img mb-3" alt="...">
                                    <h6 class="card-title fw-semibold mb-3">Product B</h6>
                                    <p class="card-text">With supporting text below as a natural
                                        lead-in to additional content.</p>
                                    <a href="javascript:void(0);" class="btn btn-secondary">Purchase</a>  
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-2">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-27.jpg" class="card-img mb-3" alt="...">
                                    <h6 class="card-title fw-semibold mb-3">Product C</h6>
                                    <p class="card-text">With supporting text below as a natural
                                        lead-in to additional content.</p>
                                    <a href="javascript:void(0);" class="btn btn-light">Purchase</a>  
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-2 -->

                    <!-- Start::row-3 -->
                    <h6 class="mb-3">Horizontal Cards:</h6>
                    <div class="row">
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-37.jpg" class="img-fluid rounded-start h-100 w-100" alt="...">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-header">
                                            <div class="card-title">Horizontal Cards</div>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold">Horizontal cards are awesome!</h6>
                                            <p class="card-text">This is a wider card with supporting text below as a natural .</p>
                                        </div>
                                        <div class="card-footer">
                                            <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="row g-0">
                                    <div class="col-md-8">
                                        <div class="card-header">
                                            <div class="card-title">Horizontal Cards</div>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold">Horizontal cards are awesome!</h6>
                                            <p class="card-text mb-3">This is a wider card with suppo    rting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-38.jpg" class="img-fluid rounded-end h-100 w-100" alt="...">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="row g-0">
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold mb-2">Horizontal Cards</h6>
                                            <div class="card-title mb-3">Horizontal cards are awesome!</div>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                        </div>
                                        <div class="card-footer">
                                            <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-39.jpg" class="img-fluid rounded-end h-100 w-100" alt="...">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-3 -->

                    <!-- Start::row-4 -->
                    <h6 class="mb-3">Card Header &amp; Footer:</h6>
                    <div class="row">
                        <div class="col-xl-3">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/11.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold">Adam Smith</div>
                                            <p class="mb-0 text-muted fs-11">28 Years, Male</p>
                                        </div>
                                        <div class="dropdown ms-auto">
                                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-light" data-bs-toggle="dropdown">
                                                <i class="fe fe-more-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="javascript:void(0);">Week</a></li>
                                                <li><a class="dropdown-item" href="javascript:void(0);">Month</a></li>
                                                <li><a class="dropdown-item" href="javascript:void(0);">Year</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    If you are going to use, you need to be sure there isn't anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators.
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between">
                                        <div class="fs-semibold fs-14">28,Nov 2022</div>
                                        <div class="fw-semibold text-success">Assistant Professor</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card">
                                <div class="card-header border-bottom-0 pb-0">
                                    <div>
                                        <span class="text-warning me-1"><i class="bi bi-star-fill"></i></span>
                                        <span class="text-warning me-1"><i class="bi bi-star-fill"></i></span>
                                        <span class="text-warning me-1"><i class="bi bi-star-fill"></i></span>
                                        <span class="text-warning me-1"><i class="bi bi-star-fill"></i></span>
                                        <span class="text-black op-1"><i class="bi bi-star-fill"></i></span>
                                        <p class="d-block text-muted mb-0 fs-12 fw-semibold">1 year ago</p>
                                    </div>    
                                </div>
                                <div class="card-body pt-3">
                                    <div class="fw-semibold fs-15 mb-2">Very Great!</div>
                                    There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-sm avatar-rounded me-2">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/12.jpg" alt="img">
                                        </span>
                                        <div class="fw-semibold fs-14">Corey Anderson</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card text-center">
                                <div class="card-header border-bottom-0 pb-0">
                                    <span class="ms-auto shadow-lg fs-17"><i class="ri-heart-fill text-danger"></i></span>
                                </div>
                                <div class="card-body pt-1">
                                    <span class="avatar avatar-xl avatar-rounded me-2 mb-2">
                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/5.jpg" alt="img">
                                    </span>
                                    <div class="fw-semibold fs-16">Sasha Max</div>
                                    <p class="mb-4 text-muted fs-11">Web Developer</p>
                                    <div class="btn-list">
                                        <button class="btn btn-icon btn-facebook btn-wave waves-effect waves-light">
                                            <i class="ri-facebook-line"></i>
                                        </button>
                                        <button class="btn btn-icon btn-twitter btn-wave waves-effect waves-light">
                                            <i class="ri-twitter-x-line"></i>
                                        </button>
                                        <button class="btn btn-icon btn-instagram btn-wave waves-effect waves-light">
                                            <i class="ri-instagram-line"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card border border-primary">
                                <div class="card-body">
                                    <svg class="footer-card-icon my-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="#C6CDD1" d="M19 21H3a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2z"></path><path fill="#C6CDD1" d="M11 1H3a2 2 0 0 0-2 2v8h10V1z"></path><path fill="#A1ABB2" d="M21 11V3a2 2 0 0 0-2-2h-8v10h10z"></path><path fill="#878A8F" d="M1 11v8a2 2 0 0 0 2 2h8V11H1z"></path><path fill="#797D82" d="M11 11v10h8a2 2 0 0 0 2-2v-8H11z"></path><path fill="#FFF" d="M14 6h5v1h-5z"></path><path d="M19 20.75H3a2 2 0 0 1-2-2V19a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-.25a2 2 0 0 1-2 2z" opacity=".1"></path><circle cx="16" cy="16" r="7" fill="#136ad0"></circle><path d="M16 22.75c-3.08 0-5.704-1.97-6.696-4.713C10.18 20.907 12.85 23 16 23s5.82-2.094 6.696-4.963C21.704 20.781 19.08 22.75 16 22.75z" opacity=".1"></path><path fill="#FFF" d="M16 9.25c3.08 0 5.704 1.97 6.696 4.713C21.82 11.093 19.15 9 16 9s-5.82 2.094-6.696 4.963C10.296 11.219 12.92 9.25 16 9.25z" opacity=".2"></path><path fill="#FFF" d="M4 6h5v1H4z"></path><path fill="#FFF" d="M6 4h1v5H6zM13 14h6v1h-6zM13 17h6v1h-6zM4.379 15.086l.707-.707 3.535 3.535-.707.707z"></path><path fill="#FFF" d="m4.379 17.914 3.535-3.535.707.707-3.535 3.535z"></path><path fill="#FFF" d="M19 1H3a2 2 0 0 0-2 2v.25a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2V3a2 2 0 0 0-2-2z" opacity=".2"></path><linearGradient id="a" x1="14.367" x2="19.862" y1="14.367" y2="19.862" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#3E2723" stop-opacity=".2"></stop><stop offset="1" stop-color="#3E2723" stop-opacity=".02"></stop></linearGradient><path fill="url(#a)" d="M19 14v1h-6l2 2h4v1h-6l4.766 4.766a7.014 7.014 0 0 0 5-5L19 14z"></path><linearGradient id="b" x1="-.448" x2="23.366" y1="5.662" y2="16.766" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#FFF" stop-opacity=".2"></stop><stop offset="1" stop-color="#FFF" stop-opacity="0"></stop></linearGradient><path fill="url(#b)" d="M21 11.11V3a2 2 0 0 0-2-2H3a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h8.11A6.974 6.974 0 0 0 16 23c3.86 0 7-3.14 7-7a6.974 6.974 0 0 0-2-4.89z"></path></svg>
                                    <p class="mb-0 mt-3 fs-20 fw-semibold lh-1">
                                        Calculations
                                    </p>
                                </div>
                                <div class="card-footer">
                                    Lorem Ipsum is therefore always free from repetition, injected humour.
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card text-center">
                                <div class="card-header">
                                    <div class="card-title">Featured</div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold mb-2">Breaking News !</h6>
                                    <p class="card-text mb-4">With supporting text below as a natural lead-in to
                                        additional content.</p>
                                    <a href="javascript:void(0);" class="btn btn-primary mt-2">Read More</a>
                                    <a href="javascript:void(0);" class="btn btn-outline-secondary mt-2">Close</a>
                                </div>
                                <div class="card-footer text-muted">
                                    11.32pm
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="d-flex w-100">
                                        <div class="me-4">
                                            <span class="avatar avatar-lg avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/12.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between w-100 flex-wrap">
                                            <div class="me-3">
                                                <p class="text-muted mb-0">Posts</p>
                                                <p class="fw-semibold fs-16 mb-0">25</p>
                                            </div>
                                            <div class="me-3">
                                                <p class="text-muted mb-0">Followers</p>
                                                <p class="fw-semibold fs-16 mb-0">1253</p>
                                            </div>
                                            <div class="me-3">
                                                <p class="text-muted mb-0">Following</p>
                                                <p class="fw-semibold fs-16 mb-0">367</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="fw-semibold fs-16">Angelina Caprio</div>
                                    <div class="text-muted fs-11 mb-4">Angular Developer</div>
                                    <p class="fs-14 fw-semibold mb-1">About:</p>
                                    <p class="mb-0 card-text">Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="card-header justify-content-between border-bottom-0">
                                    <div class="card-title">
                                        Card With Collapse Button
                                    </div>
                                    <a href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                                        <i class="ri-arrow-down-s-line fs-18 collapse-open"></i>
                                        <i class="ri-arrow-up-s-line collapse-close fs-18"></i>
                                    </a>
                                </div>
                                <div class="collapse show border-top" id="collapseExample">
                                    <div class="card-body">
                                        <h6 class="card-text fw-semibold">Collapsible Card</h6>
                                        <p class="card-text mb-0">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words</p>
                                    </div>
                                    <div class="card-footer">
                                        <button class="btn btn-primary">Read More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card custom-card">
                                <div class="card-header justify-content-between">
                                    <div class="card-title">
                                        Card With Close Button
                                    </div>
                                    <a href="javascript:void(0);" data-bs-toggle="card-remove">
                                        <i class="ri-close-line fs-18"></i>
                                    </a>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-text fw-semibold">Closed Card</h6>
                                    <p class="card-text mb-0">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words</p>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-primary">Read More</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card custom-card">
                                <div class="card-header justify-content-between">
                                    <div class="card-title">
                                        Card With Fullscreen Button
                                    </div>
                                    <a href="javascript:void(0);" data-bs-toggle="card-fullscreen">
                                        <i class="ri-fullscreen-line"></i>
                                    </a>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-text fw-semibold">FullScreen Card</h6>
                                    <p class="card-text mb-0">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words</p>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-primary">Read More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-4 -->

                    <!-- Start::row-5 -->
                    <h6 class="mb-3">Image Caps:</h6>
                    <div class="row">
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-29.jpg" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold">Image caps are widely used in Blog's</h6>
                                    <p class="card-text mb-3 text-muted">But I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system, and expound the actual teachings.</p>
                                    <p class="card-text mb-0"><small>Last updated 3 mins
                                            ago</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold">Image caps are widely used in Blog's</h6>
                                    <p class="card-text mb-3 text-muted">But I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system, and expound.</p>
                                    <p class="card-text mb-0"><small>Last updated 3 mins
                                            ago</small></p>
                                </div>
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-28.jpg" class="card-img-bottom" alt="...">
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold mb-1">Image caps are widely used in Blog's</h6>
                                    <p class="card-text mb-1 text-muted">This is a wider card with supporting text below
                                        as
                                        a natural lead-in to additional content. This content is a
                                        little
                                        bit longer.</p>
                                </div>
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-30.jpg" class="card-img rounded-0" alt="...">
                                <div class="card-body">
                                    <p class="card-text mb-0"><small>Last updated 3 mins
                                            ago</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Image caps are widely used in Blog's</div>
                                </div>
                                <div class="card-body">
                                    <p class="card-text mb-1 text-muted">This is a wider card with supporting text below
                                        as
                                        a natural lead-in to additional content. This content is a
                                        little
                                        bit longer.</p>
                                </div>
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-31.jpg" class="card-img rounded-0" alt="...">
                                <div class="card-footer">
                                    <p class="card-text mb-0"><small>Last updated 3 mins
                                            ago</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-32.jpg" class="card-img-top" alt="...">
                                <div class="card-header">
                                    <div class="card-title">Image caps are widely used in Blog's</div>
                                </div>
                                <div class="card-body">
                                    <p class="card-text mb-1 text-muted">This is a wider card with supporting text below
                                        as
                                        a natural lead-in to additional content. This content is a
                                        little
                                        bit longer.</p>
                                </div>
                                <div class="card-footer">
                                    <p class="card-text mb-0"><small>Last updated 3 mins
                                            ago</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Image caps are widely used in Blog's</div>
                                </div>
                                <div class="card-body">
                                    <p class="card-text mb-1 text-muted">This is a wider card with supporting text below
                                        as
                                        a natural lead-in to additional content. This content is a
                                        little
                                        bit longer.</p>
                                </div>
                                <div class="card-footer">
                                    <p class="card-text mb-0"><small>Last updated 3 mins
                                            ago</small></p>
                                </div>
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-33.jpg" class="card-img-bottom" alt="...">
                            </div>
                        </div>
                    </div>
                    <!-- End::row-5 -->

                    <!-- Start::row-5 -->
                    <h6 class="mb-3">Image Overlays:</h6>
                    <div class="row">
                        <div class="col-xl-4">
                            <div class="card custom-card overlay-card">
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-35.jpg" class="card-img" alt="...">
                                <div class="card-img-overlay d-flex flex-column p-0  overflow-y-scroll">
                                    <div class="card-header">
                                        <div class="card-title text-fixed-white">
                                            Image Overlays Are Awesome!
                                        </div>
                                    </div>
                                    <div class="card-body text-fixed-white">
                                        <div class="card-text mb-2">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even.</div>
                                        <div class="card-text">Last updated 3 mins ago</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card overlay-card">
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-36.jpg" class="card-img" alt="...">
                                <div class="card-img-overlay d-flex flex-column p-0  overflow-y-scroll over-content-bottom image-overlay">
                                    <div class="card-body text-fixed-white">
                                        <div class="card-text text-fixed-white">
                                            Image Overlays Are Awesome!
                                        </div>
                                        <div class="card-text mb-2">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even.</div>
                                        <div class="card-text">Last updated 3 mins ago</div>
                                    </div>
                                    <div class="card-footer text-fixed-white">Last updated 3 mins ago</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card overlay-card">
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-34.jpg" class="card-img" alt="...">
                                <div class="card-img-overlay d-flex flex-column p-0">
                                    <div class="card-header">
                                        <div class="card-title text-fixed-white">
                                            Image Overlays Are Awesome!
                                        </div>
                                    </div>
                                    <div class="card-body text-fixed-white overflow-y-scroll">
                                        <div class="card-text">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even.</div>
                                    </div>
                                    <div class="card-footer text-fixed-white">Last updated 3 mins ago</div>
                                </div>
                              </div>
                        </div>
                    </div>
                    <!-- End::row-5 -->

                    <!-- Start::row-6 -->
                    <div class="row">
                        <div class="col-xxl-6 col-xl-12">
                            <h6 class="mb-3">Using Utilities:</h6>
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="card custom-card w-75">
                                        <div class="card-header">
                                            <div class="card-title">Using Width 75%</div>
                                        </div> 
                                        <div class="card-body">
                                            <div class="card-text">
                                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Id nostrum omnis excepturi consequatur molestiae 
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <a href="javascript:void(0);" class="btn btn-primary d-grid">Button</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="card custom-card w-50">
                                        <div class="card-header">
                                            <div class="card-title">Using Width 50%</div>
                                        </div> 
                                        <div class="card-body">
                                            <div class="card-text">
                                                Lorem ipsum dolor sit amet consectetur adipisicing elit 
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <a href="javascript:void(0);" class="btn btn-primary d-grid">Button</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12">
                            <h6 class="mb-3">Navigation:</h6>
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="card custom-card text-center">
                                        <div class="card-header p-4 pt-3 ps-2">
                                            <ul class="nav nav-tabs card-header-tabs ms-1">
                                                <li class="nav-item">
                                                    <a class="nav-link active" aria-current="true" href="javascript:void(0);">Active</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" href="javascript:void(0);">Link</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link disabled">Disabled</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold">Special title treatment</h6>
                                            <p class="card-text">With supporting text below as a natural lead-in to
                                                additional content.</p>
                                            <a href="javascript:void(0);" class="btn btn-primary">Go somewhere</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="card text-center custom-card">
                                        <div class="card-header">
                                            <ul class="nav nav-pills card-header-pills ms-1">
                                                <li class="nav-item">
                                                    <a class="nav-link active" href="javascript:void(0);">Active</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" href="javascript:void(0);">Link</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link disabled">Disabled</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold">Special title treatment</h6>
                                            <p class="card-text">With supporting text below as a natural lead-in to
                                                additional content.</p>
                                            <a href="javascript:void(0);" class="btn btn-primary">Go somewhere</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-6 -->

                    <!-- Start::row-7 -->
                    <h6 class="mb-3">Background Colored Cards:</h6>
                    <div class="row">
                        <div class="col-xl-3">
                            <div class="card custom-card card-bg-primary">
                                <div class="card-body">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/11.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold">Adam Smith</div>
                                            <p class="mb-0 text-fixed-white op-7 fs-12">Finished by today</p>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0);" class="text-fixed-white"><i class="bi bi-three-dots-vertical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card card-bg-secondary">
                                <div class="card-body">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/12.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold">Elisha Corner</div>
                                            <p class="mb-0 text-fixed-white op-7 fs-12">Completed 24 days back</p>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0);" class="text-fixed-white"><i class="bi bi-three-dots-vertical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card card-bg-warning">
                                <div class="card-body">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/1.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold">Sarah Alina</div>
                                            <p class="mb-0 text-fixed-white op-7 fs-12">Completed today</p>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0);" class="text-fixed-white"><i class="bi bi-three-dots-vertical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card card-bg-info">
                                <div class="card-body">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/8.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold">Monica Karen</div>
                                            <p class="mb-0 text-fixed-white op-7 fs-12">Pending from 4 days</p>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0);" class="text-fixed-white"><i class="bi bi-three-dots-vertical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card card-bg-success">
                                <div class="card-body">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/5.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold">Samantha sid</div>
                                            <p class="mb-0 text-fixed-white op-7 fs-12">In leave for 1 month</p>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0);" class="text-fixed-white"><i class="bi bi-three-dots-vertical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card card-bg-danger">
                                <div class="card-body">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/14.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold">Sebastien steyn</div>
                                            <p class="mb-0 text-fixed-white op-7 fs-12">Completed by Tomorrow</p>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0);" class="text-fixed-white"><i class="bi bi-three-dots-vertical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card card-bg-light">
                                <div class="card-body">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/13.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold">Jacob Smith</div>
                                            <p class="mb-0 text-muted op-7 fs-12">Finished by 24,Nov</p>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0);" class="text-default"><i class="bi bi-three-dots-vertical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card custom-card card-bg-dark">
                                <div class="card-body">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="me-2">
                                            <span class="avatar avatar-rounded">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/16.jpg" alt="img">
                                            </span>
                                        </div>
                                        <div class="">
                                            <div class="fs-15 fw-semibold text-white">Pope Adam</div>
                                            <p class="mb-0 op-7 fs-12 text-white">Completed on 24,may</p>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0);" class="text-white"><i class="bi bi-three-dots-vertical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-7 -->

                    <!-- Start::row-8 -->
                    <h6 class="mb-3">Colored Border Cards:</h6>
                    <div class="row">
                        <div class="col-xl-3">
                            <div class="card border border-primary custom-card">
                                <div class="card-body">
                                    <p class="fs-14 fw-semibold mb-2 lh-1">Home Page Design
                                        <a href="javascript:void(0);"><i class="bi bi-plus-square float-end text-primary fs-18"></i></a>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-primary-transparent">Framework</span>
                                        <span class="badge bg-secondary-transparent">Angular</span>
                                        <span class="badge bg-info-transparent">Php</span>
                                    </div>
                                    <div class="avatar-list-stacked">
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/2.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/8.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/2.jpg" alt="img">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card border border-secondary custom-card">
                                <div class="card-body">
                                    <p class="fs-14 fw-semibold mb-2 lh-1">Landing Page Design
                                        <a href="javascript:void(0);"><i class="bi bi-plus-square float-end text-secondary fs-18"></i></a>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-danger-transparent">Laravel</span>
                                        <span class="badge bg-teal-transparent">Codeignitor</span>
                                        <span class="badge bg-success-transparent">Php</span>
                                    </div>
                                    <div class="avatar-list-stacked">
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/4.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/6.jpg" alt="img">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card border border-warning custom-card">
                                <div class="card-body">
                                    <p class="fs-14 fw-semibold mb-2 lh-1">Update New Project
                                        <a href="javascript:void(0);"><i class="bi bi-plus-square float-end text-warning fs-18"></i></a>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-warning-transparent">Html</span>
                                        <span class="badge bg-secondary-transparent">Bootstrap</span>
                                        <span class="badge bg-info-transparent">React</span>
                                    </div>
                                    <div class="avatar-list-stacked">
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/1.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/12.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/10.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/16.jpg" alt="img">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card border border-info custom-card">
                                <div class="card-body">
                                    <p class="fs-14 fw-semibold mb-2 lh-1">New Project Discussion
                                        <a href="javascript:void(0);"><i class="bi bi-plus-square float-end text-info fs-18"></i></a>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-info-transparent">React</span>
                                        <span class="badge bg-primary-transparent">Typescript</span>
                                    </div>
                                    <div class="avatar-list-stacked">
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/3.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/14.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/11.jpg" alt="img">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card border border-danger custom-card">
                                <div class="card-body">
                                    <p class="fs-14 fw-semibold mb-2 lh-1">Recent Projects Testing
                                        <a href="javascript:void(0);"><i class="bi bi-plus-square float-end text-danger fs-18"></i></a>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-primary-transparent">Ui</span>
                                        <span class="badge bg-secondary-transparent">Angular</span>
                                        <span class="badge bg-info-transparent">Java</span>
                                    </div>
                                    <div class="avatar-list-stacked">
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/15.jpg" alt="img">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card border border-success custom-card">
                                <div class="card-body">
                                    <p class="fs-14 fw-semibold mb-2 lh-1">About Us Page redesign
                                        <a href="javascript:void(0);"><i class="bi bi-plus-square float-end text-success fs-18"></i></a>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-danger-transparent">Html</span>
                                        <span class="badge bg-warning-transparent">Symphony</span>
                                        <span class="badge bg-success-transparent">Php</span>
                                    </div>
                                    <div class="avatar-list-stacked">
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/6.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/9.jpg" alt="img">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card border border-light custom-card">
                                <div class="card-body">
                                    <p class="fs-14 fw-semibold mb-2 lh-1">New Employees
                                        <a href="javascript:void(0);"><i class="bi bi-plus-square float-end text-default fs-18"></i></a>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-warning-transparent">Html</span>
                                        <span class="badge bg-info-transparent">Cake Php</span>
                                        <span class="badge bg-success-transparent">React</span>
                                    </div>
                                    <div class="avatar-list-stacked">
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/5.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/6.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/7.jpg" alt="img">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="card border border-dark custom-card">
                                <div class="card-body">
                                    <p class="fs-14 fw-semibold mb-2 lh-1">Terminated Employees
                                        <a href="javascript:void(0);"><i class="bi bi-plus-square float-end text-dark fs-18"></i></a>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <span class="badge bg-primary-transparent">Angular</span>
                                    </div>
                                    <div class="avatar-list-stacked">
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/9.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/11.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/12.jpg" alt="img">
                                        </span>
                                        <span class="avatar avatar-sm avatar-rounded">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/15.jpg" alt="img">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-8 -->

                    <!-- Start::row-9 -->
                    <h6 class="mb-3">Card Groups With Footer:</h6>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card-group">
                                <div class="card custom-card">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-40.jpg" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h6 class="card-title fw-semibold">Delecious food is a blessing!</h6>
                                        <p class="card-text">This is a wider card with supporting text below as
                                            a
                                            natural lead-in to additional content. This content is a little bit
                                            longer.</p>
                                    </div>
                                    <div class="card-footer">
                                        <small class="text-muted">Last updated 3 mins ago</small>
                                    </div>
                                </div>
                                <div class="card custom-card">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-41.jpg" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h6 class="card-title fw-semibold">Is office the best place to earn knowledge?</h6>
                                        <p class="card-text">This card has supporting text below as a natural
                                            lead-in to additional content.</p>
                                    </div>
                                    <div class="card-footer">
                                        <small class="text-muted">Last updated 3 mins ago</small>
                                    </div>
                                </div>
                                <div class="card custom-card">
                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-42.jpg" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h6 class="card-title fw-semibold">Writing is an art.</h6>
                                        <p class="card-text">This is a wider card with supporting text below as
                                            a
                                            natural lead-in to additional content. This card has even longer
                                            content
                                            than the first to show that equal height action.</p>
                                    </div>
                                    <div class="card-footer">
                                        <small class="text-muted">Last updated 3 mins ago</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-9 -->

                    <!-- Start::row-10 -->
                    <h6 class="mb-3">Cards With Link:</h6>
                    <div class="row">
                        <div class="col-xxl-3 col-xl-12">
                            <div class="card custom-card">
                                <a href="javascript:void(0);" class="card-anchor"></a>
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-23.jpg" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold mb-0">Forests are Awesome.</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-6">
                            <div class="row">
                                <div class="col-xxl-12 col-xl-12">
                                    <div class="card custom-card card-bg-primary">
                                        <a href="javascript:void(0);" class="card-anchor"></a>
                                        <div class="card-body">
                                          <blockquote class="blockquote mb-0 text-center">
                                            <h6 class="text-fixed-white">The best and most beautiful things in the world cannot be seen or even touched — they must be felt with the heart..</h6>
                                            <footer class="blockquote-footer mt-3 fs-14 text-fixed-white op-7">Someone famous as <cite title="Source Title">-Helen Keller</cite></footer>
                                          </blockquote>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-5 col-xl-12">
                                    <div class="card custom-card">
                                        <a href="javascript:void(0);" class="card-anchor"></a>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <span class="avatar avatar-md">
                                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/15.jpg" alt="img">
                                                    </span>
                                                </div>
                                                <div>
                                                    <p class="card-text mb-0 fs-14 fw-semibold">Atharva Simon.</p>
                                                    <div class="card-title text-muted fs-12 mb-0">Correspondent Professor</div>
                                                </div>    
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card custom-card border border-info">
                                        <a href="javascript:void(0);" class="card-anchor"></a>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <span class="avatar avatar-xl">
                                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/8.jpg" alt="img">
                                                    </span>
                                                </div>
                                                <div>
                                                    <p class="card-text text-info mb-1 fs-14 fw-semibold">Alicia Keys.</p>
                                                    <div class="card-title fs-12 mb-1">Department Of Commerce</div>
                                                    <div class="card-title text-muted fs-11 mb-0">24 Years, Female</div>
                                                </div>    
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-7 col-xl-12">
                                    <div class="card custom-card">
                                        <a href="javascript:void(0);" class="card-anchor"></a>
                                        <div class="row g-0">
                                            <div class="col-md-8">
                                                <div class="card-body">
                                                    <h6 class="card-title mb-2 fw-semibold">Fox is Beautiful ?</h6>
                                                    <p class="card-text mb-0">This is a wild animal with supporting tactics and are very efficient at kill,they are very Dangerous.</p>
                                                    <p class="mb-0 card-text">
                                                        Fox lives mainly in forests and are well known for their hunting skills.
                                                    </p>
                                                </div>
                                                <div class="card-footer">
                                                    <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-39.jpg" class="img-fluid rounded-sm-end rounded-bottom h-100 w-100" alt="...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-6">
                            <div class="card custom-card">
                                <a href="javascript:void(0);" class="card-anchor"></a>
                                <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-47.jpg" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold">Most tropical areas are suitable</h6>
                                    <p class="card-text"> If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-10 -->

                    <!-- Start::row-11 -->
                    <h6 class="mb-3">Grid Cards:</h6>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="row row-cols-1 row-cols-md-4 g-4">
                                <div class="col">
                                    <div class="card custom-card">
                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-44.jpg" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold">Morphology of a typical fruit.</h6>
                                            <p class="card-text"> If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card custom-card">
                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-43.jpg" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold">Research improves ability &amp; agility !</h6>
                                            <p class="card-text"> If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card custom-card">
                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-45.jpg" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold">Most tropical areas are suitable</h6>
                                            <p class="card-text"> If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card custom-card">
                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/media/media-46.jpg" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold">Are They seasonal fruits ?</h6>
                                            <p class="card-text"> If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                                        </div>
                                    </div>
                                </div>
                              </div>
                        </div>
                    </div>
                    <!-- End::row-11 -->

                    <!-- Start::row-12 -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="row">
                                <h6 class="mb-3">Quote:</h6>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-body">
                                          <blockquote class="blockquote mb-0 text-center">
                                            <h6>The greatest glory in living lies not in never falling, but in rising every time we fall.</h6>
                                            <footer class="blockquote-footer mt-2 fs-14">Someone famous in <cite title="Source Title">Source Title</cite></footer>
                                          </blockquote>
                                        </div>
                                      </div>
                                </div>
                                <div class="col-xl-12">
                                    <h6 class="mb-3">List Group:</h6>
                                    <div class="row">
                                        <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-4">
                                            <div class="card custom-card">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">An item</li>
                                                    <li class="list-group-item">A second item</li>
                                                    <li class="list-group-item">A third item</li>
                                                    <li class="list-group-item">A fourth item</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-4">
                                            <div class="card custom-card">
                                                <div class="card-header">
                                                    Featured
                                                </div>
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">An item</li>
                                                    <li class="list-group-item">A second item</li>
                                                    <li class="list-group-item">A third item</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4 col-sm-4">
                                            <div class="card custom-card">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">An item</li>
                                                    <li class="list-group-item">A second item</li>
                                                    <li class="list-group-item">A third item</li>
                                                </ul>
                                                <div class="card-footer border-top-0">
                                                    Card footer
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-12 -->

                    <!-- Start::row-13-->
                    <div class="row">
                        <div class="col-xl-9">
                            <h6 class="mb-3">Text Alignment:</h6>
                            <div class="row">
                                <div class="col-xl-4">
                                    <div class="card custom-card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <span class="avatar avatar-md">
                                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/15.jpg" alt="img">
                                                </span>
                                            </div>
                                            <h6 class="card-title fw-semibold">Where it come from</h6>
                                            <p class="card-text">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature.</p>
                                            <a href="javascript:void(0);" class="btn btn-primary">Go somewhere</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <div class="card text-center custom-card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <span class="avatar avatar-md">
                                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/3.jpg" alt="img">
                                                </span>
                                            </div>
                                            <h6 class="card-title fw-semibold">Why do we use it?</h6>
                                            <p class="card-text">Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text.</p>
                                            <a href="javascript:void(0);" class="btn btn-primary">Go somewhere</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4">
                                    <div class="card text-end custom-card">
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <span class="avatar avatar-md">
                                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/faces/11.jpg" alt="img">
                                                </span>
                                            </div>
                                            <h6 class="card-title fw-semibold">What is special?</h6>
                                            <p class="card-text">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form.</p>
                                            <a href="javascript:void(0);" class="btn btn-primary">Go somewhere</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3">
                            <div class="row">
                                <h6 class="mb-3">Mixins utilities:</h6>
                                <div class="col-xl-12">
                                    <div class="card border border-success mb-3">
                                        <div class="card-header bg-transparent border-bottom border-success">Header</div>
                                        <div class="card-body text-success">
                                            <h6 class="card-title fw-semibold">Looking For Success?</h6>
                                            <p class="card-text">If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary.</p>
                                        </div>
                                        <div class="card-footer bg-transparent border-top border-success">Footer</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-13-->


                </div>
            </div>
            <!-- End::app-content -->

            <!-- Start::main-footer -->
            <div class="offcanvas offcanvas-end sidebar set-theme-colors" tabindex="-1" id="header-sidebar" aria-labelledby="header-sidebar">
                <div class="offcanvas-header border-bottom border-block-end-dashed">
                    <h5 class="offcanvas-title" id="offcanvasRightLabel1">Notifications
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body rounded-0 p-0">
                    <ul class="nav nav-tabs tab-style-1 d-flex border-bottom" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#chat" aria-current="page" href="#chat" aria-selected="false" role="tab" tabindex="-1"><i class="fe fe-mail me-1"></i>Chat</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#notifications" href="#notifications" aria-selected="false" role="tab" tabindex="-1"><i class="fe fe-activity me-1"></i>Activity</a>
                        </li>
                        <li class="nav-item mb-0" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" data-bs-target="#friends" href="#friends" aria-selected="true" role="tab"><i class="fe fe-edit-3 me-1"></i>Todo</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active border-start-0 border-end-0 rounded-0 p-0" id="chat" role="tabpanel">
                            <div class="input-group p-4">
                                <input type="text" placeholder="Search..." class="form-control search">
                                <button type="button" class="btn btn-primary">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="px-4 text-dark fw-semibold">Today</div>
                            <ul class="mb-0 list-group list-group-flush">
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar online avatar-rounded flex-shrink-0 !w-20">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/1.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Maryam Naz</h6>
                                            <small class="text-muted fs-12">Thanks, maryam! talk later</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end mt-1">
                                        <h6 class="text-dark fw-semibold fs-11 mb-0">08:20 PM</h6>
                                        <span class="p-1 fs-7 lh-1 bg-success fw-semibold text-fixed-white rounded-circle">24</span>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/2.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Sahar Darya</h6>
                                            <small class="text-muted fs-12">No rush meet! lets go</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <h6 class="text-dark fw-semibold fs-11 mb-0">08:00 PM</h6>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar online avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/3.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Maryam Naz</h6>
                                            <small class="text-muted fs-12">Okay. I'll tell him about it!</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <h6 class="text-dark fw-semibold fs-11 mb-0">07:40 PM</h6>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/4.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Yolduz Rafi</h6>
                                            <small class="text-muted fs-12">I will text you later.</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <h6 class="text-dark fw-semibold fs-11 mb-0">07:20 PM</h6>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar online avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/5.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Nargis Hawa</h6>
                                            <small class="text-muted fs-12">Yesterday we make fun a lot..</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end mt-1">
                                        <h6 class="text-dark fw-semibold fs-11 mb-0">07:00 PM</h6>
                                        <span class="p-1 fs-7 lh-1 bg-success fw-semibold text-fixed-white rounded-circle">10</span>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/6.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Khadija Mehr</h6>
                                            <small class="text-muted fs-12">Hey! buddy what's up...</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <h6 class="text-dark fw-semibold fs-11 mb-0">06:10 PM</h6>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar online avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/7.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Khadija Mehr</h6>
                                            <small class="text-muted fs-12">Yeah! I knew..!</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end mt-1">
                                        <h6 class="text-dark fw-semibold fs-11 mb-0">05:20 PM</h6>
                                        <span class="p-1 fs-7 lh-1 bg-success fw-semibold text-fixed-white rounded-circle">06</span>
                                    </div>
                                </li>
                            </ul>
                            <div class="px-4 text-dark fw-semibold">Yesterday</div>
                            <ul class="mb-0 list-group list-group-flush">
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/10.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Rishab</h6>
                                            <small class="text-muted fs-12">I have to go...!</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <span class="text-dark fw-semibold fs-11">11:20 AM</span>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/1.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Scarlet</h6>
                                            <small class="text-muted fs-12">Hey! there I' am available....</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <span class="text-dark fw-semibold fs-11">10:00 AM</span>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/9.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Willson</h6>
                                            <small class="text-muted fs-12">Today I completed my work.!</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <span class="text-dark fw-semibold fs-11">09:50 AM</span>
                                    </div>
                                </li>
                                <li class="list-group-item d-flex border-0">
                                    <div class="d-flex">
                                        <span class="avatar avatar-rounded flex-shrink-0">
                                            <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/11.jpg" alt="img">
                                        </span>
                                        <a href="https://laravelui.spruko.com/sparic/chat" class="ms-2 p-0">
                                            <h6 class="mt-1 mb-0 fw-semibold fs-13">Yolduz Rafi</h6>
                                            <small class="text-muted fs-12">Okay...I will be wait for you</small>
                                        </a>
                                    </div>
                                    <div class="ms-auto text-end">
                                        <span class="text-dark fw-semibold fs-11">09:20 AM</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane border-start-0 border-end-0 rounded-0 p-0" id="notifications" role="tabpanel">
                            <div class="list-group list-group-flush ">
                                <div class="text-dark fw-semibold bg-light px-4 py-2">Today</div>
                                <ul class="list-group list-group-flush mb-2 mt-4">
                                    <li class="list-group-item d-flex align-items-center border-0">
                                        <div>
                                            <i class="fe fe-file-plus p-3 fs-6 bg-primary-transparent rounded-circle icons-padding-space"></i>
                                        </div>
                                        <div class="w-100 ms-3">
                                            <h6 class="mb-0 fw-semibold fs-13">
                                                New websites is created
                                            </h6>
                                            <span class="text-muted fs-12">
                                                <i class="mdi mdi-clock me-1"></i>36s
                                            </span>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center border-0">
                                        <div>
                                            <i class="fe fe-briefcase icons-padding-space fs-6 bg-danger-transparent rounded-circle"></i>
                                        </div>
                                        <div class=" w-100 ms-3">
                                            <h6 class="mb-0 fw-semibold fs-13">
                                                Prepare for the next project
                                            </h6>
                                            <span class="text-muted fs-12">
                                                <i class="mdi mdi-clock ed me-1"></i>2 mins
                                            </span>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center border-0">
                                        <div>
                                            <i class="fe fe-clock p-3 fs-6 bg-info-transparent rounded-circle icons-padding-space"></i>
                                        </div>
                                        <div class="w-100 ms-3">
                                            <h6 class="mb-0 fw-semibold fs-13">
                                                Decide the live discussion time
                                            </h6>
                                            <span class="text-muted fs-12">
                                                <i class="mdi mdi-clock me-1"></i>10 mins
                                            </span>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center border-0">
                                        <div>
                                            <i class="fe fe-users p-3 fs-6 bg-success-transparent rounded-circle icons-padding-space"></i>
                                        </div>
                                        <div class="w-100 ms-3">
                                            <h6 class="mb-0 fw-semibold fs-13">
                                                Team review meeting at yesterday at 3:00 pm
                                            </h6>
                                            <span class="text-muted fs-12">
                                                <i class="mdi mdi-clock me-1"></i>1 hr
                                            </span>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center border-0">
                                        <div>
                                            <i class="fe fe-book-open p-3 fs-6 bg-pink-transparent rounded-circle icons-padding-space"></i>
                                        </div>
                                        <div class="w-100 ms-3">
                                            <h6 class="mb-0 fw-semibold fs-13">
                                                Prepare for presentation
                                            </h6>
                                            <span class="text-muted fs-12">
                                                <i class="mdi mdi-clock me-1"></i>3 hr
                                            </span>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center border-0">
                                        <div>
                                            <i class="fe fe-check-circle p-3 fs-6 bg-purple-transparent rounded-circle icons-padding-space"></i>
                                        </div>
                                        <div class="w-100 ms-3">
                                            <h6 class="mb-0 fw-semibold fs-13">
                                                Willson jake was created a task
                                            </h6>
                                            <span class="text-muted">
                                                <i class="mdi mdi-clock me-1"></i>5 hr
                                            </span>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center border-0">
                                        <div>
                                            <i class="fe fe-mail p-3 fs-6 bg-orange-transparent rounded-circle icons-padding-space"></i>
                                        </div>
                                        <div class=" w-100 ms-3">
                                            <h6 class="mb-0 fw-semibold fs-13">
                                                Barina kilton commented on your designs
                                            </h6>
                                            <span class="text-muted fs-12">
                                                <i class="mdi mdi-clock me-1"></i>10 hr
                                            </span>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center border-0">
                                        <div>
                                            <i class="fe fe-zap p-3 fs-6 bg-secondary-transparent rounded-circle icons-padding-space"></i>
                                        </div>
                                        <div class="w-100 ms-3">
                                            <h6 class="mb-0 fw-semibold fs-13">
                                                Juline klept shared a file-attachments
                                            </h6>
                                            <span class="text-muted fs-12">
                                                <i class="mdi mdi-clock text-muted me-1"></i>12 hr
                                            </span>
                                        </div>
                                    </li>
                                </ul>
                                <div class="text-dark fw-semibold bg-light px-4 py-2">Last 7 Days</div>
                                        <ul class="list-group list-group-flush mt-4">
                                            <li class="list-group-item d-flex align-items-center border-0">
                                                <div>
                                                    <i class="fe fe-calendar p-3 fs-6 bg-primary-transparent rounded-circle icons-padding-space"></i>
                                                </div>
                                                <div class="w-100 ms-3">
                                                    <h6 class="mb-0 fw-semibold fs-13">
                                                        Robert veltz was completed project
                                                    </h6>
                                                    <span class="text-muted fs-12">
                                                        <i class="mdi mdi-clock me-1"></i>14 May
                                                    </span>
                                                </div>
                                            </li>
                                            <li class="list-group-item d-flex align-items-center border-0">
                                                <div>
                                                    <i class="fe fe-user-check p-3 fs-6 bg-danger-transparent rounded-circle icons-padding-space"></i>
                                                </div>
                                                <div class="w-100 ms-3">
                                                    <h6 class="mb-0 fw-semibold fs-13">
                                                        Completed for the next meeting
                                                    </h6>
                                                    <span class="text-muted fs-12">
                                                        <i class="mdi mdi-clock me-1"></i>16 May
                                                    </span>
                                                </div>
                                            </li>
                                            <li class="list-group-item d-flex align-items-center border-0">
                                                <div>
                                                    <i class="fe fe-clock p-3 fs-6 bg-info-transparent rounded-circle icons-padding-space"></i>
                                                </div>
                                                <div class="w-100 ms-3">
                                                    <h6 class="mb-0 fw-semibold fs-13">
                                                        Decide the live discussion time
                                                    </h6>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="text-muted fs-12">
                                                            <i class="mdi mdi-clock me-1"></i>20 May
                                                        </span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item d-flex align-items-center border-0">
                                                <div>
                                                    <i class="fe fe-users p-3 fs-6 bg-success-transparent rounded-circle icons-padding-space"></i>
                                                </div>
                                                <div class=" w-100 ms-3">
                                                    <h6 class="mb-0 fw-semibold fs-13">
                                                        Team review meeting at yesterday at 3:00 pm
                                                    </h6>
                                                    <span class="text-muted fs-12">
                                                        <i class="mdi mdi-clock me-1"></i>22 May
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                            </div>
                        </div>
                        <div class="tab-pane border-start-0 border-end-0 rounded-0 p-0 show" id="friends" role="tabpanel">
                            <div class="list-group list-group-flush ">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox1"
                                                value="option1" checked="">
                                            <span class="custom-control-label fw-semibold fw-semibold">Do Even More..</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox2"
                                                value="option2" checked="">
                                            <span class="custom-control-label fw-semibold">Find an idea.</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox3"
                                                value="option3" checked="">
                                            <span class="custom-control-label fw-semibold">Hangout with friends</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox4"
                                                value="option4">
                                            <span class="custom-control-label fw-semibold">Do Something else</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox5"
                                                value="option5">
                                            <span class="custom-control-label fw-semibold">Eat healthy, Eat Fresh..</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox6"
                                                value="option6" checked="">
                                            <span class="custom-control-label fw-semibold">Finsh something more..</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox7"
                                                value="option7" checked="">
                                            <span class="custom-control-label fw-semibold">Do something more</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox8"
                                                value="option8">
                                            <span class="custom-control-label fw-semibold">Updated more files</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox9"
                                                value="option9">
                                            <span class="custom-control-label fw-semibold">System updated</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                    <li class="list-group-item border-bottom d-flex">
                                        <label class="custom-control custom-checkbox mb-0">
                                            <input type="checkbox" class="form-check-input me-2" name="example-checkbox10"
                                                value="option10">
                                            <span class="custom-control-label fw-semibold">Settings Changings...</span>
                                        </label>
                                        <div class="ms-auto">
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-edit text-primary me-2"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <i class="fe fe-trash-2 text-danger"></i>
                                            </a>
                                        </div>
                                    </li>
                                </ul>
                                <div class="text-center p-4">
                                    <a href="javascript:void(0);" class="btn btn-primary w-100">Upgrade more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>    
			<!-- End::main-footer -->

            <!-- Start::main-footer -->
              <?php
			   @include('common/footer.php');
			  
			   ?>
			<!-- End::main-footer -->

            <!-- Start::main-modal -->
            <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModal" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                  <span class="input-group">
                    <input type="search" class="form-control px-2 " placeholder="Search..." aria-label="Username">
                    <a href="javascript:void(0);" class="input-group-text bg-primary text-white" id="Search-Grid"><i class="fe fe-search header-link-icon fs-18 text-fixed-white"></i></a>
                  </span>
                  <div class="mt-3">
                    <div class="">
                        <p class="fw-semibold text-muted mb-2 fs-13">Recent Searches</p>
                        <div class="ps-2">
                            <a  href="javascript:void(0)" class="search-tags"><i class="fe fe-search me-2"></i>People<span></span></a>
                            <a  href="javascript:void(0)" class="search-tags"><i class="fe fe-search me-2"></i>Pages<span></span></a>
                            <a  href="javascript:void(0)" class="search-tags"><i class="fe fe-search me-2"></i>Articles<span></span></a>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="fw-semibold text-muted mb-2 fs-13">Apps and pages</p>
                        <ul class="ps-2">
                            <li class="p-1 d-flex align-items-center text-muted mb-2 search-app">
                                <a href="https://laravelui.spruko.com/sparic/full-calendar"><span><i class='bx bx-calendar me-2 fs-14 bg-primary-transparent p-2 rounded-circle '></i>Calendar</span></a>
                            </li>
                            <li class="p-1 d-flex align-items-center text-muted mb-2 search-app">
                                <a href="https://laravelui.spruko.com/sparic/mail"><span><i class='bx bx-envelope me-2 fs-14 bg-primary-transparent p-2 rounded-circle'></i>Mail</span></a>
                            </li>
                            <li class="p-1 d-flex align-items-center text-muted mb-2 search-app">
                                <a href="https://laravelui.spruko.com/sparic/buttons"><span><i class='bx bx-dice-1 me-2 fs-14 bg-primary-transparent p-2 rounded-circle '></i>Buttons</span></a>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-3">
                      <p class="fw-semibold text-muted mb-2 fs-13">Links</p>
                      <ul class="ps-2 list-unstyled">
                          <li class="p-1 align-items-center  mb-1 search-app">
                                  <a href="javascript:void(0)" class="text-primary"><u>http://spruko/html/spruko.com</u></a>
                          </li>
                          <li class="p-1 align-items-center mb-1 search-app">
                                  <a href="javascript:void(0)"  class="text-primary"><u>http://spruko/demo/spruko.com</u></a>
                          </li>
                      </ul>
                    </div>
                  </div>
              </div>
              <div class="modal-footer d-block">
                <div class="text-center">
                    <a href="javascript:void(0)" class="text-primary text-decoration-underline fs-15">View all results</a>
                </div>
              </div>
            </div>
          </div>
        </div>            <!-- End::main-modal -->
             
            
		</div>
        <!-- End Page -->

        <!-- Scripts -->
        <!-- Scroll To Top -->
        <div class="scrollToTop">
                <span class="arrow"><i class="ri-arrow-up-s-fill fs-20"></i></span>
        </div>
        <div id="responsive-overlay"></div>
        <!-- Scroll To Top -->

        <!-- Popper JS -->
        <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
        <script src="./js/popper.min.js"></script>

        <!-- Bootstrap JS -->
        <script src="./js/bootstrap.bundle.min.js"></script>


        <!-- Node Waves JS-->
        <script src="./js/waves.min.js"></script>

        <!-- Simplebar JS -->
        <script src="./js/simplebar.min.js"></script>
        <link rel="modulepreload" href="./js/simplebar-B35Aj-bA.js" />
        <script type="module" src="./js/simplebar-B35Aj-bA.js"></script>
        <!-- Color Picker JS -->
        <script src="./js/pickr.es5.min.js"></script>

        <!-- Swiper JS -->
        <script src="./js/swiper-bundle.min.js"></script>
        <link rel="modulepreload" href="./js/page-header-scroll-CT0TZb7A.js" />
        <script type="module" src="./js/page-header-scroll-CT0TZb7A.js"></script>
        
        <!-- Apex Charts JS -->
        <script src="./js/apexcharts.min.js"></script>

        <!-- HRM Dashboard JS -->
        <link rel="modulepreload" href="./js/index1-ExmfCeAy.js" />
        <script type="module" src="./js/index1-ExmfCeAy.js"></script>

        <!-- Sticky JS -->
        <script src="./js/sticky.js"></script>

        <!-- Custom-Switcher JS -->
        <link rel="modulepreload" href="./js/custom-switcher-DzvLfYcX.js" />
        <script type="module" src="./js/custom-switcher-DzvLfYcX.js"></script>
        <!-- APP JS -->
		<link rel="modulepreload" href="./js/app-DedXd84f.js" />
        <script type="module" src="./js/app-DedXd84f.js"></script>
        <!-- END SCRIPTS -->

	<script defer src="./js/v4513226cdae34746b4dedf0b4dfa099e1781791509496" integrity="sha512-ZE9pZaUXND66v380QUtch/5sE9tPFh2zg45pR2PB0CVkCtOREv2AJKkSidISWkysEuQ0EH8faUU5du78bx87UQ==" data-cf-beacon='{"version":"2024.11.0","token":"388abf76f0c247f9ae47156bd14a7eb9","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
</body>
</html>
