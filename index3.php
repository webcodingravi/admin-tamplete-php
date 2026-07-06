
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

            
            
                <!-- Start::app-content -->
                 <div class="main-content app-content">
                <div class="container-fluid">

                    	
                    <!-- Page Header -->
                    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                        <div class="ms-md-1 mb-1 mb-md-0 ms-0">
                            <nav>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item active" aria-current="page">Home</li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard03</a></li>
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
                        <div class="col-xl-7 col-lg-12 col-md-12 col-sm-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between allign-items-center">
                                    <h3 class="card-title">Revenue Analytics</h3>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="d-flex align-items-center btn-primary btn btn-sm mx-1 fw-semibold" data-bs-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true">Sort by:
                                            Weekly<i class="fe fe-chevron-down fw-semibold mx-1"></i>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end" role="menu" data-popper-placement="bottom-end">
                                            <li><a class="dropdown-item" href="javascript:void(0);">Monthly</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">Yearly</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body pb-0">
                                    <div class="d-flex ms-4">
                                        <div>
                                            <p class="mb-0 fs-15 text-muted">
                                                This month
                                            </p>
                                            <span class="text-primary fs-20 fw-semibold"><i class="fe fe-dollar-sign fs-13"></i>815,320</span>
                                        </div>
                                        <div class="ms-4">
                                            <p class="mb-0 fs-15 text-muted">
                                                Last month
                                            </p>
                                            <span class="fs-20 text-secondary fw-semibold"><i class="fe fe-dollar-sign fs-13"></i>743,950</span>
                                        </div>
                                    </div>
                                    <div id="revenue_chart" style="min-height: 280px;" class=""><div id="apexcharts24miadne" class="apexcharts-canvas apexcharts24miadne apexcharts-theme-" style="width: 670px; height: 265px;"><svg id="SvgjsSvg1216" width="670" height="265" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg apexcharts-zoomable" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="670" height="265"><div class="apexcharts-legend apexcharts-align-right apx-legend-position-top" xmlns="http://www.w3.org/1999/xhtml" style="right: 0px; position: absolute; left: 0px; top: 4px; max-height: 132.5px;"><div class="apexcharts-legend-series" rel="1" seriesname="TEAMxA" data:collapsed="false" style="margin: 4px 5px;"><span class="apexcharts-legend-marker" rel="1" data:collapsed="false" style="height: 8px; width: 8px; left: 0px; top: 0px;"><svg id="SvgjsSvg1219" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev"><defs id="SvgjsDefs1220"><clipPath id="gridRectMask24miadne"><rect id="SvgjsRect1229" width="591.8446779397818" height="178.99519938278198" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMask24miadne"><rect id="SvgjsRect1230" width="626.4823236465454" height="184.99519938278198" x="-17.318822853381818" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMask24miadne"><rect id="SvgjsRect1231" width="607.8446779397818" height="194.99519938278198" x="-8" y="-8" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMask24miadne"></clipPath><clipPath id="nonForecastMask24miadne"></clipPath></defs><path id="SvgjsPath1221" d="M 0, 0 
           m -4, 0 
           a 4,4 0 1,0 8,0 
           a 4,4 0 1,0 -8,0" fill="#22c03c" fill-opacity="1" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="0" stroke-dasharray="0" cx="0" cy="0" shape="circle" class="apexcharts-legend-marker apexcharts-marker apexcharts-marker-circle" style="transform: translate(50%, 50%);"></path></svg></span><span class="apexcharts-legend-text" rel="1" i="0" data:default-text="TEAM%20A" data:collapsed="false" style="color: rgb(55, 61, 63); font-size: 10px; font-weight: 600; font-family: Helvetica, Arial, sans-serif;">TEAM A</span></div><div class="apexcharts-legend-series" rel="2" seriesname="TEAMxB" data:collapsed="false" style="margin: 4px 5px;"><span class="apexcharts-legend-marker" rel="2" data:collapsed="false" style="height: 8px; width: 8px; left: 0px; top: 0px;"><svg id="SvgjsSvg1222" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev"><defs id="SvgjsDefs1223"></defs><path id="SvgjsPath1224" d="M 0, 0 
           m -4, 0 
           a 4,4 0 1,0 8,0 
           a 4,4 0 1,0 -8,0" fill="var(--primary-color)" fill-opacity="1" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="0" stroke-dasharray="0" cx="0" cy="0" shape="circle" class="apexcharts-legend-marker apexcharts-marker apexcharts-marker-circle" style="transform: translate(50%, 50%);"></path></svg></span><span class="apexcharts-legend-text" rel="2" i="1" data:default-text="TEAM%20B" data:collapsed="false" style="color: rgb(55, 61, 63); font-size: 10px; font-weight: 600; font-family: Helvetica, Arial, sans-serif;">TEAM B</span></div></div><style type="text/css">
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
      }</style></foreignObject><rect id="SvgjsRect1227" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe"></rect><g id="SvgjsG1232" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1233" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1356" class="apexcharts-yaxis" rel="0" transform="translate(9.51767635345459, 0)"><g id="SvgjsG1357" class="apexcharts-yaxis-texts-g"><text id="SvgjsText1359" font-family="Helvetica, Arial, sans-serif" x="20" y="52.666666666666664" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1360">80</tspan><title>80</title></text><text id="SvgjsText1362" font-family="Helvetica, Arial, sans-serif" x="20" y="97.41546651236216" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1363">60</tspan><title>60</title></text><text id="SvgjsText1365" font-family="Helvetica, Arial, sans-serif" x="20" y="142.16426635805766" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1366">40</tspan><title>40</title></text><text id="SvgjsText1368" font-family="Helvetica, Arial, sans-serif" x="20" y="186.91306620375315" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1369">20</tspan><title>20</title></text><text id="SvgjsText1371" font-family="Helvetica, Arial, sans-serif" x="20" y="231.66186604944863" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1372">0</tspan><title>0</title></text></g></g><g id="SvgjsG1218" class="apexcharts-inner apexcharts-graphical" transform="translate(53.83649920683641, 49)"><defs id="SvgjsDefs1217"></defs><line id="SvgjsLine1228" x1="0" y1="0" x2="0" y2="178.99519938278198" stroke="#b6b6b6" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-xcrosshairs" x="0" y="0" width="1" height="178.99519938278198" fill="#b1b9c4" filter="none" fill-opacity="0.9" stroke-width="1"></line><g id="SvgjsG1299" class="apexcharts-grid"><g id="SvgjsG1300" class="apexcharts-gridlines-horizontal"><line id="SvgjsLine1304" x1="-14.318822853381816" y1="44.748799845695494" x2="606.1635007931636" y2="44.748799845695494" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1305" x1="-14.318822853381816" y1="89.49759969139099" x2="606.1635007931636" y2="89.49759969139099" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1306" x1="-14.318822853381816" y1="134.2463995370865" x2="606.1635007931636" y2="134.2463995370865" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1301" class="apexcharts-gridlines-vertical"></g><line id="SvgjsLine1309" x1="0" y1="178.99519938278198" x2="591.8446779397818" y2="178.99519938278198" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line id="SvgjsLine1308" x1="0" y1="1" x2="0" y2="178.99519938278198" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g id="SvgjsG1302" class="apexcharts-grid-borders"><line id="SvgjsLine1303" x1="-14.318822853381816" y1="0" x2="606.1635007931636" y2="0" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1307" x1="-14.318822853381816" y1="178.99519938278198" x2="606.1635007931636" y2="178.99519938278198" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1234" class="apexcharts-bar-series apexcharts-plot-series"><g id="SvgjsG1235" class="apexcharts-series" rel="1" seriesName="TEAMxB" data:realIndex="1"><path id="SvgjsPath1240" d="M -6.328977053151329 178.49619938278198 L -6.328977053151329 85.0488397222519 C -6.328977053151329 83.0488397222519 -4.328977053151329 81.0488397222519 -2.3289770531513287 81.0488397222519 L 2.3289770531513287 81.0488397222519 C 4.328977053151329 81.0488397222519 6.328977053151329 83.0488397222519 6.328977053151329 85.0488397222519 L 6.328977053151329 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M -6.328977053151329 178.49619938278198 L -6.328977053151329 85.0488397222519 C -6.328977053151329 83.0488397222519 -4.328977053151329 81.0488397222519 -2.3289770531513287 81.0488397222519 L 2.3289770531513287 81.0488397222519 C 4.328977053151329 81.0488397222519 6.328977053151329 83.0488397222519 6.328977053151329 85.0488397222519 L 6.328977053151329 178.49619938278198 z " pathFrom="M -6.328977053151329 178.49619938278198 L -6.328977053151329 178.49619938278198 L 6.328977053151329 178.49619938278198 L 6.328977053151329 178.49619938278198 L 6.328977053151329 178.49619938278198 L 6.328977053151329 178.49619938278198 L 6.328977053151329 178.49619938278198 L -6.328977053151329 178.49619938278198 z" cy="80.5478397222519" cx="6.328977053151329" j="0" val="30" barHeight="98.44735966053008" barWidth="13.657954106302657"></path><path id="SvgjsPath1242" d="M 39.1975366345242 178.49619938278198 L 39.1975366345242 60.43699980711937 C 39.1975366345242 58.43699980711937 41.1975366345242 56.43699980711937 43.1975366345242 56.43699980711937 L 47.85549074082685 56.43699980711937 C 49.85549074082685 56.43699980711937 51.85549074082685 58.43699980711937 51.85549074082685 60.43699980711937 L 51.85549074082685 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 39.1975366345242 178.49619938278198 L 39.1975366345242 60.43699980711937 C 39.1975366345242 58.43699980711937 41.1975366345242 56.43699980711937 43.1975366345242 56.43699980711937 L 47.85549074082685 56.43699980711937 C 49.85549074082685 56.43699980711937 51.85549074082685 58.43699980711937 51.85549074082685 60.43699980711937 L 51.85549074082685 178.49619938278198 z " pathFrom="M 39.1975366345242 178.49619938278198 L 39.1975366345242 178.49619938278198 L 51.85549074082685 178.49619938278198 L 51.85549074082685 178.49619938278198 L 51.85549074082685 178.49619938278198 L 51.85549074082685 178.49619938278198 L 51.85549074082685 178.49619938278198 L 39.1975366345242 178.49619938278198 z" cy="55.93599980711937" cx="51.85549074082685" j="1" val="25" barHeight="123.0591995756626" barWidth="13.657954106302657"></path><path id="SvgjsPath1244" d="M 84.72405032219972 178.49619938278198 L 84.72405032219972 91.76115969910623 C 84.72405032219972 89.76115969910623 86.72405032219972 87.76115969910623 88.72405032219972 87.76115969910623 L 93.38200442850237 87.76115969910623 C 95.38200442850237 87.76115969910623 97.38200442850237 89.76115969910623 97.38200442850237 91.76115969910623 L 97.38200442850237 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 84.72405032219972 178.49619938278198 L 84.72405032219972 91.76115969910623 C 84.72405032219972 89.76115969910623 86.72405032219972 87.76115969910623 88.72405032219972 87.76115969910623 L 93.38200442850237 87.76115969910623 C 95.38200442850237 87.76115969910623 97.38200442850237 89.76115969910623 97.38200442850237 91.76115969910623 L 97.38200442850237 178.49619938278198 z " pathFrom="M 84.72405032219972 178.49619938278198 L 84.72405032219972 178.49619938278198 L 97.38200442850237 178.49619938278198 L 97.38200442850237 178.49619938278198 L 97.38200442850237 178.49619938278198 L 97.38200442850237 178.49619938278198 L 97.38200442850237 178.49619938278198 L 84.72405032219972 178.49619938278198 z" cy="87.26015969910623" cx="97.38200442850237" j="2" val="36" barHeight="91.73503968367575" barWidth="13.657954106302657"></path><path id="SvgjsPath1246" d="M 130.25056400987526 178.49619938278198 L 130.25056400987526 33.58771989970208 C 130.25056400987526 31.58771989970208 132.25056400987526 29.587719899702076 134.25056400987526 29.587719899702076 L 138.90851811617793 29.587719899702076 C 140.90851811617793 29.587719899702076 142.90851811617793 31.58771989970208 142.90851811617793 33.58771989970208 L 142.90851811617793 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 130.25056400987526 178.49619938278198 L 130.25056400987526 33.58771989970208 C 130.25056400987526 31.58771989970208 132.25056400987526 29.587719899702076 134.25056400987526 29.587719899702076 L 138.90851811617793 29.587719899702076 C 140.90851811617793 29.587719899702076 142.90851811617793 31.58771989970208 142.90851811617793 33.58771989970208 L 142.90851811617793 178.49619938278198 z " pathFrom="M 130.25056400987526 178.49619938278198 L 130.25056400987526 178.49619938278198 L 142.90851811617793 178.49619938278198 L 142.90851811617793 178.49619938278198 L 142.90851811617793 178.49619938278198 L 142.90851811617793 178.49619938278198 L 142.90851811617793 178.49619938278198 L 130.25056400987526 178.49619938278198 z" cy="29.086719899702075" cx="142.90851811617793" j="3" val="30" barHeight="149.9084794830799" barWidth="13.657954106302657"></path><path id="SvgjsPath1248" d="M 175.77707769755077 178.49619938278198 L 175.77707769755077 134.27251955251694 C 175.77707769755077 132.27251955251694 177.77707769755077 130.27251955251694 179.77707769755077 130.27251955251694 L 184.43503180385343 130.27251955251694 C 186.43503180385343 130.27251955251694 188.43503180385343 132.27251955251694 188.43503180385343 134.27251955251694 L 188.43503180385343 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 175.77707769755077 178.49619938278198 L 175.77707769755077 134.27251955251694 C 175.77707769755077 132.27251955251694 177.77707769755077 130.27251955251694 179.77707769755077 130.27251955251694 L 184.43503180385343 130.27251955251694 C 186.43503180385343 130.27251955251694 188.43503180385343 132.27251955251694 188.43503180385343 134.27251955251694 L 188.43503180385343 178.49619938278198 z " pathFrom="M 175.77707769755077 178.49619938278198 L 175.77707769755077 178.49619938278198 L 188.43503180385343 178.49619938278198 L 188.43503180385343 178.49619938278198 L 188.43503180385343 178.49619938278198 L 188.43503180385343 178.49619938278198 L 188.43503180385343 178.49619938278198 L 175.77707769755077 178.49619938278198 z" cy="129.77151955251693" cx="188.43503180385343" j="4" val="45" barHeight="49.22367983026504" barWidth="13.657954106302657"></path><path id="SvgjsPath1250" d="M 221.3035913852263 178.49619938278198 L 221.3035913852263 87.28627971453668 C 221.3035913852263 85.28627971453668 223.3035913852263 83.28627971453668 225.3035913852263 83.28627971453668 L 229.96154549152897 83.28627971453668 C 231.96154549152897 83.28627971453668 233.96154549152897 85.28627971453668 233.96154549152897 87.28627971453668 L 233.96154549152897 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 221.3035913852263 178.49619938278198 L 221.3035913852263 87.28627971453668 C 221.3035913852263 85.28627971453668 223.3035913852263 83.28627971453668 225.3035913852263 83.28627971453668 L 229.96154549152897 83.28627971453668 C 231.96154549152897 83.28627971453668 233.96154549152897 85.28627971453668 233.96154549152897 87.28627971453668 L 233.96154549152897 178.49619938278198 z " pathFrom="M 221.3035913852263 178.49619938278198 L 221.3035913852263 178.49619938278198 L 233.96154549152897 178.49619938278198 L 233.96154549152897 178.49619938278198 L 233.96154549152897 178.49619938278198 L 233.96154549152897 178.49619938278198 L 233.96154549152897 178.49619938278198 L 221.3035913852263 178.49619938278198 z" cy="82.78527971453667" cx="233.96154549152897" j="5" val="35" barHeight="96.2099196682453" barWidth="13.657954106302657"></path><path id="SvgjsPath1252" d="M 266.83010507290186 178.49619938278198 L 266.83010507290186 127.56019957566261 C 266.83010507290186 125.56019957566261 268.83010507290186 123.56019957566261 270.83010507290186 123.56019957566261 L 275.4880591792045 123.56019957566261 C 277.4880591792045 123.56019957566261 279.4880591792045 125.56019957566261 279.4880591792045 127.56019957566261 L 279.4880591792045 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 266.83010507290186 178.49619938278198 L 266.83010507290186 127.56019957566261 C 266.83010507290186 125.56019957566261 268.83010507290186 123.56019957566261 270.83010507290186 123.56019957566261 L 275.4880591792045 123.56019957566261 C 277.4880591792045 123.56019957566261 279.4880591792045 125.56019957566261 279.4880591792045 127.56019957566261 L 279.4880591792045 178.49619938278198 z " pathFrom="M 266.83010507290186 178.49619938278198 L 266.83010507290186 178.49619938278198 L 279.4880591792045 178.49619938278198 L 279.4880591792045 178.49619938278198 L 279.4880591792045 178.49619938278198 L 279.4880591792045 178.49619938278198 L 279.4880591792045 178.49619938278198 L 266.83010507290186 178.49619938278198 z" cy="123.0591995756626" cx="279.4880591792045" j="6" val="64" barHeight="55.935999807119366" barWidth="13.657954106302657"></path><path id="SvgjsPath1254" d="M 312.35661876057736 178.49619938278198 L 312.35661876057736 91.76115969910623 C 312.35661876057736 89.76115969910623 314.35661876057736 87.76115969910623 316.35661876057736 87.76115969910623 L 321.01457286688003 87.76115969910623 C 323.01457286688003 87.76115969910623 325.01457286688003 89.76115969910623 325.01457286688003 91.76115969910623 L 325.01457286688003 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 312.35661876057736 178.49619938278198 L 312.35661876057736 91.76115969910623 C 312.35661876057736 89.76115969910623 314.35661876057736 87.76115969910623 316.35661876057736 87.76115969910623 L 321.01457286688003 87.76115969910623 C 323.01457286688003 87.76115969910623 325.01457286688003 89.76115969910623 325.01457286688003 91.76115969910623 L 325.01457286688003 178.49619938278198 z " pathFrom="M 312.35661876057736 178.49619938278198 L 312.35661876057736 178.49619938278198 L 325.01457286688003 178.49619938278198 L 325.01457286688003 178.49619938278198 L 325.01457286688003 178.49619938278198 L 325.01457286688003 178.49619938278198 L 325.01457286688003 178.49619938278198 L 312.35661876057736 178.49619938278198 z" cy="87.26015969910623" cx="325.01457286688003" j="7" val="35" barHeight="91.73503968367575" barWidth="13.657954106302657"></path><path id="SvgjsPath1256" d="M 357.88313244825287 178.49619938278198 L 357.88313244825287 58.19955981483459 C 357.88313244825287 56.19955981483459 359.88313244825287 54.19955981483459 361.88313244825287 54.19955981483459 L 366.54108655455553 54.19955981483459 C 368.54108655455553 54.19955981483459 370.54108655455553 56.19955981483459 370.54108655455553 58.19955981483459 L 370.54108655455553 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 357.88313244825287 178.49619938278198 L 357.88313244825287 58.19955981483459 C 357.88313244825287 56.19955981483459 359.88313244825287 54.19955981483459 361.88313244825287 54.19955981483459 L 366.54108655455553 54.19955981483459 C 368.54108655455553 54.19955981483459 370.54108655455553 56.19955981483459 370.54108655455553 58.19955981483459 L 370.54108655455553 178.49619938278198 z " pathFrom="M 357.88313244825287 178.49619938278198 L 357.88313244825287 178.49619938278198 L 370.54108655455553 178.49619938278198 L 370.54108655455553 178.49619938278198 L 370.54108655455553 178.49619938278198 L 370.54108655455553 178.49619938278198 L 370.54108655455553 178.49619938278198 L 357.88313244825287 178.49619938278198 z" cy="53.698559814834596" cx="370.54108655455553" j="8" val="55" barHeight="125.29663956794738" barWidth="13.657954106302657"></path><path id="SvgjsPath1258" d="M 403.4096461359284 178.49619938278198 L 403.4096461359284 123.08531959109307 C 403.4096461359284 121.08531959109307 405.4096461359284 119.08531959109307 407.4096461359284 119.08531959109307 L 412.0676002422311 119.08531959109307 C 414.0676002422311 119.08531959109307 416.0676002422311 121.08531959109307 416.0676002422311 123.08531959109307 L 416.0676002422311 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 403.4096461359284 178.49619938278198 L 403.4096461359284 123.08531959109307 C 403.4096461359284 121.08531959109307 405.4096461359284 119.08531959109307 407.4096461359284 119.08531959109307 L 412.0676002422311 119.08531959109307 C 414.0676002422311 119.08531959109307 416.0676002422311 121.08531959109307 416.0676002422311 123.08531959109307 L 416.0676002422311 178.49619938278198 z " pathFrom="M 403.4096461359284 178.49619938278198 L 403.4096461359284 178.49619938278198 L 416.0676002422311 178.49619938278198 L 416.0676002422311 178.49619938278198 L 416.0676002422311 178.49619938278198 L 416.0676002422311 178.49619938278198 L 416.0676002422311 178.49619938278198 L 403.4096461359284 178.49619938278198 z" cy="118.58431959109306" cx="416.0676002422311" j="9" val="36" barHeight="60.41087979168891" barWidth="13.657954106302657"></path><path id="SvgjsPath1260" d="M 448.93615982360393 178.49619938278198 L 448.93615982360393 87.28627971453668 C 448.93615982360393 85.28627971453668 450.93615982360393 83.28627971453668 452.93615982360393 83.28627971453668 L 457.5941139299066 83.28627971453668 C 459.5941139299066 83.28627971453668 461.5941139299066 85.28627971453668 461.5941139299066 87.28627971453668 L 461.5941139299066 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 448.93615982360393 178.49619938278198 L 448.93615982360393 87.28627971453668 C 448.93615982360393 85.28627971453668 450.93615982360393 83.28627971453668 452.93615982360393 83.28627971453668 L 457.5941139299066 83.28627971453668 C 459.5941139299066 83.28627971453668 461.5941139299066 85.28627971453668 461.5941139299066 87.28627971453668 L 461.5941139299066 178.49619938278198 z " pathFrom="M 448.93615982360393 178.49619938278198 L 448.93615982360393 178.49619938278198 L 461.5941139299066 178.49619938278198 L 461.5941139299066 178.49619938278198 L 461.5941139299066 178.49619938278198 L 461.5941139299066 178.49619938278198 L 461.5941139299066 178.49619938278198 L 448.93615982360393 178.49619938278198 z" cy="82.78527971453667" cx="461.5941139299066" j="10" val="39" barHeight="96.2099196682453" barWidth="13.657954106302657"></path><path id="SvgjsPath1262" d="M 494.4626735112795 178.49619938278198 L 494.4626735112795 116.37299961423874 C 494.4626735112795 114.37299961423874 496.4626735112795 112.37299961423874 498.4626735112795 112.37299961423874 L 503.12062761758216 112.37299961423874 C 505.12062761758216 112.37299961423874 507.12062761758216 114.37299961423874 507.12062761758216 116.37299961423874 L 507.12062761758216 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 494.4626735112795 178.49619938278198 L 494.4626735112795 116.37299961423874 C 494.4626735112795 114.37299961423874 496.4626735112795 112.37299961423874 498.4626735112795 112.37299961423874 L 503.12062761758216 112.37299961423874 C 505.12062761758216 112.37299961423874 507.12062761758216 114.37299961423874 507.12062761758216 116.37299961423874 L 507.12062761758216 178.49619938278198 z " pathFrom="M 494.4626735112795 178.49619938278198 L 494.4626735112795 178.49619938278198 L 507.12062761758216 178.49619938278198 L 507.12062761758216 178.49619938278198 L 507.12062761758216 178.49619938278198 L 507.12062761758216 178.49619938278198 L 507.12062761758216 178.49619938278198 L 494.4626735112795 178.49619938278198 z" cy="111.87199961423873" cx="507.12062761758216" j="11" val="28" barHeight="67.12319976854324" barWidth="13.657954106302657"></path><path id="SvgjsPath1264" d="M 539.989187198955 178.49619938278198 L 539.989187198955 127.56019957566261 C 539.989187198955 125.56019957566261 541.989187198955 123.56019957566261 543.989187198955 123.56019957566261 L 548.6471413052577 123.56019957566261 C 550.6471413052577 123.56019957566261 552.6471413052577 125.56019957566261 552.6471413052577 127.56019957566261 L 552.6471413052577 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 539.989187198955 178.49619938278198 L 539.989187198955 127.56019957566261 C 539.989187198955 125.56019957566261 541.989187198955 123.56019957566261 543.989187198955 123.56019957566261 L 548.6471413052577 123.56019957566261 C 550.6471413052577 123.56019957566261 552.6471413052577 125.56019957566261 552.6471413052577 127.56019957566261 L 552.6471413052577 178.49619938278198 z " pathFrom="M 539.989187198955 178.49619938278198 L 539.989187198955 178.49619938278198 L 552.6471413052577 178.49619938278198 L 552.6471413052577 178.49619938278198 L 552.6471413052577 178.49619938278198 L 552.6471413052577 178.49619938278198 L 552.6471413052577 178.49619938278198 L 539.989187198955 178.49619938278198 z" cy="123.0591995756626" cx="552.6471413052577" j="12" val="15" barHeight="55.935999807119366" barWidth="13.657954106302657"></path><path id="SvgjsPath1266" d="M 585.5157008866305 178.49619938278198 L 585.5157008866305 82.81139972996712 C 585.5157008866305 80.81139972996712 587.5157008866305 78.81139972996712 589.5157008866305 78.81139972996712 L 594.1736549929332 78.81139972996712 C 596.1736549929332 78.81139972996712 598.1736549929332 80.81139972996712 598.1736549929332 82.81139972996712 L 598.1736549929332 178.49619938278198 z " fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-bar-area undefined" index="1" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 585.5157008866305 178.49619938278198 L 585.5157008866305 82.81139972996712 C 585.5157008866305 80.81139972996712 587.5157008866305 78.81139972996712 589.5157008866305 78.81139972996712 L 594.1736549929332 78.81139972996712 C 596.1736549929332 78.81139972996712 598.1736549929332 80.81139972996712 598.1736549929332 82.81139972996712 L 598.1736549929332 178.49619938278198 z " pathFrom="M 585.5157008866305 178.49619938278198 L 585.5157008866305 178.49619938278198 L 598.1736549929332 178.49619938278198 L 598.1736549929332 178.49619938278198 L 598.1736549929332 178.49619938278198 L 598.1736549929332 178.49619938278198 L 598.1736549929332 178.49619938278198 L 585.5157008866305 178.49619938278198 z" cy="78.31039972996712" cx="598.1736549929332" j="13" val="38" barHeight="100.68479965281486" barWidth="13.657954106302657"></path><g id="SvgjsG1237" class="apexcharts-bar-goals-markers"><g id="SvgjsG1239" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1241" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1243" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1245" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1247" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1249" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1251" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1253" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1255" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1257" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1259" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1261" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1263" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g><g id="SvgjsG1265" className="apexcharts-bar-goals-groups" class="apexcharts-hidden-element-shown" clip-path="url(#gridRectMarkerMask24miadne)"></g></g><g id="SvgjsG1238" class="apexcharts-bar-shadows apexcharts-hidden-element-shown"></g></g></g><g id="SvgjsG1267" class="apexcharts-line-series apexcharts-plot-series"><g id="SvgjsG1268" class="apexcharts-series" zIndex="0" seriesName="TEAMxA" data:longestSeries="true" rel="1" data:realIndex="0"><path id="SvgjsPath1298" d="M 0 111.87199961423873C 15.934279790686432 111.87199961423873 29.592233896989093 123.0591995756626 45.526513687675525 123.0591995756626C 61.46079347836196 123.0591995756626 75.11874758466462 98.4473596605301 91.05302737535105 98.4473596605301C 106.9873071660375 98.4473596605301 120.64526127234015 111.87199961423873 136.5795410630266 111.87199961423873C 152.513820853713 111.87199961423873 166.17177496001568 78.31039972996712 182.1060547507021 78.31039972996712C 198.04033454138855 78.31039972996712 211.6982886476912 100.68479965281486 227.63256843837763 100.68479965281486C 243.56684822906408 100.68479965281486 257.22480233536675 35.79903987655641 273.1590821260532 35.79903987655641C 289.09336191673964 35.79903987655641 302.75131602304225 100.68479965281486 318.6855958137287 100.68479965281486C 334.61987560441514 100.68479965281486 348.27782971071775 55.93599980711937 364.2121095014042 55.93599980711937C 380.14638929209065 55.93599980711937 393.8043433983933 98.4473596605301 409.73862318907976 98.4473596605301C 425.6729029797662 98.4473596605301 439.3308570860688 91.73503968367577 455.26513687675526 91.73503968367577C 471.1994166674417 91.73503968367577 484.8573707737444 116.34687959880829 500.7916505644308 116.34687959880829C 516.7259303551173 116.34687959880829 530.3838844614199 145.43359949851035 546.3181642521064 145.43359949851035C 562.2524440427928 145.43359949851035 575.9103981490954 93.97247967596054 591.8446779397818 93.97247967596054" fill="none" fill-opacity="1" stroke="#22c03c" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-line" index="0" clip-path="url(#gridRectBarMask24miadne)" pathTo="M 0 111.87199961423873C 15.934279790686432 111.87199961423873 29.592233896989093 123.0591995756626 45.526513687675525 123.0591995756626C 61.46079347836196 123.0591995756626 75.11874758466462 98.4473596605301 91.05302737535105 98.4473596605301C 106.9873071660375 98.4473596605301 120.64526127234015 111.87199961423873 136.5795410630266 111.87199961423873C 152.513820853713 111.87199961423873 166.17177496001568 78.31039972996712 182.1060547507021 78.31039972996712C 198.04033454138855 78.31039972996712 211.6982886476912 100.68479965281486 227.63256843837763 100.68479965281486C 243.56684822906408 100.68479965281486 257.22480233536675 35.79903987655641 273.1590821260532 35.79903987655641C 289.09336191673964 35.79903987655641 302.75131602304225 100.68479965281486 318.6855958137287 100.68479965281486C 334.61987560441514 100.68479965281486 348.27782971071775 55.93599980711937 364.2121095014042 55.93599980711937C 380.14638929209065 55.93599980711937 393.8043433983933 98.4473596605301 409.73862318907976 98.4473596605301C 425.6729029797662 98.4473596605301 439.3308570860688 91.73503968367577 455.26513687675526 91.73503968367577C 471.1994166674417 91.73503968367577 484.8573707737444 116.34687959880829 500.7916505644308 116.34687959880829C 516.7259303551173 116.34687959880829 530.3838844614199 145.43359949851035 546.3181642521064 145.43359949851035C 562.2524440427928 145.43359949851035 575.9103981490954 93.97247967596054 591.8446779397818 93.97247967596054" pathFrom="M 0 178.99519938278198 L 0 178.99519938278198 L 45.526513687675525 178.99519938278198 L 91.05302737535105 178.99519938278198 L 136.5795410630266 178.99519938278198 L 182.1060547507021 178.99519938278198 L 227.63256843837763 178.99519938278198 L 273.1590821260532 178.99519938278198 L 318.6855958137287 178.99519938278198 L 364.2121095014042 178.99519938278198 L 409.73862318907976 178.99519938278198 L 455.26513687675526 178.99519938278198 L 500.7916505644308 178.99519938278198 L 546.3181642521064 178.99519938278198 L 591.8446779397818 178.99519938278198" fill-rule="evenodd"></path><g id="SvgjsG1269" class="apexcharts-series-markers-wrap apexcharts-hidden-element-shown" data:realIndex="0"><g id="SvgjsG1271" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1272" d="M 0, 111.87199961423873 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="0" cy="111.87199961423873" shape="circle" class="apexcharts-marker wao9v7g9bk" rel="0" j="0" index="0" default-marker-size="2"></path><path id="SvgjsPath1273" d="M 45.526513687675525, 123.0591995756626 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="45.526513687675525" cy="123.0591995756626" shape="circle" class="apexcharts-marker w48vmfhwn" rel="1" j="1" index="0" default-marker-size="2"></path></g><g id="SvgjsG1274" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1275" d="M 91.05302737535105, 98.4473596605301 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="91.05302737535105" cy="98.4473596605301" shape="circle" class="apexcharts-marker wo4pa4vco" rel="2" j="2" index="0" default-marker-size="2"></path></g><g id="SvgjsG1276" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1277" d="M 136.5795410630266, 111.87199961423873 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="136.5795410630266" cy="111.87199961423873" shape="circle" class="apexcharts-marker we51o18xe" rel="3" j="3" index="0" default-marker-size="2"></path></g><g id="SvgjsG1278" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1279" d="M 182.1060547507021, 78.31039972996712 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="182.1060547507021" cy="78.31039972996712" shape="circle" class="apexcharts-marker wou96o4e8" rel="4" j="4" index="0" default-marker-size="2"></path></g><g id="SvgjsG1280" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1281" d="M 227.63256843837763, 100.68479965281486 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="227.63256843837763" cy="100.68479965281486" shape="circle" class="apexcharts-marker w1xd4eeze" rel="5" j="5" index="0" default-marker-size="2"></path></g><g id="SvgjsG1282" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1283" d="M 273.1590821260532, 35.79903987655641 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="273.1590821260532" cy="35.79903987655641" shape="circle" class="apexcharts-marker w51gkpgnc" rel="6" j="6" index="0" default-marker-size="2"></path></g><g id="SvgjsG1284" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1285" d="M 318.6855958137287, 100.68479965281486 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="318.6855958137287" cy="100.68479965281486" shape="circle" class="apexcharts-marker w2g3g3f83" rel="7" j="7" index="0" default-marker-size="2"></path></g><g id="SvgjsG1286" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1287" d="M 364.2121095014042, 55.93599980711937 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="364.2121095014042" cy="55.93599980711937" shape="circle" class="apexcharts-marker whw1j6q0d" rel="8" j="8" index="0" default-marker-size="2"></path></g><g id="SvgjsG1288" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1289" d="M 409.73862318907976, 98.4473596605301 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="409.73862318907976" cy="98.4473596605301" shape="circle" class="apexcharts-marker wfgshe5xef" rel="9" j="9" index="0" default-marker-size="2"></path></g><g id="SvgjsG1290" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1291" d="M 455.26513687675526, 91.73503968367577 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="455.26513687675526" cy="91.73503968367577" shape="circle" class="apexcharts-marker wokb3d5lg" rel="10" j="10" index="0" default-marker-size="2"></path></g><g id="SvgjsG1292" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1293" d="M 500.7916505644308, 116.34687959880829 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="500.7916505644308" cy="116.34687959880829" shape="circle" class="apexcharts-marker wyrhmpgt6" rel="11" j="11" index="0" default-marker-size="2"></path></g><g id="SvgjsG1294" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1295" d="M 546.3181642521064, 145.43359949851035 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="546.3181642521064" cy="145.43359949851035" shape="circle" class="apexcharts-marker wnhpzmsrph" rel="12" j="12" index="0" default-marker-size="2"></path></g><g id="SvgjsG1296" class="apexcharts-series-markers" clip-path="url(#gridRectMarkerMask24miadne)"><path id="SvgjsPath1297" d="M 591.8446779397818, 93.97247967596054 
           m -2, 0 
           a 2,2 0 1,0 4,0 
           a 2,2 0 1,0 -4,0" fill="#22c03c" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="591.8446779397818" cy="93.97247967596054" shape="circle" class="apexcharts-marker wuvnjh5g3" rel="13" j="13" index="0" default-marker-size="2"></path></g></g></g><g id="SvgjsG1236" class="apexcharts-datalabels apexcharts-hidden-element-shown" data:realIndex="1"></g><g id="SvgjsG1270" class="apexcharts-datalabels" data:realIndex="0"></g></g><line id="SvgjsLine1310" x1="-14.318822853381816" y1="0" x2="606.1635007931636" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1311" x1="-14.318822853381816" y1="0" x2="606.1635007931636" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g id="SvgjsG1312" class="apexcharts-xaxis" transform="translate(0, 0)"><g id="SvgjsG1313" class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"><text id="SvgjsText1315" font-family="Helvetica, Arial, sans-serif" x="0" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1316">Jan</tspan><title>Jan</title></text><text id="SvgjsText1318" font-family="Helvetica, Arial, sans-serif" x="45.52651368767552" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1319">Feb</tspan><title>Feb</title></text><text id="SvgjsText1321" font-family="Helvetica, Arial, sans-serif" x="91.05302737535105" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1322">Mar</tspan><title>Mar</title></text><text id="SvgjsText1324" font-family="Helvetica, Arial, sans-serif" x="136.5795410630266" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1325">Apr</tspan><title>Apr</title></text><text id="SvgjsText1327" font-family="Helvetica, Arial, sans-serif" x="182.10605475070213" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1328">May</tspan><title>May</title></text><text id="SvgjsText1330" font-family="Helvetica, Arial, sans-serif" x="227.63256843837766" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1331">Jun</tspan><title>Jun</title></text><text id="SvgjsText1333" font-family="Helvetica, Arial, sans-serif" x="273.15908212605314" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1334">July</tspan><title>July</title></text><text id="SvgjsText1336" font-family="Helvetica, Arial, sans-serif" x="318.68559581372864" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1337">Aug</tspan><title>Aug</title></text><text id="SvgjsText1339" font-family="Helvetica, Arial, sans-serif" x="364.21210950140414" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1340">Sep</tspan><title>Sep</title></text><text id="SvgjsText1342" font-family="Helvetica, Arial, sans-serif" x="409.73862318907965" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1343">Oct</tspan><title>Oct</title></text><text id="SvgjsText1345" font-family="Helvetica, Arial, sans-serif" x="455.26513687675515" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1346">Sep</tspan><title>Sep</title></text><text id="SvgjsText1348" font-family="Helvetica, Arial, sans-serif" x="500.7916505644307" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1349">Oct</tspan><title>Oct</title></text><text id="SvgjsText1351" font-family="Helvetica, Arial, sans-serif" x="546.3181642521063" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1352">Nov</tspan><title>Nov</title></text><text id="SvgjsText1354" font-family="Helvetica, Arial, sans-serif" x="591.8446779397818" y="206.99519938278198" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1355">dec</tspan><title>dec</title></text></g></g><g id="SvgjsG1373" class="apexcharts-yaxis-annotations"></g><g id="SvgjsG1374" class="apexcharts-xaxis-annotations"></g><g id="SvgjsG1375" class="apexcharts-point-annotations"></g><rect id="SvgjsRect1376" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe" class="apexcharts-zoom-rect"></rect><rect id="SvgjsRect1377" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe" class="apexcharts-selection-rect"></rect></g></svg><div class="apexcharts-tooltip apexcharts-theme-light"><div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(34, 192, 60);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-1" style="order: 2;"><span class="apexcharts-tooltip-marker" style="background-color: var(--primary-color);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-xaxistooltip apexcharts-xaxistooltip-bottom apexcharts-theme-light"><div class="apexcharts-xaxistooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light"><div class="apexcharts-yaxistooltip-text"></div></div></div></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12">
                            <div class="row row-sm">
                                <div class="col-sm-6 col-lg-6">
                                    <div class="card overflow-hidden">
                                        <div class="card-body">
                                            <div class="d-flex">
                                                <div class="me-2">
                                                    <div class="mb-0 fw-semibold text-dark">Daily Users</div>
                                                    <h3 class="mt-1 mb-1 text-dark fw-semibold">4,304</h3>
                                                    <div class="text-muted fs-12 mt-2"><i class="fe fe-arrow-up-right text-success me-1"></i>
                                                        <span class="fw-bold fs-12 text-primary">6.05%</span> Since last month
                                                    </div>
                                                </div>
                                                <i class="fe fe-user ms-auto my-auto bg-primary bg-opacity-25 avatar-lg avatar-bg text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card overflow-hidden">
                                        <div class="card-body">
                                            <div class="d-flex">
                                                <div class="me-2">
                                                    <div class="mb-0 fw-semibold text-dark">Sessions</div>
                                                    <h3 class="mt-1 mb-1 text-dark fw-semibold">46.4K</h3>
                                                    <div class="text-muted fs-12 mt-2"><i class="fe fe-arrow-up-right text-success me-1"></i>
                                                        <span class="fw-bold fs-12 text-success">4.12%</span> Since last month
                                                    </div>
                                                </div>
                                                <i class="fe fe-database ms-auto my-auto bg-secondary bg-opacity-25 avatar-lg avatar-bg text-secondary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-6">
                                    <div class="card overflow-hidden">
                                        <div class="card-body">
                                            <div class="d-flex">
                                                <div class="me-2">
                                                    <div class="mb-0 fw-semibold text-dark">Bounce Rate</div>
                                                    <h3 class="mt-1 mb-1 text-dark fw-semibold">25.04%</h3>
                                                    <div class="text-muted fs-12 mt-2"><i class="fe fe-arrow-up-right text-warning me-1"></i>
                                                        <span class="fw-bold fs-12 text-warning">0.20%</span> Since last month
                                                    </div>
                                                </div>
                                                <i class="fe fe-clock ms-auto my-auto bg-warning bg-opacity-25 avatar-lg avatar-bg text-warning"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card overflow-hidden">
                                        <div class="card-body">
                                            <div class="d-flex">
                                                <div class="me-2">
                                                    <div class="mb-0 fw-semibold text-dark">Subscribers</div>
                                                    <h3 class="mt-1 mb-1 text-dark fw-semibold">10K</h3>
                                                    <div class="text-muted fs-12 mt-2"><i class="fe fe-arrow-up-right text-danger me-1"></i>
                                                        <span class="fw-bold fs-12 text-danger">2.20%</span> Since last month
                                                    </div>
                                                </div>
                                                <i class="fe fe-bell ms-auto my-auto bg-danger bg-opacity-25 avatar-lg avatar-bg text-danger"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row row-sm">
                                <div class="col-12">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header pb-0 border-bottom-0">
                                            <h3 class="card-title fs-22 fw-semibold">Deliverables</h3>
                                        </div>
                                        <div class="card-body padding-top-spacing">
                                            <div class="d-block d-sm-inline-flex align-items-center my-3">
                                                <p class="mb-0 me-5"> <span class="legend bg-info"></span>Marketing Strategy</p>
                                                <p class="mb-0 me-5"> <span class="legend bg-teal"></span>Engaging Audience</p>
                                                <p class="mb-0 me-5"> <span class="legend bg-pink"></span>Others</p>
                                            </div>
                                            <div class="progress-stacked br-10">
                                                <div class="progress" role="progressbar" aria-label="Segment one" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 25%">
                                                <div class="progress-bar bg-info">20%</div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment two" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" style="width: 30%">
                                                <div class="progress-bar bg-teal">30%</div>
                                                </div>
                                                <div class="progress" role="progressbar" aria-label="Segment three" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width: 50%">
                                                <div class="progress-bar bg-pink">50%</div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start::row-2 -->
                    <div class="row">
                        <div class="col-xl-5 col-lg-12 col-md-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header">
                                    <h3 class="card-title">Most Visited Pages By Country</h3>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table border-0 mb-0 text-nowrap">
                                            <thead class="bg-light border-bottom-0">
                                                <tr class="border-bottom">
                                                    <th class="border-top-0 bg-light text-dark fw-semibold ps-4 fs-13">Country</th>
                                                    <th class="border-top-0 bg-light text-dark fw-semibold fs-13">Active Page</th>
                                                    <th class="border-top-0 bg-light text-dark fw-semibold fs-13">Active Users</th>
                                                    <th class="border-top-0 bg-light text-dark fw-semibold text-end pe-4 fs-13">%Visits</th>
                                                </tr>
                                            </thead>
                                            <tbody class="text-dark">
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/flags/canada_flag.jpg" class="avatar avatar-sm" alt="country-image">
                                                        <p class="mb-0 mx-2">Canada</p>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="fw-semibold d-flex align-items-center text-dark">
                                                            /Pages/news-1204 <i class="fe fe-external-link fs-12 ms-2"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-center text-muted">
                                                        45
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold">86.29%</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/flags/germany_flag.jpg" class="avatar avatar-sm" alt="country-image">
                                                        <p class="mb-0 mx-2">Germany</p>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="fw-semibold d-flex align-items-center text-dark">
                                                            /Store/news-2460 <i class="fe fe-external-link fs-12 ms-2"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-center text-muted">
                                                        20
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold">40.04%</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/flags/india_flag.jpg" class="avatar avatar-sm" alt="country-image">
                                                        <p class="mb-0 mx-2">India</p>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="fw-semibold d-flex align-items-center text-dark">
                                                            /Pages/Dashboard-UI_Kit <i class="fe fe-external-link fs-12 ms-2"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-center text-muted">38</td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold">28.42%</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/flags/russia_flag.jpg" class="avatar avatar-sm" alt="country-image">
                                                        <p class="mb-0 mx-2">Russia</p>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="fw-semibold d-flex align-items-center text-dark">
                                                            /Pages/news-4521 <i class="fe fe-external-link fs-12 ms-2"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-center text-muted">19</td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold">22.10%</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/flags/us_flag.jpg" class="avatar avatar-sm" alt="country-image">
                                                        <p class="mb-0 mx-2">USA</p>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="fw-semibold d-flex align-items-center text-dark">
                                                            /Store <i class="fe fe-external-link fs-12 ms-2"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-center text-muted">22</td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold">21.29%</span>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img src="https://laravelui.spruko.com/sparic/build/assets/images/flags/mexico_flag.jpg" class="avatar avatar-sm" alt="country-image">
                                                        <p class="mb-0 mx-2">Mexico</p>
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);" class="fw-semibold d-flex align-items-center text-dark">
                                                            /Store/Cart.html <i class="fe fe-external-link fs-12 ms-2"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-center text-muted">42</td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold">50.12%</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-12 col-md-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3 class="card-title">Browser Usage</h3>
                                    <div class="dropdown">
                                        <button type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-primary-light fw-semibold">
                                            <i class="fe fe-external-link"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" role="menu">
                                            <li><a class="dropdown-item" href="javascript:void(0);">Seconds</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">Minutes</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0);">Hours</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- card-header -->
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table border-0 mb-0 text-nowrap">
                                            <thead class="bg-light border-bottom-0">
                                                <tr class="border-bottom">
                                                    <th class="border-top-0 bg-light text-dark fw-semibold ps-4 fs-13">Browser</th>
                                                    <th class="border-top-0 bg-light text-dark fw-semibold fs-13">Sessions</th>
                                                    <th class="border-top-0 bg-light text-dark fw-semibold text-end pe-4 fs-13">Bounce Rate</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img alt="browser-image" class="avatar avatar-md br-4 me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/browsers/1.png">
                                                        <p class="fw-semibold text-dark mb-0">Chrome</p>
                                                    </td>
                                                    <td>
                                                        <span class="!fs-14px text-dark fw-semibold">26,230</span>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold"><i class="fe fe-arrow-up text-success me-1"></i>86.29%</span>
                                                        <div class="progress progress-xs h-1">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-85" style="width: 86%">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img alt="browser-image" class="avatar avatar-md br-4 me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/browsers/4.png">
                                                        <p class="fw-semibold text-dark mb-0">Opera</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-1 mt-1 text-dark fw-semibold">12,420</p>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold"><i class="fe fe-arrow-down text-danger me-1"></i>42.05%</span>
                                                        <div class="progress progress-xs h-1">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-43" style="width: 43%">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img alt="browser-image" class="avatar avatar-md br-4 me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/browsers/5.png">
                                                        <p class="fw-semibold text-dark mb-0">Safari</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-1 mt-1 text-dark fw-semibold">23,120</p>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold"><i class="fe fe-arrow-up text-success me-1"></i>30.52%</span>
                                                        <div class="progress progress-xs h-1">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-31" style="width: 31%">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img alt="browser-image" class="avatar avatar-md br-4 me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/browsers/3.png">
                                                        <p class="fw-semibold text-dark mb-0">Firefox</p>
                                                    </td>
                                                    <td>
                                                        <p class="mb-1 mt-1 text-dark fw-semibold">42,021</p>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <span class="fw-semibold"><i class="fe fe-arrow-up text-success me-1"></i>26.65%</span>
                                                        <div class="progress progress-xs h-1">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-27" style="width: 27%">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="border-bottom">
                                                    <td class="ps-4 padding-space d-flex align-items-center border-bottom-0">
                                                        <img alt="browser-image" class="avatar avatar-md br-4 me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/browsers/2.png">
                                                        <p class="fw-semibold text-dark mb-0">Edge</p>
                                                    </td>
                                                    <td class="pb-0">
                                                        <p class="mt-1 text-dark fw-semibold">20,402</p>
                                                    </td>
                                                    <td class="text-end pe-4 pb-0">
                                                        <span class="fw-semibold"><i class="fe fe-arrow-down text-danger me-1"></i>34.12%</span>
                                                        <div class="progress progress-xs mb-3 h-1" role="progressbar" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100">
                                                            <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 34%"></div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-12 col-md-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3 class="card-title">Viewing From Devices</h3>
                                </div>
                                <div class="card-body px-0 py-2">
                                    <div id="viewing-devices" style="min-height: 268px;"><div id="apexchartskbmy1aox" class="apexcharts-canvas apexchartskbmy1aox apexcharts-theme-" style="width: 290px; height: 268px;"><svg id="SvgjsSvg1194" width="290" height="268" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="290" height="268"><div class="apexcharts-legend" xmlns="http://www.w3.org/1999/xhtml"></div><style type="text/css">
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
      }</style></foreignObject><g id="SvgjsG1196" class="apexcharts-inner apexcharts-graphical" transform="translate(12.5, 0)"><defs id="SvgjsDefs1195"><clipPath id="gridRectMaskkbmy1aox"><rect id="SvgjsRect1197" width="265" height="265" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMaskkbmy1aox"><rect id="SvgjsRect1198" width="271" height="271" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMaskkbmy1aox"><rect id="SvgjsRect1199" width="265" height="265" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMaskkbmy1aox"></clipPath><clipPath id="nonForecastMaskkbmy1aox"></clipPath></defs><g id="SvgjsG1202" class="apexcharts-pie"><g id="SvgjsG1203" transform="translate(0, 0) scale(1)"><circle id="SvgjsCircle1204" r="92.45121951219512" cx="132.5" cy="132.5" fill="transparent"></circle><g id="SvgjsG1205" class="apexcharts-slices"><g id="SvgjsG1206" class="apexcharts-series apexcharts-pie-series" seriesName="series-1" rel="1" data:realIndex="0"><path id="SvgjsPath1207" d="M 132.5 9.231707317073159 A 123.26829268292684 123.26829268292684 0 0 1 217.27153817183418 221.99222478486595 L 196.07865362887563 199.61916858864947 A 92.45121951219512 92.45121951219512 0 0 0 132.5 40.048780487804876 L 132.5 9.231707317073159 z " fill="var(--primary-color)" fill-opacity="1" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-0" index="0" j="0" data:angle="136.55172413793105" data:startAngle="0" data:strokeWidth="2" data:value="44" data:pathOrig="M 132.5 9.231707317073159 A 123.26829268292684 123.26829268292684 0 0 1 217.27153817183418 221.99222478486595 L 196.07865362887563 199.61916858864947 A 92.45121951219512 92.45121951219512 0 0 0 132.5 40.048780487804876 L 132.5 9.231707317073159 z " stroke="#ffffff"></path></g><g id="SvgjsG1208" class="apexcharts-series apexcharts-pie-series" seriesName="series-2" rel="2" data:realIndex="1"><path id="SvgjsPath1209" d="M 217.27153817183418 221.99222478486595 A 123.26829268292684 123.26829268292684 0 0 1 34.36696697374816 57.90120771733443 L 58.900225230311136 76.55090578800083 A 92.45121951219512 92.45121951219512 0 0 0 196.07865362887563 199.61916858864947 L 217.27153817183418 221.99222478486595 z " fill="rgba(94,186,0,1)" fill-opacity="1" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-1" index="0" j="1" data:angle="170.68965517241378" data:startAngle="136.55172413793105" data:strokeWidth="2" data:value="55" data:pathOrig="M 217.27153817183418 221.99222478486595 A 123.26829268292684 123.26829268292684 0 0 1 34.36696697374816 57.90120771733443 L 58.900225230311136 76.55090578800083 A 92.45121951219512 92.45121951219512 0 0 0 196.07865362887563 199.61916858864947 L 217.27153817183418 221.99222478486595 z " stroke="#ffffff"></path></g><g id="SvgjsG1210" class="apexcharts-series apexcharts-pie-series" seriesName="series-3" rel="3" data:realIndex="2"><path id="SvgjsPath1211" d="M 34.36696697374816 57.90120771733443 A 123.26829268292684 123.26829268292684 0 0 1 132.4784856244029 9.231709194556615 L 132.4838642183022 40.04878189591747 A 92.45121951219512 92.45121951219512 0 0 0 58.900225230311136 76.55090578800083 L 34.36696697374816 57.90120771733443 z " fill="rgba(243,94,144,1)" fill-opacity="1" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-pie-area apexcharts-donut-slice-2" index="0" j="2" data:angle="52.758620689655174" data:startAngle="307.2413793103448" data:strokeWidth="2" data:value="17" data:pathOrig="M 34.36696697374816 57.90120771733443 A 123.26829268292684 123.26829268292684 0 0 1 132.4784856244029 9.231709194556615 L 132.4838642183022 40.04878189591747 A 92.45121951219512 92.45121951219512 0 0 0 58.900225230311136 76.55090578800083 L 34.36696697374816 57.90120771733443 z " stroke="#ffffff"></path></g></g></g><g id="SvgjsG1200" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"><text id="SvgjsText1212" font-family="Helvetica, Arial, sans-serif" x="132.5" y="128.5" text-anchor="middle" dominant-baseline="auto" font-size="22px" font-weight="600" fill="#495057" class="apexcharts-text apexcharts-datalabel-label" style="font-family: Helvetica, Arial, sans-serif;">Total</text><text id="SvgjsText1213" font-family="Helvetica, Arial, sans-serif" x="132.5" y="156.5" text-anchor="middle" dominant-baseline="auto" font-size="18px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-datalabel-value" style="font-family: Helvetica, Arial, sans-serif;">116</text></g></g><line id="SvgjsLine1214" x1="0" y1="0" x2="265" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1215" x1="0" y1="0" x2="265" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line></g><g id="SvgjsG1201" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g></svg><div class="apexcharts-tooltip apexcharts-theme-dark"><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1;"><span class="apexcharts-tooltip-marker" style="background-color: var(--primary-color);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-1" style="order: 2;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(94, 186, 0);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-2" style="order: 3;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(243, 94, 144);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div></div></div>
                                </div>
                                <div class="card-footer d-flex justify-content-evenly overflow-scroll">
                                    <div>
                                        <h6 class="mb-0 text-dark fw-semibold d-flex justify-content-center mb-1"><i class="fe fe-airplay text-primary mx-1"></i> 40.32%</h6>
                                        <p class="text-muted ms-2 mb-0">Desktop</p>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-dark fw-semibold d-flex justify-content-center mb-1"><i class="fe fe-smartphone text-secondary mx-1"></i>10.73%</h6>
                                        <p class="text-muted ms-2 mb-0">Mobile</p>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-dark fw-semibold d-flex justify-content-center mb-1"><i class="fe fe-tablet text-pink mx-1"></i>14.12%</h6>
                                        <p class="text-muted ms-2 mb-0">Tablet</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End::row-2 -->

                    <!-- Start::row-3 -->
                    <div class="row">
                        <div class="col-12 col-sm-12">
                            <div class="card custom-card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3 class="card-title">Product Details</h3>
                                    <a href="javascript:void(0);" class="fw-semibold btn btn-sm btn-primary"><i class="fe fe-file-text"></i> Download Report
                                    </a>
                                </div>
                                <div class="card-body">
                                    <div class="row d-flex justify-content-between align-items-center">
                                        <div class="col-sm-12 col-md-6 mb-3">
                                            <div class="dataTables_length" id="data-table3_length">
                                                <label class="d-flex align-items-center gap-1">Show
                                                    <select name="data-table3_length" aria-controls="data-table3" class="form-select form-select-sm select2 select2-hidden-accessible options-width" tabindex="-1" aria-hidden="true">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                    <!-- <span class="select2 select2-container select2-container--default" dir="ltr" style="width: 60px;">
                                                        <span class="selection">
                                                            <span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-data-table3_length-l2-container">
                                                                <span class="select2-selection__rendered" id="select2-data-table3_length-l2-container" title="10">10</span>
                                                                <span class="select2-selection__arrow" role="presentation">
                                                                    <b role="presentation"></b>
                                                                </span>
                                                            </span>
                                                        </span>
                                                        <span class="dropdown-wrapper" aria-hidden="true"></span>
                                                    </span> -->
                                                    entries
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-6 mb-3">
                                            <div id="data-table3_filter" class="dataTables_filter">
                                                <label><input type="search" class="form-control" placeholder="Search..." aria-controls="data-table3"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-span-12">
                                            <div class="table-responsive">
                                                <table id="data-table3" class="table table-bordered text-nowrap mb-0">
                                                    <thead class="text-dark">
                                                        <tr>
                                                            <th class="fw-semibold">Product ID</th>
                                                            <th class="fw-semibold">Product</th>
                                                            <th class="fw-semibold">Quantity</th>
                                                            <th class="fw-semibold">Price</th>
                                                            <th class="fw-semibold">Payment Mode</th>
                                                            <th class="fw-semibold">Status</th>
                                                            <th class="fw-semibold">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#42503</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img alt="person-picture" class="avatar avatar-sm cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/4.jpg">
                                                                    <h6 class="mb-0 fw-semibold text-dark fs-13">Smart Watches</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">02</td>
                                                            <td class="fw-semibold text-dark">$10,000</td>
                                                            <td class="text-dark fw-semibold">Cash on delivered</td>
                                                            <td><span class="badge bg-primary-transparent text-primary">Available</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#456832</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img alt="person-picture" class="avatar avatar-sm cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/19.jpg">
                                                                    <h6 class="mb-0 fs-13 fw-semibold text-dark">Home Furnitures</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">04</td>
                                                            <td class="fw-semibold text-dark">$2,200</td>
                                                            <td class="text-dark fw-semibold">Online Payment</td>
                                                            <td><span class="badge bg-warning-transparent text-warning fw-semibold">Limited</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#32054</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img alt="person-picture" class="avatar avatar-sm cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/13.jpg">
                                                                    <h6 class="mb-0 fs-13 fw-semibold text-dark">Mobiles</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">03</td>
                                                            <td class="fw-semibold text-dark">$9,100</td>
                                                            <td class="text-dark fw-semibold">Cash on delivered</td>
                                                            <td><span class="badge bg-danger-transparent text-danger fw-semibold">No stock</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#85423</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex border-bottom-0">
                                                                    <div>
                                                                        <span class="avatar avatar-sm me-2"><img src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/16.jpg" alt="img" class="br-7 cover-image"></span>
                                                                    </div>
                                                                    <div class="flex-1 my-auto">
                                                                        <h6 class="mb-0 fs-13 fw-semibold text-dark">HP 200 Mouse &amp; Wireless Headphones</h6>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">02</td>
                                                            <td class="fw-semibold text-dark">$2,987</td>
                                                            <td class="text-dark fw-semibold">Online Payment</td>
                                                            <td><span class="badge bg-danger-transparent text-danger fw-semibold">No stock</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#61203</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img alt="person-picture" class="avatar avatar-sm cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/15.jpg">
                                                                    <h6 class="mb-0 fs-13 fw-semibold text-dark">Digital Camera</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">01</td>
                                                            <td class="fw-semibold text-dark">$10,987</td>
                                                            <td class="text-dark fw-semibold">Cash on delivered</td>
                                                            <td><span class="badge bg-success-transparent text-success fw-semibold">Available</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#03215</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img alt="person-picture" class="avatar avatar-sm cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/18.jpg">
                                                                    <h6 class="mb-0 fs-13 fw-semibold text-dark">Clothes</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">04</td>
                                                            <td class="fw-semibold text-dark">$1,700</td>
                                                            <td class="text-dark fw-semibold">Online Payment</td>
                                                            <td><span class="badge bg-success-transparent text-success fw-semibold">Available</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#63210</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img alt="person-picture" class="avatar avatar-sm cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/12.jpg">
                                                                    <h6 class="mb-0 fs-13 fw-semibold text-dark">Dell Laptops</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">02</td>
                                                            <td class="fw-semibold text-dark">$452</td>
                                                            <td class="text-dark fw-semibold">Cash On delivered</td>
                                                            <td><span class="badge bg-warning-transparent text-warning fw-semibold">Limited</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#30215</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img alt="person-picture" class="avatar avatar-sm cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/17.jpg">
                                                                    <h6 class="mb-0 fs-13 fw-semibold text-dark">Dell Monitors</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">02</td>
                                                            <td class="fw-semibold text-dark">$2,700</td>
                                                            <td class="text-dark fw-semibold">Online Payment</td>
                                                            <td><span class="badge bg-success-transparent text-success fw-semibold">Available</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6 class="mb-0 fw-semibold text-primary">#42150</h6>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img alt="person-picture" class="avatar avatar-sm cover-image me-2" src="https://laravelui.spruko.com/sparic/build/assets/images/ecommerce/jpg/6.jpg">
                                                                    <h6 class="mb-0 fs-13 fw-semibold text-dark">Laptop Bags</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold text-muted">01</td>
                                                            <td class="fw-semibold text-dark">$428</td>
                                                            <td class="text-dark fw-semibold">Cash On delivered</td>
                                                            <td><span class="badge bg-warning-transparent text-warning fw-semibold">Limited</span></td>
                                                            <td>
                                                                <button type="button" class="btn bg-info-transparent">
                                                                    <i class="fe fe-edit text-info align-middle"></i>
                                                                </button>
                                                                <button type="button" class="btn bg-danger-transparent">
                                                                    <i class="fe fe-trash-2 text-danger align-middle"></i>
                                                                </button>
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
                                        <div> Showing 1 to 9 of 9 Entries <i class="bi bi-arrow-right ms-2 fw-semibold right-arrow-rotate"></i> </div>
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
                    </div>
                    <!-- End::row-3 -->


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
