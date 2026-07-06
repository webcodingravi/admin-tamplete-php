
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard04</a></li>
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
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                            <div class="card overflow-hidden">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-10">
                                            <p class="mb-0 text-dark fw-semibold fs-14">Daily Appoinments</p>
                                            <h3 class="mt-1 mb-1 text-dark fw-semibold">25.2K</h3>
                                            <span class="text-muted fw-semibold fs-12"><span class="text-danger">18%</span> Higher than Last Month</span>
                                        </div>
                                        <div class="col-2 my-auto">
                                            <span class="bg-danger-transparent avatar avatar-lg rounded-circle text-danger float-end rounded-circle">
                                                <i class="fe fe-folder fs-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                            <div class="card overflow-hidden">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-10">
                                            <p class="mb-0 text-dark fw-semibold fs-14">Daily Out patients</p>
                                            <h3 class="mt-1 mb-1 text-dark fw-semibold">19,584</h3>
                                            <span class="text-muted fw-semibold fs-12"><span class="text-primary">15%</span> Higher than Last Month</span>
                                        </div>
                                        <div class="col-2 my-auto">
                                            <span class="bg-primary-transparent avatar avatar-lg rounded-circle text-primary float-end">
                                                <i class="fe fe-user fs-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                            <div class="card overflow-hidden">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-10">
                                            <p class="mb-0 text-dark fw-semibold fs-14">Daily Updates</p>
                                            <h3 class="mt-1 mb-1 fw-semibold">626</h3>
                                            <span class="text-muted fw-semibold fs-12"><span class="text-secondary">10%</span> Higher than Last Month</span>
                                        </div>
                                        <div class="col-2 my-auto">
                                            <span class="bg-secondary-transparent avatar avatar-lg rounded-circle text-secondary float-end">
                                                <i class="fe fe-bar-chart-2 fs-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-lg-6 col-sm-6">
                            <div class="card overflow-hidden">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-10">
                                            <p class="mb-0 text-dark fw-semibold fs-14">Daily Operations</p>
                                            <h3 class="mt-1 mb-1 text-dark fw-semibold">46</h3>
                                            <span class="text-muted fw-semibold fs-12"><span class="text-primary">05%</span> Higher than Last Month</span>
                                        </div>
                                        <div class="col-2 my-auto">
                                            <span class="bg-info-transparent avatar avatar-lg rounded-circle text-info float-end">
                                                <i class="fe fe-scissors fs-4"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start::row-2 -->
                    <div class="row">
                        <div class="col-xxl-9 col-xl-8 col-lg-12 col-md-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between allign-items-center">
                                    <h3 class="card-title">Patients Visit</h3>
                                    <div class="dropdown">
                                        <button type="button" class="d-flex align-items-center btn btn-sm bg-primary-transparent fw-bold" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            Last 6 month<i class="fe fe-chevron-down fw-semibold mx-1"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" role="menu" data-popper-placement="bottom-end">
                                            <li><a class="dropdown-item" href="javascript:void(0);">1 Year</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">2 Years</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body py-0 px-0 px-sm-3">
                                    <div id="patient-visit" class="chartsh" style="min-height: 335px;"><div id="apexchartsu936ojzh" class="apexcharts-canvas apexchartsu936ojzh apexcharts-theme-" style="width: 888px; height: 320px;"><svg id="SvgjsSvg1186" width="888" height="320" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="888" height="320"><div class="apexcharts-legend apexcharts-align-center apx-legend-position-bottom" xmlns="http://www.w3.org/1999/xhtml" style="right: 0px; position: absolute; left: 0px; top: 297px; max-height: 160px;"><div class="apexcharts-legend-series" rel="1" seriesname="InxPatient" data:collapsed="false" style="margin: 4px 5px;"><span class="apexcharts-legend-marker" rel="1" data:collapsed="false" style="height: 8px; width: 8px; left: 0px; top: 0px;"><svg id="SvgjsSvg1189" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev"><defs id="SvgjsDefs1190"><clipPath id="gridRectMasku936ojzh"><rect id="SvgjsRect1207" width="820.4947271347046" height="230.99519938278195" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMasku936ojzh"><rect id="SvgjsRect1208" width="826.4947271347046" height="236.99519938278195" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMasku936ojzh"><rect id="SvgjsRect1209" width="820.4947271347046" height="230.99519938278195" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMasku936ojzh"></clipPath><clipPath id="nonForecastMasku936ojzh"></clipPath></defs><path id="SvgjsPath1196" d="M 0, 0 
           m -4, 0 
           a 4,4 0 1,0 8,0 
           a 4,4 0 1,0 -8,0" fill="var(--primary-color)" fill-opacity="1" stroke-opacity="0.9" stroke-linecap="round" stroke-width="0" stroke-dasharray="0" cx="0" cy="0" shape="circle" class="apexcharts-legend-marker apexcharts-marker apexcharts-marker-circle" style="transform: translate(50%, 50%);"></path></svg></span><span class="apexcharts-legend-text" rel="1" i="0" data:default-text="In%20Patient" data:collapsed="false" style="color: rgb(116, 118, 124); font-size: 12px; font-weight: 400; font-family: Helvetica, Arial, sans-serif;">In Patient</span></div><div class="apexcharts-legend-series" rel="2" seriesname="OutxPatient" data:collapsed="false" style="margin: 4px 5px;"><span class="apexcharts-legend-marker" rel="2" data:collapsed="false" style="height: 8px; width: 8px; left: 0px; top: 0px;"><svg id="SvgjsSvg1197" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev"><defs id="SvgjsDefs1198"></defs><path id="SvgjsPath1199" d="M 0, 0 
           m -4, 0 
           a 4,4 0 1,0 8,0 
           a 4,4 0 1,0 -8,0" fill="#5eba00" fill-opacity="1" stroke-opacity="0.9" stroke-linecap="round" stroke-width="0" stroke-dasharray="0" cx="0" cy="0" shape="circle" class="apexcharts-legend-marker apexcharts-marker apexcharts-marker-circle" style="transform: translate(50%, 50%);"></path></svg></span><span class="apexcharts-legend-text" rel="2" i="1" data:default-text="Out%20Patient" data:collapsed="false" style="color: rgb(116, 118, 124); font-size: 12px; font-weight: 400; font-family: Helvetica, Arial, sans-serif;">Out Patient</span></div></div><style type="text/css">
      .apexcharts-flip-y {
        transform: scaleY(-1) translateY(-100%);
        transform-origin: top;
        transform-box: fill-box;
      }
      .apexcharts-flip-x {
        transform: scaleX(-1);
        transform-origin: center;
        transform-box: fill-box;
      }
      .apexcharts-legend {
        display: flex;
        overflow: auto;
        padding: 0 10px;
      }
      .apexcharts-legend.apx-legend-position-bottom, .apexcharts-legend.apx-legend-position-top {
        flex-wrap: wrap
      }
      .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        flex-direction: column;
        bottom: 0;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-left, .apexcharts-legend.apx-legend-position-top.apexcharts-align-left, .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        justify-content: flex-start;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center, .apexcharts-legend.apx-legend-position-top.apexcharts-align-center {
        justify-content: center;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-right, .apexcharts-legend.apx-legend-position-top.apexcharts-align-right {
        justify-content: flex-end;
      }
      .apexcharts-legend-series {
        cursor: pointer;
        line-height: normal;
        display: flex;
        align-items: center;
      }
      .apexcharts-legend-text {
        position: relative;
        font-size: 14px;
      }
      .apexcharts-legend-text *, .apexcharts-legend-marker * {
        pointer-events: none;
      }
      .apexcharts-legend-marker {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin-right: 1px;
      }

      .apexcharts-legend-series.apexcharts-no-click {
        cursor: auto;
      }
      .apexcharts-legend .apexcharts-hidden-zero-series, .apexcharts-legend .apexcharts-hidden-null-series {
        display: none !important;
      }
      .apexcharts-inactive-legend {
        opacity: 0.45;
      }</style>
      
      </foreignObject>
      <g id="SvgjsG1210" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1211" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1315" class="apexcharts-yaxis" rel="0" transform="translate(15.635351181030273, 0)"><g id="SvgjsG1316" class="apexcharts-yaxis-texts-g"><text id="SvgjsText1318" font-family="Helvetica, Arial, sans-serif" x="20" y="33.666666666666664" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1319">120</tspan><title>120</title></text><text id="SvgjsText1321" font-family="Helvetica, Arial, sans-serif" x="20" y="72.16586656379698" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1322">100</tspan><title>100</title></text><text id="SvgjsText1324" font-family="Helvetica, Arial, sans-serif" x="20" y="110.6650664609273" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1325">80</tspan><title>80</title></text><text id="SvgjsText1327" font-family="Helvetica, Arial, sans-serif" x="20" y="149.16426635805763" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1328">60</tspan><title>60</title></text><text id="SvgjsText1330" font-family="Helvetica, Arial, sans-serif" x="20" y="187.66346625518796" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1331">40</tspan><title>40</title></text><text id="SvgjsText1333" font-family="Helvetica, Arial, sans-serif" x="20" y="226.16266615231828" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1334">20</tspan><title>20</title></text><text id="SvgjsText1336" font-family="Helvetica, Arial, sans-serif" x="20" y="264.6618660494486" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1337">0</tspan><title>0</title></text></g></g><g id="SvgjsG1188" class="apexcharts-inner apexcharts-graphical" transform="translate(45.63535118103027, 30)"><defs id="SvgjsDefs1187"><linearGradient id="SvgjsLinearGradient1202" x1="0" y1="0" x2="0" y2="1"><stop id="SvgjsStop1203" stop-opacity="0.4" stop-color="rgba(216,227,240,0.4)" offset="0"></stop><stop id="SvgjsStop1204" stop-opacity="0.5" stop-color="rgba(190,209,230,0.5)" offset="1"></stop><stop id="SvgjsStop1205" stop-opacity="0.5" stop-color="rgba(190,209,230,0.5)" offset="1"></stop></linearGradient></defs><rect id="SvgjsRect1206" width="16.782846691391686" height="230.99519938278195" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke-dasharray="3" fill="url(#SvgjsLinearGradient1202)" class="apexcharts-xcrosshairs" y2="230.99519938278195" filter="none" fill-opacity="0.9"></rect><g id="SvgjsG1265" class="apexcharts-grid"><g id="SvgjsG1266" class="apexcharts-gridlines-horizontal"><line id="SvgjsLine1270" x1="0" y1="38.499199897130325" x2="820.4947271347046" y2="38.499199897130325" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1271" x1="0" y1="76.99839979426065" x2="820.4947271347046" y2="76.99839979426065" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1272" x1="0" y1="115.49759969139097" x2="820.4947271347046" y2="115.49759969139097" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1273" x1="0" y1="153.9967995885213" x2="820.4947271347046" y2="153.9967995885213" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1274" x1="0" y1="192.49599948565162" x2="820.4947271347046" y2="192.49599948565162" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1267" class="apexcharts-gridlines-vertical"></g><line id="SvgjsLine1277" x1="0" y1="230.99519938278195" x2="820.4947271347046" y2="230.99519938278195" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line id="SvgjsLine1276" x1="0" y1="1" x2="0" y2="230.99519938278195" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g id="SvgjsG1268" class="apexcharts-grid-borders"><line id="SvgjsLine1269" x1="0" y1="0" x2="820.4947271347046" y2="0" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1275" x1="0" y1="230.99519938278195" x2="820.4947271347046" y2="230.99519938278195" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1212" class="apexcharts-bar-series apexcharts-plot-series"><g id="SvgjsG1213" class="apexcharts-series" rel="1" seriesName="InxPatient" data:realIndex="0"><path id="SvgjsPath1218" d="M21.512368178367613 227.99619938278195L21.512368178367613 149.29795960909522C21.512368178367613 148.29795960909522 22.512368178367613 147.29795960909522 23.512368178367613 147.29795960909522L34.2952148697593 147.29795960909522C35.2952148697593 147.29795960909522 36.2952148697593 148.29795960909522 36.2952148697593 149.29795960909522L36.2952148697593 227.99619938278195C36.2952148697593 228.99619938278195 35.2952148697593 229.99619938278195 34.2952148697593 229.99619938278195L23.512368178367613 229.99619938278195C22.512368178367613 229.99619938278195 21.512368178367613 228.99619938278195 21.512368178367613 227.99619938278195C21.512368178367613 227.99619938278195 21.512368178367613 227.99619938278195 21.512368178367613 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 21.512368178367613 227.99619938278195 L 21.512368178367613 149.29795960909522 C 21.512368178367613 148.29795960909522 22.512368178367613 147.29795960909522 23.512368178367613 147.29795960909522 L 34.2952148697593 147.29795960909522 C 35.2952148697593 147.29795960909522 36.2952148697593 148.29795960909522 36.2952148697593 149.29795960909522 L 36.2952148697593 227.99619938278195 C 36.2952148697593 228.99619938278195 35.2952148697593 229.99619938278195 34.2952148697593 229.99619938278195 L 23.512368178367613 229.99619938278195 C 22.512368178367613 229.99619938278195 21.512368178367613 228.99619938278195 21.512368178367613 227.99619938278195 Z " pathFrom="M 21.512368178367613 229.99619938278195 L 21.512368178367613 229.99619938278195 L 36.2952148697593 229.99619938278195 L 36.2952148697593 229.99619938278195 L 36.2952148697593 229.99619938278195 L 36.2952148697593 229.99619938278195 L 36.2952148697593 229.99619938278195 L 21.512368178367613 229.99619938278195 Z" cy="146.2969596090952" cx="94.1027979178862" j="0" val="44" barHeight="84.69823977368672" barWidth="16.782846691391686"></path><path id="SvgjsPath1220" d="M96.1027979178862 227.99619938278195L96.1027979178862 128.12339966567356C96.1027979178862 127.12339966567356 97.1027979178862 126.12339966567356 98.1027979178862 126.12339966567356L108.88564460927789 126.12339966567356C109.88564460927789 126.12339966567356 110.88564460927789 127.12339966567356 110.88564460927789 128.12339966567356L110.88564460927789 227.99619938278195C110.88564460927789 228.99619938278195 109.88564460927789 229.99619938278195 108.88564460927789 229.99619938278195L98.1027979178862 229.99619938278195C97.1027979178862 229.99619938278195 96.1027979178862 228.99619938278195 96.1027979178862 227.99619938278195C96.1027979178862 227.99619938278195 96.1027979178862 227.99619938278195 96.1027979178862 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 96.1027979178862 227.99619938278195 L 96.1027979178862 128.12339966567356 C 96.1027979178862 127.12339966567356 97.1027979178862 126.12339966567356 98.1027979178862 126.12339966567356 L 108.88564460927789 126.12339966567356 C 109.88564460927789 126.12339966567356 110.88564460927789 127.12339966567356 110.88564460927789 128.12339966567356 L 110.88564460927789 227.99619938278195 C 110.88564460927789 228.99619938278195 109.88564460927789 229.99619938278195 108.88564460927789 229.99619938278195 L 98.1027979178862 229.99619938278195 C 97.1027979178862 229.99619938278195 96.1027979178862 228.99619938278195 96.1027979178862 227.99619938278195 Z " pathFrom="M 96.1027979178862 229.99619938278195 L 96.1027979178862 229.99619938278195 L 110.88564460927789 229.99619938278195 L 110.88564460927789 229.99619938278195 L 110.88564460927789 229.99619938278195 L 110.88564460927789 229.99619938278195 L 110.88564460927789 229.99619938278195 L 96.1027979178862 229.99619938278195 Z" cy="125.12239966567356" cx="168.6932276574048" j="1" val="55" barHeight="105.87279971710839" barWidth="16.782846691391686"></path><path id="SvgjsPath1222" d="M170.6932276574048 227.99619938278195L170.6932276574048 124.27347967596052C170.6932276574048 123.27347967596052 171.6932276574048 122.27347967596052 172.6932276574048 122.27347967596052L183.4760743487965 122.27347967596052C184.4760743487965 122.27347967596052 185.4760743487965 123.27347967596052 185.4760743487965 124.27347967596052L185.4760743487965 227.99619938278195C185.4760743487965 228.99619938278195 184.4760743487965 229.99619938278195 183.4760743487965 229.99619938278195L172.6932276574048 229.99619938278195C171.6932276574048 229.99619938278195 170.6932276574048 228.99619938278195 170.6932276574048 227.99619938278195C170.6932276574048 227.99619938278195 170.6932276574048 227.99619938278195 170.6932276574048 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 170.6932276574048 227.99619938278195 L 170.6932276574048 124.27347967596052 C 170.6932276574048 123.27347967596052 171.6932276574048 122.27347967596052 172.6932276574048 122.27347967596052 L 183.4760743487965 122.27347967596052 C 184.4760743487965 122.27347967596052 185.4760743487965 123.27347967596052 185.4760743487965 124.27347967596052 L 185.4760743487965 227.99619938278195 C 185.4760743487965 228.99619938278195 184.4760743487965 229.99619938278195 183.4760743487965 229.99619938278195 L 172.6932276574048 229.99619938278195 C 171.6932276574048 229.99619938278195 170.6932276574048 228.99619938278195 170.6932276574048 227.99619938278195 Z " pathFrom="M 170.6932276574048 229.99619938278195 L 170.6932276574048 229.99619938278195 L 185.4760743487965 229.99619938278195 L 185.4760743487965 229.99619938278195 L 185.4760743487965 229.99619938278195 L 185.4760743487965 229.99619938278195 L 185.4760743487965 229.99619938278195 L 170.6932276574048 229.99619938278195 Z" cy="121.27247967596051" cx="243.2836573969234" j="2" val="57" barHeight="109.72271970682144" barWidth="16.782846691391686"></path><path id="SvgjsPath1224" d="M245.2836573969234 227.99619938278195L245.2836573969234 126.19843967081704C245.2836573969234 125.19843967081704 246.2836573969234 124.19843967081704 247.2836573969234 124.19843967081704L258.06650408831507 124.19843967081704C259.06650408831507 124.19843967081704 260.06650408831507 125.19843967081704 260.06650408831507 126.19843967081704L260.06650408831507 227.99619938278195C260.06650408831507 228.99619938278195 259.06650408831507 229.99619938278195 258.06650408831507 229.99619938278195L247.2836573969234 229.99619938278195C246.2836573969234 229.99619938278195 245.2836573969234 228.99619938278195 245.2836573969234 227.99619938278195C245.2836573969234 227.99619938278195 245.2836573969234 227.99619938278195 245.2836573969234 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 245.2836573969234 227.99619938278195 L 245.2836573969234 126.19843967081704 C 245.2836573969234 125.19843967081704 246.2836573969234 124.19843967081704 247.2836573969234 124.19843967081704 L 258.06650408831507 124.19843967081704 C 259.06650408831507 124.19843967081704 260.06650408831507 125.19843967081704 260.06650408831507 126.19843967081704 L 260.06650408831507 227.99619938278195 C 260.06650408831507 228.99619938278195 259.06650408831507 229.99619938278195 258.06650408831507 229.99619938278195 L 247.2836573969234 229.99619938278195 C 246.2836573969234 229.99619938278195 245.2836573969234 228.99619938278195 245.2836573969234 227.99619938278195 Z " pathFrom="M 245.2836573969234 229.99619938278195 L 245.2836573969234 229.99619938278195 L 260.06650408831507 229.99619938278195 L 260.06650408831507 229.99619938278195 L 260.06650408831507 229.99619938278195 L 260.06650408831507 229.99619938278195 L 260.06650408831507 229.99619938278195 L 245.2836573969234 229.99619938278195 Z" cy="123.19743967081703" cx="317.874087136442" j="3" val="56" barHeight="107.79775971196491" barWidth="16.782846691391686"></path><path id="SvgjsPath1226" d="M319.874087136442 227.99619938278195L319.874087136442 116.57363969653446C319.874087136442 115.57363969653446 320.874087136442 114.57363969653446 321.874087136442 114.57363969653446L332.65693382783365 114.57363969653446C333.65693382783365 114.57363969653446 334.65693382783365 115.57363969653446 334.65693382783365 116.57363969653446L334.65693382783365 227.99619938278195C334.65693382783365 228.99619938278195 333.65693382783365 229.99619938278195 332.65693382783365 229.99619938278195L321.874087136442 229.99619938278195C320.874087136442 229.99619938278195 319.874087136442 228.99619938278195 319.874087136442 227.99619938278195C319.874087136442 227.99619938278195 319.874087136442 227.99619938278195 319.874087136442 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 319.874087136442 227.99619938278195 L 319.874087136442 116.57363969653446 C 319.874087136442 115.57363969653446 320.874087136442 114.57363969653446 321.874087136442 114.57363969653446 L 332.65693382783365 114.57363969653446 C 333.65693382783365 114.57363969653446 334.65693382783365 115.57363969653446 334.65693382783365 116.57363969653446 L 334.65693382783365 227.99619938278195 C 334.65693382783365 228.99619938278195 333.65693382783365 229.99619938278195 332.65693382783365 229.99619938278195 L 321.874087136442 229.99619938278195 C 320.874087136442 229.99619938278195 319.874087136442 228.99619938278195 319.874087136442 227.99619938278195 Z " pathFrom="M 319.874087136442 229.99619938278195 L 319.874087136442 229.99619938278195 L 334.65693382783365 229.99619938278195 L 334.65693382783365 229.99619938278195 L 334.65693382783365 229.99619938278195 L 334.65693382783365 229.99619938278195 L 334.65693382783365 229.99619938278195 L 319.874087136442 229.99619938278195 Z" cy="113.57263969653445" cx="392.46451687596056" j="4" val="61" barHeight="117.4225596862475" barWidth="16.782846691391686"></path><path id="SvgjsPath1228" d="M394.46451687596056 227.99619938278195L394.46451687596056 122.34851968110401C394.46451687596056 121.34851968110401 395.46451687596056 120.34851968110401 396.46451687596056 120.34851968110401L407.24736356735224 120.34851968110401C408.24736356735224 120.34851968110401 409.24736356735224 121.34851968110401 409.24736356735224 122.34851968110401L409.24736356735224 227.99619938278195C409.24736356735224 228.99619938278195 408.24736356735224 229.99619938278195 407.24736356735224 229.99619938278195L396.46451687596056 229.99619938278195C395.46451687596056 229.99619938278195 394.46451687596056 228.99619938278195 394.46451687596056 227.99619938278195C394.46451687596056 227.99619938278195 394.46451687596056 227.99619938278195 394.46451687596056 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 394.46451687596056 227.99619938278195 L 394.46451687596056 122.34851968110401 C 394.46451687596056 121.34851968110401 395.46451687596056 120.34851968110401 396.46451687596056 120.34851968110401 L 407.24736356735224 120.34851968110401 C 408.24736356735224 120.34851968110401 409.24736356735224 121.34851968110401 409.24736356735224 122.34851968110401 L 409.24736356735224 227.99619938278195 C 409.24736356735224 228.99619938278195 408.24736356735224 229.99619938278195 407.24736356735224 229.99619938278195 L 396.46451687596056 229.99619938278195 C 395.46451687596056 229.99619938278195 394.46451687596056 228.99619938278195 394.46451687596056 227.99619938278195 Z " pathFrom="M 394.46451687596056 229.99619938278195 L 394.46451687596056 229.99619938278195 L 409.24736356735224 229.99619938278195 L 409.24736356735224 229.99619938278195 L 409.24736356735224 229.99619938278195 L 409.24736356735224 229.99619938278195 L 409.24736356735224 229.99619938278195 L 394.46451687596056 229.99619938278195 Z" cy="119.347519681104" cx="467.05494661547914" j="5" val="58" barHeight="111.64767970167794" barWidth="16.782846691391686"></path><path id="SvgjsPath1230" d="M469.05494661547914 227.99619938278195L469.05494661547914 112.72371970682143C469.05494661547914 111.72371970682143 470.05494661547914 110.72371970682143 471.05494661547914 110.72371970682143L481.8377933068708 110.72371970682143C482.8377933068708 110.72371970682143 483.8377933068708 111.72371970682143 483.8377933068708 112.72371970682143L483.8377933068708 227.99619938278195C483.8377933068708 228.99619938278195 482.8377933068708 229.99619938278195 481.8377933068708 229.99619938278195L471.05494661547914 229.99619938278195C470.05494661547914 229.99619938278195 469.05494661547914 228.99619938278195 469.05494661547914 227.99619938278195C469.05494661547914 227.99619938278195 469.05494661547914 227.99619938278195 469.05494661547914 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 469.05494661547914 227.99619938278195 L 469.05494661547914 112.72371970682143 C 469.05494661547914 111.72371970682143 470.05494661547914 110.72371970682143 471.05494661547914 110.72371970682143 L 481.8377933068708 110.72371970682143 C 482.8377933068708 110.72371970682143 483.8377933068708 111.72371970682143 483.8377933068708 112.72371970682143 L 483.8377933068708 227.99619938278195 C 483.8377933068708 228.99619938278195 482.8377933068708 229.99619938278195 481.8377933068708 229.99619938278195 L 471.05494661547914 229.99619938278195 C 470.05494661547914 229.99619938278195 469.05494661547914 228.99619938278195 469.05494661547914 227.99619938278195 Z " pathFrom="M 469.05494661547914 229.99619938278195 L 469.05494661547914 229.99619938278195 L 483.8377933068708 229.99619938278195 L 483.8377933068708 229.99619938278195 L 483.8377933068708 229.99619938278195 L 483.8377933068708 229.99619938278195 L 483.8377933068708 229.99619938278195 L 469.05494661547914 229.99619938278195 Z" cy="109.72271970682142" cx="541.6453763549978" j="6" val="63" barHeight="121.27247967596053" barWidth="16.782846691391686"></path><path id="SvgjsPath1232" d="M543.6453763549978 227.99619938278195L543.6453763549978 118.49859969139098C543.6453763549978 117.49859969139098 544.6453763549978 116.49859969139098 545.6453763549978 116.49859969139098L556.4282230463895 116.49859969139098C557.4282230463895 116.49859969139098 558.4282230463895 117.49859969139098 558.4282230463895 118.49859969139098L558.4282230463895 227.99619938278195C558.4282230463895 228.99619938278195 557.4282230463895 229.99619938278195 556.4282230463895 229.99619938278195L545.6453763549978 229.99619938278195C544.6453763549978 229.99619938278195 543.6453763549978 228.99619938278195 543.6453763549978 227.99619938278195C543.6453763549978 227.99619938278195 543.6453763549978 227.99619938278195 543.6453763549978 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 543.6453763549978 227.99619938278195 L 543.6453763549978 118.49859969139098 C 543.6453763549978 117.49859969139098 544.6453763549978 116.49859969139098 545.6453763549978 116.49859969139098 L 556.4282230463895 116.49859969139098 C 557.4282230463895 116.49859969139098 558.4282230463895 117.49859969139098 558.4282230463895 118.49859969139098 L 558.4282230463895 227.99619938278195 C 558.4282230463895 228.99619938278195 557.4282230463895 229.99619938278195 556.4282230463895 229.99619938278195 L 545.6453763549978 229.99619938278195 C 544.6453763549978 229.99619938278195 543.6453763549978 228.99619938278195 543.6453763549978 227.99619938278195 Z " pathFrom="M 543.6453763549978 229.99619938278195 L 543.6453763549978 229.99619938278195 L 558.4282230463895 229.99619938278195 L 558.4282230463895 229.99619938278195 L 558.4282230463895 229.99619938278195 L 558.4282230463895 229.99619938278195 L 558.4282230463895 229.99619938278195 L 543.6453763549978 229.99619938278195 Z" cy="115.49759969139097" cx="616.2358060945164" j="7" val="60" barHeight="115.49759969139097" barWidth="16.782846691391686"></path><path id="SvgjsPath1234" d="M618.2358060945164 227.99619938278195L618.2358060945164 106.94883972225188C618.2358060945164 105.94883972225188 619.2358060945164 104.94883972225188 620.2358060945164 104.94883972225188L631.0186527859081 104.94883972225188C632.0186527859081 104.94883972225188 633.0186527859081 105.94883972225188 633.0186527859081 106.94883972225188L633.0186527859081 227.99619938278195C633.0186527859081 228.99619938278195 632.0186527859081 229.99619938278195 631.0186527859081 229.99619938278195L620.2358060945164 229.99619938278195C619.2358060945164 229.99619938278195 618.2358060945164 228.99619938278195 618.2358060945164 227.99619938278195C618.2358060945164 227.99619938278195 618.2358060945164 227.99619938278195 618.2358060945164 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 618.2358060945164 227.99619938278195 L 618.2358060945164 106.94883972225188 C 618.2358060945164 105.94883972225188 619.2358060945164 104.94883972225188 620.2358060945164 104.94883972225188 L 631.0186527859081 104.94883972225188 C 632.0186527859081 104.94883972225188 633.0186527859081 105.94883972225188 633.0186527859081 106.94883972225188 L 633.0186527859081 227.99619938278195 C 633.0186527859081 228.99619938278195 632.0186527859081 229.99619938278195 631.0186527859081 229.99619938278195 L 620.2358060945164 229.99619938278195 C 619.2358060945164 229.99619938278195 618.2358060945164 228.99619938278195 618.2358060945164 227.99619938278195 Z " pathFrom="M 618.2358060945164 229.99619938278195 L 618.2358060945164 229.99619938278195 L 633.0186527859081 229.99619938278195 L 633.0186527859081 229.99619938278195 L 633.0186527859081 229.99619938278195 L 633.0186527859081 229.99619938278195 L 633.0186527859081 229.99619938278195 L 618.2358060945164 229.99619938278195 Z" cy="103.94783972225187" cx="690.8262358340351" j="8" val="66" barHeight="127.04735966053008" barWidth="16.782846691391686"></path><path id="SvgjsPath1236" d="M692.8262358340351 227.99619938278195L692.8262358340351 149.29795960909522C692.8262358340351 148.29795960909522 693.8262358340351 147.29795960909522 694.8262358340351 147.29795960909522L705.6090825254267 147.29795960909522C706.6090825254267 147.29795960909522 707.6090825254267 148.29795960909522 707.6090825254267 149.29795960909522L707.6090825254267 227.99619938278195C707.6090825254267 228.99619938278195 706.6090825254267 229.99619938278195 705.6090825254267 229.99619938278195L694.8262358340351 229.99619938278195C693.8262358340351 229.99619938278195 692.8262358340351 228.99619938278195 692.8262358340351 227.99619938278195C692.8262358340351 227.99619938278195 692.8262358340351 227.99619938278195 692.8262358340351 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 692.8262358340351 227.99619938278195 L 692.8262358340351 149.29795960909522 C 692.8262358340351 148.29795960909522 693.8262358340351 147.29795960909522 694.8262358340351 147.29795960909522 L 705.6090825254267 147.29795960909522 C 706.6090825254267 147.29795960909522 707.6090825254267 148.29795960909522 707.6090825254267 149.29795960909522 L 707.6090825254267 227.99619938278195 C 707.6090825254267 228.99619938278195 706.6090825254267 229.99619938278195 705.6090825254267 229.99619938278195 L 694.8262358340351 229.99619938278195 C 693.8262358340351 229.99619938278195 692.8262358340351 228.99619938278195 692.8262358340351 227.99619938278195 Z " pathFrom="M 692.8262358340351 229.99619938278195 L 692.8262358340351 229.99619938278195 L 707.6090825254267 229.99619938278195 L 707.6090825254267 229.99619938278195 L 707.6090825254267 229.99619938278195 L 707.6090825254267 229.99619938278195 L 707.6090825254267 229.99619938278195 L 692.8262358340351 229.99619938278195 Z" cy="146.2969596090952" cx="765.4166655735537" j="9" val="44" barHeight="84.69823977368672" barWidth="16.782846691391686"></path><path id="SvgjsPath1238" d="M767.4166655735537 227.99619938278195L767.4166655735537 128.12339966567356C767.4166655735537 127.12339966567356 768.4166655735537 126.12339966567356 769.4166655735537 126.12339966567356L780.1995122649454 126.12339966567356C781.1995122649454 126.12339966567356 782.1995122649454 127.12339966567356 782.1995122649454 128.12339966567356L782.1995122649454 227.99619938278195C782.1995122649454 228.99619938278195 781.1995122649454 229.99619938278195 780.1995122649454 229.99619938278195L769.4166655735537 229.99619938278195C768.4166655735537 229.99619938278195 767.4166655735537 228.99619938278195 767.4166655735537 227.99619938278195C767.4166655735537 227.99619938278195 767.4166655735537 227.99619938278195 767.4166655735537 227.99619938278195 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 767.4166655735537 227.99619938278195 L 767.4166655735537 128.12339966567356 C 767.4166655735537 127.12339966567356 768.4166655735537 126.12339966567356 769.4166655735537 126.12339966567356 L 780.1995122649454 126.12339966567356 C 781.1995122649454 126.12339966567356 782.1995122649454 127.12339966567356 782.1995122649454 128.12339966567356 L 782.1995122649454 227.99619938278195 C 782.1995122649454 228.99619938278195 781.1995122649454 229.99619938278195 780.1995122649454 229.99619938278195 L 769.4166655735537 229.99619938278195 C 768.4166655735537 229.99619938278195 767.4166655735537 228.99619938278195 767.4166655735537 227.99619938278195 Z " pathFrom="M 767.4166655735537 229.99619938278195 L 767.4166655735537 229.99619938278195 L 782.1995122649454 229.99619938278195 L 782.1995122649454 229.99619938278195 L 782.1995122649454 229.99619938278195 L 782.1995122649454 229.99619938278195 L 782.1995122649454 229.99619938278195 L 767.4166655735537 229.99619938278195 Z" cy="125.12239966567356" cx="840.0070953130723" j="10" val="55" barHeight="105.87279971710839" barWidth="16.782846691391686"></path><g id="SvgjsG1215" class="apexcharts-bar-goals-markers"><g id="SvgjsG1217" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1219" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1221" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1223" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1225" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1227" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1229" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1231" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1233" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1235" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1237" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g></g><g id="SvgjsG1216" class="apexcharts-bar-shadows apexcharts-hidden-element-shown"></g></g><g id="SvgjsG1239" class="apexcharts-series" rel="2" seriesName="OutxPatient" data:realIndex="1"><path id="SvgjsPath1244" d="M38.2952148697593 227.99619938278195L38.2952148697593 87.69923977368671C38.2952148697593 86.69923977368671 39.2952148697593 85.69923977368671 40.2952148697593 85.69923977368671L51.07806156115099 85.69923977368671C52.07806156115099 85.69923977368671 53.07806156115099 86.69923977368671 53.07806156115099 87.69923977368671L53.07806156115099 227.99619938278195C53.07806156115099 228.99619938278195 52.07806156115099 229.99619938278195 51.07806156115099 229.99619938278195L40.2952148697593 229.99619938278195C39.2952148697593 229.99619938278195 38.2952148697593 228.99619938278195 38.2952148697593 227.99619938278195C38.2952148697593 227.99619938278195 38.2952148697593 227.99619938278195 38.2952148697593 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 38.2952148697593 227.99619938278195 L 38.2952148697593 87.69923977368671 C 38.2952148697593 86.69923977368671 39.2952148697593 85.69923977368671 40.2952148697593 85.69923977368671 L 51.07806156115099 85.69923977368671 C 52.07806156115099 85.69923977368671 53.07806156115099 86.69923977368671 53.07806156115099 87.69923977368671 L 53.07806156115099 227.99619938278195 C 53.07806156115099 228.99619938278195 52.07806156115099 229.99619938278195 51.07806156115099 229.99619938278195 L 40.2952148697593 229.99619938278195 C 39.2952148697593 229.99619938278195 38.2952148697593 228.99619938278195 38.2952148697593 227.99619938278195 Z " pathFrom="M 38.2952148697593 229.99619938278195 L 38.2952148697593 229.99619938278195 L 53.07806156115099 229.99619938278195 L 53.07806156115099 229.99619938278195 L 53.07806156115099 229.99619938278195 L 53.07806156115099 229.99619938278195 L 53.07806156115099 229.99619938278195 L 38.2952148697593 229.99619938278195 Z" cy="84.69823977368671" cx="110.88564460927789" j="0" val="76" barHeight="146.29695960909524" barWidth="16.782846691391686"></path><path id="SvgjsPath1246" d="M112.88564460927789 227.99619938278195L112.88564460927789 70.37459981997807C112.88564460927789 69.37459981997807 113.88564460927789 68.37459981997807 114.88564460927789 68.37459981997807L125.66849130066959 68.37459981997807C126.66849130066959 68.37459981997807 127.66849130066959 69.37459981997807 127.66849130066959 70.37459981997807L127.66849130066959 227.99619938278195C127.66849130066959 228.99619938278195 126.66849130066959 229.99619938278195 125.66849130066959 229.99619938278195L114.88564460927789 229.99619938278195C113.88564460927789 229.99619938278195 112.88564460927789 228.99619938278195 112.88564460927789 227.99619938278195C112.88564460927789 227.99619938278195 112.88564460927789 227.99619938278195 112.88564460927789 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 112.88564460927789 227.99619938278195 L 112.88564460927789 70.37459981997807 C 112.88564460927789 69.37459981997807 113.88564460927789 68.37459981997807 114.88564460927789 68.37459981997807 L 125.66849130066959 68.37459981997807 C 126.66849130066959 68.37459981997807 127.66849130066959 69.37459981997807 127.66849130066959 70.37459981997807 L 127.66849130066959 227.99619938278195 C 127.66849130066959 228.99619938278195 126.66849130066959 229.99619938278195 125.66849130066959 229.99619938278195 L 114.88564460927789 229.99619938278195 C 113.88564460927789 229.99619938278195 112.88564460927789 228.99619938278195 112.88564460927789 227.99619938278195 Z " pathFrom="M 112.88564460927789 229.99619938278195 L 112.88564460927789 229.99619938278195 L 127.66849130066959 229.99619938278195 L 127.66849130066959 229.99619938278195 L 127.66849130066959 229.99619938278195 L 127.66849130066959 229.99619938278195 L 127.66849130066959 229.99619938278195 L 112.88564460927789 229.99619938278195 Z" cy="67.37359981997807" cx="185.4760743487965" j="1" val="85" barHeight="163.62159956280388" barWidth="16.782846691391686"></path><path id="SvgjsPath1248" d="M187.4760743487965 227.99619938278195L187.4760743487965 39.57523990227381C187.4760743487965 38.57523990227381 188.4760743487965 37.57523990227381 189.4760743487965 37.57523990227381L200.25892104018817 37.57523990227381C201.25892104018817 37.57523990227381 202.25892104018817 38.57523990227381 202.25892104018817 39.57523990227381L202.25892104018817 227.99619938278195C202.25892104018817 228.99619938278195 201.25892104018817 229.99619938278195 200.25892104018817 229.99619938278195L189.4760743487965 229.99619938278195C188.4760743487965 229.99619938278195 187.4760743487965 228.99619938278195 187.4760743487965 227.99619938278195C187.4760743487965 227.99619938278195 187.4760743487965 227.99619938278195 187.4760743487965 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 187.4760743487965 227.99619938278195 L 187.4760743487965 39.5752399022738 C 187.4760743487965 38.5752399022738 188.4760743487965 37.5752399022738 189.4760743487965 37.5752399022738 L 200.25892104018817 37.5752399022738 C 201.25892104018817 37.5752399022738 202.25892104018817 38.5752399022738 202.25892104018817 39.5752399022738 L 202.25892104018817 227.99619938278195 C 202.25892104018817 228.99619938278195 201.25892104018817 229.99619938278195 200.25892104018817 229.99619938278195 L 189.4760743487965 229.99619938278195 C 188.4760743487965 229.99619938278195 187.4760743487965 228.99619938278195 187.4760743487965 227.99619938278195 Z " pathFrom="M 187.4760743487965 229.99619938278195 L 187.4760743487965 229.99619938278195 L 202.25892104018817 229.99619938278195 L 202.25892104018817 229.99619938278195 L 202.25892104018817 229.99619938278195 L 202.25892104018817 229.99619938278195 L 202.25892104018817 229.99619938278195 L 187.4760743487965 229.99619938278195 Z" cy="36.5742399022738" cx="260.06650408831507" j="2" val="101" barHeight="194.42095948050815" barWidth="16.782846691391686"></path><path id="SvgjsPath1250" d="M262.06650408831507 227.99619938278195L262.06650408831507 45.350119886843345C262.06650408831507 44.350119886843345 263.06650408831507 43.350119886843345 264.06650408831507 43.350119886843345L274.84935077970675 43.350119886843345C275.84935077970675 43.350119886843345 276.84935077970675 44.350119886843345 276.84935077970675 45.350119886843345L276.84935077970675 227.99619938278195C276.84935077970675 228.99619938278195 275.84935077970675 229.99619938278195 274.84935077970675 229.99619938278195L264.06650408831507 229.99619938278195C263.06650408831507 229.99619938278195 262.06650408831507 228.99619938278195 262.06650408831507 227.99619938278195C262.06650408831507 227.99619938278195 262.06650408831507 227.99619938278195 262.06650408831507 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 262.06650408831507 227.99619938278195 L 262.06650408831507 45.35011988684334 C 262.06650408831507 44.35011988684334 263.06650408831507 43.35011988684334 264.06650408831507 43.35011988684334 L 274.84935077970675 43.35011988684334 C 275.84935077970675 43.35011988684334 276.84935077970675 44.35011988684334 276.84935077970675 45.35011988684334 L 276.84935077970675 227.99619938278195 C 276.84935077970675 228.99619938278195 275.84935077970675 229.99619938278195 274.84935077970675 229.99619938278195 L 264.06650408831507 229.99619938278195 C 263.06650408831507 229.99619938278195 262.06650408831507 228.99619938278195 262.06650408831507 227.99619938278195 Z " pathFrom="M 262.06650408831507 229.99619938278195 L 262.06650408831507 229.99619938278195 L 276.84935077970675 229.99619938278195 L 276.84935077970675 229.99619938278195 L 276.84935077970675 229.99619938278195 L 276.84935077970675 229.99619938278195 L 276.84935077970675 229.99619938278195 L 262.06650408831507 229.99619938278195 Z" cy="42.34911988684334" cx="334.65693382783365" j="3" val="98" barHeight="188.6460794959386" barWidth="16.782846691391686"></path><path id="SvgjsPath1252" d="M336.65693382783365 227.99619938278195L336.65693382783365 66.52467983026503C336.65693382783365 65.52467983026503 337.65693382783365 64.52467983026503 338.65693382783365 64.52467983026503L349.43978051922534 64.52467983026503C350.43978051922534 64.52467983026503 351.43978051922534 65.52467983026503 351.43978051922534 66.52467983026503L351.43978051922534 227.99619938278195C351.43978051922534 228.99619938278195 350.43978051922534 229.99619938278195 349.43978051922534 229.99619938278195L338.65693382783365 229.99619938278195C337.65693382783365 229.99619938278195 336.65693382783365 228.99619938278195 336.65693382783365 227.99619938278195C336.65693382783365 227.99619938278195 336.65693382783365 227.99619938278195 336.65693382783365 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 336.65693382783365 227.99619938278195 L 336.65693382783365 66.52467983026503 C 336.65693382783365 65.52467983026503 337.65693382783365 64.52467983026503 338.65693382783365 64.52467983026503 L 349.43978051922534 64.52467983026503 C 350.43978051922534 64.52467983026503 351.43978051922534 65.52467983026503 351.43978051922534 66.52467983026503 L 351.43978051922534 227.99619938278195 C 351.43978051922534 228.99619938278195 350.43978051922534 229.99619938278195 349.43978051922534 229.99619938278195 L 338.65693382783365 229.99619938278195 C 337.65693382783365 229.99619938278195 336.65693382783365 228.99619938278195 336.65693382783365 227.99619938278195 Z " pathFrom="M 336.65693382783365 229.99619938278195 L 336.65693382783365 229.99619938278195 L 351.43978051922534 229.99619938278195 L 351.43978051922534 229.99619938278195 L 351.43978051922534 229.99619938278195 L 351.43978051922534 229.99619938278195 L 351.43978051922534 229.99619938278195 L 336.65693382783365 229.99619938278195 Z" cy="63.523679830265024" cx="409.24736356735224" j="4" val="87" barHeight="167.47151955251692" barWidth="16.782846691391686"></path><path id="SvgjsPath1254" d="M411.24736356735224 227.99619938278195L411.24736356735224 31.87539992284775C411.24736356735224 30.87539992284775 412.24736356735224 29.87539992284775 413.24736356735224 29.87539992284775L424.0302102587439 29.87539992284775C425.0302102587439 29.87539992284775 426.0302102587439 30.87539992284775 426.0302102587439 31.87539992284775L426.0302102587439 227.99619938278195C426.0302102587439 228.99619938278195 425.0302102587439 229.99619938278195 424.0302102587439 229.99619938278195L413.24736356735224 229.99619938278195C412.24736356735224 229.99619938278195 411.24736356735224 228.99619938278195 411.24736356735224 227.99619938278195C411.24736356735224 227.99619938278195 411.24736356735224 227.99619938278195 411.24736356735224 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 411.24736356735224 227.99619938278195 L 411.24736356735224 31.875399922847745 C 411.24736356735224 30.875399922847745 412.24736356735224 29.875399922847745 413.24736356735224 29.875399922847745 L 424.0302102587439 29.875399922847745 C 425.0302102587439 29.875399922847745 426.0302102587439 30.875399922847745 426.0302102587439 31.875399922847745 L 426.0302102587439 227.99619938278195 C 426.0302102587439 228.99619938278195 425.0302102587439 229.99619938278195 424.0302102587439 229.99619938278195 L 413.24736356735224 229.99619938278195 C 412.24736356735224 229.99619938278195 411.24736356735224 228.99619938278195 411.24736356735224 227.99619938278195 Z " pathFrom="M 411.24736356735224 229.99619938278195 L 411.24736356735224 229.99619938278195 L 426.0302102587439 229.99619938278195 L 426.0302102587439 229.99619938278195 L 426.0302102587439 229.99619938278195 L 426.0302102587439 229.99619938278195 L 426.0302102587439 229.99619938278195 L 411.24736356735224 229.99619938278195 Z" cy="28.874399922847743" cx="483.8377933068708" j="5" val="105" barHeight="202.1207994599342" barWidth="16.782846691391686"></path><path id="SvgjsPath1256" d="M485.8377933068708 227.99619938278195L485.8377933068708 58.82483985083897C485.8377933068708 57.82483985083897 486.8377933068708 56.82483985083897 487.8377933068708 56.82483985083897L498.6206399982625 56.82483985083897C499.6206399982625 56.82483985083897 500.6206399982625 57.82483985083897 500.6206399982625 58.82483985083897L500.6206399982625 227.99619938278195C500.6206399982625 228.99619938278195 499.6206399982625 229.99619938278195 498.6206399982625 229.99619938278195L487.8377933068708 229.99619938278195C486.8377933068708 229.99619938278195 485.8377933068708 228.99619938278195 485.8377933068708 227.99619938278195C485.8377933068708 227.99619938278195 485.8377933068708 227.99619938278195 485.8377933068708 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 485.8377933068708 227.99619938278195 L 485.8377933068708 58.82483985083896 C 485.8377933068708 57.82483985083896 486.8377933068708 56.82483985083896 487.8377933068708 56.82483985083896 L 498.6206399982625 56.82483985083896 C 499.6206399982625 56.82483985083896 500.6206399982625 57.82483985083896 500.6206399982625 58.82483985083896 L 500.6206399982625 227.99619938278195 C 500.6206399982625 228.99619938278195 499.6206399982625 229.99619938278195 498.6206399982625 229.99619938278195 L 487.8377933068708 229.99619938278195 C 486.8377933068708 229.99619938278195 485.8377933068708 228.99619938278195 485.8377933068708 227.99619938278195 Z " pathFrom="M 485.8377933068708 229.99619938278195 L 485.8377933068708 229.99619938278195 L 500.6206399982625 229.99619938278195 L 500.6206399982625 229.99619938278195 L 500.6206399982625 229.99619938278195 L 500.6206399982625 229.99619938278195 L 500.6206399982625 229.99619938278195 L 485.8377933068708 229.99619938278195 Z" cy="55.823839850838965" cx="558.4282230463895" j="6" val="91" barHeight="175.17135953194298" barWidth="16.782846691391686"></path><path id="SvgjsPath1258" d="M560.4282230463895 227.99619938278195L560.4282230463895 14.55075996913908C560.4282230463895 13.55075996913908 561.4282230463895 12.55075996913908 562.4282230463895 12.55075996913908L573.2110697377811 12.55075996913908C574.2110697377811 12.55075996913908 575.2110697377811 13.55075996913908 575.2110697377811 14.55075996913908L575.2110697377811 227.99619938278195C575.2110697377811 228.99619938278195 574.2110697377811 229.99619938278195 573.2110697377811 229.99619938278195L562.4282230463895 229.99619938278195C561.4282230463895 229.99619938278195 560.4282230463895 228.99619938278195 560.4282230463895 227.99619938278195C560.4282230463895 227.99619938278195 560.4282230463895 227.99619938278195 560.4282230463895 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 560.4282230463895 227.99619938278195 L 560.4282230463895 14.550759969139074 C 560.4282230463895 13.550759969139074 561.4282230463895 12.550759969139074 562.4282230463895 12.550759969139074 L 573.2110697377811 12.550759969139074 C 574.2110697377811 12.550759969139074 575.2110697377811 13.550759969139074 575.2110697377811 14.550759969139074 L 575.2110697377811 227.99619938278195 C 575.2110697377811 228.99619938278195 574.2110697377811 229.99619938278195 573.2110697377811 229.99619938278195 L 562.4282230463895 229.99619938278195 C 561.4282230463895 229.99619938278195 560.4282230463895 228.99619938278195 560.4282230463895 227.99619938278195 Z " pathFrom="M 560.4282230463895 229.99619938278195 L 560.4282230463895 229.99619938278195 L 575.2110697377811 229.99619938278195 L 575.2110697377811 229.99619938278195 L 575.2110697377811 229.99619938278195 L 575.2110697377811 229.99619938278195 L 575.2110697377811 229.99619938278195 L 560.4282230463895 229.99619938278195 Z" cy="11.549759969139075" cx="633.0186527859081" j="7" val="114" barHeight="219.44543941364287" barWidth="16.782846691391686"></path><path id="SvgjsPath1260" d="M635.0186527859081 227.99619938278195L635.0186527859081 53.049959866269404C635.0186527859081 52.049959866269404 636.0186527859081 51.049959866269404 637.0186527859081 51.049959866269404L647.8014994772998 51.049959866269404C648.8014994772998 51.049959866269404 649.8014994772998 52.049959866269404 649.8014994772998 53.049959866269404L649.8014994772998 227.99619938278195C649.8014994772998 228.99619938278195 648.8014994772998 229.99619938278195 647.8014994772998 229.99619938278195L637.0186527859081 229.99619938278195C636.0186527859081 229.99619938278195 635.0186527859081 228.99619938278195 635.0186527859081 227.99619938278195C635.0186527859081 227.99619938278195 635.0186527859081 227.99619938278195 635.0186527859081 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 635.0186527859081 227.99619938278195 L 635.0186527859081 53.0499598662694 C 635.0186527859081 52.0499598662694 636.0186527859081 51.0499598662694 637.0186527859081 51.0499598662694 L 647.8014994772998 51.0499598662694 C 648.8014994772998 51.0499598662694 649.8014994772998 52.0499598662694 649.8014994772998 53.0499598662694 L 649.8014994772998 227.99619938278195 C 649.8014994772998 228.99619938278195 648.8014994772998 229.99619938278195 647.8014994772998 229.99619938278195 L 637.0186527859081 229.99619938278195 C 636.0186527859081 229.99619938278195 635.0186527859081 228.99619938278195 635.0186527859081 227.99619938278195 Z " pathFrom="M 635.0186527859081 229.99619938278195 L 635.0186527859081 229.99619938278195 L 649.8014994772998 229.99619938278195 L 649.8014994772998 229.99619938278195 L 649.8014994772998 229.99619938278195 L 649.8014994772998 229.99619938278195 L 649.8014994772998 229.99619938278195 L 635.0186527859081 229.99619938278195 Z" cy="50.0489598662694" cx="707.6090825254267" j="8" val="94" barHeight="180.94623951651255" barWidth="16.782846691391686"></path><path id="SvgjsPath1262" d="M709.6090825254267 227.99619938278195L709.6090825254267 70.37459981997807C709.6090825254267 69.37459981997807 710.6090825254267 68.37459981997807 711.6090825254267 68.37459981997807L722.3919292168184 68.37459981997807C723.3919292168184 68.37459981997807 724.3919292168184 69.37459981997807 724.3919292168184 70.37459981997807L724.3919292168184 227.99619938278195C724.3919292168184 228.99619938278195 723.3919292168184 229.99619938278195 722.3919292168184 229.99619938278195L711.6090825254267 229.99619938278195C710.6090825254267 229.99619938278195 709.6090825254267 228.99619938278195 709.6090825254267 227.99619938278195C709.6090825254267 227.99619938278195 709.6090825254267 227.99619938278195 709.6090825254267 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 709.6090825254267 227.99619938278195 L 709.6090825254267 70.37459981997807 C 709.6090825254267 69.37459981997807 710.6090825254267 68.37459981997807 711.6090825254267 68.37459981997807 L 722.3919292168184 68.37459981997807 C 723.3919292168184 68.37459981997807 724.3919292168184 69.37459981997807 724.3919292168184 70.37459981997807 L 724.3919292168184 227.99619938278195 C 724.3919292168184 228.99619938278195 723.3919292168184 229.99619938278195 722.3919292168184 229.99619938278195 L 711.6090825254267 229.99619938278195 C 710.6090825254267 229.99619938278195 709.6090825254267 228.99619938278195 709.6090825254267 227.99619938278195 Z " pathFrom="M 709.6090825254267 229.99619938278195 L 709.6090825254267 229.99619938278195 L 724.3919292168184 229.99619938278195 L 724.3919292168184 229.99619938278195 L 724.3919292168184 229.99619938278195 L 724.3919292168184 229.99619938278195 L 724.3919292168184 229.99619938278195 L 709.6090825254267 229.99619938278195 Z" cy="67.37359981997807" cx="782.1995122649454" j="9" val="85" barHeight="163.62159956280388" barWidth="16.782846691391686"></path><path id="SvgjsPath1264" d="M784.1995122649454 227.99619938278195L784.1995122649454 39.57523990227381C784.1995122649454 38.57523990227381 785.1995122649454 37.57523990227381 786.1995122649454 37.57523990227381L796.9823589563371 37.57523990227381C797.9823589563371 37.57523990227381 798.9823589563371 38.57523990227381 798.9823589563371 39.57523990227381L798.9823589563371 227.99619938278195C798.9823589563371 228.99619938278195 797.9823589563371 229.99619938278195 796.9823589563371 229.99619938278195L786.1995122649454 229.99619938278195C785.1995122649454 229.99619938278195 784.1995122649454 228.99619938278195 784.1995122649454 227.99619938278195C784.1995122649454 227.99619938278195 784.1995122649454 227.99619938278195 784.1995122649454 227.99619938278195 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMasku936ojzh)" pathTo="M 784.1995122649454 227.99619938278195 L 784.1995122649454 39.5752399022738 C 784.1995122649454 38.5752399022738 785.1995122649454 37.5752399022738 786.1995122649454 37.5752399022738 L 796.9823589563371 37.5752399022738 C 797.9823589563371 37.5752399022738 798.9823589563371 38.5752399022738 798.9823589563371 39.5752399022738 L 798.9823589563371 227.99619938278195 C 798.9823589563371 228.99619938278195 797.9823589563371 229.99619938278195 796.9823589563371 229.99619938278195 L 786.1995122649454 229.99619938278195 C 785.1995122649454 229.99619938278195 784.1995122649454 228.99619938278195 784.1995122649454 227.99619938278195 Z " pathFrom="M 784.1995122649454 229.99619938278195 L 784.1995122649454 229.99619938278195 L 798.9823589563371 229.99619938278195 L 798.9823589563371 229.99619938278195 L 798.9823589563371 229.99619938278195 L 798.9823589563371 229.99619938278195 L 798.9823589563371 229.99619938278195 L 784.1995122649454 229.99619938278195 Z" cy="36.5742399022738" cx="856.789942004464" j="10" val="101" barHeight="194.42095948050815" barWidth="16.782846691391686"></path><g id="SvgjsG1241" class="apexcharts-bar-goals-markers"><g id="SvgjsG1243" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1245" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1247" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1249" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1251" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1253" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1255" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1257" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1259" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1261" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g><g id="SvgjsG1263" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMasku936ojzh)"></g></g><g id="SvgjsG1242" class="apexcharts-bar-shadows apexcharts-hidden-element-shown"></g></g><g id="SvgjsG1214" class="apexcharts-datalabels apexcharts-hidden-element-shown" data:realIndex="0"></g><g id="SvgjsG1240" class="apexcharts-datalabels apexcharts-hidden-element-shown" data:realIndex="1"></g></g><line id="SvgjsLine1278" x1="0" y1="0" x2="820.4947271347046" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1279" x1="0" y1="0" x2="820.4947271347046" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g id="SvgjsG1280" class="apexcharts-xaxis" transform="translate(0, 0)"><g id="SvgjsG1281" class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"><text id="SvgjsText1283" font-family="Helvetica, Arial, sans-serif" x="37.2952148697593" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1284">Feb</tspan><title>Feb</title></text><text id="SvgjsText1286" font-family="Helvetica, Arial, sans-serif" x="111.8856446092779" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1287">Mar</tspan><title>Mar</title></text><text id="SvgjsText1289" font-family="Helvetica, Arial, sans-serif" x="186.47607434879652" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1290">Apr</tspan><title>Apr</title></text><text id="SvgjsText1292" font-family="Helvetica, Arial, sans-serif" x="261.06650408831507" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1293">May</tspan><title>May</title></text><text id="SvgjsText1295" font-family="Helvetica, Arial, sans-serif" x="335.65693382783365" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1296">Jun</tspan><title>Jun</title></text><text id="SvgjsText1298" font-family="Helvetica, Arial, sans-serif" x="410.24736356735224" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1299">Jul</tspan><title>Jul</title></text><text id="SvgjsText1301" font-family="Helvetica, Arial, sans-serif" x="484.8377933068708" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1302">Aug</tspan><title>Aug</title></text><text id="SvgjsText1304" font-family="Helvetica, Arial, sans-serif" x="559.4282230463895" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1305">Sep</tspan><title>Sep</title></text><text id="SvgjsText1307" font-family="Helvetica, Arial, sans-serif" x="634.0186527859081" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1308">Oct</tspan><title>Oct</title></text><text id="SvgjsText1310" font-family="Helvetica, Arial, sans-serif" x="708.6090825254267" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1311">Nov</tspan><title>Nov</title></text><text id="SvgjsText1313" font-family="Helvetica, Arial, sans-serif" x="783.1995122649454" y="258.99519938278195" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1314">Dec</tspan><title>Dec</title></text></g></g><g id="SvgjsG1338" class="apexcharts-yaxis-annotations apexcharts-hidden-element-shown"></g><g id="SvgjsG1339" class="apexcharts-xaxis-annotations apexcharts-hidden-element-shown"></g><g id="SvgjsG1340" class="apexcharts-point-annotations apexcharts-hidden-element-shown"></g></g></svg><div class="apexcharts-tooltip apexcharts-theme-light"><div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1;"><span class="apexcharts-tooltip-marker" style="background-color: var(--primary-color);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-1" style="order: 2;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(94, 186, 0);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light"><div class="apexcharts-yaxistooltip-text"></div></div></div></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-12 col-md-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between allign-items-center">
                                    <h3 class="card-title">Patient Visit By Department</h3>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="d-flex align-items-center btn btn-sm bg-primary-transparent fw-bold" data-bs-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true">
                                            Weekly<i class="fe fe-chevron-down fw-semibold mx-1"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end" role="menu" data-popper-placement="bottom-end">
                                            <li><a class="dropdown-item" href="javascript:void(0);">Daily</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">Monthly</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div id="visit-by-departments" class="chartsh" style="min-height: 253px;">
                                        
            <div id="apexchartssa6u9m7b" class="apexcharts-canvas apexchartssa6u9m7b apexcharts-theme-" style="width: 290px; height: 253px;"><svg id="SvgjsSvg1161" width="290" height="253" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="290" height="253"><div class="apexcharts-legend" xmlns="http://www.w3.org/1999/xhtml"></div><style type="text/css">
      .apexcharts-flip-y {
        transform: scaleY(-1) translateY(-100%);
        transform-origin: top;
        transform-box: fill-box;
      }
      .apexcharts-flip-x {
        transform: scaleX(-1);
        transform-origin: center;
        transform-box: fill-box;
      }
      .apexcharts-legend {
        display: flex;
        overflow: auto;
        padding: 0 10px;
      }
      .apexcharts-legend.apx-legend-position-bottom, .apexcharts-legend.apx-legend-position-top {
        flex-wrap: wrap
      }
      .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        flex-direction: column;
        bottom: 0;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-left, .apexcharts-legend.apx-legend-position-top.apexcharts-align-left, .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        justify-content: flex-start;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center, .apexcharts-legend.apx-legend-position-top.apexcharts-align-center {
        justify-content: center;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-right, .apexcharts-legend.apx-legend-position-top.apexcharts-align-right {
        justify-content: flex-end;
      }
      .apexcharts-legend-series {
        cursor: pointer;
        line-height: normal;
        display: flex;
        align-items: center;
      }
      .apexcharts-legend-text {
        position: relative;
        font-size: 14px;
      }
      .apexcharts-legend-text *, .apexcharts-legend-marker * {
        pointer-events: none;
      }
      .apexcharts-legend-marker {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin-right: 1px;
      }

      .apexcharts-legend-series.apexcharts-no-click {
        cursor: auto;
      }
      .apexcharts-legend .apexcharts-hidden-zero-series, .apexcharts-legend .apexcharts-hidden-null-series {
        display: none !important;
      }
      .apexcharts-inactive-legend {
        opacity: 0.45;
      }</style></foreignObject><g id="SvgjsG1163" class="apexcharts-inner apexcharts-graphical" transform="translate(20, 0)"><defs id="SvgjsDefs1162"><clipPath id="gridRectMasksa6u9m7b"><rect id="SvgjsRect1164" width="250" height="250" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMasksa6u9m7b"><rect id="SvgjsRect1165" width="256" height="256" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMasksa6u9m7b"><rect id="SvgjsRect1166" width="250" height="250" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMasksa6u9m7b"></clipPath><clipPath id="nonForecastMasksa6u9m7b"></clipPath></defs><g id="SvgjsG1169" class="apexcharts-radialbar"><g id="SvgjsG1170"><g id="SvgjsG1171" class="apexcharts-tracks"><g id="SvgjsG1172" class="apexcharts-radialbar-track apexcharts-track" rel="1"><path id="apexcharts-radialbarTrack-0" d="M 125 32.63780487804877 A 92.36219512195123 92.36219512195123 0 1 1 124.98387975598935 32.637806284805436 " fill="none" fill-opacity="1" stroke="rgba(0, 0, 0, 0.05)" stroke-opacity="0.5" stroke-linecap="round" stroke-width="12.020902439024391" stroke-dasharray="0" class="apexcharts-radialbar-area" data:pathOrig="M 125 32.63780487804877 A 92.36219512195123 92.36219512195123 0 1 1 124.98387975598935 32.637806284805436 "></path></g><g id="SvgjsG1174" class="apexcharts-radialbar-track apexcharts-track" rel="2"><path id="apexcharts-radialbarTrack-1" d="M 125 50.030487804878035 A 74.96951219512196 74.96951219512196 0 1 1 124.98691535180222 50.030488946728994 " fill="none" fill-opacity="1" stroke="rgba(0, 0, 0, 0.05)" stroke-opacity="0.5" stroke-linecap="round" stroke-width="12.020902439024391" stroke-dasharray="0" class="apexcharts-radialbar-area" data:pathOrig="M 125 50.030487804878035 A 74.96951219512196 74.96951219512196 0 1 1 124.98691535180222 50.030488946728994 "></path></g></g><g id="SvgjsG1176"><g id="SvgjsG1180" class="apexcharts-series apexcharts-radial-series" seriesName="Cardiology" rel="1" data:realIndex="0"><path id="SvgjsPath1181" d="M 125 32.63780487804877 A 92.36219512195123 92.36219512195123 0 1 1 96.45851206954221 212.84166753005616 " fill="none" fill-opacity="0.85" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="round" stroke-width="12.39268292682927" stroke-dasharray="0" class="apexcharts-radialbar-area apexcharts-radialbar-slice-0" data:angle="198" data:value="55" index="0" j="0" data:pathOrig="M 125 32.63780487804877 A 92.36219512195123 92.36219512195123 0 1 1 96.45851206954221 212.84166753005616 "></path></g><g id="SvgjsG1182" class="apexcharts-series apexcharts-radial-series" seriesName="Dermatology" rel="2" data:realIndex="1"><path id="SvgjsPath1183" d="M 125 50.030487804878035 A 74.96951219512196 74.96951219512196 0 1 1 51.407888899457134 110.69514269417915 " fill="none" fill-opacity="0.85" stroke="rgba(94,186,0,0.85)" stroke-opacity="1" stroke-linecap="round" stroke-width="12.39268292682927" stroke-dasharray="0" class="apexcharts-radialbar-area apexcharts-radialbar-slice-1" data:angle="281" data:value="78" index="0" j="1" data:pathOrig="M 125 50.030487804878035 A 74.96951219512196 74.96951219512196 0 1 1 51.407888899457134 110.69514269417915 "></path></g><circle id="SvgjsCircle1177" r="63.95906097560976" cx="125" cy="125" class="apexcharts-radialbar-hollow" fill="transparent"></circle><g id="SvgjsG1167" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)" style="opacity: 1;"><text id="SvgjsText1178" font-family="Helvetica, Arial, sans-serif" x="125" y="125" text-anchor="middle" dominant-baseline="auto" font-size="16px" font-weight="600" fill="#0f4069" class="apexcharts-text apexcharts-datalabel-label" style="font-family: Helvetica, Arial, sans-serif;">Total Visits</text><text id="SvgjsText1179" font-family="Helvetica, Arial, sans-serif" x="125" y="157" text-anchor="middle" dominant-baseline="auto" font-size="16px" font-weight="400" fill="#0f4069" class="apexcharts-text apexcharts-datalabel-value" style="font-family: Helvetica, Arial, sans-serif;">249</text></g></g></g></g><line id="SvgjsLine1184" x1="0" y1="0" x2="250" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1185" x1="0" y1="0" x2="250" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line></g><g id="SvgjsG1168" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g></svg></div></div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex justify-content-evenly align-items-center">
                                        <div>
                                            <h6 class="text-dark mb-1 fw-semibold"><span class="legend bg-primary"></span>Cardiology</h6>
                                            <p class="mb-0 ms-3">45%</p>
                                        </div>
                                        <div>
                                            <h6 class="text-dark mb-1 fw-semibold"><span class="legend bg-secondary"></span>Dermatology</h6>
                                            <p class="mb-0 ms-3">30%</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-2 -->

                    <!-- Start::row-3 -->
                    <div class="row">
                        <div class="col-xxl-5 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between allign-items-center">
                                    <h3 class="card-title">Department Overview</h3>
                                    <button type="button" class="btn btn-sm bg-primary-transparent fw-bold">
                                        View all
                                    </button>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table border-0 mb-0 text-nowrap">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="border-top-0 border-bottom bg-light text-dark fw-semibold px-4 w-3">Daignosis Name</th>
                                                    <th class="border-top-0 border-bottom bg-light text-dark fw-semibold text-center">Patients</th>
                                                    <th class="border-top-0 border-bottom bg-light text-dark fw-semibold text-center">cost</th>
                                                    <th class="border-top-0 border-bottom bg-light text-dark fw-semibold pe-4 text-end">Avg.days admited</th>
                                                </tr>
                                            </thead>
                                            <tbody class="text-dark">
                                                <tr class="border-bottom p-2">
                                                    <td class="d-flex align-items-center border-bottom-0">
                                                        <div>
                                                            <span class="me-2 p-1"><img src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/6.png" alt="img" class="avatar avatar-lg p-2 rounded-circle bg-orange-transparent cover-image p-1"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Dermitology</h6>
                                                        </div>
                                                    </td>
                                                    <td class="text-muted-dark text-center">
                                                        24
                                                    </td>
                                                    <td class="text-center">
                                                        <h6 class="mb-0 fw-semibold">$3254.24</h6>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress progress-animate progress-xs w-100 me-2" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-orange" style="width: 30%;"></div>
                                                            </div>
                                                            <span class="fw-semibold text-dark d-flex align-items-center">30%<i class="bi bi-arrow-up text-orange fs-12 fw-semibold"></i></span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="d-flex border-bottom-0">
                                                        <div>
                                                            <span class="me-2 p-1"><img src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/5.png" alt="img" class="avatar avatar-lg p-2 rounded-circle bg-success-transparent cover-image p-2"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Cardiology</h6>
                                                        </div>
                                                    </td>
                                                    <td class="text-muted-dark text-center">
                                                        26
                                                    </td>
                                                    <td class="text-center">
                                                        <h6 class="mb-0 fw-semibold">$3620.00</h6>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress progress-animate progress-xs w-100 me-2" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 50%;"></div>
                                                            </div>
                                                            <span class="fw-semibold text-dark d-flex align-items-center">50%<i class="bi bi-arrow-up text-success fs-12 fw-semibold"></i></span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="d-flex border-bottom-0">
                                                        <div>
                                                            <span class="me-2 p-1"><img src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/9.png" alt="img" class="avatar avatar-lg p-2 rounded-circle bg-pink-transparent cover-image p-2"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Oncology</h6>
                                                        </div>
                                                    </td>
                                                    <td class="text-muted-dark text-center">
                                                        35
                                                    </td>
                                                    <td class="text-center">
                                                        <h6 class="mb-0 fw-semibold">$2356.14</h6>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress progress-animate progress-xs w-100 me-2" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-pink" style="width: 40%;"></div>
                                                            </div>
                                                            <span class="fw-semibold text-dark d-flex align-items-center">40%<i class="bi bi-arrow-up text-pink fs-12 fw-semibold"></i></span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="d-flex border-bottom-0">
                                                        <div>
                                                            <span class="me-2 p-1"><img src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/8.png" alt="img" class="avatar avatar-lg p-2 rounded-circle bg-info-transparent cover-image p-1"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Nurology</h6>
                                                        </div>
                                                    </td>
                                                    <td class="text-muted-dark text-center">
                                                        42
                                                    </td>
                                                    <td class="text-center">
                                                        <h6 class="mb-0 fw-semibold">$4203.65</h6>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="progress progress-animate progress-xs w-100 me-2" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100">
                                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-info" style="width: 60%;"></div>
                                                            </div>
                                                            <span class="fw-semibold text-dark d-flex align-items-center">60%<i class="bi bi-arrow-up text-info fs-12 fw-semibold"></i></span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between allign-items-center border-bottom-0">
                                    <h3 class="card-title">Health Reports Document</h3>
                                    <button type="button" class="btn btn-sm bg-primary-transparent fw-bold">
                                        View all
                                    </button>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush ">
                                        <li class="list-group-item d-flex align-items-center list-padding-space">
                                            <img class="avatar rounded-circle bg-primary-transparent p-2 cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/7.png" alt="Image description">
                                            <div class="">
                                                <h6 class="fw-semibold text-dark mb-0">X-ray Result.pdf</h6>
                                                <span class="text-muted fs-10">1 MB</span>
                                            </div>
                                            <div class="ms-auto d-flex">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light me-2"><i class="fa fa-trash text-danger"></i></a>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light"><i class="fa fa-download text-success"></i></a>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex align-items-center list-padding-space">
                                            <img class="avatar rounded-circle bg-primary-transparent p-2 cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/7.png" alt="Image description">
                                            <div class="">
                                                <h6 class="fw-semibold text-dark mb-0">Heart Raise Report.pdf</h6>
                                                <span class="text-muted fs-10">5 MB</span>
                                            </div>
                                            <div class="ms-auto d-flex">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light me-2"><i class="fa fa-trash text-danger"></i></a>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light"><i class="fa fa-download text-success"></i></a>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex align-items-center list-padding-space">
                                            <img class="avatar rounded-circle bg-primary-transparent p-2 cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/7.png" alt="Image description">
                                            <div class="">
                                                <h6 class="fw-semibold text-dark mb-0">Blood Count Report.pdf</h6>
                                                <span class="text-muted fs-10">3 MB</span>
                                            </div>
                                            <div class="ms-auto d-flex">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light me-2"><i class="fa fa-trash text-danger"></i></a>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light"><i class="fa fa-download text-success"></i></a>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex align-items-center list-padding-space">
                                            <img class="avatar rounded-circle bg-primary-transparent p-2 cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/7.png" alt="Image description">
                                            <div class="">
                                                <h6 class="fw-semibold text-dark mb-0">Body Check Up Report.pdf</h6>
                                                <span class="text-muted fs-10">08 MB</span>
                                            </div>
                                            <div class="ms-auto d-flex">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light me-2"><i class="fa fa-trash text-danger"></i></a>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light"><i class="fa fa-download text-success"></i></a>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex align-items-center list-padding-space mb-1">
                                            <img class="avatar rounded-circle bg-primary-transparent p-2 cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/pngs/7.png" alt="Image description">
                                            <div class="">
                                                <h6 class="fw-semibold text-dark mb-0">Body Scan Report.pdf</h6>
                                                <span class="text-muted fs-10">10 MB</span>
                                            </div>
                                            <div class="ms-auto d-flex">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light me-2"><i class="fa fa-trash text-danger"></i></a>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light"><i class="fa fa-download text-success"></i></a>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between allign-items-center border-bottom-0 pb-2">
                                    <h3 class="card-title">Top Doctor's</h3>
                                    <button type="button" class="btn btn-sm bg-primary-transparent fw-bold">View all</button>
                                </div>
                                <div class="card-body p-0">
                                    <div class="list-group list-lg-group list-group-flush pt-3">
                                        <div class="list-group-item list-group-item-action list-padding-space">
                                            <div class="d-flex align-items-center">
                                                <img class="avatar rounded-circle me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/users/female/23.jpg" alt="Image description">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0 fw-semibold text-dark">
                                                            Dr.Query Wilson
                                                        </h6>
                                                        <span class="badge bg-success-transparent fw-semibold">available</span>
                                                    </div>
                                                    <p class="mb-0 text-muted fs-11">Orthopedic</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item list-group-item-action list-padding-space">
                                            <div class="d-flex align-items-center">
                                                <img class="avatar rounded-circle me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/32.jpg" alt="Image description">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0 fw-semibold text-dark">
                                                            Dr.Kevin North
                                                        </h6>
                                                        <span class="badge bg-danger-transparent fw-semibold">Unavailable</span>
                                                    </div>
                                                    <p class="mb-0 text-muted fs-11">Gynecology</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item list-group-item-action list-padding-space">
                                            <div class="d-flex align-items-center">
                                                <img class="avatar rounded-circle me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/33.jpg" alt="Image description">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0 fw-semibold text-dark">
                                                            Dr.Steven Fisher
                                                        </h6>
                                                        <span class="badge bg-success-transparent fw-semibold">available</span>
                                                    </div>
                                                    <p class="mb-0 text-muted fs-11">Psycotraphy</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item list-group-item-action list-padding-space">
                                            <div class="d-flex align-items-center">
                                                <img class="avatar rounded-circle me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/8.jpg" alt="Image description">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0 fw-semibold text-dark">
                                                            Dr.Jack Willion
                                                        </h6>
                                                        <span class="badge bg-danger-transparent fw-semibold">Unvailable</span>
                                                    </div>
                                                    <p class="mb-0 text-muted fs-11">Diagnostic</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item list-group-item-action list-padding-space">
                                            <div class="d-flex align-items-center">
                                                <img class="avatar rounded-circle me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/users/female/1.jpg" alt="Image description">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0 fw-semibold text-dark">
                                                            Dr.Joanne Taylor
                                                        </h6>
                                                        <span class="badge bg-success-transparent fw-semibold">available</span>
                                                    </div>
                                                    <p class="mb-0 text-muted fs-11">Orthopedic</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-3 -->

                    <!-- Start::row-4 -->
                    <div class="row">
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between allign-items-center">
                                    <h3 class="card-title">Upcoming Appoinments</h3>
                                    <div class="dropdown">
                                        <button type="button" class="d-flex align-items-center btn btn-sm bg-primary-transparent fw-bold" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            This week<i class="fe fe-chevron-down fw-semibold mx-1"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" role="menu" data-popper-placement="bottom-end">
                                            <li><a class="dropdown-item" href="javascript:void(0);">Last week</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">Monthly</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table border-0 mb-0 text-nowrap">
                                            <thead class="border-bottom">
                                                <tr>
                                                    <th class="bg-light border-top-0 text-dark fw-semibold px-4 w-3">Patient Name</th>
                                                    <th class="bg-light border-top-0 text-dark fw-semibold">Gender</th>
                                                    <th class="bg-light border-top-0 text-dark fw-semibold">Disease</th>
                                                    <th class="bg-light border-top-0 text-dark fw-semibold text-center">Date</th>
                                                    <th class="bg-light border-top-0 text-dark fw-semibold pe-4 text-end">Actions
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="text-dark">
                                                <tr class="border-bottom">
                                                    <td class="d-flex border-bottom-0">
                                                        <div>
                                                            <span class="avatar avatar-md mx-2"><img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/8.jpg" alt="img" class="rounded-circle cover-image"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Robertson</h6>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <h6 class="mb-0 fw-semibold">Male</h6>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info-transparent rounded-pill pt-1 fs-12">Jaundice</span>
                                                    </td>
                                                    <td class="fw-semibold text-center">
                                                        15 Jan 2021
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-outline-default text-dark fw-semibold">Cancel</a>
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-primary fw-semibold">Re-schedule</a>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="d-flex border-bottom-0">
                                                        <div>
                                                            <span class="avatar avatar-md mx-2"><img src="https://laravelui.spruko.com/sparic/build/assets/images/users/female/11.jpg" alt="img" class="rounded-circle cover-image"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Jenny Willson</h6>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <h6 class="mb-0 fw-semibold">Female</h6>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-purple-transparent rounded-pill pt-1 fs-12">Diabetes</span>
                                                    </td>
                                                    <td class="fw-semibold text-center">
                                                        05 Mar 2020
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-outline-default text-dark fw-semibold">Cancel</a>
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-primary fw-semibold">Re-schedule</a>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="d-flex border-bottom-0">
                                                        <div>
                                                            <span class="avatar avatar-md mx-2"><img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/13.jpg" alt="img" class="rounded-circle cover-image"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Steward</h6>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <h6 class="mb-0 fw-semibold">Male</h6>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success-transparent rounded-pill pt-1 fs-12">Bypass</span>
                                                    </td>
                                                    <td class="fw-semibold text-center">
                                                        20 Apr 2020
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-outline-default text-dark fw-semibold">Cancel</a>
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-primary fw-semibold">Re-schedule</a>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="d-flex border-bottom-0">
                                                        <div>
                                                            <span class="avatar avatar-md mx-2"><img src="https://laravelui.spruko.com/sparic/build/assets/images/users/male/5.jpg" alt="img" class="rounded-circle cover-image"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Ralph Edward</h6>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <h6 class="mb-0 fw-semibold">Male</h6>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-pink-transparent rounded-pill pt-1 fs-12">Jaundice</span>
                                                    </td>
                                                    <td class="fw-semibold text-center">
                                                        24 Jan 2022
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-outline-default text-dark fw-semibold">Cancel</a>
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-primary fw-semibold">Re-schedule</a>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="d-flex border-bottom-0">
                                                        <div>
                                                            <span class="avatar avatar-md mx-2"><img src="https://laravelui.spruko.com/sparic/build/assets/images/users/female/13.jpg" alt="img" class="rounded-circle cover-image"></span>
                                                        </div>
                                                        <div class="flex-1 my-auto">
                                                            <h6 class="mb-0 fw-semibold">Mira Edora</h6>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <h6 class="mb-0 fw-semibold">Female</h6>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning-transparent rounded-pill pt-1 fs-12">Diabetes</span>
                                                    </td>
                                                    <td class="fw-semibold text-center">
                                                        11 Dec 2021
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-outline-default text-dark fw-semibold">Cancel</a>
                                                        <a href="javascript:void(0);" class="btn btn-sm btn-primary fw-semibold">Re-schedule</a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between allign-items-center">
                                    <h3 class="card-title">Country Wise Donors</h3>
                                    <button type="button" class="btn btn-sm bg-primary-transparent fw-bold">
                                        View all
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div id="countrywise-donors" class="chartsh chart-dropshadow" style="min-height: 252px;"><div id="apexchartsdnuspp1s" class="apexcharts-canvas apexchartsdnuspp1s apexcharts-theme-" style="width: 565px; height: 237px;"><svg id="SvgjsSvg1001" width="565" height="237" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="565" height="237"><div class="apexcharts-legend" xmlns="http://www.w3.org/1999/xhtml" style="max-height: 118.5px;"></div><style type="text/css">
      .apexcharts-flip-y {
        transform: scaleY(-1) translateY(-100%);
        transform-origin: top;
        transform-box: fill-box;
      }
      .apexcharts-flip-x {
        transform: scaleX(-1);
        transform-origin: center;
        transform-box: fill-box;
      }
      .apexcharts-legend {
        display: flex;
        overflow: auto;
        padding: 0 10px;
      }
      .apexcharts-legend.apx-legend-position-bottom, .apexcharts-legend.apx-legend-position-top {
        flex-wrap: wrap
      }
      .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        flex-direction: column;
        bottom: 0;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-left, .apexcharts-legend.apx-legend-position-top.apexcharts-align-left, .apexcharts-legend.apx-legend-position-right, .apexcharts-legend.apx-legend-position-left {
        justify-content: flex-start;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-center, .apexcharts-legend.apx-legend-position-top.apexcharts-align-center {
        justify-content: center;
      }
      .apexcharts-legend.apx-legend-position-bottom.apexcharts-align-right, .apexcharts-legend.apx-legend-position-top.apexcharts-align-right {
        justify-content: flex-end;
      }
      .apexcharts-legend-series {
        cursor: pointer;
        line-height: normal;
        display: flex;
        align-items: center;
      }
      .apexcharts-legend-text {
        position: relative;
        font-size: 14px;
      }
      .apexcharts-legend-text *, .apexcharts-legend-marker * {
        pointer-events: none;
      }
      .apexcharts-legend-marker {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin-right: 1px;
      }

      .apexcharts-legend-series.apexcharts-no-click {
        cursor: auto;
      }
      .apexcharts-legend .apexcharts-hidden-zero-series, .apexcharts-legend .apexcharts-hidden-null-series {
        display: none !important;
      }
      .apexcharts-inactive-legend {
        opacity: 0.45;
      }</style></foreignObject><g id="SvgjsG1015" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1016" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1133" class="apexcharts-yaxis" rel="0" transform="translate(22.635351181030273, 0)"><g id="SvgjsG1134" class="apexcharts-yaxis-texts-g"><text id="SvgjsText1136" font-family="Helvetica, Arial, sans-serif" x="20" y="33.666666666666664" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-yaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1137">120</tspan><title>120</title></text><text id="SvgjsText1139" font-family="Helvetica, Arial, sans-serif" x="20" y="62.43066666666667" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-yaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1140">100</tspan><title>100</title></text><text id="SvgjsText1142" font-family="Helvetica, Arial, sans-serif" x="20" y="91.19466666666666" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-yaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1143">80</tspan><title>80</title></text><text id="SvgjsText1145" font-family="Helvetica, Arial, sans-serif" x="20" y="119.95866666666666" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-yaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1146">60</tspan><title>60</title></text><text id="SvgjsText1148" font-family="Helvetica, Arial, sans-serif" x="20" y="148.72266666666667" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-yaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1149">40</tspan><title>40</title></text><text id="SvgjsText1151" font-family="Helvetica, Arial, sans-serif" x="20" y="177.48666666666668" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-yaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1152">20</tspan><title>20</title></text><text id="SvgjsText1154" font-family="Helvetica, Arial, sans-serif" x="20" y="206.2506666666667" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-yaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1155">0</tspan><title>0</title></text></g><g id="SvgjsG1156" class="apexcharts-yaxis-title"><text id="SvgjsText1157" font-family="Helvetica, Arial, sans-serif" x="27.313573837280273" y="116.292" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="900" fill="#8c9097" class="apexcharts-text apexcharts-yaxis-title-text " style="font-family: Helvetica, Arial, sans-serif;" transform="rotate(-90 -13.642677307128906 111.89200735092163)">$ (thousands)</text></g></g><g id="SvgjsG1003" class="apexcharts-inner apexcharts-graphical" transform="translate(52.63535118103027, 30)"><defs id="SvgjsDefs1002"><linearGradient id="SvgjsLinearGradient1007" x1="0" y1="0" x2="0" y2="1"><stop id="SvgjsStop1008" stop-opacity="0.4" stop-color="rgba(216,227,240,0.4)" offset="0"></stop><stop id="SvgjsStop1009" stop-opacity="0.5" stop-color="rgba(190,209,230,0.5)" offset="1"></stop><stop id="SvgjsStop1010" stop-opacity="0.5" stop-color="rgba(190,209,230,0.5)" offset="1"></stop></linearGradient><clipPath id="gridRectMaskdnuspp1s"><rect id="SvgjsRect1012" width="491.1338872909546" height="172.584" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMaskdnuspp1s"><rect id="SvgjsRect1013" width="497.1338872909546" height="178.584" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMaskdnuspp1s"><rect id="SvgjsRect1014" width="491.1338872909546" height="172.584" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMaskdnuspp1s"></clipPath><clipPath id="nonForecastMaskdnuspp1s"></clipPath></defs><rect id="SvgjsRect1011" width="17.85941408330744" height="172.584" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke-dasharray="3" fill="url(#SvgjsLinearGradient1007)" class="apexcharts-xcrosshairs" y2="172.584" filter="none" fill-opacity="0.9"></rect><line id="SvgjsLine1074" x1="0" y1="172.584" x2="0" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1075" x1="44.6485352082686" y1="172.584" x2="44.6485352082686" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1076" x1="89.2970704165372" y1="172.584" x2="89.2970704165372" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1077" x1="133.9456056248058" y1="172.584" x2="133.9456056248058" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1078" x1="178.5941408330744" y1="172.584" x2="178.5941408330744" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1079" x1="223.24267604134297" y1="172.584" x2="223.24267604134297" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1080" x1="267.89121124961156" y1="172.584" x2="267.89121124961156" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1081" x1="312.53974645788014" y1="172.584" x2="312.53974645788014" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1082" x1="357.1882816661487" y1="172.584" x2="357.1882816661487" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1083" x1="401.8368168744173" y1="172.584" x2="401.8368168744173" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1084" x1="446.4853520826859" y1="172.584" x2="446.4853520826859" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1085" x1="491.1338872909545" y1="172.584" x2="491.1338872909545" y2="178.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><g id="SvgjsG1070" class="apexcharts-grid"><g id="SvgjsG1071" class="apexcharts-gridlines-horizontal"><line id="SvgjsLine1087" x1="0" y1="28.764" x2="491.1338872909546" y2="28.764" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1088" x1="0" y1="57.528" x2="491.1338872909546" y2="57.528" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1089" x1="0" y1="86.292" x2="491.1338872909546" y2="86.292" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1090" x1="0" y1="115.056" x2="491.1338872909546" y2="115.056" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1091" x1="0" y1="143.82" x2="491.1338872909546" y2="143.82" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1072" class="apexcharts-gridlines-vertical"></g><line id="SvgjsLine1094" x1="0" y1="172.584" x2="491.1338872909546" y2="172.584" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line id="SvgjsLine1093" x1="0" y1="1" x2="0" y2="172.584" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g id="SvgjsG1073" class="apexcharts-grid-borders"><line id="SvgjsLine1086" x1="0" y1="0" x2="491.1338872909546" y2="0" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1092" x1="0" y1="172.584" x2="491.1338872909546" y2="172.584" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1132" x1="0" y1="172.584" x2="491.1338872909546" y2="172.584" stroke="#e0e0e0" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt"></line></g><g id="SvgjsG1017" class="apexcharts-bar-series apexcharts-plot-series"><g id="SvgjsG1018" class="apexcharts-series" rel="1" seriesName="Male" data:realIndex="0"><path id="SvgjsPath1023" d="M5.4648535208268605 171.585L5.4648535208268605 118.30420000000001C5.4648535208268605 114.30420000000001 9.46485352082686 110.30420000000001 13.46485352082686 110.30420000000001L13.46485352082686 110.30420000000001C17.394560562480578 110.30420000000001 21.3242676041343 114.30420000000001 21.3242676041343 118.30420000000001L21.3242676041343 171.585L5.4648535208268605 171.585C5.4648535208268605 171.585 5.4648535208268605 171.585 5.4648535208268605 171.585C5.4648535208268605 171.585 5.4648535208268605 171.585 5.4648535208268605 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 5.4648535208268605 171.585 L 5.4648535208268605 118.30420000000001 C 5.4648535208268605 114.30420000000001 9.46485352082686 110.30420000000001 13.46485352082686 110.30420000000001 L 13.46485352082686 110.30420000000001 C 17.394560562480578 110.30420000000001 21.3242676041343 114.30420000000001 21.3242676041343 118.30420000000001 L 21.3242676041343 171.585 z " pathFrom="M 5.4648535208268605 171.585 L 5.4648535208268605 171.585 L 21.3242676041343 171.585 L 21.3242676041343 171.585 L 21.3242676041343 171.585 L 21.3242676041343 171.585 L 21.3242676041343 171.585 L 5.4648535208268605 171.585 z" cy="109.3032" cx="48.11338872909546" j="0" val="44" barHeight="63.280800000000006" barWidth="17.85941408330744"></path><path id="SvgjsPath1025" d="M50.11338872909546 171.585L50.11338872909546 102.48400000000001C50.11338872909546 98.48400000000001 54.11338872909546 94.48400000000001 58.11338872909546 94.48400000000001L58.11338872909546 94.48400000000001C62.04309577074918 94.48400000000001 65.9728028124029 98.48400000000001 65.9728028124029 102.48400000000001L65.9728028124029 171.585L50.11338872909546 171.585C50.11338872909546 171.585 50.11338872909546 171.585 50.11338872909546 171.585C50.11338872909546 171.585 50.11338872909546 171.585 50.11338872909546 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 50.11338872909546 171.585 L 50.11338872909546 102.48400000000001 C 50.11338872909546 98.48400000000001 54.11338872909546 94.48400000000001 58.11338872909546 94.48400000000001 L 58.11338872909546 94.48400000000001 C 62.04309577074918 94.48400000000001 65.9728028124029 98.48400000000001 65.9728028124029 102.48400000000001 L 65.9728028124029 171.585 z " pathFrom="M 50.11338872909546 171.585 L 50.11338872909546 171.585 L 65.9728028124029 171.585 L 65.9728028124029 171.585 L 65.9728028124029 171.585 L 65.9728028124029 171.585 L 65.9728028124029 171.585 L 50.11338872909546 171.585 z" cy="93.483" cx="92.76192393736406" j="1" val="55" barHeight="79.101" barWidth="17.85941408330744"></path><path id="SvgjsPath1027" d="M94.76192393736406 171.585L94.76192393736406 99.6076C94.76192393736406 95.6076 98.76192393736406 91.6076 102.76192393736406 91.6076L102.76192393736406 91.6076C106.69163097901779 91.6076 110.6213380206715 95.6076 110.6213380206715 99.6076L110.6213380206715 171.585L94.76192393736406 171.585C94.76192393736406 171.585 94.76192393736406 171.585 94.76192393736406 171.585C94.76192393736406 171.585 94.76192393736406 171.585 94.76192393736406 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 94.76192393736406 171.585 L 94.76192393736406 99.6076 C 94.76192393736406 95.6076 98.76192393736406 91.6076 102.76192393736406 91.6076 L 102.76192393736406 91.6076 C 106.69163097901779 91.6076 110.6213380206715 95.6076 110.6213380206715 99.6076 L 110.6213380206715 171.585 z " pathFrom="M 94.76192393736406 171.585 L 94.76192393736406 171.585 L 110.6213380206715 171.585 L 110.6213380206715 171.585 L 110.6213380206715 171.585 L 110.6213380206715 171.585 L 110.6213380206715 171.585 L 94.76192393736406 171.585 z" cy="90.6066" cx="137.41045914563267" j="2" val="57" barHeight="81.9774" barWidth="17.85941408330744"></path><path id="SvgjsPath1029" d="M139.41045914563267 171.585L139.41045914563267 101.0458C139.41045914563267 97.0458 143.41045914563267 93.0458 147.41045914563267 93.0458L147.41045914563267 93.0458C151.3401661872864 93.0458 155.2698732289401 97.0458 155.2698732289401 101.0458L155.2698732289401 171.585L139.41045914563267 171.585C139.41045914563267 171.585 139.41045914563267 171.585 139.41045914563267 171.585C139.41045914563267 171.585 139.41045914563267 171.585 139.41045914563267 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 139.41045914563267 171.585 L 139.41045914563267 101.0458 C 139.41045914563267 97.0458 143.41045914563267 93.0458 147.41045914563267 93.0458 L 147.41045914563267 93.0458 C 151.3401661872864 93.0458 155.2698732289401 97.0458 155.2698732289401 101.0458 L 155.2698732289401 171.585 z " pathFrom="M 139.41045914563267 171.585 L 139.41045914563267 171.585 L 155.2698732289401 171.585 L 155.2698732289401 171.585 L 155.2698732289401 171.585 L 155.2698732289401 171.585 L 155.2698732289401 171.585 L 139.41045914563267 171.585 z" cy="92.0448" cx="182.05899435390126" j="3" val="56" barHeight="80.53920000000001" barWidth="17.85941408330744"></path><path id="SvgjsPath1031" d="M184.05899435390126 171.585L184.05899435390126 93.8548C184.05899435390126 89.8548 188.05899435390126 85.8548 192.05899435390126 85.8548L192.05899435390126 85.8548C195.98870139555498 85.8548 199.91840843720868 89.8548 199.91840843720868 93.8548L199.91840843720868 171.585L184.05899435390126 171.585C184.05899435390126 171.585 184.05899435390126 171.585 184.05899435390126 171.585C184.05899435390126 171.585 184.05899435390126 171.585 184.05899435390126 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 184.05899435390126 171.585 L 184.05899435390126 93.8548 C 184.05899435390126 89.8548 188.05899435390126 85.8548 192.05899435390126 85.8548 L 192.05899435390126 85.8548 C 195.98870139555498 85.8548 199.91840843720868 89.8548 199.91840843720868 93.8548 L 199.91840843720868 171.585 z " pathFrom="M 184.05899435390126 171.585 L 184.05899435390126 171.585 L 199.91840843720868 171.585 L 199.91840843720868 171.585 L 199.91840843720868 171.585 L 199.91840843720868 171.585 L 199.91840843720868 171.585 L 184.05899435390126 171.585 z" cy="84.85379999999999" cx="226.70752956216984" j="4" val="61" barHeight="87.73020000000001" barWidth="17.85941408330744"></path><path id="SvgjsPath1033" d="M228.70752956216984 171.585L228.70752956216984 98.16940000000001C228.70752956216984 94.16940000000001 232.70752956216984 90.16940000000001 236.70752956216984 90.16940000000001L236.70752956216984 90.16940000000001C240.63723660382357 90.16940000000001 244.56694364547727 94.16940000000001 244.56694364547727 98.16940000000001L244.56694364547727 171.585L228.70752956216984 171.585C228.70752956216984 171.585 228.70752956216984 171.585 228.70752956216984 171.585C228.70752956216984 171.585 228.70752956216984 171.585 228.70752956216984 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 228.70752956216984 171.585 L 228.70752956216984 98.16940000000001 C 228.70752956216984 94.16940000000001 232.70752956216984 90.16940000000001 236.70752956216984 90.16940000000001 L 236.70752956216984 90.16940000000001 C 240.63723660382357 90.16940000000001 244.56694364547727 94.16940000000001 244.56694364547727 98.16940000000001 L 244.56694364547727 171.585 z " pathFrom="M 228.70752956216984 171.585 L 228.70752956216984 171.585 L 244.56694364547727 171.585 L 244.56694364547727 171.585 L 244.56694364547727 171.585 L 244.56694364547727 171.585 L 244.56694364547727 171.585 L 228.70752956216984 171.585 z" cy="89.1684" cx="271.3560647704384" j="5" val="58" barHeight="83.4156" barWidth="17.85941408330744"></path><path id="SvgjsPath1035" d="M273.3560647704384 171.585L273.3560647704384 90.97840000000001C273.3560647704384 86.97840000000001 277.3560647704384 82.97840000000001 281.3560647704384 82.97840000000001L281.3560647704384 82.97840000000001C285.28577181209215 82.97840000000001 289.2154788537459 86.97840000000001 289.2154788537459 90.97840000000001L289.2154788537459 171.585L273.3560647704384 171.585C273.3560647704384 171.585 273.3560647704384 171.585 273.3560647704384 171.585C273.3560647704384 171.585 273.3560647704384 171.585 273.3560647704384 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 273.3560647704384 171.585 L 273.3560647704384 90.97840000000001 C 273.3560647704384 86.97840000000001 277.3560647704384 82.97840000000001 281.3560647704384 82.97840000000001 L 281.3560647704384 82.97840000000001 C 285.28577181209215 82.97840000000001 289.2154788537459 86.97840000000001 289.2154788537459 90.97840000000001 L 289.2154788537459 171.585 z " pathFrom="M 273.3560647704384 171.585 L 273.3560647704384 171.585 L 289.2154788537459 171.585 L 289.2154788537459 171.585 L 289.2154788537459 171.585 L 289.2154788537459 171.585 L 289.2154788537459 171.585 L 273.3560647704384 171.585 z" cy="81.9774" cx="316.004599978707" j="6" val="63" barHeight="90.6066" barWidth="17.85941408330744"></path><path id="SvgjsPath1037" d="M318.004599978707 171.585L318.004599978707 95.293C318.004599978707 91.293 322.004599978707 87.293 326.004599978707 87.293L326.004599978707 87.293C329.93430702036073 87.293 333.86401406201446 91.293 333.86401406201446 95.293L333.86401406201446 171.585L318.004599978707 171.585C318.004599978707 171.585 318.004599978707 171.585 318.004599978707 171.585C318.004599978707 171.585 318.004599978707 171.585 318.004599978707 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 318.004599978707 171.585 L 318.004599978707 95.293 C 318.004599978707 91.293 322.004599978707 87.293 326.004599978707 87.293 L 326.004599978707 87.293 C 329.93430702036073 87.293 333.86401406201446 91.293 333.86401406201446 95.293 L 333.86401406201446 171.585 z " pathFrom="M 318.004599978707 171.585 L 318.004599978707 171.585 L 333.86401406201446 171.585 L 333.86401406201446 171.585 L 333.86401406201446 171.585 L 333.86401406201446 171.585 L 333.86401406201446 171.585 L 318.004599978707 171.585 z" cy="86.292" cx="360.6531351869756" j="7" val="60" barHeight="86.292" barWidth="17.85941408330744"></path><path id="SvgjsPath1039" d="M362.6531351869756 171.585L362.6531351869756 86.66380000000001C362.6531351869756 82.66380000000001 366.6531351869756 78.66380000000001 370.6531351869756 78.66380000000001L370.6531351869756 78.66380000000001C374.5828422286293 78.66380000000001 378.51254927028305 82.66380000000001 378.51254927028305 86.66380000000001L378.51254927028305 171.585L362.6531351869756 171.585C362.6531351869756 171.585 362.6531351869756 171.585 362.6531351869756 171.585C362.6531351869756 171.585 362.6531351869756 171.585 362.6531351869756 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 362.6531351869756 171.585 L 362.6531351869756 86.66380000000001 C 362.6531351869756 82.66380000000001 366.6531351869756 78.66380000000001 370.6531351869756 78.66380000000001 L 370.6531351869756 78.66380000000001 C 374.5828422286293 78.66380000000001 378.51254927028305 82.66380000000001 378.51254927028305 86.66380000000001 L 378.51254927028305 171.585 z " pathFrom="M 362.6531351869756 171.585 L 362.6531351869756 171.585 L 378.51254927028305 171.585 L 378.51254927028305 171.585 L 378.51254927028305 171.585 L 378.51254927028305 171.585 L 378.51254927028305 171.585 L 362.6531351869756 171.585 z" cy="77.6628" cx="405.3016703952442" j="8" val="66" barHeight="94.9212" barWidth="17.85941408330744"></path><path id="SvgjsPath1041" d="M407.3016703952442 171.585L407.3016703952442 102.48400000000001C407.3016703952442 98.48400000000001 411.3016703952442 94.48400000000001 415.3016703952442 94.48400000000001L415.3016703952442 94.48400000000001C419.2313774368979 94.48400000000001 423.16108447855163 98.48400000000001 423.16108447855163 102.48400000000001L423.16108447855163 171.585L407.3016703952442 171.585C407.3016703952442 171.585 407.3016703952442 171.585 407.3016703952442 171.585C407.3016703952442 171.585 407.3016703952442 171.585 407.3016703952442 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 407.3016703952442 171.585 L 407.3016703952442 102.48400000000001 C 407.3016703952442 98.48400000000001 411.3016703952442 94.48400000000001 415.3016703952442 94.48400000000001 L 415.3016703952442 94.48400000000001 C 419.2313774368979 94.48400000000001 423.16108447855163 98.48400000000001 423.16108447855163 102.48400000000001 L 423.16108447855163 171.585 z " pathFrom="M 407.3016703952442 171.585 L 407.3016703952442 171.585 L 423.16108447855163 171.585 L 423.16108447855163 171.585 L 423.16108447855163 171.585 L 423.16108447855163 171.585 L 423.16108447855163 171.585 L 407.3016703952442 171.585 z" cy="93.483" cx="449.95020560351276" j="9" val="55" barHeight="79.101" barWidth="17.85941408330744"></path><path id="SvgjsPath1043" d="M451.95020560351276 171.585L451.95020560351276 80.911C451.95020560351276 76.911 455.95020560351276 72.911 459.95020560351276 72.911L459.95020560351276 72.911C463.8799126451665 72.911 467.8096196868202 76.911 467.8096196868202 80.911L467.8096196868202 171.585L451.95020560351276 171.585C451.95020560351276 171.585 451.95020560351276 171.585 451.95020560351276 171.585C451.95020560351276 171.585 451.95020560351276 171.585 451.95020560351276 171.585 " fill="var(--primary-color)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="0" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 451.95020560351276 171.585 L 451.95020560351276 80.911 C 451.95020560351276 76.911 455.95020560351276 72.911 459.95020560351276 72.911 L 459.95020560351276 72.911 C 463.8799126451665 72.911 467.8096196868202 76.911 467.8096196868202 80.911 L 467.8096196868202 171.585 z " pathFrom="M 451.95020560351276 171.585 L 451.95020560351276 171.585 L 467.8096196868202 171.585 L 467.8096196868202 171.585 L 467.8096196868202 171.585 L 467.8096196868202 171.585 L 467.8096196868202 171.585 L 451.95020560351276 171.585 z" cy="71.91" cx="494.59874081178134" j="10" val="70" barHeight="100.674" barWidth="17.85941408330744"></path><g id="SvgjsG1020" class="apexcharts-bar-goals-markers"><g id="SvgjsG1022" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1024" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1026" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1028" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1030" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1032" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1034" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1036" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1038" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1040" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1042" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g></g><g id="SvgjsG1021" class="apexcharts-bar-shadows apexcharts-hidden-element-shown"></g></g><g id="SvgjsG1044" class="apexcharts-series" rel="2" seriesName="Female" data:realIndex="1"><path id="SvgjsPath1049" d="M23.3242676041343 171.585L23.3242676041343 72.2818C23.3242676041343 68.2818 27.3242676041343 64.2818 31.3242676041343 64.2818L31.3242676041343 64.2818C35.25397464578802 64.2818 39.183681687441734 68.2818 39.183681687441734 72.2818L39.183681687441734 171.585L23.3242676041343 171.585C23.3242676041343 171.585 23.3242676041343 171.585 23.3242676041343 171.585C23.3242676041343 171.585 23.3242676041343 171.585 23.3242676041343 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 23.3242676041343 171.585 L 23.3242676041343 72.2818 C 23.3242676041343 68.2818 27.3242676041343 64.2818 31.3242676041343 64.2818 L 31.3242676041343 64.2818 C 35.25397464578802 64.2818 39.183681687441734 68.2818 39.183681687441734 72.2818 L 39.183681687441734 171.585 z " pathFrom="M 23.3242676041343 171.585 L 23.3242676041343 171.585 L 39.183681687441734 171.585 L 39.183681687441734 171.585 L 39.183681687441734 171.585 L 39.183681687441734 171.585 L 39.183681687441734 171.585 L 23.3242676041343 171.585 z" cy="63.2808" cx="65.9728028124029" j="0" val="76" barHeight="109.3032" barWidth="17.85941408330744"></path><path id="SvgjsPath1051" d="M67.9728028124029 171.585L67.9728028124029 59.337999999999994C67.9728028124029 55.337999999999994 71.9728028124029 51.337999999999994 75.9728028124029 51.337999999999994L75.9728028124029 51.337999999999994C79.90250985405663 51.337999999999994 83.83221689571035 55.337999999999994 83.83221689571035 59.337999999999994L83.83221689571035 171.585L67.9728028124029 171.585C67.9728028124029 171.585 67.9728028124029 171.585 67.9728028124029 171.585C67.9728028124029 171.585 67.9728028124029 171.585 67.9728028124029 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 67.9728028124029 171.585 L 67.9728028124029 59.338 C 67.9728028124029 55.338 71.9728028124029 51.338 75.9728028124029 51.338 L 75.9728028124029 51.338 C 79.90250985405663 51.338 83.83221689571035 55.338 83.83221689571035 59.338 L 83.83221689571035 171.585 z " pathFrom="M 67.9728028124029 171.585 L 67.9728028124029 171.585 L 83.83221689571035 171.585 L 83.83221689571035 171.585 L 83.83221689571035 171.585 L 83.83221689571035 171.585 L 83.83221689571035 171.585 L 67.9728028124029 171.585 z" cy="50.337" cx="110.6213380206715" j="1" val="85" barHeight="122.247" barWidth="17.85941408330744"></path><path id="SvgjsPath1053" d="M112.6213380206715 171.585L112.6213380206715 36.32679999999999C112.6213380206715 32.32679999999999 116.6213380206715 28.32679999999999 120.6213380206715 28.32679999999999L120.6213380206715 28.32679999999999C124.55104506232522 28.32679999999999 128.48075210397894 32.32679999999999 128.48075210397894 36.32679999999999L128.48075210397894 171.585L112.6213380206715 171.585C112.6213380206715 171.585 112.6213380206715 171.585 112.6213380206715 171.585C112.6213380206715 171.585 112.6213380206715 171.585 112.6213380206715 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 112.6213380206715 171.585 L 112.6213380206715 36.32679999999999 C 112.6213380206715 32.32679999999999 116.6213380206715 28.326799999999988 120.6213380206715 28.326799999999988 L 120.6213380206715 28.326799999999988 C 124.55104506232522 28.326799999999988 128.48075210397894 32.32679999999999 128.48075210397894 36.32679999999999 L 128.48075210397894 171.585 z " pathFrom="M 112.6213380206715 171.585 L 112.6213380206715 171.585 L 128.48075210397894 171.585 L 128.48075210397894 171.585 L 128.48075210397894 171.585 L 128.48075210397894 171.585 L 128.48075210397894 171.585 L 112.6213380206715 171.585 z" cy="27.325799999999987" cx="155.2698732289401" j="2" val="101" barHeight="145.25820000000002" barWidth="17.85941408330744"></path><path id="SvgjsPath1055" d="M157.2698732289401 171.585L157.2698732289401 40.641400000000004C157.2698732289401 36.641400000000004 161.2698732289401 32.641400000000004 165.2698732289401 32.641400000000004L165.2698732289401 32.641400000000004C169.1995802705938 32.641400000000004 173.12928731224753 36.641400000000004 173.12928731224753 40.641400000000004L173.12928731224753 171.585L157.2698732289401 171.585C157.2698732289401 171.585 157.2698732289401 171.585 157.2698732289401 171.585C157.2698732289401 171.585 157.2698732289401 171.585 157.2698732289401 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 157.2698732289401 171.585 L 157.2698732289401 40.6414 C 157.2698732289401 36.6414 161.2698732289401 32.6414 165.2698732289401 32.6414 L 165.2698732289401 32.6414 C 169.1995802705938 32.6414 173.12928731224753 36.6414 173.12928731224753 40.6414 L 173.12928731224753 171.585 z " pathFrom="M 157.2698732289401 171.585 L 157.2698732289401 171.585 L 173.12928731224753 171.585 L 173.12928731224753 171.585 L 173.12928731224753 171.585 L 173.12928731224753 171.585 L 173.12928731224753 171.585 L 157.2698732289401 171.585 z" cy="31.6404" cx="199.91840843720868" j="3" val="98" barHeight="140.9436" barWidth="17.85941408330744"></path><path id="SvgjsPath1057" d="M201.91840843720868 171.585L201.91840843720868 56.461600000000004C201.91840843720868 52.461600000000004 205.91840843720868 48.461600000000004 209.91840843720868 48.461600000000004L209.91840843720868 48.461600000000004C213.84811547886238 48.461600000000004 217.7778225205161 52.461600000000004 217.7778225205161 56.461600000000004L217.7778225205161 171.585L201.91840843720868 171.585C201.91840843720868 171.585 201.91840843720868 171.585 201.91840843720868 171.585C201.91840843720868 171.585 201.91840843720868 171.585 201.91840843720868 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 201.91840843720868 171.585 L 201.91840843720868 56.4616 C 201.91840843720868 52.4616 205.91840843720868 48.4616 209.91840843720868 48.4616 L 209.91840843720868 48.4616 C 213.84811547886238 48.4616 217.7778225205161 52.4616 217.7778225205161 56.4616 L 217.7778225205161 171.585 z " pathFrom="M 201.91840843720868 171.585 L 201.91840843720868 171.585 L 217.7778225205161 171.585 L 217.7778225205161 171.585 L 217.7778225205161 171.585 L 217.7778225205161 171.585 L 217.7778225205161 171.585 L 201.91840843720868 171.585 z" cy="47.4606" cx="244.56694364547727" j="4" val="87" barHeight="125.1234" barWidth="17.85941408330744"></path><path id="SvgjsPath1059" d="M246.56694364547727 171.585L246.56694364547727 30.574000000000012C246.56694364547727 26.574000000000012 250.56694364547727 22.574000000000012 254.56694364547727 22.574000000000012L254.56694364547727 22.574000000000012C258.49665068713097 22.574000000000012 262.4263577287847 26.574000000000012 262.4263577287847 30.574000000000012L262.4263577287847 171.585L246.56694364547727 171.585C246.56694364547727 171.585 246.56694364547727 171.585 246.56694364547727 171.585C246.56694364547727 171.585 246.56694364547727 171.585 246.56694364547727 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 246.56694364547727 171.585 L 246.56694364547727 30.57400000000001 C 246.56694364547727 26.57400000000001 250.56694364547727 22.57400000000001 254.56694364547727 22.57400000000001 L 254.56694364547727 22.57400000000001 C 258.49665068713097 22.57400000000001 262.4263577287847 26.57400000000001 262.4263577287847 30.57400000000001 L 262.4263577287847 171.585 z " pathFrom="M 246.56694364547727 171.585 L 246.56694364547727 171.585 L 262.4263577287847 171.585 L 262.4263577287847 171.585 L 262.4263577287847 171.585 L 262.4263577287847 171.585 L 262.4263577287847 171.585 L 246.56694364547727 171.585 z" cy="21.573000000000008" cx="289.2154788537459" j="5" val="105" barHeight="151.011" barWidth="17.85941408330744"></path><path id="SvgjsPath1061" d="M291.2154788537459 171.585L291.2154788537459 50.7088C291.2154788537459 46.7088 295.2154788537459 42.7088 299.2154788537459 42.7088L299.2154788537459 42.7088C303.1451858953996 42.7088 307.07489293705333 46.7088 307.07489293705333 50.7088L307.07489293705333 171.585L291.2154788537459 171.585C291.2154788537459 171.585 291.2154788537459 171.585 291.2154788537459 171.585C291.2154788537459 171.585 291.2154788537459 171.585 291.2154788537459 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 291.2154788537459 171.585 L 291.2154788537459 50.70879999999999 C 291.2154788537459 46.70879999999999 295.2154788537459 42.70879999999999 299.2154788537459 42.70879999999999 L 299.2154788537459 42.70879999999999 C 303.1451858953996 42.70879999999999 307.07489293705333 46.70879999999999 307.07489293705333 50.70879999999999 L 307.07489293705333 171.585 z " pathFrom="M 291.2154788537459 171.585 L 291.2154788537459 171.585 L 307.07489293705333 171.585 L 307.07489293705333 171.585 L 307.07489293705333 171.585 L 307.07489293705333 171.585 L 307.07489293705333 171.585 L 291.2154788537459 171.585 z" cy="41.70779999999999" cx="333.86401406201446" j="6" val="91" barHeight="130.8762" barWidth="17.85941408330744"></path><path id="SvgjsPath1063" d="M335.86401406201446 171.585L335.86401406201446 17.630200000000002C335.86401406201446 13.630200000000002 339.86401406201446 9.630200000000002 343.86401406201446 9.630200000000002L343.86401406201446 9.630200000000002C347.7937211036682 9.630200000000002 351.7234281453219 13.630200000000002 351.7234281453219 17.630200000000002L351.7234281453219 171.585L335.86401406201446 171.585C335.86401406201446 171.585 335.86401406201446 171.585 335.86401406201446 171.585C335.86401406201446 171.585 335.86401406201446 171.585 335.86401406201446 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 335.86401406201446 171.585 L 335.86401406201446 17.630199999999995 C 335.86401406201446 13.630199999999995 339.86401406201446 9.630199999999997 343.86401406201446 9.630199999999997 L 343.86401406201446 9.630199999999997 C 347.7937211036682 9.630199999999997 351.7234281453219 13.630199999999995 351.7234281453219 17.630199999999995 L 351.7234281453219 171.585 z " pathFrom="M 335.86401406201446 171.585 L 335.86401406201446 171.585 L 351.7234281453219 171.585 L 351.7234281453219 171.585 L 351.7234281453219 171.585 L 351.7234281453219 171.585 L 351.7234281453219 171.585 L 335.86401406201446 171.585 z" cy="8.629199999999997" cx="378.51254927028305" j="7" val="114" barHeight="163.9548" barWidth="17.85941408330744"></path><path id="SvgjsPath1065" d="M380.51254927028305 171.585L380.51254927028305 46.39420000000001C380.51254927028305 42.39420000000001 384.51254927028305 38.39420000000001 388.51254927028305 38.39420000000001L388.51254927028305 38.39420000000001C392.4422563119368 38.39420000000001 396.3719633535905 42.39420000000001 396.3719633535905 46.39420000000001L396.3719633535905 171.585L380.51254927028305 171.585C380.51254927028305 171.585 380.51254927028305 171.585 380.51254927028305 171.585C380.51254927028305 171.585 380.51254927028305 171.585 380.51254927028305 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 380.51254927028305 171.585 L 380.51254927028305 46.394200000000005 C 380.51254927028305 42.394200000000005 384.51254927028305 38.394200000000005 388.51254927028305 38.394200000000005 L 388.51254927028305 38.394200000000005 C 392.4422563119368 38.394200000000005 396.3719633535905 42.394200000000005 396.3719633535905 46.394200000000005 L 396.3719633535905 171.585 z " pathFrom="M 380.51254927028305 171.585 L 380.51254927028305 171.585 L 396.3719633535905 171.585 L 396.3719633535905 171.585 L 396.3719633535905 171.585 L 396.3719633535905 171.585 L 396.3719633535905 171.585 L 380.51254927028305 171.585 z" cy="37.39320000000001" cx="423.16108447855163" j="8" val="94" barHeight="135.1908" barWidth="17.85941408330744"></path><path id="SvgjsPath1067" d="M425.16108447855163 171.585L425.16108447855163 95.293C425.16108447855163 91.293 429.16108447855163 87.293 433.16108447855163 87.293L433.16108447855163 87.293C437.09079152020536 87.293 441.0204985618591 91.293 441.0204985618591 95.293L441.0204985618591 171.585L425.16108447855163 171.585C425.16108447855163 171.585 425.16108447855163 171.585 425.16108447855163 171.585C425.16108447855163 171.585 425.16108447855163 171.585 425.16108447855163 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 425.16108447855163 171.585 L 425.16108447855163 95.293 C 425.16108447855163 91.293 429.16108447855163 87.293 433.16108447855163 87.293 L 433.16108447855163 87.293 C 437.09079152020536 87.293 441.0204985618591 91.293 441.0204985618591 95.293 L 441.0204985618591 171.585 z " pathFrom="M 425.16108447855163 171.585 L 425.16108447855163 171.585 L 441.0204985618591 171.585 L 441.0204985618591 171.585 L 441.0204985618591 171.585 L 441.0204985618591 171.585 L 441.0204985618591 171.585 L 425.16108447855163 171.585 z" cy="86.292" cx="467.8096196868202" j="9" val="60" barHeight="86.292" barWidth="17.85941408330744"></path><path id="SvgjsPath1069" d="M469.8096196868202 171.585L469.8096196868202 88.102C469.8096196868202 84.102 473.8096196868202 80.102 477.8096196868202 80.102L477.8096196868202 80.102C481.73932672847394 80.102 485.66903377012767 84.102 485.66903377012767 88.102L485.66903377012767 171.585L469.8096196868202 171.585C469.8096196868202 171.585 469.8096196868202 171.585 469.8096196868202 171.585C469.8096196868202 171.585 469.8096196868202 171.585 469.8096196868202 171.585 " fill="rgba(94,186,0,1)" fill-opacity="1" stroke="transparent" stroke-opacity="1" stroke-linecap="round" stroke-width="2" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMaskdnuspp1s)" pathTo="M 469.8096196868202 171.585 L 469.8096196868202 88.102 C 469.8096196868202 84.102 473.8096196868202 80.102 477.8096196868202 80.102 L 477.8096196868202 80.102 C 481.73932672847394 80.102 485.66903377012767 84.102 485.66903377012767 88.102 L 485.66903377012767 171.585 z " pathFrom="M 469.8096196868202 171.585 L 469.8096196868202 171.585 L 485.66903377012767 171.585 L 485.66903377012767 171.585 L 485.66903377012767 171.585 L 485.66903377012767 171.585 L 485.66903377012767 171.585 L 469.8096196868202 171.585 z" cy="79.101" cx="512.4581548950888" j="10" val="65" barHeight="93.483" barWidth="17.85941408330744"></path><g id="SvgjsG1046" class="apexcharts-bar-goals-markers"><g id="SvgjsG1048" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1050" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1052" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1054" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1056" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1058" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1060" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1062" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1064" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1066" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g><g id="SvgjsG1068" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMaskdnuspp1s)"></g></g><g id="SvgjsG1047" class="apexcharts-bar-shadows apexcharts-hidden-element-shown"></g></g><g id="SvgjsG1019" class="apexcharts-datalabels apexcharts-hidden-element-shown" data:realIndex="0"></g><g id="SvgjsG1045" class="apexcharts-datalabels apexcharts-hidden-element-shown" data:realIndex="1"></g></g><line id="SvgjsLine1095" x1="0" y1="0" x2="491.1338872909546" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1096" x1="0" y1="0" x2="491.1338872909546" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g id="SvgjsG1097" class="apexcharts-xaxis" transform="translate(0, 0)"><g id="SvgjsG1098" class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"><text id="SvgjsText1100" font-family="Helvetica, Arial, sans-serif" x="22.3242676041343" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1101">Feb</tspan><title>Feb</title></text><text id="SvgjsText1103" font-family="Helvetica, Arial, sans-serif" x="66.9728028124029" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1104">Mar</tspan><title>Mar</title></text><text id="SvgjsText1106" font-family="Helvetica, Arial, sans-serif" x="111.62133802067152" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1107">Apr</tspan><title>Apr</title></text><text id="SvgjsText1109" font-family="Helvetica, Arial, sans-serif" x="156.2698732289401" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1110">May</tspan><title>May</title></text><text id="SvgjsText1112" font-family="Helvetica, Arial, sans-serif" x="200.91840843720868" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1113">Jun</tspan><title>Jun</title></text><text id="SvgjsText1115" font-family="Helvetica, Arial, sans-serif" x="245.56694364547727" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1116">Jul</tspan><title>Jul</title></text><text id="SvgjsText1118" font-family="Helvetica, Arial, sans-serif" x="290.2154788537458" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1119">Aug</tspan><title>Aug</title></text><text id="SvgjsText1121" font-family="Helvetica, Arial, sans-serif" x="334.8640140620144" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1122">Sep</tspan><title>Sep</title></text><text id="SvgjsText1124" font-family="Helvetica, Arial, sans-serif" x="379.512549270283" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1125">Oct</tspan><title>Oct</title></text><text id="SvgjsText1127" font-family="Helvetica, Arial, sans-serif" x="424.1610844785516" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1128">Nov</tspan><title>Nov</title></text><text id="SvgjsText1130" font-family="Helvetica, Arial, sans-serif" x="468.80961968682016" y="200.584" text-anchor="middle" dominant-baseline="auto" font-size="11px" font-weight="600" fill="#8c9097" class="apexcharts-text apexcharts-xaxis-label apexcharts-xaxis-label" style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1131">Dec</tspan><title>Dec</title></text></g></g><g id="SvgjsG1158" class="apexcharts-yaxis-annotations apexcharts-hidden-element-shown"></g><g id="SvgjsG1159" class="apexcharts-xaxis-annotations apexcharts-hidden-element-shown"></g><g id="SvgjsG1160" class="apexcharts-point-annotations apexcharts-hidden-element-shown"></g></g></svg><div class="apexcharts-tooltip apexcharts-theme-light"><div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1;"><span class="apexcharts-tooltip-marker" style="background-color: var(--primary-color);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-1" style="order: 2;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(94, 186, 0);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light"><div class="apexcharts-yaxistooltip-text"></div></div><div class="apexcharts-toolbar" style="top: 0px; right: 3px;"><div class="apexcharts-menu-icon" title="Menu"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"></path></svg></div><div class="apexcharts-menu"><div class="apexcharts-menu-item exportSVG" title="Download SVG">Download SVG</div><div class="apexcharts-menu-item exportPNG" title="Download PNG">Download PNG</div><div class="apexcharts-menu-item exportCSV" title="Download CSV">Download CSV</div></div></div></div></div>
                                    <div class="row">
                                        <div class="col text-center mt-4">
                                            <p class="mb-1 fw-semibold text-muted-dark">Total Organ Donors</p>
                                            <h5 class="mb-0 fw-semibold">63,254</h5>
                                        </div>
                                        <div class="col text-center mt-4">
                                            <p class="mb-1 fw-semibold text-muted-dark">Males
                                            </p>
                                            <h5 class="mb-0 fw-semibold">32,548</h5>
                                        </div>
                                        <div class="col text-center mt-4">
                                            <p class="mb-1 fw-semibold text-muted-dark">Females
                                            </p>
                                            <h5 class="mb-0 fw-semibold">30,706</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
        </div>           
         <!-- End::main-modal -->
             
            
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
