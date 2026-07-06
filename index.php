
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
			
            <div class="main-content app-content">
                <div class="container-fluid">
                    <!-- Page Header -->
                    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                        <div class="ms-md-1 mb-1 mb-md-0 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item active" aria-current="page">Home</li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard01</a></li>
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
                                <a href="#" class="btn bg-primary-transparent text-primary mx-2 btn-sm" data-bs-toggle="tooltip" title="" data-bs-placement="bottom" data-bs-original-title="lock">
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
                        <div class="col-sm-12 col-lg-6 col-md-6 col-xxl-3">
                            <div class="card  custom-card overflow-hidden border">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <p class="mb-0 fw-semibold text-dark lh-1 fs-14">Projects</p>
                                                    <div class="fs-12 text-muted mb-4">Overview of this month</div>
                                                    <div class="fs-30 fw-semibold mb-0 lh-1">3,456
                                                    </div>
                                                </div>
                                                <div class="text-end d-flex flex-column align-items-center">
                                                    <label class="custom-switch mb-4">
                                                        <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input" id="flexSwitchCheckChecked" checked>
                                                        <span class="custom-switch-indicator"></span>
                                                    </label>
                                                    
                                                    <span class="text-primary lh-1 mt-3"><i
                                                            class="fe fe-layers fs-26"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-12 col-lg-6 col-md-6 col-xxl-3">
                            <div class="card  custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <p class="mb-0 fw-semibold text-dark lh-1 fs-14">Employees</p>
                                                    <div class="fs-12 text-muted mb-4">Overview of this month</div>
                                                    <div class="fs-30 fw-semibold mb-0 lh-1">4,738
                                                    </div>
                                                </div>
                                                <div class="text-end d-flex flex-column align-items-center">
                                                    <label class="custom-switch mb-4">
                                                        <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input">
                                                        <span class="custom-switch-indicator"></span>
                                                    </label>
                                                    <span class="text-secondary lh-1 mt-3"><i
                                                            class="fe fe-users  fs-26"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-12 col-lg-6 col-md-6 col-xxl-3">
                            <div class="card  custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <p class="mb-0 fw-semibold text-dark lh-1 fs-14">Task</p>
                                                    <div class="fs-12 text-muted mb-4">Overview of this month</div>
                                                    <div class="fs-30 fw-semibold mb-0 lh-1">6,738
                                                    </div>
                                                </div>
                                                <div class="text-end d-flex flex-column align-items-center">
                                                    <label class="custom-switch mb-4">
                                                        <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input">
                                                        <span class="custom-switch-indicator"></span>
                                                    </label>
                                                    <span class="text-warning lh-1 mt-3"><i
                                                            class="fe fe-file-text fs-26"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-12 col-lg-6 col-md-6 col-xxl-3">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <p class="mb-0 fw-semibold text-dark lh-1 fs-14">Earnings</p>
                                                    <div class="fs-12 text-muted mb-4">Overview of this month</div>
                                                    <div class="fs-30 fw-semibold mb-0 lh-1">$8,963 <i class=""></i>
                                                    </div>
                                                </div>
                                                <div class="text-end d-flex flex-column align-items-center">
                                                    <label class="custom-switch mb-4">
                                                        <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input">
                                                        <span class="custom-switch-indicator"></span>
                                                    </label>
                                                    <span class="text-danger lh-1 mt-3"><i
                                                            class="fe fe-external-link fs-26"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- col end -->
                    </div>
                    <!--End::row-1 -->

                    <!-- Start::row-2 -->
                    <div class="row">
                        <div class="col-xxl-7 col-lg-12 col-md-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="row">
                                    <div class="col-lg-4 border-end">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <p class="mb-0 fw-semibold text-muted">Total
                                                        Purchase</p>
                                                    <h3 class="mt-2 mb-1 fw-semibold">
                                                        $7,483</h3>
                                                    <p class="text-muted fs-12 mb-0"><span
                                                            class="text-body fw-semibold"><i
                                                                class="fa fa-arrow-up text-success me-1"> </i>
                                                        </span>23% in this year</p>
                                                </div>
                                                <div class="col mt-3 col-auto">
                                                    <span class="avatar text-primary p-4 bg-primary-transparent fs-24 rounded-circle text-center">
                                                        <i class="fe fe-briefcase"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="progress progress-xs mb-0 mt-3">
                                                <div
                                                    class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-50">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 border-end">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <p class="mb-0 fw-semibold  text-muted">Total
                                                        Orders</p>
                                                    <h3 class="mt-2 mb-1 fw-semibold">
                                                        65,457</h3>
                                                    <p class="text-muted fs-12 mb-0"><span
                                                            class="text-body fw-semibold"><i
                                                                class="fa fa-arrow-up text-success me-1"> </i>
                                                        </span>13% in this year</p>
                                                </div>
                                                <div class="col mt-3 col-auto">
                                                    <span class="avatar text-secondary p-4 bg-secondary-transparent fs-24 rounded-circle text-center">
                                                        <i class="fe fe-truck"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="progress progress-xs mb-0 mt-3">
                                                <div
                                                    class="progress-bar progress-bar-striped progress-bar-animated bg-secondary w-50">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 border-end">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col">
                                                    <p class="mb-0 fw-semibold text-muted">Total
                                                        Sales</p>
                                                    <h3 class="mt-2 mb-1 fw-semibold">
                                                        $6,128</h3>
                                                    <p class="text-muted fs-12 mb-0"><span
                                                            class="text-body fw-semibold"><i
                                                                class="fa fa-arrow-down text-danger me-1"> </i>
                                                        </span>12% in this year</p>
                                                </div>
                                                <div class="col mt-3 col-auto">
                                                    <span class="avatar text-danger p-4 bg-danger-transparent fs-24 rounded-circle text-center">
                                                        <i class="fe fe-trending-up"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="progress progress-xs mb-0 mt-3">
                                                <div
                                                    class="progress-bar progress-bar-striped progress-bar-animated bg-danger w-50">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header border-bottom d-block d-sm-flex">
                                    <div class="card-title mb-3 mb-sm-0">Sales Overview</div>
                                    <div class="ms-auto">
                                        <a href="javascript:void(0);" class="btn btn-sm border-0 text-dark fs-13 fw-semibold">Daily</a>
                                        <a href="javascript:void(0);" class="btn btn-sm border-0 text-dark fs-13 fw-semibold">Monthly</a>
                                        <a href="javascript:void(0);" class="btn btn-sm border-0 text-dark fs-13 fw-semibold">Yearly</a>
                                        <a href="javascript:void(0);" class="btn btn-sm border-0 fs-13 fw-semibold btn-primary"><i class="fe fe-download"></i> Report</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="totalInvestmentsStats"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-5 col-lg-12 col-md-12">
                            <div class="card custom-card d-inline-block overflow-hidden">
                                <div class="card-header border-bottom">
                                    <div class="card-title mb-0">Sales Country Wise</div>
                                </div>
                                <div class="card-body pb-0">
                                    <div id="sales-country-wise"></div>
                                </div>
                                <div class="card-footer py-0">
                                    <div class="row">
                                        <div class="col-6 border-end text-center">
                                            <div class="text-body fw-semibold fs-12 mt-3 text-muted">Monthly Average</div>
                                            <div class=" mb-3">
                                                <span class="me-3 fs-20 fw-semibold">2,186</span>
                                                <span class="text-success fw-semibold mt-1"><i
                                                        class="fa fa-caret-up me-1"></i>0.48%
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-6 text-center">
                                            <div class="text-body fw-semibold fs-12 mt-3 text-muted">Weekly Average</div>
                                            <div class=" mb-3">
                                                <span class="me-3 fs-20 fw-semibold">1,068</span>
                                                <span class="text-danger fw-semibold mt-1"><i
                                                        class="fa fa-caret-down me-1"></i>0.20%
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-2 -->

                    <!-- Start::row-3 -->
                    <div class="row row-deck">
                        <div class="col-xxl-6 col-xl-12 col-lg-12">
                            <div class="card  custom-card d-inline-block overflow-hidden">
                                <div
                                    class="card-header custom-header">
                                    <h3 class="card-title mb-0">Popular Products</h3>
                                </div>
                                <div class="card-body overflow-hidden p-0">
                                    <div class="table-responsive">
                                        <table class="table mb-0 text-nowrap">
                                            <thead>
                                                <tr>
                                                    <th class="text-dark fw-semibold ps-4 fs-13">s.no</th>
                                                    <th class="text-dark fw-semibold fs-13">Product Name</th>
                                                    <th class="text-dark fw-semibold fs-13">Popularity</th>
                                                    <th class="text-dark fw-semibold pe-4 text-end fs-13">Percentage %</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-bottom">
                                                    <td class="ps-4">
                                                        <div class="text-body text-muted">01</div>
                                                    </td>
                                                    <td>
                                                        <div class="text-dark fw-semibold">Samsung Smartwatches</div>
                                                    </td>
                                                    <td>
                                                        <div class="progress progress-xs">
                                                            <div
                                                                class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-50 rounded">
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <div><span
                                                                class="btn btn-sm btn-outline-primary bg-primary-transparent">50%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4">
                                                        <div class="text-body text-muted">02</div>
                                                    </td>
                                                    <td>
                                                        <div class="text-dark fw-semibold">Kids Wear</div>
                                                    </td>
                                                    <td>
                                                        <div class="progress progress-xs">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-secondary" style="width: 20%"></div>
                                                        </div>
                                                    </td>
                                                    
                                                    <td class="text-end pe-4">
                                                        <div><span class="btn btn-sm btn-outline-secondary bg-secondary-transparent">20%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4">
                                                        <div class="text-body text-muted">03</div>
                                                    </td>
                                                    <td>
                                                        <div class="text-dark fw-semibold">Home Decores</div>
                                                    </td>
                                                    <td>
                                                        <div class="progress progress-xs">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" style="width: 40%"></div>
                                                        </div>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <div><span
                                                                class="btn btn-sm btn-outline-info bg-info-transparent">30%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4">
                                                        <div class="text-body text-muted">04</div>
                                                    </td>
                                                    <td>
                                                        <div class="text-dark fw-semibold">Furnitures</div>
                                                    </td>
                                                    <td>
                                                        <div class="progress progress-xs">
                                                            <div
                                                                class="progress-bar progress-bar-striped progress-bar-animated bg-success w-50 rounded">
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <div><span
                                                                class="btn btn-sm btn-outline-success bg-success-transparent">45%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4">
                                                        <div class="text-body text-muted">05</div>
                                                    </td>
                                                    <td>
                                                        <div class="text-dark fw-semibold">Electroni Gadgets</div>
                                                    </td>
                                                    <td>
                                                        <div class="progress progress-xs">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" style="width: 70%"></div>
                                                        </div>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <div><span
                                                                class="btn btn-sm btn-outline-warning bg-warning-transparent">70%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="">
                                                    <td class="ps-4">
                                                        <div class="text-body text-muted">06</div>
                                                    </td>
                                                    <td>
                                                        <div class="text-dark fw-semibold">Mechanical Parts</div>
                                                    </td>
                                                    <td>
                                                        <div class="progress progress-xs">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-pink " style="width: 50%"></div>
                                                        </div>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <div><span
                                                                class="btn btn-sm btn-outline-pink bg-pink-transparent">45%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-6 col-lg-12 col-md-12">
                            <div class="card custom-card">
                                <div
                                    class="card-header border-bottom">
                                    <h3 class="card-title mb-0">Sales Activities</h3>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled mb-0 sales-recent-activity">
                                        <li class="sales-recent-activity-content">
                                            <div class="d-flex align-items-top">
                                                <div class="me-3">
                                                    <span class="avatar avatar-xs bg-primary-transparent avatar-rounded">
                                                        <i class="bi bi-circle-fill fs-8"></i>
                                                    </span>
                                                </div>
                                                <div class="sales-timeline-content">
                                                    <span class="fw-semibold">Update of calendar events &amp;</span><span><a href="javascript:void(0);" class="text-primary fw-semibold"> Added new events in next week.</a></span>
                                                </div>
                                                <div class="flex-fill text-end">
                                                    <span class="d-block text-muted fs-11 op-7">4:45 PM</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sales-recent-activity-content">
                                            <div class="d-flex align-items-top">
                                                <div class="me-3">
                                                    <span class="avatar avatar-xs bg-secondary-transparent avatar-rounded">
                                                        <i class="bi bi-circle-fill fs-8"></i>
                                                    </span>
                                                </div>
                                                <div class="sales-timeline-content">
                                                    <span>New theme for <span class="fw-semibold">Spruko Website</span> completed</span>
                                                    <span class="d-block fs-12 text-muted">Lorem ipsum, dolor sit amet.</span>
                                                </div>
                                                <div class="flex-fill text-end">
                                                    <span class="d-block text-muted fs-11 op-7">3 hrs</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sales-recent-activity-content">
                                            <div class="d-flex align-items-top">
                                                <div class="me-3">
                                                    <span class="avatar avatar-xs bg-success-transparent avatar-rounded">
                                                        <i class="bi bi-circle-fill fs-8"></i>
                                                    </span>
                                                </div>
                                                <div class="sales-timeline-content">
                                                    <span>Created a <span class="text-success fw-semibold">New Task</span> today <span class="avatar avatar-xs bg-purple-transparent avatar-rounded ms-1"><i class="ri-add-fill text-purple fs-12"></i></span></span>
                                                </div>
                                                <div class="flex-fill text-end">
                                                    <span class="d-block text-muted fs-11 op-7">22 hrs</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sales-recent-activity-content">
                                            <div class="d-flex align-items-top">
                                                <div class="me-3">
                                                    <span class="avatar avatar-xs bg-pink-transparent avatar-rounded">
                                                        <i class="bi bi-circle-fill fs-8"></i>
                                                    </span>
                                                </div>
                                                <div class="sales-timeline-content">
                                                    <span>New member <span class="badge bg-pink-transparent">@andreas gurrero</span> added today to AI Summit.</span>
                                                </div>
                                                <div class="flex-fill text-end">
                                                    <span class="d-block text-muted fs-11 op-7">Today</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sales-recent-activity-content mb-1">
                                            <div class="d-flex align-items-top">
                                                <div class="me-3">
                                                    <span class="avatar avatar-xs bg-warning-transparent avatar-rounded">
                                                        <i class="bi bi-circle-fill fs-8"></i>
                                                    </span>
                                                </div>
                                                <div class="sales-timeline-content">
                                                    <span>32 New people joined summit.</span>
                                                </div>
                                                <div class="flex-fill text-end">
                                                    <span class="d-block text-muted fs-11 op-7">22 hrs</span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sales-recent-activity-content">
                                            <div class="d-flex align-items-top">
                                                <div class="me-3">
                                                    <span class="avatar avatar-xs bg-info-transparent avatar-rounded">
                                                        <i class="bi bi-circle-fill fs-8"></i>
                                                    </span>
                                                </div>
                                                <div class="sales-timeline-content">
                                                    <span>Neon Tarly added <span class="text-info fw-semibold">Robert Bright</span> to AI summit project.</span>
                                                </div>
                                                <div class="flex-fill text-end">
                                                    <span class="d-block text-muted fs-11 op-7">12 hrs</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3  col-xl-6 col-lg-12 col-md-12">
                            <div class="card custom-card">
                                <div
                                    class="card-header border-bottom">
                                    <h3 class="card-title mb-0">Recent Orders</h3>
                                </div>
                                <div class="card-body pt-4">
                                    <div id="recent-orders"></div>
                                </div>
                                <div class="card-footer">
                                    <div class="row pb-0 mb-0">
                                        <div class="col-md-6 col justify-content-center text-center border-end">
                                            <p class="mb-0 d-flex fw-semibold text-muted justify-content-center">
                                                <span class="legend bg-primary"></span>Last Month
                                            </p>
                                            <h4 class="mb-0 fw-semibold">$3,006</h4>
                                        </div>
                                        <div class="col-md-6 col text-center float-end">
                                            <p class="mb-0 d-flex fw-semibold text-muted justify-content-center ">
                                                <span class="legend bg-secondary"></span>This Month
                                            </p>
                                            <h4 class="mb-0 fw-semibold">$4,026</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-3 -->

                    <!-- Start::row-4 -->
                    <div class="row">
                        <div class="col-12 col-sm-12">
                            <div class="card custom-card">
                                <div class="card-header border-bottom ">
                                    <h3 class="card-title mb-0">Product Sales</h3>
                                    <div class="dropdown ms-auto">
                                        <button class="btn btn-outline-default btn-sm fw-bold fs-12 d-flex align-items-center dropdown-toggle text-primary"
                                            type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="bi bi-calendar-date fw-semibold mx-1"></i> Week
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                            <li><a class="dropdown-item" href="javascript:void(0);">Month</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">Year</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="row d-flex justify-content-between align-items-center">
                                        <div class="col-sm-12 col-md-6 mb-3">
                                            <div class="dataTables_length" id="data-table3_length">
                                                <label class="d-flex align-items-center gap-1">Show
                                                    <select name="data-table3_length"  class="form-select form-select-sm select2 select2-hidden-accessible options-width" tabindex="-1" aria-hidden="true">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                    entries
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6 mb-3">
                                            <div id="data-table3_filter" class="dataTables_filter">
                                                <label><input type="search" class="form-control" placeholder="Search..."></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-span-12">
                                            <div class="table-responsive">
                                                <table id="data-table" class="table border p-0 text-nowrap mb-0">
                                                    <thead class="text-dark">
                                                        <tr>
                                                            <th
                                                                class="bg-light fw-semibold fs-14 border-bottom-0 w-5">
                                                                Order ID</th>
                                                            <th
                                                                class="bg-light fw-semibold fs-14 border-bottom-0">
                                                                Customer</th>
                                                            <th
                                                                class="bg-light fw-semibold fs-14 border-bottom-0">
                                                                Order Date</th>
                                                            <th
                                                                class="bg-light fw-semibold fs-14 border-bottom-0">
                                                                Product name</th>
                                                            <th
                                                                class="bg-light fw-semibold fs-14 border-bottom-0">
                                                                Price</th>
                                                            <th
                                                                class="bg-light fw-semibold fs-14 border-bottom-0">
                                                                Status</th>
                                                            <th
                                                                class="bg-light fw-semibold fs-14 border-bottom-0 text-center">
                                                                Action</th>
            
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="">
                                                                    <h6 class="mb-0 fw-semibold text-dark">#420153</h6>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex contact-image">
                                                                    <img src="./images/users/1.jpg" class="avatar avatar-md avatar-rounded" alt="person-image">
                                                                    <div class="d-flex mt-1 flex-column ms-2">
                                                                        <h6 class="mb-0 fs-14 fw-semibold text-dark">Jake poole</h6>
                                                                        <span
                                                                            class="fs-12 text-muted"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="402a21232b2571727300272d21292c6e232f2d">[email&#160;protected]</a></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold text-dark"><i class="fe fe-calendar me-2"></i>20-11-2020 </td>
                                                            <td class="fs-13 fw-semibold text-dark">Sofa</td>
                                                            <td class="fs-13 fw-semibold text-dark">$426.56</td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge text-fixed-white bg-danger fw-semibold fs-11 p-1">Out Stock</span>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <div class="hstack gap-2 fs-15 justify-content-center">
                                                                    <a href="#" class="btn btn-icon btn-sm btn-info-light"><i class="ri-add-line"></i></a>
                                                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-danger-light product-btn"><i class="ri-delete-bin-line"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0)" class="btn btn-outline-light btn-icons btn-sm text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fe fe-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-start">
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-share-forward-line me-2"></i>Share
                                                                        </a>
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-download-2-line me-2"></i>Download
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="">
                                                                    <h6 class="mb-0 fw-semibold text-dark">#243153</h6>
                                                                </div>
                                                            </td>
                                                            <td class="d-flex border-bottom-0">
                                                                <div>
                                                                    <span class="avatar avatar-md me-2"><img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/9.jpg" alt="img" class="rounded-circle cover-image"></span>
                                                                </div>
                                                                <div class="flex-1 mt-1 lh-1">
                                                                    <h6 class="mb-1 fs-14 fw-semibold text-dark">Virginia Mak
                                                                    </h6>
                                                                    <span
                                                                        class="fs-12 text-muted"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="9ceaf5eefbf5f2f5fda8a9aadcfbf1fdf5f0b2fff3f1">[email&#160;protected]</a></span>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold text-dark"><i class="fe fe-calendar me-2"></i>20-11-2020 </td>
                                                            <td class="fs-13 fw-semibold text-dark">Watch</td>
                                                            <td class="fs-13 fw-semibold text-dark">$265.04</td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge text-fixed-white bg-success fw-semibold fs-11 p-1">In Stock</span>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <div class="hstack gap-2 fs-15 justify-content-center">
                                                                    <a href="https://laravelui.spruko.com/sparic/edit-products" class="btn btn-icon btn-sm btn-info-light"><i class="ri-add-line"></i></a>
                                                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-danger-light product-btn"><i class="ri-delete-bin-line"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0)" class="btn btn-outline-light btn-icons btn-sm text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fe fe-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-start">
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-share-forward-line me-2"></i>Share
                                                                        </a>
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-download-2-line me-2"></i>Download
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="">
                                                                    <h6 class="mb-0 fw-semibold text-dark">#230153</h6>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex contact-image">
                                                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/8.jpg" class="avatar avatar-md avatar-rounded" alt="person-image">
                                                                    <div class="d-flex mt-1 flex-column ms-2">
                                                                        <h6 class="mb-0 fs-14 fw-semibold text-dark">Kylie north</h6>
                                                                        <span
                                                                            class="fs-12 text-muted"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="cca7b5a0a5a98caba1ada5a0e2afa3a1">[email&#160;protected]</a></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold text-dark"><i class="fe fe-calendar me-2"></i>19-11-2020 </td>
                                                            <td class="fs-13 fw-semibold text-dark">Coat</td>
                                                            <td class="fs-13 fw-semibold text-dark">$652.00</td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge text-fixed-white bg-danger fw-semibold fs-11 p-1">Out Stock</span>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <div class="hstack gap-2 fs-15 justify-content-center">
                                                                    <a href="https://laravelui.spruko.com/sparic/edit-products" class="btn btn-icon btn-sm btn-info-light"><i class="ri-add-line"></i></a>
                                                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-danger-light product-btn"><i class="ri-delete-bin-line"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0)" class="btn btn-outline-light btn-icons btn-sm text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fe fe-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-start">
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-share-forward-line me-2"></i>Share
                                                                        </a>
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-download-2-line me-2"></i>Download
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="">
                                                                    <h6 class="mb-0 fw-semibold text-dark">#124153</h6>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex contact-image">
                                                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/10.jpg" class="avatar avatar-md avatar-rounded" alt="person-image">
                                                                    <div class="d-flex mt-1 flex-column ms-2">
                                                                        <h6 class="mb-0 fs-14 fw-semibold text-dark">Jan Hodges</h6>
                                                                        <span class="fs-12 text-muted"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="b1dbd0dff1d6dcd0d8dd9fd2dedc">[email&#160;protected]</a></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold text-dark"><i class="fe fe-calendar me-2"></i>19-11-2020 </td>
                                                            <td class="fs-13 fw-semibold text-dark">Shoes</td>
                                                            <td class="fs-13 fw-semibold text-dark">$200.56</td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge text-fixed-white bg-success fw-semibold fs-11 p-1 p-1">In Stock</span>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <div class="hstack gap-2 fs-15 justify-content-center">
                                                                    <a href="https://laravelui.spruko.com/sparic/edit-products" class="btn btn-icon btn-sm btn-info-light"><i class="ri-add-line"></i></a>
                                                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-danger-light product-btn"><i class="ri-delete-bin-line"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0)" class="btn btn-outline-light btn-icons btn-sm text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fe fe-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-start">
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-share-forward-line me-2"></i>Share
                                                                        </a>
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-download-2-line me-2"></i>Download
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="">
                                                                    <h6 class="mb-0 fw-semibold text-dark">#024153</h6>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex contact-image">
                                                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/11.jpg" class="avatar avatar-md avatar-rounded" alt="person-image">
                                                                    <div class="d-flex mt-1 flex-column ms-2">
                                                                        <h6 class="mb-0 fs-14 fw-semibold text-dark">Trevor Thomson
                                                                        </h6>
                                                                        <span
                                                                            class="fs-12 text-muted"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="add9dfc8dbc2dfedcac0ccc4c183cec2c0">[email&#160;protected]</a></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold text-dark"><i class="fe fe-calendar me-2"></i>19-11-2020 </td>
                                                            <td class="fs-13 fw-semibold text-dark">T-shirts</td>
                                                            <td class="fs-13 fw-semibold text-dark">$364.56</td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge text-fixed-white bg-danger fw-semibold fs-11 p-1">Out Stock</span>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <div class="hstack gap-2 fs-15 justify-content-center">
                                                                    <a href="https://laravelui.spruko.com/sparic/edit-products" class="btn btn-icon btn-sm btn-info-light"><i class="ri-add-line"></i></a>
                                                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-danger-light product-btn"><i class="ri-delete-bin-line"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0)" class="btn btn-outline-light btn-icons btn-sm text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fe fe-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-start">
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-share-forward-line me-2"></i>Share
                                                                        </a>
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-download-2-line me-2"></i>Download
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bootom">
                                                            <td>
                                                                <div class="">
                                                                    <h6 class="mb-0 fw-semibold text-dark">#420153</h6>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex contact-image">
                                                                    <img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/3.jpg" class="avatar avatar-md avatar-rounded" alt="person-image">
                                                                    <div class="d-flex mt-1 flex-column ms-2">
                                                                        <h6 class="mb-0 fs-14 fw-semibold text-dark">Emily Lewis</h6>
                                                                        <span
                                                                            class="fs-12 text-muted"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="22474f4b4e5b62454f434b4e0c414d4f">[email&#160;protected]</a></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold text-dark"><i class="fe fe-calendar me-2"></i>19-11-2020 </td>
                                                            <td class="fs-13 fw-semibold text-dark ">Jeans</td>
                                                            <td class="fs-13 fw-semibold text-dark ">$56.035</td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge text-fixed-white bg-success fw-semibold fs-11 p-1">In Stock</span>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <div class="hstack gap-2 fs-15 justify-content-center">
                                                                    <a href="https://laravelui.spruko.com/sparic/edit-products" class="btn btn-icon btn-sm btn-info-light"><i class="ri-add-line"></i></a>
                                                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-danger-light product-btn"><i class="ri-delete-bin-line"></i></a>
                                                                    <a aria-label="anchor" href="javascript:void(0)" class="btn btn-outline-light btn-icons btn-sm text-muted" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="fe fe-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-start">
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-share-forward-line me-2"></i>Share
                                                                        </a>
                                                                        <a class="d-flex dropdown-item" href="javascript:void(0)">
                                                                            <i class="ri-download-2-line me-2"></i>Download
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer border-top-0 pt-0">
                                    <div class="d-flex align-items-center">
                                        <div> Showing 1 to 6 of 6 Entries <i class="bi bi-arrow-right ms-2 fw-semibold right-arrow-rotate"></i> </div>
                                        <div class="ms-auto">
                                            <nav aria-label="Page navigation" class="pagination-style-4">
                                                <ul class="pagination mb-0">
                                                    <li class="page-item disabled">
                                                        <a class="page-link" href="javascript:void(0);"> Prev </a>
                                                    </li>
                                                    <li class="page-item active">
                                                        <a class="page-link" href="javascript:void(0);">1</a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link" href="javascript:void(0);">2</a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link text-primary" href="javascript:void(0);"> next </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- COL END -->
                    </div>
                    <!-- End::row-4 -->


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
