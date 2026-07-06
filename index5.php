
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard05</a></li>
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
                        <div class="col-xxl-3 col-xl-12 col-md-12">
                            <div class="row row-cols-xxl-1 row-cols-xl-1 row-cols-md-2">
                                <div class="col">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header d-flex justify-content-between allign-items-center">
                                            <div class="bitcoin d-flex align-items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 100 100" class="bg-primary-transparent p-2 br-4"><circle cx="50" cy="50" r="49" fill="#345d9d"></circle><path fill="#fff" d="M78.929 67.257a1.501 1.501 0 0 0-1.15-.604c-9.834-.348-19.475-.528-28.824-.694 1.015-4.214 2.219-8.517 3.378-12.788.111-.132.297-.308.325-.331 1.263-.518 2.568-1.052 3.769-1.381 3.707-.887 5.815-3.083 6.262-6.502.192-1.207.79-2.563 1.107-3.835.328-1.108-.846-2.209-1.931-1.801a129.752 129.752 0 0 0-6.411 2.344c.423-1.595.84-3.177 1.254-4.748 1.362-5.167 2.648-10.048 4.042-15.012A1.5 1.5 0 0 0 59.305 20H42.024c-1.981 0-3.021.807-3.362 2.614l-7.957 28.25c-.024.102-.03.225-.151.248-1.658.693-3.508 1.249-5.212 1.946-.961.113-1.886.688-2.067 1.668a92.007 92.007 0 0 0-2.445 7.577 1.5 1.5 0 0 0 2.014 1.791 166.4 166.4 0 0 1 4.828-1.912c-.604 2.211-1.207 4.39-1.81 6.568-.855 3.09-1.711 6.179-2.567 9.359A1.503 1.503 0 0 0 24.743 80h48.996c.687 0 2.51 0 2.987-2.282.292-1.394.712-2.707 1.156-4.097l.326-1.025a1.45 1.45 0 0 0 .052-.228c.139-.928.392-1.871.685-2.963l.232-.873a1.5 1.5 0 0 0-.248-1.275z"></path></svg>
                                                <div>
                                                    <p class="mb-1 ms-3 fw-semibold">Litecoin</p>
                                                    <h6 class="mb-0 text-dark ms-3 fw-bold fs-13 w-100">$ 364,248</h6>
                                                </div>
                                            </div>
                                            <div id="litcoinChart" style="min-height: 50px;" class=""><div id="apexchartsc7rf29ov" class="apexcharts-canvas apexchartsc7rf29ov apexcharts-theme-" style="width: 100px; height: 50px;"><svg id="SvgjsSvg1682" width="100" height="50" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="100" height="50"><div class="apexcharts-legend" xmlns="http://www.w3.org/1999/xhtml" style="max-height: 25px;"></div><style type="text/css">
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
      }</style></foreignObject><rect id="SvgjsRect1687" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe"></rect><g id="SvgjsG1692" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1693" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1736" class="apexcharts-yaxis" rel="0" transform="translate(-18, 0)"></g><g id="SvgjsG1684" class="apexcharts-inner apexcharts-graphical" transform="translate(0, 1)"><defs id="SvgjsDefs1683"><clipPath id="gridRectMaskc7rf29ov"><rect id="SvgjsRect1689" width="100" height="48" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMaskc7rf29ov"><rect id="SvgjsRect1690" width="106" height="54" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMaskc7rf29ov"><rect id="SvgjsRect1691" width="100" height="48" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMaskc7rf29ov"></clipPath><clipPath id="nonForecastMaskc7rf29ov"></clipPath></defs><line id="SvgjsLine1688" x1="99.5" y1="0" x2="99.5" y2="48" stroke="#b6b6b6" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-xcrosshairs" x="99.5" y="0" width="1" height="48" fill="#b1b9c4" filter="none" fill-opacity="0.9" stroke-width="1"></line><g id="SvgjsG1699" class="apexcharts-grid"><g id="SvgjsG1700" class="apexcharts-gridlines-horizontal" style="display: none;"><line id="SvgjsLine1703" x1="0" y1="0" x2="100" y2="0" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1704" x1="0" y1="24" x2="100" y2="24" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1705" x1="0" y1="48" x2="100" y2="48" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1701" class="apexcharts-gridlines-vertical" style="display: none;"></g><line id="SvgjsLine1707" x1="0" y1="48" x2="100" y2="48" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line id="SvgjsLine1706" x1="0" y1="1" x2="0" y2="48" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g id="SvgjsG1702" class="apexcharts-grid-borders" style="display: none;"></g><g id="SvgjsG1694" class="apexcharts-line-series apexcharts-plot-series"><g id="SvgjsG1695" class="apexcharts-series" zIndex="0" seriesName="TotalxIncome" data:longestSeries="true" rel="1" data:realIndex="0"><path id="SvgjsPath1698" d="M 0 48C 1.5217391304347825 48 2.8260869565217392 31.200000000000003 4.3478260869565215 31.200000000000003C 5.869565217391304 31.200000000000003 7.173913043478261 28.32 8.695652173913043 28.32C 10.217391304347826 28.32 11.521739130434781 31.200000000000003 13.043478260869565 31.200000000000003C 14.565217391304348 31.200000000000003 15.869565217391303 35.04 17.391304347826086 35.04C 18.913043478260867 35.04 20.217391304347828 3.3600000000000065 21.73913043478261 3.3600000000000065C 23.26086956521739 3.3600000000000065 24.565217391304348 22.560000000000002 26.08695652173913 22.560000000000002C 27.608695652173914 22.560000000000002 28.913043478260867 18.720000000000002 30.434782608695652 18.720000000000002C 31.956521739130434 18.720000000000002 33.26086956521739 35.04 34.78260869565217 35.04C 36.30434782608695 35.04 37.608695652173914 22.080000000000002 39.130434782608695 22.080000000000002C 40.65217391304348 22.080000000000002 41.95652173913044 27.360000000000003 43.47826086956522 27.360000000000003C 45 27.360000000000003 46.30434782608695 38.88 47.826086956521735 38.88C 49.347826086956516 38.88 50.65217391304348 25.92 52.17391304347826 25.92C 53.69565217391304 25.92 55 26.400000000000002 56.52173913043478 26.400000000000002C 58.04347826086956 26.400000000000002 59.34782608695652 22.080000000000002 60.869565217391305 22.080000000000002C 62.391304347826086 22.080000000000002 63.69565217391305 29.76 65.21739130434783 29.76C 66.73913043478261 29.76 68.04347826086956 21.12 69.56521739130434 21.12C 71.08695652173913 21.12 72.39130434782608 36.480000000000004 73.91304347826086 36.480000000000004C 75.43478260869564 36.480000000000004 76.73913043478261 16.8 78.26086956521739 16.8C 79.78260869565217 16.8 81.08695652173913 33.120000000000005 82.6086956521739 33.120000000000005C 84.13043478260869 33.120000000000005 85.43478260869566 30.240000000000002 86.95652173913044 30.240000000000002C 88.47826086956522 30.240000000000002 89.78260869565217 29.28 91.30434782608695 29.28C 92.82608695652173 29.28 94.13043478260869 18.240000000000002 95.65217391304347 18.240000000000002C 97.17391304347825 18.240000000000002 98.47826086956522 23.520000000000003 100 23.520000000000003" fill="none" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-line" index="0" clip-path="url(#gridRectMaskc7rf29ov)" pathTo="M 0 48C 1.5217391304347825 48 2.8260869565217392 31.200000000000003 4.3478260869565215 31.200000000000003C 5.869565217391304 31.200000000000003 7.173913043478261 28.32 8.695652173913043 28.32C 10.217391304347826 28.32 11.521739130434781 31.200000000000003 13.043478260869565 31.200000000000003C 14.565217391304348 31.200000000000003 15.869565217391303 35.04 17.391304347826086 35.04C 18.913043478260867 35.04 20.217391304347828 3.3600000000000065 21.73913043478261 3.3600000000000065C 23.26086956521739 3.3600000000000065 24.565217391304348 22.560000000000002 26.08695652173913 22.560000000000002C 27.608695652173914 22.560000000000002 28.913043478260867 18.720000000000002 30.434782608695652 18.720000000000002C 31.956521739130434 18.720000000000002 33.26086956521739 35.04 34.78260869565217 35.04C 36.30434782608695 35.04 37.608695652173914 22.080000000000002 39.130434782608695 22.080000000000002C 40.65217391304348 22.080000000000002 41.95652173913044 27.360000000000003 43.47826086956522 27.360000000000003C 45 27.360000000000003 46.30434782608695 38.88 47.826086956521735 38.88C 49.347826086956516 38.88 50.65217391304348 25.92 52.17391304347826 25.92C 53.69565217391304 25.92 55 26.400000000000002 56.52173913043478 26.400000000000002C 58.04347826086956 26.400000000000002 59.34782608695652 22.080000000000002 60.869565217391305 22.080000000000002C 62.391304347826086 22.080000000000002 63.69565217391305 29.76 65.21739130434783 29.76C 66.73913043478261 29.76 68.04347826086956 21.12 69.56521739130434 21.12C 71.08695652173913 21.12 72.39130434782608 36.480000000000004 73.91304347826086 36.480000000000004C 75.43478260869564 36.480000000000004 76.73913043478261 16.8 78.26086956521739 16.8C 79.78260869565217 16.8 81.08695652173913 33.120000000000005 82.6086956521739 33.120000000000005C 84.13043478260869 33.120000000000005 85.43478260869566 30.240000000000002 86.95652173913044 30.240000000000002C 88.47826086956522 30.240000000000002 89.78260869565217 29.28 91.30434782608695 29.28C 92.82608695652173 29.28 94.13043478260869 18.240000000000002 95.65217391304347 18.240000000000002C 97.17391304347825 18.240000000000002 98.47826086956522 23.520000000000003 100 23.520000000000003" pathFrom="M 0 48 L 0 48 L 4.3478260869565215 48 L 8.695652173913043 48 L 13.043478260869565 48 L 17.391304347826086 48 L 21.73913043478261 48 L 26.08695652173913 48 L 30.434782608695652 48 L 34.78260869565217 48 L 39.130434782608695 48 L 43.47826086956522 48 L 47.826086956521735 48 L 52.17391304347826 48 L 56.52173913043478 48 L 60.869565217391305 48 L 65.21739130434783 48 L 69.56521739130434 48 L 73.91304347826086 48 L 78.26086956521739 48 L 82.6086956521739 48 L 86.95652173913044 48 L 91.30434782608695 48 L 95.65217391304347 48 L 100 48" fill-rule="evenodd"></path><g id="SvgjsG1696" class="apexcharts-series-markers-wrap apexcharts-hidden-element-shown" data:realIndex="0"><g class="apexcharts-series-markers"><path id="SvgjsPath1740" d="M 100, 0 
           m -0, 0 
           a 0,0 0 1,0 0,0 
           a 0,0 0 1,0 -0,0" fill="var(--primary-color)" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="100" cy="0" shape="circle" class="apexcharts-marker wbz24jsqw no-pointer-events" default-marker-size="0"></path></g></g></g><g id="SvgjsG1697" class="apexcharts-datalabels" data:realIndex="0"></g></g><line id="SvgjsLine1708" x1="0" y1="0" x2="100" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1709" x1="0" y1="0" x2="100" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g id="SvgjsG1710" class="apexcharts-xaxis" transform="translate(0, 0)"><g id="SvgjsG1711" class="apexcharts-xaxis-texts-g" transform="translate(0, 4)"></g></g><g id="SvgjsG1737" class="apexcharts-yaxis-annotations"></g><g id="SvgjsG1738" class="apexcharts-xaxis-annotations"></g><g id="SvgjsG1739" class="apexcharts-point-annotations"></g></g></svg><div class="apexcharts-tooltip apexcharts-theme-light" style="left: -20px; top: -20.4px;"><div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;">24</div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0 apexcharts-active" style="order: 1; display: flex;"><span class="apexcharts-tooltip-marker" style="background-color: var(--primary-color);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label">Total Income: </span><span class="apexcharts-tooltip-text-y-value">51</span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light"><div class="apexcharts-yaxistooltip-text"></div></div></div></div>
                                            <span class="text-primary fw-semibold fs-13 mt-2">+2.12%<i class="bi bi-arrow-up-right ms-1 fs-10"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header d-flex justify-content-between allign-items-center">
                                            <div class="bitcoin d-flex align-items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox=".004 0 63.993 64" class="bg-orange-transparent p-2 br-4">
                                                    <path fill="#f7931a" d="M63.04 39.741c-4.274 17.143-21.638 27.575-38.783 23.301C7.12 58.768-3.313 41.404.962 24.262 5.234 7.117 22.597-3.317 39.737.957c17.144 4.274 27.576 21.64 23.302 38.784z"></path>
                                                    <path fill="#fff" d="M46.11 27.441c.636-4.258-2.606-6.547-7.039-8.074l1.438-5.768-3.512-.875-1.4 5.616c-.922-.23-1.87-.447-2.812-.662l1.41-5.653-3.509-.875-1.439 5.766c-.764-.174-1.514-.346-2.242-.527l.004-.018-4.842-1.209-.934 3.75s2.605.597 2.55.634c1.422.355 1.68 1.296 1.636 2.042l-1.638 6.571c.098.025.225.061.365.117l-.37-.092-2.297 9.205c-.174.432-.615 1.08-1.609.834.035.051-2.552-.637-2.552-.637l-1.743 4.02 4.57 1.139c.85.213 1.683.436 2.502.646l-1.453 5.835 3.507.875 1.44-5.772c.957.26 1.887.5 2.797.726L27.504 50.8l3.511.875 1.453-5.823c5.987 1.133 10.49.676 12.383-4.738 1.527-4.36-.075-6.875-3.225-8.516 2.294-.531 4.022-2.04 4.483-5.157zM38.087 38.69c-1.086 4.36-8.426 2.004-10.807 1.412l1.928-7.729c2.38.594 10.011 1.77 8.88 6.317zm1.085-11.312c-.99 3.966-7.1 1.951-9.083 1.457l1.748-7.01c1.983.494 8.367 1.416 7.335 5.553z"></path>
                                                </svg>
                                                <div>
                                                    <p class="mb-1 ms-3 fw-semibold">Bitcoin</p>
                                                    <h6 class="mb-0 text-dark ms-3 fw-bold fs-13 w-100">$ 942,689</h6>
                                                </div>
                                            </div>
                                            <div id="bitcoinChart" style="min-height: 50px;"><div id="apexcharts9jewb4ud" class="apexcharts-canvas apexcharts9jewb4ud apexcharts-theme-" style="width: 100px; height: 50px;"><svg id="SvgjsSvg1562" width="100" height="50" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="100" height="50"><div class="apexcharts-legend" xmlns="http://www.w3.org/1999/xhtml" style="max-height: 25px;"></div><style type="text/css">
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
      }</style></foreignObject><rect id="SvgjsRect1567" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe"></rect><g id="SvgjsG1572" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1573" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1616" class="apexcharts-yaxis" rel="0" transform="translate(-18, 0)"></g><g id="SvgjsG1564" class="apexcharts-inner apexcharts-graphical" transform="translate(0, 1)"><defs id="SvgjsDefs1563"><clipPath id="gridRectMask9jewb4ud"><rect id="SvgjsRect1569" width="100" height="48" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMask9jewb4ud"><rect id="SvgjsRect1570" width="106" height="54" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMask9jewb4ud"><rect id="SvgjsRect1571" width="100" height="48" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMask9jewb4ud"></clipPath><clipPath id="nonForecastMask9jewb4ud"></clipPath></defs><line id="SvgjsLine1568" x1="0" y1="0" x2="0" y2="48" stroke="#b6b6b6" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-xcrosshairs" x="0" y="0" width="1" height="48" fill="#b1b9c4" filter="none" fill-opacity="0.9" stroke-width="1"></line><g id="SvgjsG1579" class="apexcharts-grid"><g id="SvgjsG1580" class="apexcharts-gridlines-horizontal" style="display: none;"><line id="SvgjsLine1583" x1="0" y1="0" x2="100" y2="0" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1584" x1="0" y1="24" x2="100" y2="24" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1585" x1="0" y1="48" x2="100" y2="48" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1581" class="apexcharts-gridlines-vertical" style="display: none;"></g><line id="SvgjsLine1587" x1="0" y1="48" x2="100" y2="48" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line id="SvgjsLine1586" x1="0" y1="1" x2="0" y2="48" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g id="SvgjsG1582" class="apexcharts-grid-borders" style="display: none;"></g><g id="SvgjsG1574" class="apexcharts-line-series apexcharts-plot-series"><g id="SvgjsG1575" class="apexcharts-series" zIndex="0" seriesName="TotalxSales" data:longestSeries="true" rel="1" data:realIndex="0"><path id="SvgjsPath1578" d="M 0 48C 1.5217391304347825 48 2.8260869565217392 26.400000000000002 4.3478260869565215 26.400000000000002C 5.869565217391304 26.400000000000002 7.173913043478261 22.080000000000002 8.695652173913043 22.080000000000002C 10.217391304347826 22.080000000000002 11.521739130434781 29.76 13.043478260869565 29.76C 14.565217391304348 29.76 15.869565217391303 21.12 17.391304347826086 21.12C 18.913043478260867 21.12 20.217391304347828 36.480000000000004 21.73913043478261 36.480000000000004C 23.26086956521739 36.480000000000004 24.565217391304348 16.8 26.08695652173913 16.8C 27.608695652173914 16.8 28.913043478260867 33.120000000000005 30.434782608695652 33.120000000000005C 31.956521739130434 33.120000000000005 33.26086956521739 30.240000000000002 34.78260869565217 30.240000000000002C 36.30434782608695 30.240000000000002 37.608695652173914 29.28 39.130434782608695 29.28C 40.65217391304348 29.28 41.95652173913044 18.240000000000002 43.47826086956522 18.240000000000002C 45 18.240000000000002 46.30434782608695 23.520000000000003 47.826086956521735 23.520000000000003C 49.347826086956516 23.520000000000003 50.65217391304348 31.200000000000003 52.17391304347826 31.200000000000003C 53.69565217391304 31.200000000000003 55 28.32 56.52173913043478 28.32C 58.04347826086956 28.32 59.34782608695652 31.200000000000003 60.869565217391305 31.200000000000003C 62.391304347826086 31.200000000000003 63.69565217391305 35.04 65.21739130434783 35.04C 66.73913043478261 35.04 68.04347826086956 3.3600000000000065 69.56521739130434 3.3600000000000065C 71.08695652173913 3.3600000000000065 72.39130434782608 22.560000000000002 73.91304347826086 22.560000000000002C 75.43478260869564 22.560000000000002 76.73913043478261 18.720000000000002 78.26086956521739 18.720000000000002C 79.78260869565217 18.720000000000002 81.08695652173913 35.04 82.6086956521739 35.04C 84.13043478260869 35.04 85.43478260869566 22.080000000000002 86.95652173913044 22.080000000000002C 88.47826086956522 22.080000000000002 89.78260869565217 27.360000000000003 91.30434782608695 27.360000000000003C 92.82608695652173 27.360000000000003 94.13043478260869 38.88 95.65217391304347 38.88C 97.17391304347825 38.88 98.47826086956522 25.92 100 25.92" fill="none" fill-opacity="1" stroke="rgba(252,115,3,0.85)" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-line" index="0" clip-path="url(#gridRectMask9jewb4ud)" pathTo="M 0 48C 1.5217391304347825 48 2.8260869565217392 26.400000000000002 4.3478260869565215 26.400000000000002C 5.869565217391304 26.400000000000002 7.173913043478261 22.080000000000002 8.695652173913043 22.080000000000002C 10.217391304347826 22.080000000000002 11.521739130434781 29.76 13.043478260869565 29.76C 14.565217391304348 29.76 15.869565217391303 21.12 17.391304347826086 21.12C 18.913043478260867 21.12 20.217391304347828 36.480000000000004 21.73913043478261 36.480000000000004C 23.26086956521739 36.480000000000004 24.565217391304348 16.8 26.08695652173913 16.8C 27.608695652173914 16.8 28.913043478260867 33.120000000000005 30.434782608695652 33.120000000000005C 31.956521739130434 33.120000000000005 33.26086956521739 30.240000000000002 34.78260869565217 30.240000000000002C 36.30434782608695 30.240000000000002 37.608695652173914 29.28 39.130434782608695 29.28C 40.65217391304348 29.28 41.95652173913044 18.240000000000002 43.47826086956522 18.240000000000002C 45 18.240000000000002 46.30434782608695 23.520000000000003 47.826086956521735 23.520000000000003C 49.347826086956516 23.520000000000003 50.65217391304348 31.200000000000003 52.17391304347826 31.200000000000003C 53.69565217391304 31.200000000000003 55 28.32 56.52173913043478 28.32C 58.04347826086956 28.32 59.34782608695652 31.200000000000003 60.869565217391305 31.200000000000003C 62.391304347826086 31.200000000000003 63.69565217391305 35.04 65.21739130434783 35.04C 66.73913043478261 35.04 68.04347826086956 3.3600000000000065 69.56521739130434 3.3600000000000065C 71.08695652173913 3.3600000000000065 72.39130434782608 22.560000000000002 73.91304347826086 22.560000000000002C 75.43478260869564 22.560000000000002 76.73913043478261 18.720000000000002 78.26086956521739 18.720000000000002C 79.78260869565217 18.720000000000002 81.08695652173913 35.04 82.6086956521739 35.04C 84.13043478260869 35.04 85.43478260869566 22.080000000000002 86.95652173913044 22.080000000000002C 88.47826086956522 22.080000000000002 89.78260869565217 27.360000000000003 91.30434782608695 27.360000000000003C 92.82608695652173 27.360000000000003 94.13043478260869 38.88 95.65217391304347 38.88C 97.17391304347825 38.88 98.47826086956522 25.92 100 25.92" pathFrom="M 0 48 L 0 48 L 4.3478260869565215 48 L 8.695652173913043 48 L 13.043478260869565 48 L 17.391304347826086 48 L 21.73913043478261 48 L 26.08695652173913 48 L 30.434782608695652 48 L 34.78260869565217 48 L 39.130434782608695 48 L 43.47826086956522 48 L 47.826086956521735 48 L 52.17391304347826 48 L 56.52173913043478 48 L 60.869565217391305 48 L 65.21739130434783 48 L 69.56521739130434 48 L 73.91304347826086 48 L 78.26086956521739 48 L 82.6086956521739 48 L 86.95652173913044 48 L 91.30434782608695 48 L 95.65217391304347 48 L 100 48" fill-rule="evenodd"></path><g id="SvgjsG1576" class="apexcharts-series-markers-wrap apexcharts-hidden-element-shown" data:realIndex="0"><g class="apexcharts-series-markers"><path id="SvgjsPath1620" d="M 0, 0 
           m -0, 0 
           a 0,0 0 1,0 0,0 
           a 0,0 0 1,0 -0,0" fill="#fc7303" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="0" cy="0" shape="circle" class="apexcharts-marker wsv9bm42a no-pointer-events" default-marker-size="0"></path></g></g></g><g id="SvgjsG1577" class="apexcharts-datalabels" data:realIndex="0"></g></g><line id="SvgjsLine1588" x1="0" y1="0" x2="100" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1589" x1="0" y1="0" x2="100" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g id="SvgjsG1590" class="apexcharts-xaxis" transform="translate(0, 0)"><g id="SvgjsG1591" class="apexcharts-xaxis-texts-g" transform="translate(0, 4)"></g></g><g id="SvgjsG1617" class="apexcharts-yaxis-annotations"></g><g id="SvgjsG1618" class="apexcharts-xaxis-annotations"></g><g id="SvgjsG1619" class="apexcharts-point-annotations"></g></g></svg><div class="apexcharts-tooltip apexcharts-theme-light"><div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(252, 115, 3);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light"><div class="apexcharts-yaxistooltip-text"></div></div></div></div>
                                            <span class="text-orange fw-semibold fs-13 mt-2">+0.12%<i class="bi bi-arrow-up-right ms-1 fs-10"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12  col-lg-12 col-md-12 col-sm-12">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header d-flex justify-content-between allign-items-center">
                                            <div class="bitcoin d-flex align-items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 1174.81 1174.81" class="bg-warning-transparent p-2 br-4">
                                                    <g data-name="Layer 2">
                                                        <g data-name="Layer 1">
                                                            <path fill="#efac4a" d="M1174.81,586.87c0,325.08-262.86,587.94-587.94,587.94a608.78,608.78,0,0,1-77.25-5.36C222.09,1131.9,0,885.13,0,586.87S222.09,42.93,509.62,5.36A610.63,610.63,0,0,1,586.87,0C912,0,1174.81,262.87,1174.81,586.87Z"></path>
                                                            <path fill="#ffcb72" d="M1073.79,586.63c0,307.21-233.79,558-533.37,585.64-10.57-.59-20.56-1.76-30.54-2.94C222.05,1131.74,0,885,0,586.63S222.05,42.7,509.88,5.09c10-1.17,20-2.34,30.54-2.93C840,29.77,1073.79,280.59,1073.79,586.63Z"></path>
                                                            <path fill="#faa526" d="M776.22,817.63H367.14a29.38,29.38,0,1,1,0-58.75H750.42L793.15,427.4h-382a29.37,29.37,0,1,1,0-58.74H826.56a29.4,29.4,0,0,1,29.14,33.12L805.36,792A29.37,29.37,0,0,1,776.22,817.63Z"></path>
                                                            <path fill="#faa526" d="M509.62,622.51H316.79a29.38,29.38,0,0,1,0-58.75H509.62a29.38,29.38,0,0,1,0,58.75Z"></path>
                                                        </g>
                                                    </g>
                                                </svg>
                                                <div>
                                                    <p class="mb-1 ms-3 fw-semibold">Enthereum</p>
                                                    <h6 class="mb-0 text-dark ms-3 fw-bold fs-13 w-100">$ 642,424</h6>
                                                </div>
                                            </div>
                                            <div id="enthereumChart" style="min-height: 50px;"><div id="apexcharts1u9qa8mo" class="apexcharts-canvas apexcharts1u9qa8mo apexcharts-theme-" style="width: 100px; height: 50px;"><svg id="SvgjsSvg1622" width="100" height="50" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="100" height="50"><div class="apexcharts-legend" xmlns="http://www.w3.org/1999/xhtml" style="max-height: 25px;"></div><style type="text/css">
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
      }</style></foreignObject><rect id="SvgjsRect1627" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe"></rect><g id="SvgjsG1632" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1633" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1676" class="apexcharts-yaxis" rel="0" transform="translate(-18, 0)"></g><g id="SvgjsG1624" class="apexcharts-inner apexcharts-graphical" transform="translate(0, 1)"><defs id="SvgjsDefs1623"><clipPath id="gridRectMask1u9qa8mo"><rect id="SvgjsRect1629" width="100" height="48" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMask1u9qa8mo"><rect id="SvgjsRect1630" width="106" height="54" x="-3" y="-3" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMask1u9qa8mo"><rect id="SvgjsRect1631" width="100" height="48" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMask1u9qa8mo"></clipPath><clipPath id="nonForecastMask1u9qa8mo"></clipPath></defs><line id="SvgjsLine1628" x1="0" y1="0" x2="0" y2="48" stroke="#b6b6b6" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-xcrosshairs" x="0" y="0" width="1" height="48" fill="#b1b9c4" filter="none" fill-opacity="0.9" stroke-width="1"></line><g id="SvgjsG1639" class="apexcharts-grid"><g id="SvgjsG1640" class="apexcharts-gridlines-horizontal" style="display: none;"><line id="SvgjsLine1643" x1="0" y1="0" x2="100" y2="0" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1644" x1="0" y1="24" x2="100" y2="24" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1645" x1="0" y1="48" x2="100" y2="48" stroke="#e0e0e0" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1641" class="apexcharts-gridlines-vertical" style="display: none;"></g><line id="SvgjsLine1647" x1="0" y1="48" x2="100" y2="48" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line id="SvgjsLine1646" x1="0" y1="1" x2="0" y2="48" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g id="SvgjsG1642" class="apexcharts-grid-borders" style="display: none;"></g><g id="SvgjsG1634" class="apexcharts-line-series apexcharts-plot-series"><g id="SvgjsG1635" class="apexcharts-series" zIndex="0" seriesName="Totalxstats" data:longestSeries="true" rel="1" data:realIndex="0"><path id="SvgjsPath1638" d="M 0 48C 1.5217391304347825 48 2.8260869565217392 26.400000000000002 4.3478260869565215 26.400000000000002C 5.869565217391304 26.400000000000002 7.173913043478261 3.3600000000000065 8.695652173913043 3.3600000000000065C 10.217391304347826 3.3600000000000065 11.521739130434781 22.560000000000002 13.043478260869565 22.560000000000002C 14.565217391304348 22.560000000000002 15.869565217391303 18.720000000000002 17.391304347826086 18.720000000000002C 18.913043478260867 18.720000000000002 20.217391304347828 35.04 21.73913043478261 35.04C 23.26086956521739 35.04 24.565217391304348 22.080000000000002 26.08695652173913 22.080000000000002C 27.608695652173914 22.080000000000002 28.913043478260867 27.360000000000003 30.434782608695652 27.360000000000003C 31.956521739130434 27.360000000000003 33.26086956521739 38.88 34.78260869565217 38.88C 36.30434782608695 38.88 37.608695652173914 25.92 39.130434782608695 25.92C 40.65217391304348 25.92 41.95652173913044 22.080000000000002 43.47826086956522 22.080000000000002C 45 22.080000000000002 46.30434782608695 29.76 47.826086956521735 29.76C 49.347826086956516 29.76 50.65217391304348 21.12 52.17391304347826 21.12C 53.69565217391304 21.12 55 36.480000000000004 56.52173913043478 36.480000000000004C 58.04347826086956 36.480000000000004 59.34782608695652 16.8 60.869565217391305 16.8C 62.391304347826086 16.8 63.69565217391305 33.120000000000005 65.21739130434783 33.120000000000005C 66.73913043478261 33.120000000000005 68.04347826086956 30.240000000000002 69.56521739130434 30.240000000000002C 71.08695652173913 30.240000000000002 72.39130434782608 29.28 73.91304347826086 29.28C 75.43478260869564 29.28 76.73913043478261 18.240000000000002 78.26086956521739 18.240000000000002C 79.78260869565217 18.240000000000002 81.08695652173913 23.520000000000003 82.6086956521739 23.520000000000003C 84.13043478260869 23.520000000000003 85.43478260869566 31.200000000000003 86.95652173913044 31.200000000000003C 88.47826086956522 31.200000000000003 89.78260869565217 28.32 91.30434782608695 28.32C 92.82608695652173 28.32 94.13043478260869 31.200000000000003 95.65217391304347 31.200000000000003C 97.17391304347825 31.200000000000003 98.47826086956522 35.04 100 35.04" fill="none" fill-opacity="1" stroke="rgba(255,193,7,0.85)" stroke-opacity="1" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" class="apexcharts-line" index="0" clip-path="url(#gridRectMask1u9qa8mo)" pathTo="M 0 48C 1.5217391304347825 48 2.8260869565217392 26.400000000000002 4.3478260869565215 26.400000000000002C 5.869565217391304 26.400000000000002 7.173913043478261 3.3600000000000065 8.695652173913043 3.3600000000000065C 10.217391304347826 3.3600000000000065 11.521739130434781 22.560000000000002 13.043478260869565 22.560000000000002C 14.565217391304348 22.560000000000002 15.869565217391303 18.720000000000002 17.391304347826086 18.720000000000002C 18.913043478260867 18.720000000000002 20.217391304347828 35.04 21.73913043478261 35.04C 23.26086956521739 35.04 24.565217391304348 22.080000000000002 26.08695652173913 22.080000000000002C 27.608695652173914 22.080000000000002 28.913043478260867 27.360000000000003 30.434782608695652 27.360000000000003C 31.956521739130434 27.360000000000003 33.26086956521739 38.88 34.78260869565217 38.88C 36.30434782608695 38.88 37.608695652173914 25.92 39.130434782608695 25.92C 40.65217391304348 25.92 41.95652173913044 22.080000000000002 43.47826086956522 22.080000000000002C 45 22.080000000000002 46.30434782608695 29.76 47.826086956521735 29.76C 49.347826086956516 29.76 50.65217391304348 21.12 52.17391304347826 21.12C 53.69565217391304 21.12 55 36.480000000000004 56.52173913043478 36.480000000000004C 58.04347826086956 36.480000000000004 59.34782608695652 16.8 60.869565217391305 16.8C 62.391304347826086 16.8 63.69565217391305 33.120000000000005 65.21739130434783 33.120000000000005C 66.73913043478261 33.120000000000005 68.04347826086956 30.240000000000002 69.56521739130434 30.240000000000002C 71.08695652173913 30.240000000000002 72.39130434782608 29.28 73.91304347826086 29.28C 75.43478260869564 29.28 76.73913043478261 18.240000000000002 78.26086956521739 18.240000000000002C 79.78260869565217 18.240000000000002 81.08695652173913 23.520000000000003 82.6086956521739 23.520000000000003C 84.13043478260869 23.520000000000003 85.43478260869566 31.200000000000003 86.95652173913044 31.200000000000003C 88.47826086956522 31.200000000000003 89.78260869565217 28.32 91.30434782608695 28.32C 92.82608695652173 28.32 94.13043478260869 31.200000000000003 95.65217391304347 31.200000000000003C 97.17391304347825 31.200000000000003 98.47826086956522 35.04 100 35.04" pathFrom="M 0 48 L 0 48 L 4.3478260869565215 48 L 8.695652173913043 48 L 13.043478260869565 48 L 17.391304347826086 48 L 21.73913043478261 48 L 26.08695652173913 48 L 30.434782608695652 48 L 34.78260869565217 48 L 39.130434782608695 48 L 43.47826086956522 48 L 47.826086956521735 48 L 52.17391304347826 48 L 56.52173913043478 48 L 60.869565217391305 48 L 65.21739130434783 48 L 69.56521739130434 48 L 73.91304347826086 48 L 78.26086956521739 48 L 82.6086956521739 48 L 86.95652173913044 48 L 91.30434782608695 48 L 95.65217391304347 48 L 100 48" fill-rule="evenodd"></path><g id="SvgjsG1636" class="apexcharts-series-markers-wrap apexcharts-hidden-element-shown" data:realIndex="0"><g class="apexcharts-series-markers"><path id="SvgjsPath1680" d="M 0, 0 
           m -0, 0 
           a 0,0 0 1,0 0,0 
           a 0,0 0 1,0 -0,0" fill="#ffc107" fill-opacity="1" stroke="#ffffff" stroke-opacity="0.9" stroke-linecap="butt" stroke-width="2" stroke-dasharray="0" cx="0" cy="0" shape="circle" class="apexcharts-marker wbew7qk4j no-pointer-events" default-marker-size="0"></path></g></g></g><g id="SvgjsG1637" class="apexcharts-datalabels" data:realIndex="0"></g></g><line id="SvgjsLine1648" x1="0" y1="0" x2="100" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1649" x1="0" y1="0" x2="100" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g id="SvgjsG1650" class="apexcharts-xaxis" transform="translate(0, 0)"><g id="SvgjsG1651" class="apexcharts-xaxis-texts-g" transform="translate(0, 4)"></g></g><g id="SvgjsG1677" class="apexcharts-yaxis-annotations"></g><g id="SvgjsG1678" class="apexcharts-xaxis-annotations"></g><g id="SvgjsG1679" class="apexcharts-point-annotations"></g></g></svg><div class="apexcharts-tooltip apexcharts-theme-light"><div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(255, 193, 7);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light"><div class="apexcharts-yaxistooltip-text"></div></div></div></div>
                                            <span class="text-warning fw-semibold fs-13 mt-2">+8.12%<i class="bi bi-arrow-up-right ms-1 fs-10"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12  col-lg-12 col-md-12 col-sm-12">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header d-flex justify-content-between allign-items-center">
                                            <h3 class="card-title">Trade Activity</h3>
                                            <div class="dropdown">
                                                <button type="button" id="dropdownMenuButton5" data-bs-toggle="dropdown" class="btn btn-outline-default fs-13 text-dark btn-sm fw-semibold d-flex align-items-center dropdown-toggle" aria-expanded="false">Today</button>
                                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton5">
                                                    <li><a class="dropdown-item" href="javascript:void(0);">Minutes</a></li>
                                                    <li><a class="dropdown-item" href="javascript:void(0);">Hours</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body trading-activity padding-top-4 pb-2">
                                            <div class="table-responsive">
                                                <table class="table text-nowrap mb-0">
                                                    <thead class="tabel-row-heading bg-light">
                                                        <tr>
                                                            <th class="fw-bold text-muted fs-13 border-0 bg-light">
                                                                Type</th>
                                                            <th class="fw-bold text-muted fs-13 border-0 bg-light">
                                                                Bet</th>
                                                            <th class="fw-bold text-muted fs-13 border-0 bg-light">
                                                                Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-dark">
                                                        <tr class="border-bottom">
                                                            <td class="fw-semibold">Short</td>
                                                            <td class="fw-semibold text-success">+ $2,943.00 <i class="fe fe-arrow-up"></i></td>
                                                            <td class="fw-semibold">19:34:13</td>
                                                        </tr>
                                                        <tr class="border-bottom text-dark br-4">
                                                            <td class="fw-semibold bg-light">Long</td>
                                                            <td class="fw-semibold text-danger bg-light">- $8,291.00 <i class="fe fe-arrow-down"></i></td>
                                                            <td class="fw-semibold bg-light">19:34:13</td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td class="fw-semibold">Short</td>
                                                            <td class="fw-semibold text-success">+ $5,375.00 <i class="fe fe-arrow-up"></i></td>
                                                            <td class="fw-semibold">19:34:13</td>
                                                        </tr>
                                                        <tr class="border-bottom text-dark br-4">
                                                            <td class="fw-semibold bg-light">Long</td>
                                                            <td class="fw-semibold text-danger bg-light">- $8,508.00 <i class="fe fe-arrow-down"></i></td>
                                                            <td class="fw-semibold bg-light">19:34:13</td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td class="fw-semibold">Short</td>
                                                            <td class="fw-semibold text-success">+ $2,943.00 <i class="fe fe-arrow-up"></i></td>
                                                            <td class="fw-semibold">19:34:13</td>
                                                        </tr>
                                                        <tr class="border-bottom text-dark br-4">
                                                            <td class="fw-semibold bg-light">Long</td>
                                                            <td class="fw-semibold text-danger bg-light">- $8,291.00 <i class="fe fe-arrow-down"></i></td>
                                                            <td class="fw-semibold bg-light">19:34:13</td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td class="fw-semibold">Short</td>
                                                            <td class="fw-semibold text-success">+ $5,375.00 <i class="fe fe-arrow-up"></i></td>
                                                            <td class="fw-semibold">19:34:13</td>
                                                        </tr>
                                                        <tr class="border-bottom text-dark br-4">
                                                            <td class="fw-semibold bg-light">Long</td>
                                                            <td class="fw-semibold text-danger bg-light">- $8,508.00 <i class="fe fe-arrow-down"></i></td>
                                                            <td class="fw-semibold bg-light">19:34:13</td>
                                                        </tr>
                                                        <tr class="border-bottom-0">
                                                            <td class="fw-semibold border-bottom-0">Short</td>
                                                            <td class="fw-semibold text-success border-bottom-0">+ $8,291.00 <i class="fe fe-arrow-up"></i></td>
                                                            <td class="fw-semibold border-bottom-0">19:34:13</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-9 col-xl-12 col-md-12">
                            <div class="row row-sm">
                                <div class="col-xxl-8 col-xl-12 col-md-12">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header d-flex justify-content-between allign-items-center">
                                            <h3 class="card-title">Market Graph</h3>
                                            <div class="d-sm-flex ms-auto">
                                                <div class="btn-group mx-3">
                                                    <a href="javascript:void(0);" class="btn btn-sm btn-light">Day</a>
                                                    <a href="javascript:void(0);" class="btn btn-sm btn-light">Week</a>
                                                    <a href="javascript:void(0);" class="btn btn-sm btn-primary active" aria-current="page">Month</a>
                                                    <a href="javascript:void(0);" class="btn btn-sm btn-light">Year</a>
                                                </div>
                                                <div class="dropdown mt-2 mt-sm-0 ms-2">
                                                    <button class="btn btn-outline-default btn-sm fw-semibold d-flex align-items-center dropdown-toggle border" type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                                        Bitcoin
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton2">
                                                        <li><a class="dropdown-item" href="javascript:void(0);">Litecoin</a></li>
                                                        <li><a class="dropdown-item" href="javascript:void(0);">Enthereum</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body pt-0">
                                            <div id="marketChart" style="min-height: 373px;"><div id="apexcharts93ogd7u8" class="apexcharts-canvas apexcharts93ogd7u8 apexcharts-theme-" style="width: 565px; height: 358px;"><svg id="SvgjsSvg1372" width="565" height="358" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.dev" class="apexcharts-svg apexcharts-zoomable" xmlns:data="ApexChartsNS" transform="translate(0, 0)"><foreignObject x="0" y="0" width="565" height="358"><div class="apexcharts-legend" xmlns="http://www.w3.org/1999/xhtml" style="max-height: 179px;"></div><style type="text/css">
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
      }</style></foreignObject><rect id="SvgjsRect1378" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe"></rect><g id="SvgjsG1414" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1415" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)"></g><g id="SvgjsG1536" class="apexcharts-yaxis" rel="0" transform="translate(37.044532775878906, 0)"><g id="SvgjsG1537" class="apexcharts-yaxis-texts-g"><text id="SvgjsText1539" font-family="Helvetica, Arial, sans-serif" x="20" y="33.666666666666664" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1540">6660.00</tspan><title>6660.00</title></text><text id="SvgjsText1542" font-family="Helvetica, Arial, sans-serif" x="20" y="93.00266657511392" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1543">6640.00</tspan><title>6640.00</title></text><text id="SvgjsText1545" font-family="Helvetica, Arial, sans-serif" x="20" y="152.33866648356118" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1546">6620.00</tspan><title>6620.00</title></text><text id="SvgjsText1548" font-family="Helvetica, Arial, sans-serif" x="20" y="211.67466639200845" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1549">6600.00</tspan><title>6600.00</title></text><text id="SvgjsText1551" font-family="Helvetica, Arial, sans-serif" x="20" y="271.0106663004557" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1552">6580.00</tspan><title>6580.00</title></text><text id="SvgjsText1554" font-family="Helvetica, Arial, sans-serif" x="20" y="330.34666620890295" text-anchor="end" dominant-baseline="auto" font-size="11px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-yaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1555">6560.00</tspan><title>6560.00</title></text></g></g><g id="SvgjsG1374" class="apexcharts-inner apexcharts-graphical" transform="translate(72.83383492938543, 30)"><defs id="SvgjsDefs1373"><clipPath id="gridRectMask93ogd7u8"><rect id="SvgjsRect1411" width="476.37686291710804" height="296.6799995422363" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectBarMask93ogd7u8"><rect id="SvgjsRect1412" width="503.37686291710804" height="301.6799995422363" x="-14.5" y="-2.5" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="gridRectMarkerMask93ogd7u8"><rect id="SvgjsRect1413" width="476.37686291710804" height="296.6799995422363" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff"></rect></clipPath><clipPath id="forecastMask93ogd7u8"></clipPath><clipPath id="nonForecastMask93ogd7u8"></clipPath></defs><line id="SvgjsLine1379" x1="0" y1="0" x2="0" y2="296.6799995422363" stroke="#b6b6b6" stroke-dasharray="3" stroke-linecap="butt" class="apexcharts-xcrosshairs" x="0" y="0" width="1" height="296.6799995422363" fill="#b1b9c4" filter="none" fill-opacity="0.9" stroke-width="1"></line><line id="SvgjsLine1483" x1="8.074184117239119" y1="296.6799995422363" x2="8.074184117239119" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1484" x1="56.519288820673836" y1="296.6799995422363" x2="56.519288820673836" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1485" x1="104.96439352410856" y1="296.6799995422363" x2="104.96439352410856" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1486" x1="153.40949822754325" y1="296.6799995422363" x2="153.40949822754325" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1487" x1="201.85460293097793" y1="296.6799995422363" x2="201.85460293097793" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1488" x1="250.2997076344126" y1="296.6799995422363" x2="250.2997076344126" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1489" x1="298.74481233784735" y1="296.6799995422363" x2="298.74481233784735" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1490" x1="347.1899170412821" y1="296.6799995422363" x2="347.1899170412821" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1491" x1="395.6350217447169" y1="296.6799995422363" x2="395.6350217447169" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><line id="SvgjsLine1492" x1="444.08012644815165" y1="296.6799995422363" x2="444.08012644815165" y2="302.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-xaxis-tick"></line><g id="SvgjsG1479" class="apexcharts-grid"><g id="SvgjsG1480" class="apexcharts-gridlines-horizontal"><line id="SvgjsLine1494" x1="-5.789302153506521" y1="59.33599990844726" x2="482.16616507061457" y2="59.33599990844726" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1495" x1="-5.789302153506521" y1="118.67199981689453" x2="482.16616507061457" y2="118.67199981689453" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1496" x1="-5.789302153506521" y1="178.0079997253418" x2="482.16616507061457" y2="178.0079997253418" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1497" x1="-5.789302153506521" y1="237.34399963378905" x2="482.16616507061457" y2="237.34399963378905" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line></g><g id="SvgjsG1481" class="apexcharts-gridlines-vertical"></g><line id="SvgjsLine1500" x1="0" y1="296.6799995422363" x2="476.37686291710804" y2="296.6799995422363" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line><line id="SvgjsLine1499" x1="0" y1="1" x2="0" y2="296.6799995422363" stroke="transparent" stroke-dasharray="0" stroke-linecap="butt"></line></g><g id="SvgjsG1482" class="apexcharts-grid-borders"><line id="SvgjsLine1493" x1="-5.789302153506521" y1="0" x2="482.16616507061457" y2="0" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1498" x1="-5.789302153506521" y1="296.6799995422363" x2="482.16616507061457" y2="296.6799995422363" stroke="#949eb7" stroke-dasharray="0" stroke-linecap="butt" class="apexcharts-gridline"></line><line id="SvgjsLine1535" x1="-5.789302153506521" y1="296.6799995422363" x2="482.1661650706145" y2="296.6799995422363" stroke="rgba(119, 119, 142, 0.05)" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt"></line></g><g id="SvgjsG1416" class="apexcharts-candlestick-series apexcharts-plot-series"><g id="SvgjsG1417" class="apexcharts-series" seriesName="candle" rel="1" data:realIndex="0"><path id="SvgjsPath1419" d="M -2.8259644410336917 79.12455587791555 L 0 79.12455587791555 L 0 28.18459995651574 L 0 79.12455587791555 L 2.8259644410336917 79.12455587791555 L 2.8259644410336917 89.567691861801 L 0 89.567691861801 L 0 109.65292783081168 L 0 89.567691861801 L -2.8259644410336917 89.567691861801 L -2.8259644410336917 78.62455587791555" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M -2.8259644410336917 79.12455587791555 L 0 79.12455587791555 L 0 28.18459995651574 L 0 79.12455587791555 L 2.8259644410336917 79.12455587791555 L 2.8259644410336917 89.567691861801 L 0 89.567691861801 L 0 109.65292783081168 L 0 89.567691861801 L -2.8259644410336917 89.567691861801 L -2.8259644410336917 78.62455587791555" pathFrom="M 0 89.567691861801M -2.8259644410336917 89.567691861801" cy="79.12455587791555" cx="2.3259644410336917" j="0" val="6633.33" barWidth="5.651928882067383"></path><path id="SvgjsPath1420" d="M 5.2482196762054265 83.04073187187169 L 8.074184117239119 83.04073187187169 L 8.074184117239119 48.685187924882484 L 8.074184117239119 83.04073187187169 L 10.90014855827281 83.04073187187169 L 10.90014855827281 88.67765186317774 L 8.074184117239119 88.67765186317774 L 8.074184117239119 118.67199981689555 L 8.074184117239119 88.67765186317774 L 5.2482196762054265 88.67765186317774 L 5.2482196762054265 82.54073187187169" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 5.2482196762054265 83.04073187187169 L 8.074184117239119 83.04073187187169 L 8.074184117239119 48.685187924882484 L 8.074184117239119 83.04073187187169 L 10.90014855827281 83.04073187187169 L 10.90014855827281 88.67765186317774 L 8.074184117239119 88.67765186317774 L 8.074184117239119 118.67199981689555 L 8.074184117239119 88.67765186317774 L 5.2482196762054265 88.67765186317774 L 5.2482196762054265 82.54073187187169" pathFrom="M 8.074184117239119 88.67765186317774M 5.2482196762054265 88.67765186317774" cy="83.04073187187169" cx="10.40014855827281" j="1" val="6630.11" barWidth="5.651928882067383"></path><path id="SvgjsPath1421" d="M 13.322403793444545 72.24157988853767 L 16.148368234478237 72.24157988853767 L 16.148368234478237 32.78313994942073 L 16.148368234478237 72.24157988853767 L 18.974332675511928 72.24157988853767 L 18.974332675511928 86.89757186592396 L 16.148368234478237 86.89757186592396 L 16.148368234478237 108.76288783218479 L 16.148368234478237 86.89757186592396 L 13.322403793444545 86.89757186592396 L 13.322403793444545 71.74157988853767" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 13.322403793444545 72.24157988853767 L 16.148368234478237 72.24157988853767 L 16.148368234478237 32.78313994942073 L 16.148368234478237 72.24157988853767 L 18.974332675511928 72.24157988853767 L 18.974332675511928 86.89757186592396 L 16.148368234478237 86.89757186592396 L 16.148368234478237 108.76288783218479 L 16.148368234478237 86.89757186592396 L 13.322403793444545 86.89757186592396 L 13.322403793444545 71.74157988853767" pathFrom="M 16.148368234478237 86.89757186592396M 13.322403793444545 86.89757186592396" cy="72.24157988853767" cx="18.474332675511928" j="2" val="6635.65" barWidth="5.651928882067383"></path><path id="SvgjsPath1422" d="M 21.396587910683667 64.55756790039231 L 24.222552351717358 64.55756790039231 L 24.222552351717358 26.701199958803045 L 24.222552351717358 64.55756790039231 L 27.04851679275105 64.55756790039231 L 27.04851679275105 72.24157988853767 L 24.222552351717358 72.24157988853767 L 24.222552351717358 89.9830438611607 L 24.222552351717358 72.24157988853767 L 21.396587910683667 72.24157988853767 L 21.396587910683667 64.05756790039231" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 21.396587910683667 64.55756790039231 L 24.222552351717358 64.55756790039231 L 24.222552351717358 26.701199958803045 L 24.222552351717358 64.55756790039231 L 27.04851679275105 64.55756790039231 L 27.04851679275105 72.24157988853767 L 24.222552351717358 72.24157988853767 L 24.222552351717358 89.9830438611607 L 24.222552351717358 72.24157988853767 L 21.396587910683667 72.24157988853767 L 21.396587910683667 64.05756790039231" pathFrom="M 24.222552351717358 72.24157988853767M 21.396587910683667 72.24157988853767" cy="64.55756790039231" cx="26.54851679275105" j="3" val="6638.24" barWidth="5.651928882067383"></path><path id="SvgjsPath1423" d="M 29.470772027922784 64.55756790039231 L 32.296736468956475 64.55756790039231 L 32.296736468956475 59.335999908449594 L 32.296736468956475 64.55756790039231 L 35.122700909990165 64.55756790039231 L 35.122700909990165 105.4104038373589 L 32.296736468956475 105.4104038373589 L 32.296736468956475 118.67199981689555 L 32.296736468956475 105.4104038373589 L 29.470772027922784 105.4104038373589 L 29.470772027922784 64.05756790039231" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 29.470772027922784 64.55756790039231 L 32.296736468956475 64.55756790039231 L 32.296736468956475 59.335999908449594 L 32.296736468956475 64.55756790039231 L 35.122700909990165 64.55756790039231 L 35.122700909990165 105.4104038373589 L 32.296736468956475 105.4104038373589 L 32.296736468956475 118.67199981689555 L 32.296736468956475 105.4104038373589 L 29.470772027922784 105.4104038373589 L 29.470772027922784 64.05756790039231" pathFrom="M 32.296736468956475 105.4104038373589M 29.470772027922784 105.4104038373589" cy="64.55756790039231" cx="34.622700909990165" j="4" val="6624.47" barWidth="5.651928882067383"></path><path id="SvgjsPath1424" d="M 37.544956145161905 105.2323958376328 L 40.370920586195595 105.2323958376328 L 40.370920586195595 71.11419589027719 L 40.370920586195595 105.2323958376328 L 43.196885027229285 105.2323958376328 L 43.196885027229285 105.88509183662609 L 40.370920586195595 105.88509183662609 L 40.370920586195595 113.68777582458642 L 40.370920586195595 105.88509183662609 L 37.544956145161905 105.88509183662609 L 37.544956145161905 104.7323958376328" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 37.544956145161905 105.2323958376328 L 40.370920586195595 105.2323958376328 L 40.370920586195595 71.11419589027719 L 40.370920586195595 105.2323958376328 L 43.196885027229285 105.2323958376328 L 43.196885027229285 105.88509183662609 L 40.370920586195595 105.88509183662609 L 40.370920586195595 113.68777582458642 L 40.370920586195595 105.88509183662609 L 37.544956145161905 105.88509183662609 L 37.544956145161905 104.7323958376328" pathFrom="M 40.370920586195595 105.88509183662609M 37.544956145161905 105.88509183662609" cy="105.2323958376328" cx="42.696885027229285" j="5" val="6624.31" barWidth="5.651928882067383"></path><path id="SvgjsPath1425" d="M 45.619140262401025 100.81186384445391 L 48.445104703434716 100.81186384445391 L 48.445104703434716 82.47703987274508 L 48.445104703434716 100.81186384445391 L 51.271069144468406 100.81186384445391 L 51.271069144468406 104.9950518379992 L 48.445104703434716 104.9950518379992 L 48.445104703434716 127.57239980316444 L 48.445104703434716 104.9950518379992 L 45.619140262401025 104.9950518379992 L 45.619140262401025 100.31186384445391" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 45.619140262401025 100.81186384445391 L 48.445104703434716 100.81186384445391 L 48.445104703434716 82.47703987274508 L 48.445104703434716 100.81186384445391 L 51.271069144468406 100.81186384445391 L 51.271069144468406 104.9950518379992 L 48.445104703434716 104.9950518379992 L 48.445104703434716 127.57239980316444 L 48.445104703434716 104.9950518379992 L 45.619140262401025 104.9950518379992 L 45.619140262401025 100.31186384445391" pathFrom="M 48.445104703434716 104.9950518379992M 45.619140262401025 104.9950518379992" cy="100.81186384445391" cx="50.771069144468406" j="6" val="6626.02" barWidth="5.651928882067383"></path><path id="SvgjsPath1426" d="M 53.693324379640146 97.90439984893965 L 56.519288820673836 97.90439984893965 L 56.519288820673836 96.06498385177838 L 56.519288820673836 97.90439984893965 L 59.345253261707526 97.90439984893965 L 59.345253261707526 169.04826373916512 L 56.519288820673836 169.04826373916512 L 56.519288820673836 224.82410365310716 L 56.519288820673836 169.04826373916512 L 53.693324379640146 169.04826373916512 L 53.693324379640146 97.40439984893965" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 53.693324379640146 97.90439984893965 L 56.519288820673836 97.90439984893965 L 56.519288820673836 96.06498385177838 L 56.519288820673836 97.90439984893965 L 59.345253261707526 97.90439984893965 L 59.345253261707526 169.04826373916512 L 56.519288820673836 169.04826373916512 L 56.519288820673836 224.82410365310716 L 56.519288820673836 169.04826373916512 L 53.693324379640146 169.04826373916512 L 53.693324379640146 97.40439984893965" pathFrom="M 56.519288820673836 169.04826373916512M 53.693324379640146 169.04826373916512" cy="97.90439984893965" cx="58.845253261707526" j="7" val="6603.02" barWidth="5.651928882067383"></path><path id="SvgjsPath1427" d="M 61.76750849687926 163.17399974823275 L 64.59347293791295 163.17399974823275 L 64.59347293791295 154.18459576210444 L 64.59347293791295 163.17399974823275 L 67.41943737894664 163.17399974823275 L 67.41943737894664 166.11113174369893 L 64.59347293791295 166.11113174369893 L 64.59347293791295 181.12313972053744 L 64.59347293791295 166.11113174369893 L 61.76750849687926 166.11113174369893 L 61.76750849687926 162.67399974823275" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 61.76750849687926 163.17399974823275 L 64.59347293791295 163.17399974823275 L 64.59347293791295 154.18459576210444 L 64.59347293791295 163.17399974823275 L 67.41943737894664 163.17399974823275 L 67.41943737894664 166.11113174369893 L 64.59347293791295 166.11113174369893 L 64.59347293791295 181.12313972053744 L 64.59347293791295 166.11113174369893 L 61.76750849687926 166.11113174369893 L 61.76750849687926 162.67399974823275" pathFrom="M 64.59347293791295 166.11113174369893M 61.76750849687926 166.11113174369893" cy="163.17399974823275" cx="66.91943737894664" j="8" val="6604.01" barWidth="5.651928882067383"></path><path id="SvgjsPath1428" d="M 69.84169261411839 154.21426376205636 L 72.66765705515208 154.21426376205636 L 72.66765705515208 135.28607979126173 L 72.66765705515208 154.21426376205636 L 75.49362149618577 154.21426376205636 L 75.49362149618577 164.6573997459418 L 72.66765705515208 164.6573997459418 L 72.66765705515208 171.30303173568973 L 72.66765705515208 164.6573997459418 L 69.84169261411839 164.6573997459418 L 69.84169261411839 153.71426376205636" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 69.84169261411839 154.21426376205636 L 72.66765705515208 154.21426376205636 L 72.66765705515208 135.28607979126173 L 72.66765705515208 154.21426376205636 L 75.49362149618577 154.21426376205636 L 75.49362149618577 164.6573997459418 L 72.66765705515208 164.6573997459418 L 72.66765705515208 171.30303173568973 L 72.66765705515208 164.6573997459418 L 69.84169261411839 164.6573997459418 L 69.84169261411839 153.71426376205636" pathFrom="M 72.66765705515208 164.6573997459418M 69.84169261411839 164.6573997459418" cy="154.21426376205636" cx="74.99362149618577" j="9" val="6608.02" barWidth="5.651928882067383"></path><path id="SvgjsPath1429" d="M 77.9158767313575 151.57381176613126 L 80.74184117239119 151.57381176613126 L 80.74184117239119 146.32257577423297 L 80.74184117239119 151.57381176613126 L 83.56780561342488 151.57381176613126 L 83.56780561342488 154.21426376205636 L 80.74184117239119 154.21426376205636 L 80.74184117239119 172.10406773445357 L 80.74184117239119 154.21426376205636 L 77.9158767313575 154.21426376205636 L 77.9158767313575 151.07381176613126" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 77.9158767313575 151.57381176613126 L 80.74184117239119 151.57381176613126 L 80.74184117239119 146.32257577423297 L 80.74184117239119 151.57381176613126 L 83.56780561342488 151.57381176613126 L 83.56780561342488 154.21426376205636 L 80.74184117239119 154.21426376205636 L 80.74184117239119 172.10406773445357 L 80.74184117239119 154.21426376205636 L 77.9158767313575 154.21426376205636 L 77.9158767313575 151.07381176613126" pathFrom="M 80.74184117239119 154.21426376205636M 77.9158767313575 154.21426376205636" cy="151.57381176613126" cx="83.06780561342488" j="10" val="6608.91" barWidth="5.651928882067383"></path><path id="SvgjsPath1430" d="M 85.99006084859663 142.40639978027684 L 88.81602528963032 142.40639978027684 L 88.81602528963032 121.66846781227287 L 88.81602528963032 142.40639978027684 L 91.64198973066401 142.40639978027684 L 91.64198973066401 151.57381176613126 L 88.81602528963032 151.57381176613126 L 88.81602528963032 154.2439317620083 L 88.81602528963032 151.57381176613126 L 85.99006084859663 151.57381176613126 L 85.99006084859663 141.90639978027684" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 85.99006084859663 142.40639978027684 L 88.81602528963032 142.40639978027684 L 88.81602528963032 121.66846781227287 L 88.81602528963032 142.40639978027684 L 91.64198973066401 142.40639978027684 L 91.64198973066401 151.57381176613126 L 88.81602528963032 151.57381176613126 L 88.81602528963032 154.2439317620083 L 88.81602528963032 151.57381176613126 L 85.99006084859663 151.57381176613126 L 85.99006084859663 141.90639978027684" pathFrom="M 88.81602528963032 151.57381176613126M 85.99006084859663 151.57381176613126" cy="142.40639978027684" cx="91.14198973066401" j="11" val="6612" barWidth="5.651928882067383"></path><path id="SvgjsPath1431" d="M 94.06424496583574 142.40639978027684 L 96.89020940686943 142.40639978027684 L 96.89020940686943 133.1203157946038 L 96.89020940686943 142.40639978027684 L 99.71617384790312 142.40639978027684 L 99.71617384790312 142.40639978027684 L 96.89020940686943 142.40639978027684 L 96.89020940686943 162.9069877486436 L 96.89020940686943 142.40639978027684 L 94.06424496583574 142.40639978027684 L 94.06424496583574 141.90639978027684" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 94.06424496583574 142.40639978027684 L 96.89020940686943 142.40639978027684 L 96.89020940686943 133.1203157946038 L 96.89020940686943 142.40639978027684 L 99.71617384790312 142.40639978027684 L 99.71617384790312 142.40639978027684 L 96.89020940686943 142.40639978027684 L 96.89020940686943 162.9069877486436 L 96.89020940686943 142.40639978027684 L 94.06424496583574 142.40639978027684 L 94.06424496583574 141.90639978027684" pathFrom="M 96.89020940686943 142.40639978027684M 94.06424496583574 142.40639978027684" cy="142.40639978027684" cx="99.21617384790312" j="12" val="6612" barWidth="5.651928882067383"></path><path id="SvgjsPath1432" d="M 102.13842908307487 109.91993983040084 L 104.96439352410856 109.91993983040084 L 104.96439352410856 106.44878383575633 L 104.96439352410856 109.91993983040084 L 107.79035796514225 109.91993983040084 L 107.79035796514225 142.40639978027684 L 104.96439352410856 142.40639978027684 L 104.96439352410856 152.99787576393283 L 104.96439352410856 142.40639978027684 L 102.13842908307487 142.40639978027684 L 102.13842908307487 109.41993983040084" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 102.13842908307487 109.91993983040084 L 104.96439352410856 109.91993983040084 L 104.96439352410856 106.44878383575633 L 104.96439352410856 109.91993983040084 L 107.79035796514225 109.91993983040084 L 107.79035796514225 142.40639978027684 L 104.96439352410856 142.40639978027684 L 104.96439352410856 152.99787576393283 L 104.96439352410856 142.40639978027684 L 102.13842908307487 142.40639978027684 L 102.13842908307487 109.41993983040084" pathFrom="M 104.96439352410856 142.40639978027684M 102.13842908307487 142.40639978027684" cy="109.91993983040084" cx="107.29035796514225" j="13" val="6622.95" barWidth="5.651928882067383"></path><path id="SvgjsPath1433" d="M 110.21261320031398 107.07181183479406 L 113.03857764134767 107.07181183479406 L 113.03857764134767 107.07181183479406 L 113.03857764134767 107.07181183479406 L 115.86454208238136 107.07181183479406 L 115.86454208238136 131.51824379707614 L 113.03857764134767 131.51824379707614 L 113.03857764134767 133.50599979400795 L 113.03857764134767 131.51824379707614 L 110.21261320031398 131.51824379707614 L 110.21261320031398 106.57181183479406" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 110.21261320031398 107.07181183479406 L 113.03857764134767 107.07181183479406 L 113.03857764134767 107.07181183479406 L 113.03857764134767 107.07181183479406 L 115.86454208238136 107.07181183479406 L 115.86454208238136 131.51824379707614 L 113.03857764134767 131.51824379707614 L 113.03857764134767 133.50599979400795 L 113.03857764134767 131.51824379707614 L 110.21261320031398 131.51824379707614 L 110.21261320031398 106.57181183479406" pathFrom="M 113.03857764134767 131.51824379707614M 110.21261320031398 131.51824379707614" cy="107.07181183479406" cx="115.36454208238136" j="14" val="6615.67" barWidth="5.651928882067383"></path><path id="SvgjsPath1434" d="M 118.2867973175531 122.55850781089975 L 121.11276175858679 122.55850781089975 L 121.11276175858679 122.41016781112921 L 121.11276175858679 122.55850781089975 L 123.93872619962048 122.55850781089975 L 123.93872619962048 147.15327977295237 L 121.11276175858679 147.15327977295237 L 121.11276175858679 148.33999977112035 L 121.11276175858679 147.15327977295237 L 118.2867973175531 147.15327977295237 L 118.2867973175531 122.05850781089975" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 118.2867973175531 122.55850781089975 L 121.11276175858679 122.55850781089975 L 121.11276175858679 122.41016781112921 L 121.11276175858679 122.55850781089975 L 123.93872619962048 122.55850781089975 L 123.93872619962048 147.15327977295237 L 121.11276175858679 147.15327977295237 L 121.11276175858679 148.33999977112035 L 121.11276175858679 147.15327977295237 L 118.2867973175531 147.15327977295237 L 118.2867973175531 122.05850781089975" pathFrom="M 121.11276175858679 147.15327977295237M 118.2867973175531 147.15327977295237" cy="122.55850781089975" cx="123.43872619962048" j="15" val="6610.4" barWidth="5.651928882067383"></path><path id="SvgjsPath1435" d="M 126.36098143479221 133.80267979355267 L 129.1869458758259 133.80267979355267 L 129.1869458758259 110.42429582962359 L 129.1869458758259 133.80267979355267 L 132.0129103168596 133.80267979355267 L 132.0129103168596 145.3731997756986 L 129.1869458758259 145.3731997756986 L 129.1869458758259 147.15327977295237 L 129.1869458758259 145.3731997756986 L 126.36098143479221 145.3731997756986 L 126.36098143479221 133.30267979355267" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 126.36098143479221 133.80267979355267 L 129.1869458758259 133.80267979355267 L 129.1869458758259 110.42429582962359 L 129.1869458758259 133.80267979355267 L 132.0129103168596 133.80267979355267 L 132.0129103168596 145.3731997756986 L 129.1869458758259 145.3731997756986 L 129.1869458758259 147.15327977295237 L 129.1869458758259 145.3731997756986 L 126.36098143479221 145.3731997756986 L 126.36098143479221 133.30267979355267" pathFrom="M 129.1869458758259 145.3731997756986M 126.36098143479221 145.3731997756986" cy="133.80267979355267" cx="131.5129103168596" j="16" val="6614.9" barWidth="5.651928882067383"></path><path id="SvgjsPath1436" d="M 134.43516555203132 108.43653983268814 L 137.26112999306503 108.43653983268814 L 137.26112999306503 100.27783984527923 L 137.26112999306503 108.43653983268814 L 140.0870944340987 108.43653983268814 L 140.0870944340987 133.80267979355267 L 137.26112999306503 133.80267979355267 L 137.26112999306503 138.46055578636515 L 137.26112999306503 133.80267979355267 L 134.43516555203132 133.80267979355267 L 134.43516555203132 107.93653983268814" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 134.43516555203132 108.43653983268814 L 137.26112999306503 108.43653983268814 L 137.26112999306503 100.27783984527923 L 137.26112999306503 108.43653983268814 L 140.0870944340987 108.43653983268814 L 140.0870944340987 133.80267979355267 L 137.26112999306503 133.80267979355267 L 137.26112999306503 138.46055578636515 L 137.26112999306503 133.80267979355267 L 134.43516555203132 133.80267979355267 L 134.43516555203132 107.93653983268814" pathFrom="M 137.26112999306503 133.80267979355267M 134.43516555203132 133.80267979355267" cy="108.43653983268814" cx="139.5870944340987" j="17" val="6623.45" barWidth="5.651928882067383"></path><path id="SvgjsPath1437" d="M 142.50934966927045 108.34753583282873 L 145.33531411030415 108.34753583282873 L 145.33531411030415 97.90439984893965 L 145.33531411030415 108.34753583282873 L 148.16127855133783 108.34753583282873 L 148.16127855133783 117.63361981849812 L 145.33531411030415 117.63361981849812 L 145.33531411030415 123.47821580947857 L 145.33531411030415 117.63361981849812 L 142.50934966927045 117.63361981849812 L 142.50934966927045 107.84753583282873" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 142.50934966927045 108.34753583282873 L 145.33531411030415 108.34753583282873 L 145.33531411030415 97.90439984893965 L 145.33531411030415 108.34753583282873 L 148.16127855133783 108.34753583282873 L 148.16127855133783 117.63361981849812 L 145.33531411030415 117.63361981849812 L 145.33531411030415 123.47821580947857 L 145.33531411030415 117.63361981849812 L 142.50934966927045 117.63361981849812 L 142.50934966927045 107.84753583282873" pathFrom="M 145.33531411030415 117.63361981849812M 142.50934966927045 117.63361981849812" cy="108.34753583282873" cx="147.66127855133783" j="18" val="6620.35" barWidth="5.651928882067383"></path><path id="SvgjsPath1438" d="M 150.58353378650958 120.36307581428628 L 153.40949822754328 120.36307581428628 L 153.40949822754328 117.63361981849812 L 153.40949822754328 120.36307581428628 L 156.23546266857696 120.36307581428628 L 156.23546266857696 131.93359579643584 L 153.40949822754328 131.93359579643584 L 153.40949822754328 148.1916597713498 L 153.40949822754328 131.93359579643584 L 150.58353378650958 131.93359579643584 L 150.58353378650958 119.86307581428628" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 150.58353378650958 120.36307581428628 L 153.40949822754328 120.36307581428628 L 153.40949822754328 117.63361981849812 L 153.40949822754328 120.36307581428628 L 156.23546266857696 120.36307581428628 L 156.23546266857696 131.93359579643584 L 153.40949822754328 131.93359579643584 L 153.40949822754328 148.1916597713498 L 153.40949822754328 131.93359579643584 L 150.58353378650958 131.93359579643584 L 150.58353378650958 119.86307581428628" pathFrom="M 153.40949822754328 131.93359579643584M 150.58353378650958 131.93359579643584" cy="120.36307581428628" cx="155.73546266857696" j="19" val="6615.53" barWidth="5.651928882067383"></path><path id="SvgjsPath1439" d="M 158.65771790374868 131.93359579643584 L 161.48368234478238 131.93359579643584 L 161.48368234478238 124.81327580742072 L 161.48368234478238 131.93359579643584 L 164.30964678581606 131.93359579643584 L 164.30964678581606 132.9423077948777 L 161.48368234478238 132.9423077948777 L 161.48368234478238 148.33999977112035 L 161.48368234478238 132.9423077948777 L 158.65771790374868 132.9423077948777 L 158.65771790374868 131.43359579643584" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 158.65771790374868 131.93359579643584 L 161.48368234478238 131.93359579643584 L 161.48368234478238 124.81327580742072 L 161.48368234478238 131.93359579643584 L 164.30964678581606 131.93359579643584 L 164.30964678581606 132.9423077948777 L 161.48368234478238 132.9423077948777 L 161.48368234478238 148.33999977112035 L 161.48368234478238 132.9423077948777 L 158.65771790374868 132.9423077948777 L 158.65771790374868 131.43359579643584" pathFrom="M 161.48368234478238 132.9423077948777M 158.65771790374868 132.9423077948777" cy="131.93359579643584" cx="163.80964678581606" j="20" val="6615.19" barWidth="5.651928882067383"></path><path id="SvgjsPath1440" d="M 166.7319020209878 118.67199981689555 L 169.5578664620215 118.67199981689555 L 169.5578664620215 113.92511982422002 L 169.5578664620215 118.67199981689555 L 172.38383090305518 118.67199981689555 L 172.38383090305518 132.9423077948777 L 169.5578664620215 132.9423077948777 L 169.5578664620215 153.68023976288168 L 169.5578664620215 132.9423077948777 L 166.7319020209878 132.9423077948777 L 166.7319020209878 118.17199981689555" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 166.7319020209878 118.67199981689555 L 169.5578664620215 118.67199981689555 L 169.5578664620215 113.92511982422002 L 169.5578664620215 118.67199981689555 L 172.38383090305518 118.67199981689555 L 172.38383090305518 132.9423077948777 L 169.5578664620215 132.9423077948777 L 169.5578664620215 153.68023976288168 L 169.5578664620215 132.9423077948777 L 166.7319020209878 132.9423077948777 L 166.7319020209878 118.17199981689555" pathFrom="M 169.5578664620215 132.9423077948777M 166.7319020209878 132.9423077948777" cy="118.67199981689555" cx="171.88383090305518" j="21" val="6620" barWidth="5.651928882067383"></path><path id="SvgjsPath1441" d="M 174.80608613822693 118.67199981689555 L 177.63205057926064 118.67199981689555 L 177.63205057926064 103.33364384056404 L 177.63205057926064 118.67199981689555 L 180.4580150202943 118.67199981689555 L 180.4580150202943 120.03672781478963 L 177.63205057926064 120.03672781478963 L 177.63205057926064 136.02777979011807 L 177.63205057926064 120.03672781478963 L 174.80608613822693 120.03672781478963 L 174.80608613822693 118.17199981689555" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 174.80608613822693 118.67199981689555 L 177.63205057926064 118.67199981689555 L 177.63205057926064 103.33364384056404 L 177.63205057926064 118.67199981689555 L 180.4580150202943 118.67199981689555 L 180.4580150202943 120.03672781478963 L 177.63205057926064 120.03672781478963 L 177.63205057926064 136.02777979011807 L 177.63205057926064 120.03672781478963 L 174.80608613822693 120.03672781478963 L 174.80608613822693 118.17199981689555" pathFrom="M 177.63205057926064 120.03672781478963M 174.80608613822693 120.03672781478963" cy="118.67199981689555" cx="179.9580150202943" j="22" val="6620" barWidth="5.651928882067383"></path><path id="SvgjsPath1442" d="M 182.88027025546603 104.9950518379992 L 185.70623469649973 104.9950518379992 L 185.70623469649973 76.69177988167212 L 185.70623469649973 104.9950518379992 L 188.5321991375334 104.9950518379992 L 188.5321991375334 117.69295581840561 L 185.70623469649973 117.69295581840561 L 185.70623469649973 126.86036780426366 L 185.70623469649973 117.69295581840561 L 182.88027025546603 117.69295581840561 L 182.88027025546603 104.4950518379992" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 182.88027025546603 104.9950518379992 L 185.70623469649973 104.9950518379992 L 185.70623469649973 76.69177988167212 L 185.70623469649973 104.9950518379992 L 188.5321991375334 104.9950518379992 L 188.5321991375334 117.69295581840561 L 185.70623469649973 117.69295581840561 L 185.70623469649973 126.86036780426366 L 185.70623469649973 117.69295581840561 L 182.88027025546603 117.69295581840561 L 182.88027025546603 104.4950518379992" pathFrom="M 185.70623469649973 117.69295581840561M 182.88027025546603 117.69295581840561" cy="104.9950518379992" cx="188.0321991375334" j="23" val="6624.61" barWidth="5.651928882067383"></path><path id="SvgjsPath1443" d="M 190.95445437270516 101.01953984413194 L 193.78041881373886 101.01953984413194 L 193.78041881373886 100.8711998443614 L 193.78041881373886 101.01953984413194 L 196.60638325477254 101.01953984413194 L 196.60638325477254 125.85165580581815 L 193.78041881373886 125.85165580581815 L 193.78041881373886 143.4151117787187 L 193.78041881373886 125.85165580581815 L 190.95445437270516 125.85165580581815 L 190.95445437270516 100.51953984413194" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 190.95445437270516 101.01953984413194 L 193.78041881373886 101.01953984413194 L 193.78041881373886 100.8711998443614 L 193.78041881373886 101.01953984413194 L 196.60638325477254 101.01953984413194 L 196.60638325477254 125.85165580581815 L 193.78041881373886 125.85165580581815 L 193.78041881373886 143.4151117787187 L 193.78041881373886 125.85165580581815 L 190.95445437270516 125.85165580581815 L 190.95445437270516 100.51953984413194" pathFrom="M 193.78041881373886 125.85165580581815M 190.95445437270516 125.85165580581815" cy="101.01953984413194" cx="196.10638325477254" j="24" val="6617.58" barWidth="5.651928882067383"></path><path id="SvgjsPath1444" d="M 199.02863848994429 121.6387998123173 L 201.854602930978 121.6387998123173 L 201.854602930978 100.96020384422445 L 201.854602930978 121.6387998123173 L 204.68056737201167 121.6387998123173 L 204.68056737201167 181.3901517201266 L 201.854602930978 181.3901517201266 L 201.854602930978 192.04096370369007 L 201.854602930978 181.3901517201266 L 199.02863848994429 181.3901517201266 L 199.02863848994429 121.1387998123173" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 199.02863848994429 121.6387998123173 L 201.854602930978 121.6387998123173 L 201.854602930978 100.96020384422445 L 201.854602930978 121.6387998123173 L 204.68056737201167 121.6387998123173 L 204.68056737201167 181.3901517201266 L 201.854602930978 181.3901517201266 L 201.854602930978 192.04096370369007 L 201.854602930978 181.3901517201266 L 199.02863848994429 181.3901517201266 L 199.02863848994429 121.1387998123173" pathFrom="M 201.854602930978 181.3901517201266M 199.02863848994429 181.3901517201266" cy="121.6387998123173" cx="204.18056737201167" j="25" val="6598.86" barWidth="5.651928882067383"></path><path id="SvgjsPath1445" d="M 207.1028226071834 181.3901517201266 L 209.92878704821712 181.3901517201266 L 209.92878704821712 181.33081572021547 L 209.92878704821712 181.3901517201266 L 212.7547514892508 181.3901517201266 L 212.7547514892508 216.101711666568 L 209.92878704821712 216.101711666568 L 209.92878704821712 267.0119995880159 L 209.92878704821712 216.101711666568 L 207.1028226071834 216.101711666568 L 207.1028226071834 180.8901517201266" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 207.1028226071834 181.3901517201266 L 209.92878704821712 181.3901517201266 L 209.92878704821712 181.33081572021547 L 209.92878704821712 181.3901517201266 L 212.7547514892508 181.3901517201266 L 212.7547514892508 216.101711666568 L 209.92878704821712 216.101711666568 L 209.92878704821712 267.0119995880159 L 209.92878704821712 216.101711666568 L 207.1028226071834 216.101711666568 L 207.1028226071834 180.8901517201266" pathFrom="M 209.92878704821712 216.101711666568M 207.1028226071834 216.101711666568" cy="181.3901517201266" cx="212.2547514892508" j="26" val="6587.16" barWidth="5.651928882067383"></path><path id="SvgjsPath1446" d="M 215.1770067244225 197.58887969513307 L 218.00297116545622 197.58887969513307 L 218.00297116545622 178.00799972534514 L 218.00297116545622 197.58887969513307 L 220.8289356064899 197.58887969513307 L 220.8289356064899 211.05815167434776 L 218.00297116545622 211.05815167434776 L 218.00297116545622 237.3439996337911 L 218.00297116545622 211.05815167434776 L 215.1770067244225 211.05815167434776 L 215.1770067244225 197.08887969513307" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 215.1770067244225 197.58887969513307 L 218.00297116545622 197.58887969513307 L 218.00297116545622 178.00799972534514 L 218.00297116545622 197.58887969513307 L 220.8289356064899 197.58887969513307 L 220.8289356064899 211.05815167434776 L 218.00297116545622 211.05815167434776 L 218.00297116545622 237.3439996337911 L 218.00297116545622 211.05815167434776 L 215.1770067244225 211.05815167434776 L 215.1770067244225 197.08887969513307" pathFrom="M 218.00297116545622 211.05815167434776M 215.1770067244225 211.05815167434776" cy="197.58887969513307" cx="220.3289356064899" j="27" val="6593.4" barWidth="5.651928882067383"></path><path id="SvgjsPath1447" d="M 223.25119084166164 195.83846769783122 L 226.07715528269534 195.83846769783122 L 226.07715528269534 181.3011477202599 L 226.07715528269534 195.83846769783122 L 228.90311972372902 195.83846769783122 L 228.90311972372902 214.17329166954005 L 226.07715528269534 214.17329166954005 L 226.07715528269534 222.5099996566787 L 226.07715528269534 214.17329166954005 L 223.25119084166164 214.17329166954005 L 223.25119084166164 195.33846769783122" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 223.25119084166164 195.83846769783122 L 226.07715528269534 195.83846769783122 L 226.07715528269534 181.3011477202599 L 226.07715528269534 195.83846769783122 L 228.90311972372902 195.83846769783122 L 228.90311972372902 214.17329166954005 L 226.07715528269534 214.17329166954005 L 226.07715528269534 222.5099996566787 L 226.07715528269534 214.17329166954005 L 223.25119084166164 214.17329166954005 L 223.25119084166164 195.33846769783122" pathFrom="M 226.07715528269534 214.17329166954005M 223.25119084166164 214.17329166954005" cy="195.83846769783122" cx="228.40311972372902" j="28" val="6587.81" barWidth="5.651928882067383"></path><path id="SvgjsPath1448" d="M 231.32537495890077 214.17329166954005 L 234.15133939993447 214.17329166954005 L 234.15133939993447 199.57663569206488 L 234.15133939993447 214.17329166954005 L 236.97730384096815 214.17329166954005 L 236.97730384096815 243.2775996246346 L 234.15133939993447 243.2775996246346 L 234.15133939993447 275.49704757492145 L 234.15133939993447 243.2775996246346 L 231.32537495890077 243.2775996246346 L 231.32537495890077 213.67329166954005" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 231.32537495890077 214.17329166954005 L 234.15133939993447 214.17329166954005 L 234.15133939993447 199.57663569206488 L 234.15133939993447 214.17329166954005 L 236.97730384096815 214.17329166954005 L 236.97730384096815 243.2775996246346 L 234.15133939993447 243.2775996246346 L 234.15133939993447 275.49704757492145 L 234.15133939993447 243.2775996246346 L 231.32537495890077 243.2775996246346 L 231.32537495890077 213.67329166954005" pathFrom="M 234.15133939993447 243.2775996246346M 231.32537495890077 243.2775996246346" cy="214.17329166954005" cx="236.47730384096815" j="29" val="6578" barWidth="5.651928882067383"></path><path id="SvgjsPath1449" d="M 239.39955907613987 240.31079962921285 L 242.22552351717357 240.31079962921285 L 242.22552351717357 232.24110364166336 L 242.22552351717357 240.31079962921285 L 245.05148795820725 240.31079962921285 L 245.05148795820725 242.23921962623717 L 242.22552351717357 242.23921962623717 L 242.22552351717357 274.7553475760651 L 242.22552351717357 242.23921962623717 L 239.39955907613987 242.23921962623717 L 239.39955907613987 239.81079962921285" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 239.39955907613987 240.31079962921285 L 242.22552351717357 240.31079962921285 L 242.22552351717357 232.24110364166336 L 242.22552351717357 240.31079962921285 L 245.05148795820725 240.31079962921285 L 245.05148795820725 242.23921962623717 L 242.22552351717357 242.23921962623717 L 242.22552351717357 274.7553475760651 L 242.22552351717357 242.23921962623717 L 239.39955907613987 242.23921962623717 L 239.39955907613987 239.81079962921285" pathFrom="M 242.22552351717357 242.23921962623717M 239.39955907613987 242.23921962623717" cy="240.31079962921285" cx="244.55148795820725" j="30" val="6579" barWidth="5.651928882067383"></path><path id="SvgjsPath1450" d="M 247.473743193379 239.18341563095237 L 250.2997076344127 239.18341563095237 L 250.2997076344127 234.61454363800294 L 250.2997076344127 239.18341563095237 L 253.12567207544637 239.18341563095237 L 253.12567207544637 249.32987161529672 L 250.2997076344127 249.32987161529672 L 250.2997076344127 276.5947635732264 L 250.2997076344127 249.32987161529672 L 247.473743193379 249.32987161529672 L 247.473743193379 238.68341563095237" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 247.473743193379 239.18341563095237 L 250.2997076344127 239.18341563095237 L 250.2997076344127 234.61454363800294 L 250.2997076344127 239.18341563095237 L 253.12567207544637 239.18341563095237 L 253.12567207544637 249.32987161529672 L 250.2997076344127 249.32987161529672 L 250.2997076344127 276.5947635732264 L 250.2997076344127 249.32987161529672 L 247.473743193379 249.32987161529672 L 247.473743193379 238.68341563095237" pathFrom="M 250.2997076344127 249.32987161529672M 247.473743193379 249.32987161529672" cy="239.18341563095237" cx="252.62567207544637" j="31" val="6575.96" barWidth="5.651928882067383"></path><path id="SvgjsPath1451" d="M 255.5479273106181 210.88014367462165 L 258.3738917516518 210.88014367462165 L 258.3738917516518 210.64279967498805 L 258.3738917516518 210.88014367462165 L 261.1998561926855 210.88014367462165 L 261.1998561926855 249.32987161529672 L 258.3738917516518 249.32987161529672 L 258.3738917516518 261.760763596114 L 258.3738917516518 249.32987161529672 L 255.5479273106181 249.32987161529672 L 255.5479273106181 210.38014367462165" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 255.5479273106181 210.88014367462165 L 258.3738917516518 210.88014367462165 L 258.3738917516518 210.64279967498805 L 258.3738917516518 210.88014367462165 L 261.1998561926855 210.88014367462165 L 261.1998561926855 249.32987161529672 L 258.3738917516518 249.32987161529672 L 258.3738917516518 261.760763596114 L 258.3738917516518 249.32987161529672 L 255.5479273106181 249.32987161529672 L 255.5479273106181 210.38014367462165" pathFrom="M 258.3738917516518 249.32987161529672M 255.5479273106181 249.32987161529672" cy="210.88014367462165" cx="260.6998561926855" j="32" val="6588.92" barWidth="5.651928882067383"></path><path id="SvgjsPath1452" d="M 263.62211142785725 209.99010367599476 L 266.44807586889095 209.99010367599476 L 266.44807586889095 195.8087996978793 L 266.44807586889095 209.99010367599476 L 269.27404030992466 209.99010367599476 L 269.27404030992466 210.88014367462165 L 266.44807586889095 210.88014367462165 L 266.44807586889095 244.61265962257676 L 266.44807586889095 210.88014367462165 L 263.62211142785725 210.88014367462165 L 263.62211142785725 209.49010367599476" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 263.62211142785725 209.99010367599476 L 266.44807586889095 209.99010367599476 L 266.44807586889095 195.8087996978793 L 266.44807586889095 209.99010367599476 L 269.27404030992466 209.99010367599476 L 269.27404030992466 210.88014367462165 L 266.44807586889095 210.88014367462165 L 266.44807586889095 244.61265962257676 L 266.44807586889095 210.88014367462165 L 263.62211142785725 210.88014367462165 L 263.62211142785725 209.49010367599476" pathFrom="M 266.44807586889095 210.88014367462165M 263.62211142785725 210.88014367462165" cy="209.99010367599476" cx="268.77404030992466" j="33" val="6589.22" barWidth="5.651928882067383"></path><path id="SvgjsPath1453" d="M 271.69629554509635 189.63785570739856 L 274.52225998613005 189.63785570739856 L 274.52225998613005 181.3011477202599 L 274.52225998613005 189.63785570739856 L 277.34822442716376 189.63785570739856 L 277.34822442716376 209.75275967636117 L 274.52225998613005 209.75275967636117 L 274.52225998613005 210.34611967544697 L 274.52225998613005 209.75275967636117 L 271.69629554509635 209.75275967636117 L 271.69629554509635 189.13785570739856" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 271.69629554509635 189.63785570739856 L 274.52225998613005 189.63785570739856 L 274.52225998613005 181.3011477202599 L 274.52225998613005 189.63785570739856 L 277.34822442716376 189.63785570739856 L 277.34822442716376 209.75275967636117 L 274.52225998613005 209.75275967636117 L 274.52225998613005 210.34611967544697 L 274.52225998613005 209.75275967636117 L 271.69629554509635 209.75275967636117 L 271.69629554509635 189.13785570739856" pathFrom="M 274.52225998613005 209.75275967636117M 271.69629554509635 209.75275967636117" cy="189.63785570739856" cx="276.84822442716376" j="34" val="6596.08" barWidth="5.651928882067383"></path><path id="SvgjsPath1454" d="M 279.7704796623355 185.4249997138977 L 282.5964441033692 185.4249997138977 L 282.5964441033692 178.00799972534514 L 282.5964441033692 185.4249997138977 L 285.4224085444029 185.4249997138977 L 285.4224085444029 189.1334997081758 L 282.5964441033692 189.1334997081758 L 282.5964441033692 212.4525476721974 L 282.5964441033692 189.1334997081758 L 279.7704796623355 189.1334997081758 L 279.7704796623355 184.9249997138977" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 279.7704796623355 185.4249997138977 L 282.5964441033692 185.4249997138977 L 282.5964441033692 178.00799972534514 L 282.5964441033692 185.4249997138977 L 285.4224085444029 185.4249997138977 L 285.4224085444029 189.1334997081758 L 282.5964441033692 189.1334997081758 L 282.5964441033692 212.4525476721974 L 282.5964441033692 189.1334997081758 L 279.7704796623355 189.1334997081758 L 279.7704796623355 184.9249997138977" pathFrom="M 282.5964441033692 189.1334997081758M 279.7704796623355 189.1334997081758" cy="185.4249997138977" cx="284.9224085444029" j="35" val="6596.25" barWidth="5.651928882067383"></path><path id="SvgjsPath1455" d="M 287.8446637795746 183.8525957163256 L 290.6706282206083 183.8525957163256 L 290.6706282206083 178.00799972534514 L 290.6706282206083 183.8525957163256 L 293.496592661642 183.8525957163256 L 293.496592661642 189.9642037068952 L 290.6706282206083 189.9642037068952 L 290.6706282206083 211.44383567375553 L 290.6706282206083 189.9642037068952 L 287.8446637795746 189.9642037068952 L 287.8446637795746 183.3525957163256" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 287.8446637795746 183.8525957163256 L 290.6706282206083 183.8525957163256 L 290.6706282206083 178.00799972534514 L 290.6706282206083 183.8525957163256 L 293.496592661642 183.8525957163256 L 293.496592661642 189.9642037068952 L 290.6706282206083 189.9642037068952 L 290.6706282206083 211.44383567375553 L 290.6706282206083 189.9642037068952 L 287.8446637795746 189.9642037068952 L 287.8446637795746 183.3525957163256" pathFrom="M 290.6706282206083 189.9642037068952M 287.8446637795746 189.9642037068952" cy="183.8525957163256" cx="292.996592661642" j="36" val="6595.97" barWidth="5.651928882067383"></path><path id="SvgjsPath1456" d="M 295.9188478968137 172.074399734498 L 298.7448123378474 172.074399734498 L 298.7448123378474 172.04473173454244 L 298.7448123378474 172.074399734498 L 301.5707767788811 172.074399734498 L 301.5707767788811 189.9642037068952 L 298.7448123378474 189.9642037068952 L 298.7448123378474 213.1052436711907 L 298.7448123378474 189.9642037068952 L 295.9188478968137 189.9642037068952 L 295.9188478968137 171.574399734498" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 295.9188478968137 172.074399734498 L 298.7448123378474 172.074399734498 L 298.7448123378474 172.04473173454244 L 298.7448123378474 172.074399734498 L 301.5707767788811 172.074399734498 L 301.5707767788811 189.9642037068952 L 298.7448123378474 189.9642037068952 L 298.7448123378474 213.1052436711907 L 298.7448123378474 189.9642037068952 L 295.9188478968137 189.9642037068952 L 295.9188478968137 171.574399734498" pathFrom="M 298.7448123378474 189.9642037068952M 295.9188478968137 189.9642037068952" cy="172.074399734498" cx="301.0707767788811" j="37" val="6602" barWidth="5.651928882067383"></path><path id="SvgjsPath1457" d="M 303.99303201405286 172.074399734498 L 306.81899645508656 172.074399734498 L 306.81899645508656 157.2403997573856 L 306.81899645508656 172.074399734498 L 309.64496089612027 172.074399734498 L 309.64496089612027 178.15633972511569 L 306.81899645508656 178.15633972511569 L 306.81899645508656 188.36213170936753 L 306.81899645508656 178.15633972511569 L 303.99303201405286 178.15633972511569 L 303.99303201405286 171.574399734498" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 303.99303201405286 172.074399734498 L 306.81899645508656 172.074399734498 L 306.81899645508656 157.2403997573856 L 306.81899645508656 172.074399734498 L 309.64496089612027 172.074399734498 L 309.64496089612027 178.15633972511569 L 306.81899645508656 178.15633972511569 L 306.81899645508656 188.36213170936753 L 306.81899645508656 178.15633972511569 L 303.99303201405286 178.15633972511569 L 303.99303201405286 171.574399734498" pathFrom="M 306.81899645508656 178.15633972511569M 303.99303201405286 178.15633972511569" cy="172.074399734498" cx="309.14496089612027" j="38" val="6599.95" barWidth="5.651928882067383"></path><path id="SvgjsPath1458" d="M 312.06721613129196 176.1389157282283 L 314.89318057232566 176.1389157282283 L 314.89318057232566 174.41817173088202 L 314.89318057232566 176.1389157282283 L 317.71914501335937 176.1389157282283 L 317.71914501335937 204.64986368423342 L 314.89318057232566 204.64986368423342 L 314.89318057232566 206.51894768135026 L 314.89318057232566 204.64986368423342 L 312.06721613129196 204.64986368423342 L 312.06721613129196 175.6389157282283" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 312.06721613129196 176.1389157282283 L 314.89318057232566 176.1389157282283 L 314.89318057232566 174.41817173088202 L 314.89318057232566 176.1389157282283 L 317.71914501335937 176.1389157282283 L 317.71914501335937 204.64986368423342 L 314.89318057232566 204.64986368423342 L 314.89318057232566 206.51894768135026 L 314.89318057232566 204.64986368423342 L 312.06721613129196 204.64986368423342 L 312.06721613129196 175.6389157282283" pathFrom="M 314.89318057232566 204.64986368423342M 312.06721613129196 204.64986368423342" cy="176.1389157282283" cx="317.21914501335937" j="39" val="6591.02" barWidth="5.651928882067383"></path><path id="SvgjsPath1459" d="M 320.14140024853106 204.64986368423342 L 322.96736468956476 204.64986368423342 L 322.96736468956476 168.87025573944265 L 322.96736468956476 204.64986368423342 L 325.79332913059847 204.64986368423342 L 325.79332913059847 204.70919968414455 L 322.96736468956476 204.70919968414455 L 322.96736468956476 204.70919968414455 L 322.96736468956476 204.70919968414455 L 320.14140024853106 204.70919968414455 L 320.14140024853106 204.14986368423342" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 320.14140024853106 204.64986368423342 L 322.96736468956476 204.64986368423342 L 322.96736468956476 168.87025573944265 L 322.96736468956476 204.64986368423342 L 325.79332913059847 204.64986368423342 L 325.79332913059847 204.70919968414455 L 322.96736468956476 204.70919968414455 L 322.96736468956476 204.70919968414455 L 322.96736468956476 204.70919968414455 L 320.14140024853106 204.70919968414455 L 320.14140024853106 204.14986368423342" pathFrom="M 322.96736468956476 204.70919968414455M 320.14140024853106 204.70919968414455" cy="204.64986368423342" cx="325.29332913059847" j="40" val="6591" barWidth="5.651928882067383"></path><path id="SvgjsPath1460" d="M 328.2155843657702 201.7423996887228 L 331.0415488068039 201.7423996887228 L 331.0415488068039 174.09182373138538 L 331.0415488068039 201.7423996887228 L 333.8675132478376 201.7423996887228 L 333.8675132478376 204.70919968414455 L 331.0415488068039 204.70919968414455 L 331.0415488068039 222.5099996566787 L 331.0415488068039 204.70919968414455 L 328.2155843657702 204.70919968414455 L 328.2155843657702 201.2423996887228" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 328.2155843657702 201.7423996887228 L 331.0415488068039 201.7423996887228 L 331.0415488068039 174.09182373138538 L 331.0415488068039 201.7423996887228 L 333.8675132478376 201.7423996887228 L 333.8675132478376 204.70919968414455 L 331.0415488068039 204.70919968414455 L 331.0415488068039 222.5099996566787 L 331.0415488068039 204.70919968414455 L 328.2155843657702 204.70919968414455 L 328.2155843657702 201.2423996887228" pathFrom="M 331.0415488068039 204.70919968414455M 328.2155843657702 204.70919968414455" cy="201.7423996887228" cx="333.3675132478376" j="41" val="6592" barWidth="5.651928882067383"></path><path id="SvgjsPath1461" d="M 336.2897684830093 197.76688769485554 L 339.115732924043 197.76688769485554 L 339.115732924043 189.8455317070766 L 339.115732924043 197.76688769485554 L 341.9416973650767 197.76688769485554 L 341.9416973650767 198.38991569389327 L 339.115732924043 198.38991569389327 L 339.115732924043 207.6759996795663 L 339.115732924043 198.38991569389327 L 336.2897684830093 198.38991569389327 L 336.2897684830093 197.26688769485554" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 336.2897684830093 197.76688769485554 L 339.115732924043 197.76688769485554 L 339.115732924043 189.8455317070766 L 339.115732924043 197.76688769485554 L 341.9416973650767 197.76688769485554 L 341.9416973650767 198.38991569389327 L 339.115732924043 198.38991569389327 L 339.115732924043 207.6759996795663 L 339.115732924043 198.38991569389327 L 336.2897684830093 198.38991569389327 L 336.2897684830093 197.26688769485554" pathFrom="M 339.115732924043 198.38991569389327M 336.2897684830093 198.38991569389327" cy="197.76688769485554" cx="341.4416973650767" j="42" val="6593.34" barWidth="5.651928882067383"></path><path id="SvgjsPath1462" d="M 344.3639526002484 196.224151697239 L 347.1899170412821 196.224151697239 L 347.1899170412821 163.88603174713353 L 347.1899170412821 196.224151697239 L 350.0158814823158 196.224151697239 L 350.0158814823158 197.76688769485554 L 347.1899170412821 197.76688769485554 L 347.1899170412821 229.54131564583076 L 347.1899170412821 197.76688769485554 L 344.3639526002484 197.76688769485554 L 344.3639526002484 195.724151697239" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 344.3639526002484 196.224151697239 L 347.1899170412821 196.224151697239 L 347.1899170412821 163.88603174713353 L 347.1899170412821 196.224151697239 L 350.0158814823158 196.224151697239 L 350.0158814823158 197.76688769485554 L 347.1899170412821 197.76688769485554 L 347.1899170412821 229.54131564583076 L 347.1899170412821 197.76688769485554 L 344.3639526002484 197.76688769485554 L 344.3639526002484 195.724151697239" pathFrom="M 347.1899170412821 197.76688769485554M 344.3639526002484 197.76688769485554" cy="196.224151697239" cx="349.5158814823158" j="43" val="6593.86" barWidth="5.651928882067383"></path><path id="SvgjsPath1463" d="M 352.43813671748757 177.97833172538958 L 355.26410115852127 177.97833172538958 L 355.26410115852127 165.3100957449351 L 355.26410115852127 177.97833172538958 L 358.090065599555 177.97833172538958 L 358.090065599555 196.224151697239 L 355.26410115852127 196.224151697239 L 355.26410115852127 217.85212366386622 L 355.26410115852127 196.224151697239 L 352.43813671748757 196.224151697239 L 352.43813671748757 177.47833172538958" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 352.43813671748757 177.97833172538958 L 355.26410115852127 177.97833172538958 L 355.26410115852127 165.3100957449351 L 355.26410115852127 177.97833172538958 L 358.090065599555 177.97833172538958 L 358.090065599555 196.224151697239 L 355.26410115852127 196.224151697239 L 355.26410115852127 217.85212366386622 L 355.26410115852127 196.224151697239 L 352.43813671748757 196.224151697239 L 352.43813671748757 177.47833172538958" pathFrom="M 355.26410115852127 196.224151697239M 352.43813671748757 196.224151697239" cy="177.97833172538958" cx="357.590065599555" j="44" val="6600.01" barWidth="5.651928882067383"></path><path id="SvgjsPath1464" d="M 360.51232083472667 172.63809173362824 L 363.33828527576037 172.63809173362824 L 363.33828527576037 168.48457174003852 L 363.33828527576037 172.63809173362824 L 366.1642497167941 172.63809173362824 L 366.1642497167941 189.1334997081758 L 363.33828527576037 189.1334997081758 L 363.33828527576037 199.42829569229434 L 363.33828527576037 189.1334997081758 L 360.51232083472667 189.1334997081758 L 360.51232083472667 172.13809173362824" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 360.51232083472667 172.63809173362824 L 363.33828527576037 172.63809173362824 L 363.33828527576037 168.48457174003852 L 363.33828527576037 172.63809173362824 L 366.1642497167941 172.63809173362824 L 366.1642497167941 189.1334997081758 L 363.33828527576037 189.1334997081758 L 363.33828527576037 199.42829569229434 L 363.33828527576037 189.1334997081758 L 360.51232083472667 189.1334997081758 L 360.51232083472667 172.13809173362824" pathFrom="M 363.33828527576037 189.1334997081758M 360.51232083472667 189.1334997081758" cy="172.63809173362824" cx="365.6642497167941" j="45" val="6596.25" barWidth="5.651928882067383"></path><path id="SvgjsPath1465" d="M 368.58650495196576 169.1372677390318 L 371.41246939299947 169.1372677390318 L 371.41246939299947 165.5474397445687 L 371.41246939299947 169.1372677390318 L 374.2384338340332 169.1372677390318 L 374.2384338340332 189.1334997081758 L 371.41246939299947 189.1334997081758 L 371.41246939299947 207.6759996795663 L 371.41246939299947 189.1334997081758 L 368.58650495196576 189.1334997081758 L 368.58650495196576 168.6372677390318" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 368.58650495196576 169.1372677390318 L 371.41246939299947 169.1372677390318 L 371.41246939299947 165.5474397445687 L 371.41246939299947 169.1372677390318 L 374.2384338340332 169.1372677390318 L 374.2384338340332 189.1334997081758 L 371.41246939299947 189.1334997081758 L 371.41246939299947 207.6759996795663 L 371.41246939299947 189.1334997081758 L 368.58650495196576 189.1334997081758 L 368.58650495196576 168.6372677390318" pathFrom="M 371.41246939299947 189.1334997081758M 368.58650495196576 189.1334997081758" cy="169.1372677390318" cx="373.7384338340332" j="46" val="6602.99" barWidth="5.651928882067383"></path><path id="SvgjsPath1466" d="M 376.6606890692049 169.1372677390318 L 379.4866535102386 169.1372677390318 L 379.4866535102386 160.207199752811 L 379.4866535102386 169.1372677390318 L 382.31261795127233 169.1372677390318 L 382.31261795127233 214.17329166954005 L 379.4866535102386 214.17329166954005 L 379.4866535102386 222.53966765663426 L 379.4866535102386 214.17329166954005 L 376.6606890692049 214.17329166954005 L 376.6606890692049 168.6372677390318" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 376.6606890692049 169.1372677390318 L 379.4866535102386 169.1372677390318 L 379.4866535102386 160.207199752811 L 379.4866535102386 169.1372677390318 L 382.31261795127233 169.1372677390318 L 382.31261795127233 214.17329166954005 L 379.4866535102386 214.17329166954005 L 379.4866535102386 222.53966765663426 L 379.4866535102386 214.17329166954005 L 376.6606890692049 214.17329166954005 L 376.6606890692049 168.6372677390318" pathFrom="M 379.4866535102386 214.17329166954005M 376.6606890692049 214.17329166954005" cy="169.1372677390318" cx="381.81261795127233" j="47" val="6587.81" barWidth="5.651928882067383"></path><path id="SvgjsPath1467" d="M 384.734873186444 201.86107168853778 L 387.5608376274777 201.86107168853778 L 387.5608376274777 192.8419997024539 L 387.5608376274777 201.86107168853778 L 390.38680206851143 201.86107168853778 L 390.38680206851143 214.17329166954005 L 387.5608376274777 214.17329166954005 L 387.5608376274777 227.64256364875837 L 387.5608376274777 214.17329166954005 L 384.734873186444 214.17329166954005 L 384.734873186444 201.36107168853778" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 384.734873186444 201.86107168853778 L 387.5608376274777 201.86107168853778 L 387.5608376274777 192.8419997024539 L 387.5608376274777 201.86107168853778 L 390.38680206851143 201.86107168853778 L 390.38680206851143 214.17329166954005 L 387.5608376274777 214.17329166954005 L 387.5608376274777 227.64256364875837 L 387.5608376274777 214.17329166954005 L 384.734873186444 214.17329166954005 L 384.734873186444 201.36107168853778" pathFrom="M 387.5608376274777 214.17329166954005M 384.734873186444 214.17329166954005" cy="201.86107168853778" cx="389.88680206851143" j="48" val="6591.96" barWidth="5.651928882067383"></path><path id="SvgjsPath1468" d="M 392.8090573036832 201.83140368858585 L 395.6350217447169 201.83140368858585 L 395.6350217447169 189.66752370735412 L 395.6350217447169 201.83140368858585 L 398.4609861857506 201.83140368858585 L 398.4609861857506 212.4525476721974 L 395.6350217447169 212.4525476721974 L 395.6350217447169 222.5099996566787 L 395.6350217447169 212.4525476721974 L 392.8090573036832 212.4525476721974 L 392.8090573036832 201.33140368858585" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 392.8090573036832 201.83140368858585 L 395.6350217447169 201.83140368858585 L 395.6350217447169 189.66752370735412 L 395.6350217447169 201.83140368858585 L 398.4609861857506 201.83140368858585 L 398.4609861857506 212.4525476721974 L 395.6350217447169 212.4525476721974 L 395.6350217447169 222.5099996566787 L 395.6350217447169 212.4525476721974 L 392.8090573036832 212.4525476721974 L 392.8090573036832 201.33140368858585" pathFrom="M 395.6350217447169 212.4525476721974M 392.8090573036832 212.4525476721974" cy="201.83140368858585" cx="397.9609861857506" j="49" val="6588.39" barWidth="5.651928882067383"></path><path id="SvgjsPath1469" d="M 400.8832414209223 195.00776369911182 L 403.709205861956 195.00776369911182 L 403.709205861956 183.31857171715092 L 403.709205861956 195.00776369911182 L 406.5351703029897 195.00776369911182 L 406.5351703029897 214.79631966858142 L 403.709205861956 214.79631966858142 L 403.709205861956 214.79631966858142 L 403.709205861956 214.79631966858142 L 400.8832414209223 214.79631966858142 L 400.8832414209223 194.50776369911182" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 400.8832414209223 195.00776369911182 L 403.709205861956 195.00776369911182 L 403.709205861956 183.31857171715092 L 403.709205861956 195.00776369911182 L 406.5351703029897 195.00776369911182 L 406.5351703029897 214.79631966858142 L 403.709205861956 214.79631966858142 L 403.709205861956 214.79631966858142 L 403.709205861956 214.79631966858142 L 400.8832414209223 214.79631966858142 L 400.8832414209223 194.50776369911182" pathFrom="M 403.709205861956 214.79631966858142M 400.8832414209223 214.79631966858142" cy="195.00776369911182" cx="406.0351703029897" j="50" val="6594.27" barWidth="5.651928882067383"></path><path id="SvgjsPath1470" d="M 408.9574255381614 188.24345970954892 L 411.7833899791951 188.24345970954892 L 411.7833899791951 175.04119972991975 L 411.7833899791951 188.24345970954892 L 414.6093544202288 188.24345970954892 L 414.6093544202288 188.5698077090492 L 411.7833899791951 188.5698077090492 L 411.7833899791951 207.6759996795663 L 411.7833899791951 188.5698077090492 L 408.9574255381614 188.5698077090492 L 408.9574255381614 187.74345970954892" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 408.9574255381614 188.24345970954892 L 411.7833899791951 188.24345970954892 L 411.7833899791951 175.04119972991975 L 411.7833899791951 188.24345970954892 L 414.6093544202288 188.24345970954892 L 414.6093544202288 188.5698077090492 L 411.7833899791951 188.5698077090492 L 411.7833899791951 207.6759996795663 L 411.7833899791951 188.5698077090492 L 408.9574255381614 188.5698077090492 L 408.9574255381614 187.74345970954892" pathFrom="M 411.7833899791951 188.5698077090492M 408.9574255381614 188.5698077090492" cy="188.24345970954892" cx="414.1093544202288" j="51" val="6596.55" barWidth="5.651928882067383"></path><path id="SvgjsPath1471" d="M 417.03160965540053 177.94866372543402 L 419.85757409643423 177.94866372543402 L 419.85757409643423 163.17399974823275 L 419.85757409643423 177.94866372543402 L 422.68353853746794 177.94866372543402 L 422.68353853746794 181.24181172035605 L 419.85757409643423 181.24181172035605 L 419.85757409643423 188.06545170982645 L 419.85757409643423 181.24181172035605 L 417.03160965540053 181.24181172035605 L 417.03160965540053 177.44866372543402" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 417.03160965540053 177.94866372543402 L 419.85757409643423 177.94866372543402 L 419.85757409643423 163.17399974823275 L 419.85757409643423 177.94866372543402 L 422.68353853746794 177.94866372543402 L 422.68353853746794 181.24181172035605 L 419.85757409643423 181.24181172035605 L 419.85757409643423 188.06545170982645 L 419.85757409643423 181.24181172035605 L 417.03160965540053 181.24181172035605 L 417.03160965540053 177.44866372543402" pathFrom="M 419.85757409643423 181.24181172035605M 417.03160965540053 181.24181172035605" cy="177.94866372543402" cx="422.18353853746794" j="52" val="6600.02" barWidth="5.651928882067383"></path><path id="SvgjsPath1472" d="M 425.10579377263963 176.3762597278619 L 427.93175821367333 176.3762597278619 L 427.93175821367333 163.17399974823275 L 427.93175821367333 176.3762597278619 L 430.75772265470704 176.3762597278619 L 430.75772265470704 198.74593169334548 L 427.93175821367333 198.74593169334548 L 427.93175821367333 210.22744767562835 L 427.93175821367333 198.74593169334548 L 425.10579377263963 198.74593169334548 L 425.10579377263963 175.8762597278619" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 425.10579377263963 176.3762597278619 L 427.93175821367333 176.3762597278619 L 427.93175821367333 163.17399974823275 L 427.93175821367333 176.3762597278619 L 430.75772265470704 176.3762597278619 L 430.75772265470704 198.74593169334548 L 427.93175821367333 198.74593169334548 L 427.93175821367333 210.22744767562835 L 427.93175821367333 198.74593169334548 L 425.10579377263963 198.74593169334548 L 425.10579377263963 175.8762597278619" pathFrom="M 427.93175821367333 198.74593169334548M 425.10579377263963 198.74593169334548" cy="176.3762597278619" cx="430.25772265470704" j="53" val="6593.01" barWidth="5.651928882067383"></path><path id="SvgjsPath1473" d="M 433.1799778898787 168.92959173935014 L 436.00594233091243 168.92959173935014 L 436.00594233091243 163.17399974823275 L 436.00594233091243 168.92959173935014 L 438.83190677194614 168.92959173935014 L 438.83190677194614 198.33057969398942 L 436.00594233091243 198.33057969398942 L 436.00594233091243 201.7423996887228 L 436.00594233091243 198.33057969398942 L 433.1799778898787 198.33057969398942 L 433.1799778898787 168.42959173935014" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 433.1799778898787 168.92959173935014 L 436.00594233091243 168.92959173935014 L 436.00594233091243 163.17399974823275 L 436.00594233091243 168.92959173935014 L 438.83190677194614 168.92959173935014 L 438.83190677194614 198.33057969398942 L 436.00594233091243 198.33057969398942 L 436.00594233091243 201.7423996887228 L 436.00594233091243 198.33057969398942 L 433.1799778898787 198.33057969398942 L 433.1799778898787 168.42959173935014" pathFrom="M 436.00594233091243 198.33057969398942M 433.1799778898787 198.33057969398942" cy="168.92959173935014" cx="438.33190677194614" j="54" val="6603.06" barWidth="5.651928882067383"></path><path id="SvgjsPath1474" d="M 441.2541620071179 166.46714774315114 L 444.0801264481516 166.46714774315114 L 444.0801264481516 164.6573997459418 L 444.0801264481516 166.46714774315114 L 446.9060908891853 166.46714774315114 L 446.9060908891853 168.89992373939822 L 444.0801264481516 168.89992373939822 L 444.0801264481516 180.70778772117774 L 444.0801264481516 168.89992373939822 L 441.2541620071179 168.89992373939822 L 441.2541620071179 165.96714774315114" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 441.2541620071179 166.46714774315114 L 444.0801264481516 166.46714774315114 L 444.0801264481516 164.6573997459418 L 444.0801264481516 166.46714774315114 L 446.9060908891853 166.46714774315114 L 446.9060908891853 168.89992373939822 L 444.0801264481516 168.89992373939822 L 444.0801264481516 180.70778772117774 L 444.0801264481516 168.89992373939822 L 441.2541620071179 168.89992373939822 L 441.2541620071179 165.96714774315114" pathFrom="M 444.0801264481516 168.89992373939822M 441.2541620071179 168.89992373939822" cy="166.46714774315114" cx="446.4060908891853" j="55" val="6603.89" barWidth="5.651928882067383"></path><path id="SvgjsPath1475" d="M 449.328346124357 164.8354077456679 L 452.1543105653907 164.8354077456679 L 452.1543105653907 164.8354077456679 L 452.1543105653907 164.8354077456679 L 454.9802750064244 164.8354077456679 L 454.9802750064244 167.62419974136355 L 452.1543105653907 167.62419974136355 L 452.1543105653907 178.00799972534514 L 452.1543105653907 167.62419974136355 L 449.328346124357 167.62419974136355 L 449.328346124357 164.3354077456679" fill="var(--primary-color)" fill-opacity="1" stroke="var(--primary-color)" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 449.328346124357 164.8354077456679 L 452.1543105653907 164.8354077456679 L 452.1543105653907 164.8354077456679 L 452.1543105653907 164.8354077456679 L 454.9802750064244 164.8354077456679 L 454.9802750064244 167.62419974136355 L 452.1543105653907 167.62419974136355 L 452.1543105653907 178.00799972534514 L 452.1543105653907 167.62419974136355 L 449.328346124357 167.62419974136355 L 449.328346124357 164.3354077456679" pathFrom="M 452.1543105653907 167.62419974136355M 449.328346124357 167.62419974136355" cy="164.8354077456679" cx="454.4802750064244" j="56" val="6603.5" barWidth="5.651928882067383"></path><path id="SvgjsPath1476" d="M 457.4025302415961 166.5561517430142 L 460.2284946826298 166.5561517430142 L 460.2284946826298 166.17046774361006 L 460.2284946826298 166.5561517430142 L 463.0544591236635 166.5561517430142 L 463.0544591236635 167.62419974136355 L 460.2284946826298 167.62419974136355 L 460.2284946826298 185.4249997138977 L 460.2284946826298 167.62419974136355 L 457.4025302415961 167.62419974136355 L 457.4025302415961 166.0561517430142" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 457.4025302415961 166.5561517430142 L 460.2284946826298 166.5561517430142 L 460.2284946826298 166.17046774361006 L 460.2284946826298 166.5561517430142 L 463.0544591236635 166.5561517430142 L 463.0544591236635 167.62419974136355 L 460.2284946826298 167.62419974136355 L 460.2284946826298 185.4249997138977 L 460.2284946826298 167.62419974136355 L 457.4025302415961 167.62419974136355 L 457.4025302415961 166.0561517430142" pathFrom="M 460.2284946826298 167.62419974136355M 457.4025302415961 167.62419974136355" cy="166.5561517430142" cx="462.5544591236635" j="57" val="6603.86" barWidth="5.651928882067383"></path><path id="SvgjsPath1477" d="M 465.47671435883524 165.93312374397647 L 468.30267879986894 165.93312374397647 L 468.30267879986894 163.17399974823275 L 468.30267879986894 165.93312374397647 L 471.12864324090265 165.93312374397647 L 471.12864324090265 166.58581974296612 L 468.30267879986894 166.58581974296612 L 468.30267879986894 178.00799972534514 L 468.30267879986894 166.58581974296612 L 465.47671435883524 166.58581974296612 L 465.47671435883524 165.43312374397647" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 465.47671435883524 165.93312374397647 L 468.30267879986894 165.93312374397647 L 468.30267879986894 163.17399974823275 L 468.30267879986894 165.93312374397647 L 471.12864324090265 165.93312374397647 L 471.12864324090265 166.58581974296612 L 468.30267879986894 166.58581974296612 L 468.30267879986894 178.00799972534514 L 468.30267879986894 166.58581974296612 L 465.47671435883524 166.58581974296612 L 465.47671435883524 165.43312374397647" pathFrom="M 468.30267879986894 166.58581974296612M 465.47671435883524 166.58581974296612" cy="165.93312374397647" cx="470.62864324090265" j="58" val="6604.07" barWidth="5.651928882067383"></path><path id="SvgjsPath1478" d="M 473.55089847607434 160.207199752811 L 476.37686291710804 160.207199752811 L 476.37686291710804 160.207199752811 L 476.37686291710804 160.207199752811 L 479.20282735814175 160.207199752811 L 479.20282735814175 163.23333574814023 L 476.37686291710804 163.23333574814023 L 476.37686291710804 165.93312374397647 L 476.37686291710804 163.23333574814023 L 473.55089847607434 163.23333574814023 L 473.55089847607434 159.707199752811" fill="rgba(94,186,0,1)" fill-opacity="1" stroke="#5eba00" stroke-opacity="1" stroke-linecap="butt" stroke-width="1" stroke-dasharray="0" class="apexcharts-candlestick-area undefined" index="0" clip-path="url(#gridRectBarMask93ogd7u8)" pathTo="M 473.55089847607434 160.207199752811 L 476.37686291710804 160.207199752811 L 476.37686291710804 160.207199752811 L 476.37686291710804 160.207199752811 L 479.20282735814175 160.207199752811 L 479.20282735814175 163.23333574814023 L 476.37686291710804 163.23333574814023 L 476.37686291710804 165.93312374397647 L 476.37686291710804 163.23333574814023 L 473.55089847607434 163.23333574814023 L 473.55089847607434 159.707199752811" pathFrom="M 476.37686291710804 163.23333574814023M 473.55089847607434 163.23333574814023" cy="160.207199752811" cx="478.70282735814175" j="59" val="6606" barWidth="5.651928882067383"></path></g><g id="SvgjsG1418" class="apexcharts-datalabels" data:realIndex="0"></g></g><line id="SvgjsLine1501" x1="-5.789302153506521" y1="0" x2="482.16616507061457" y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1" stroke-linecap="butt" class="apexcharts-ycrosshairs"></line><line id="SvgjsLine1502" x1="-5.789302153506521" y1="0" x2="482.16616507061457" y2="0" stroke-dasharray="0" stroke-width="0" stroke-linecap="butt" class="apexcharts-ycrosshairs-hidden"></line><g id="SvgjsG1503" class="apexcharts-xaxis" transform="translate(0, 0)"><g id="SvgjsG1504" class="apexcharts-xaxis-texts-g" transform="translate(0, -4)"><text id="SvgjsText1506" font-family="Helvetica, Arial, sans-serif" x="8.074184117239119" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1507">23:00</tspan><title>23:00</title></text><text id="SvgjsText1509" font-family="Helvetica, Arial, sans-serif" x="56.519288820673836" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1510">02:00</tspan><title>02:00</title></text><text id="SvgjsText1512" font-family="Helvetica, Arial, sans-serif" x="104.96439352410856" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1513">05:00</tspan><title>05:00</title></text><text id="SvgjsText1515" font-family="Helvetica, Arial, sans-serif" x="153.40949822754325" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1516">08:00</tspan><title>08:00</title></text><text id="SvgjsText1518" font-family="Helvetica, Arial, sans-serif" x="201.85460293097793" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1519">11:00</tspan><title>11:00</title></text><text id="SvgjsText1521" font-family="Helvetica, Arial, sans-serif" x="250.2997076344126" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1522">14:00</tspan><title>14:00</title></text><text id="SvgjsText1524" font-family="Helvetica, Arial, sans-serif" x="298.74481233784735" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1525">17:00</tspan><title>17:00</title></text><text id="SvgjsText1527" font-family="Helvetica, Arial, sans-serif" x="347.1899170412821" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1528">20:00</tspan><title>20:00</title></text><text id="SvgjsText1530" font-family="Helvetica, Arial, sans-serif" x="395.6350217447169" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1531">23:00</tspan><title>23:00</title></text><text id="SvgjsText1533" font-family="Helvetica, Arial, sans-serif" x="444.08012644815165" y="324.6799995422363" text-anchor="middle" dominant-baseline="auto" font-size="12px" font-weight="400" fill="#373d3f" class="apexcharts-text apexcharts-xaxis-label " style="font-family: Helvetica, Arial, sans-serif;"><tspan id="SvgjsTspan1534">02:00</tspan><title>02:00</title></text></g></g><g id="SvgjsG1556" class="apexcharts-yaxis-annotations"></g><g id="SvgjsG1557" class="apexcharts-xaxis-annotations"></g><g id="SvgjsG1558" class="apexcharts-point-annotations"></g><rect id="SvgjsRect1559" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe" class="apexcharts-zoom-rect"></rect><rect id="SvgjsRect1560" width="0" height="0" x="0" y="0" rx="0" ry="0" opacity="1" stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fefefe" class="apexcharts-selection-rect"></rect></g></svg><div class="apexcharts-tooltip apexcharts-theme-light"><div class="apexcharts-tooltip-title" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div><div class="apexcharts-tooltip-series-group apexcharts-tooltip-series-group-0" style="order: 1;"><span class="apexcharts-tooltip-marker" style="background-color: rgb(0, 143, 251);"></span><div class="apexcharts-tooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"><div class="apexcharts-tooltip-y-group"><span class="apexcharts-tooltip-text-y-label"></span><span class="apexcharts-tooltip-text-y-value"></span></div><div class="apexcharts-tooltip-goals-group"><span class="apexcharts-tooltip-text-goals-label"></span><span class="apexcharts-tooltip-text-goals-value"></span></div><div class="apexcharts-tooltip-z-group"><span class="apexcharts-tooltip-text-z-label"></span><span class="apexcharts-tooltip-text-z-value"></span></div></div></div></div><div class="apexcharts-xaxistooltip apexcharts-xaxistooltip-bottom apexcharts-theme-light"><div class="apexcharts-xaxistooltip-text" style="font-family: Helvetica, Arial, sans-serif; font-size: 12px;"></div></div><div class="apexcharts-yaxistooltip apexcharts-yaxistooltip-0 apexcharts-yaxistooltip-left apexcharts-theme-light"><div class="apexcharts-yaxistooltip-text"></div></div></div></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-xl-12 col-md-12">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header d-flex justify-content-between allign-items-center">
                                            <h3 class="card-title">Trading</h3>
                                            <ul class="nav nav-pills nav-fill trade-tabs bg-light br-4 gap-1" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link active" aria-current="page" href="#Active" data-bs-toggle="tab" aria-selected="true" role="tab">Buy</a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" href="#Complete" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab">Sell</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="tab-content">
                                                <div class="tab-pane active" id="Active" role="tabpanel">
                                                    <div class="d-flex fw-semibold px-2 mt-2 mb-3 justify-content-between align-items-center">
                                                        <p class="mb-0 fw-semibold text-success">Buy Coin</p>
                                                        <span class="fw-bold"><i class="fe text-info me-2 fe-credit-card"></i>
                                                            $4235.68</span>
                                                    </div>
                                                    <div class="form-group mb-2 px-2">
                                                        <label>Payment Method:</label>
                                                        <div class="wd-150 remove-choice">
                                                            <div class="choices" data-type="select-one" tabindex="0" role="combobox" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false"><div class="choices__inner"><select class="form-control choices__input" data-trigger="" name="product-size-add1" id="product-size-add1" hidden="" tabindex="-1" data-choice="active"><option value="White" data-custom-properties="[object Object]">Credit / Debit Card</option></select><div class="choices__list choices__list--single"><div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="White" data-custom-properties="[object Object]" aria-selected="true">Credit / Debit Card</div></div></div><div class="choices__list choices__list--dropdown" aria-expanded="false"><input type="search" name="search_terms" class="choices__input choices__input--cloned" autocomplete="off" autocapitalize="off" spellcheck="false" role="textbox" aria-autocomplete="list" aria-label="This is a placeholder set in the config" placeholder="Search"><div class="choices__list" role="listbox"><div id="choices--product-size-add1-item-choice-1" class="choices__item choices__item--choice is-selected choices__item--selectable is-highlighted" role="option" data-choice="" data-id="1" data-value="White" data-select-text="Press to select" data-choice-selectable="" aria-selected="true">Credit / Debit Card</div><div id="choices--product-size-add1-item-choice-2" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="2" data-value="Black" data-select-text="Press to select" data-choice-selectable="">Paypal</div></div></div></div>
                                                        </div>
                                                    </div>
                                                    <div class="px-2">
                                                        <label>Add Amount:</label>
                                                        <div class="input-group mb-3">
                                                            <input type="text" class="form-control" aria-label="Text input with dropdown button">
                                                                <div>
                                                                    <div class="wd-150 remove-choice">
                                                                        <div class="choices" data-type="select-one" tabindex="0" role="combobox" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false"><div class="choices__inner"><select class="form-control choices__input" data-trigger="" name="product-size-add2" id="product-size-add2" hidden="" tabindex="-1" data-choice="active"><option value="White" data-custom-properties="[object Object]">BTC</option></select><div class="choices__list choices__list--single"><div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="White" data-custom-properties="[object Object]" aria-selected="true">BTC</div></div></div><div class="choices__list choices__list--dropdown" aria-expanded="false"><input type="search" name="search_terms" class="choices__input choices__input--cloned" autocomplete="off" autocapitalize="off" spellcheck="false" role="textbox" aria-autocomplete="list" aria-label="This is a placeholder set in the config" placeholder="Search"><div class="choices__list" role="listbox"><div id="choices--product-size-add2-item-choice-1" class="choices__item choices__item--choice is-selected choices__item--selectable is-highlighted" role="option" data-choice="" data-id="1" data-value="White" data-select-text="Press to select" data-choice-selectable="" aria-selected="true">BTC</div><div id="choices--product-size-add2-item-choice-2" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="2" data-value="White" data-select-text="Press to select" data-choice-selectable="">ETH</div><div id="choices--product-size-add2-item-choice-3" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="3" data-value="Black" data-select-text="Press to select" data-choice-selectable="">LTC</div></div></div></div>
                                                                    </div>
                                                                </div>
                                                        </div>
                                                    </div>
                                                    <div class="input-group mb-3 px-2">
                                                        <span class="input-group-text bg-primary">Price</span>
                                                        <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
                                                        <span class="input-group-text bg-primary">$</span>
                                                    </div>
                                                    <div class="input-group mb-4 px-2">
                                                        <span class="input-group-text bg-primary">Total</span>
                                                        <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
                                                    </div>
                                                    <div class="text-center mb-2">
                                                        <button type="button" class="button-buy btn btn-sm btn-success">Buy Coin</button>
                                                    </div>
                                                </div>
                                                <div class="tab-pane" id="Complete" role="tabpanel">
                                                    <div class="d-flex fw-semibold px-2 mt-2 mb-3 justify-content-between align-items-center">
                                                        <p class="mb-0 fw-semibold text-danger">Sell Coin</p>
                                                        <span class="fw-bold"><i class="fe text-primary me-2 fe-credit-card"></i>
                                                            $4235.68</span>
                                                    </div>
                                                    <div class="form-group mb-2 px-2">
                                                        <label>Email:</label>
                                                        <input type="text" class="form-control" placeholder="">
                                                    </div>
                                                    <div class="px-2">
                                                        <label>Add Amount:</label>
                                                        <div class="input-group mb-3">
                                                            <input type="text" class="form-control" aria-label="Text input with dropdown button">
                                                                <div>
                                                                    <div class="wd-150 remove-choice">
                                                                        <div class="choices" data-type="select-one" tabindex="0" role="combobox" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false"><div class="choices__inner"><select class="form-control choices__input" data-trigger="" name="product-size-add" id="product-size-add" hidden="" tabindex="-1" data-choice="active"><option value="White" data-custom-properties="[object Object]">BTC</option></select><div class="choices__list choices__list--single"><div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="White" data-custom-properties="[object Object]" aria-selected="true">BTC</div></div></div><div class="choices__list choices__list--dropdown" aria-expanded="false"><input type="search" name="search_terms" class="choices__input choices__input--cloned" autocomplete="off" autocapitalize="off" spellcheck="false" role="textbox" aria-autocomplete="list" aria-label="This is a placeholder set in the config" placeholder="Search"><div class="choices__list" role="listbox"><div id="choices--product-size-add-item-choice-1" class="choices__item choices__item--choice is-selected choices__item--selectable is-highlighted" role="option" data-choice="" data-id="1" data-value="White" data-select-text="Press to select" data-choice-selectable="" aria-selected="true">BTC</div><div id="choices--product-size-add-item-choice-2" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="2" data-value="White" data-select-text="Press to select" data-choice-selectable="">ETH</div><div id="choices--product-size-add-item-choice-3" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="3" data-value="Black" data-select-text="Press to select" data-choice-selectable="">LTC</div></div></div></div>
                                                                    </div>
                                                                </div>
                                                        </div>
                                                    </div>
                                                    <div class="input-group mb-3 px-2">
                                                        <span class="input-group-text">Price</span>
                                                        <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
                                                        <span class="input-group-text">$</span>
                                                    </div>
                                                    <div class="input-group mb-4 px-2">
                                                        <span class="input-group-text">Total</span>
                                                        <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
                                                    </div>
                                                    <div class="text-center mb-3">
                                                        <button type="button" class="button-sell btn btn-sm btn-danger">Sell Coin</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-7 col-xl-12 col-md-12 col-lg-12 col-sm-12">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header d-flex justify-content-between allign-items-center border-bottom-0">
                                            <h3 class="card-title">Market Value</h3>
                                            <div class="dropdown">
                                                <button class="btn btn-outline-default fs-13 fw-semibold btn-sm dropdown-toggle border" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Last Month
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton3">
                                                    <li><a class="dropdown-item" href="javascript:void(0);">Last Week</a></li>
                                                    <li><a class="dropdown-item" href="javascript:void(0);">Yearly</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body padding-top-spacing">
                                            <div class="table-responsive">
                                                <table class="table border text-nowrap mb-0">
                                                    <thead class="tabel-row-heading">
                                                        <tr>
                                                            <th class="fw-semibold text-dark border-bottom-0 fs-13 bg-light">
                                                                Coin</th>
                                                            <th class="fw-semibold text-dark border-bottom-0 fs-13 bg-light">
                                                                Assets Price</th>
                                                            <th class="fw-semibold text-dark border-bottom-0 fs-13 bg-light">
                                                                Change</th>
                                                            <th class="fw-semibold text-end text-dark border-bottom-0 fs-13 bg-light">
                                                                Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody class="text-dark">
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="bitcoin d-flex align-items-center">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox=".004 0 63.993 64">
                                                                        <path fill="#f7931a" d="M63.04 39.741c-4.274 17.143-21.638 27.575-38.783 23.301C7.12 58.768-3.313 41.404.962 24.262 5.234 7.117 22.597-3.317 39.737.957c17.144 4.274 27.576 21.64 23.302 38.784z"></path>
                                                                        <path fill="#fff" d="M46.11 27.441c.636-4.258-2.606-6.547-7.039-8.074l1.438-5.768-3.512-.875-1.4 5.616c-.922-.23-1.87-.447-2.812-.662l1.41-5.653-3.509-.875-1.439 5.766c-.764-.174-1.514-.346-2.242-.527l.004-.018-4.842-1.209-.934 3.75s2.605.597 2.55.634c1.422.355 1.68 1.296 1.636 2.042l-1.638 6.571c.098.025.225.061.365.117l-.37-.092-2.297 9.205c-.174.432-.615 1.08-1.609.834.035.051-2.552-.637-2.552-.637l-1.743 4.02 4.57 1.139c.85.213 1.683.436 2.502.646l-1.453 5.835 3.507.875 1.44-5.772c.957.26 1.887.5 2.797.726L27.504 50.8l3.511.875 1.453-5.823c5.987 1.133 10.49.676 12.383-4.738 1.527-4.36-.075-6.875-3.225-8.516 2.294-.531 4.022-2.04 4.483-5.157zM38.087 38.69c-1.086 4.36-8.426 2.004-10.807 1.412l1.928-7.729c2.38.594 10.011 1.77 8.88 6.317zm1.085-11.312c-.99 3.966-7.1 1.951-9.083 1.457l1.748-7.01c1.983.494 8.367 1.416 7.335 5.553z"></path>
                                                                    </svg>
                                                                    <p class="mb-0 ms-2 fw-semibold">Bitcoin/BTC</p>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold">$58,493.09</td>
                                                            <td class="text-success fs-13 fw-semibold">+2.46%</td>
                                                            <td class="text-end">
                                                                <span class="badge bg-info fs-13">
                                                                    Trade</span>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="bitcoin d-flex align-items-center">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 64 65">
                                                                        <path fill="#3A74BE" fill-rule="nonzero" d="M31.7.8C14.2.8 0 15 0 32.5s14.2 31.7 31.7 31.7S63.4 50 63.4 32.5 49.2.8 31.7.8zm-19 34.3v-.2c.3-.8.6-1.6.9-2.5.3-.8.5-1.6.8-2.4.1-.2.2-.3.4-.3h13.5c0 .1-.1.3-.1.4l-1.5 4.5c-.1.3-.2.4-.6.4h-13c-.1.1-.3.1-.4.1zm38-9.2c-1.3 4-2.6 8-3.9 12.1-.8 2.5-4.2 5.8-7.9 5.7-8.3-.1-16.6 0-24.8 0h-.5c.1-.3.2-.6.3-.8.5-1.4 1-2.9 1.4-4.3.1-.4.3-.4.6-.4h22.4c.3 0 .5-.1.6-.4 1.1-3.5 2.3-7 3.4-10.5 0-.1.1-.2.1-.4H19.1c0-.2.1-.3.1-.4.5-1.6 1.1-3.2 1.6-4.8.1-.3.2-.4.5-.4h25.2c.5 0 1.1.1 1.6.2 1.4.5 2.2 1.5 2.5 2.9 0 .1.1.2.1.3v1.2z"></path>
                                                                    </svg>
                                                                    <p class="mb-0 ms-2 fw-semibold">Dash</p>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold">$35,493.11</td>
                                                            <td class="text-success fs-13 fw-semibold">+3.25%</td>
                                                            <td class="text-end">
                                                                <span class="badge bg-info fs-13">Trade</span>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="bitcoin d-flex align-items-center">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 512 512">
                                                                        <defs>
                                                                            <linearGradient id="a" x1=".5" x2=".5" y2="1" gradientUnits="objectBoundingBox">
                                                                                <stop offset="0" stop-color="#ffb508"></stop>
                                                                                <stop offset="1" stop-color="#fc2a02"></stop>
                                                                            </linearGradient>
                                                                        </defs>
                                                                        <g transform="translate(-14960 -4001)">
                                                                            <circle cx="256" cy="256" r="256" fill="url(#a)" data-name="Ellipse 22-2" transform="translate(14960 4001)"></circle>
                                                                            <g transform="translate(12886 402.909)">
                                                                                <path fill="#fff" d="M2264.252,3826.919l65.555-65.528,65.582,65.582,38.123-38.15-103.705-103.732-103.7,103.7Z" data-name="Path 323"></path>
                                                                                <path fill="#fff" d="M2161,3853.872l38.123-38.15,38.15,38.15L2199.123,3892Z" data-name="Path 324"></path>
                                                                                <path fill="#fff" d="M2264.252,3880.8l65.556,65.556,65.582-65.583,38.15,38.1L2329.834,4022.6,2226.1,3918.948Z" data-name="Path 325"></path>
                                                                                <path fill="#fff" d="M2422.263,3853.872l38.123-38.15,38.15,38.123-38.15,38.177Z" data-name="Path 326"></path>
                                                                                <path fill="#fff" d="M2368.491,3853.846l-38.683-38.71-28.606,28.606-3.306,3.279-6.771,6.771,38.683,38.656,38.683-38.576Z" data-name="Path 327"></path>
                                                                            </g>
                                                                        </g>
                                                                    </svg>
                                                                    <p class="mb-0 ms-2 fw-semibold">Binance coin/BNB</p>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold">$48,483.56</td>
                                                            <td class="text-success fs-13 fw-semibold">+3.60%</td>
                                                            <td class="text-end">
                                                                <span class="badge bg-info fs-13">Trade</span>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td>
                                                                <div class="bitcoin d-flex align-items-center">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 100 100"><circle cx="50" cy="50" r="49" fill="#345d9d"></circle><path fill="#fff" d="M78.929 67.257a1.501 1.501 0 0 0-1.15-.604c-9.834-.348-19.475-.528-28.824-.694 1.015-4.214 2.219-8.517 3.378-12.788.111-.132.297-.308.325-.331 1.263-.518 2.568-1.052 3.769-1.381 3.707-.887 5.815-3.083 6.262-6.502.192-1.207.79-2.563 1.107-3.835.328-1.108-.846-2.209-1.931-1.801a129.752 129.752 0 0 0-6.411 2.344c.423-1.595.84-3.177 1.254-4.748 1.362-5.167 2.648-10.048 4.042-15.012A1.5 1.5 0 0 0 59.305 20H42.024c-1.981 0-3.021.807-3.362 2.614l-7.957 28.25c-.024.102-.03.225-.151.248-1.658.693-3.508 1.249-5.212 1.946-.961.113-1.886.688-2.067 1.668a92.007 92.007 0 0 0-2.445 7.577 1.5 1.5 0 0 0 2.014 1.791 166.4 166.4 0 0 1 4.828-1.912c-.604 2.211-1.207 4.39-1.81 6.568-.855 3.09-1.711 6.179-2.567 9.359A1.503 1.503 0 0 0 24.743 80h48.996c.687 0 2.51 0 2.987-2.282.292-1.394.712-2.707 1.156-4.097l.326-1.025a1.45 1.45 0 0 0 .052-.228c.139-.928.392-1.871.685-2.963l.232-.873a1.5 1.5 0 0 0-.248-1.275z"></path>
                                                                    </svg>
                                                                    <p class="mb-0 ms-2 fw-semibold">Litecoin/LTC</p>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold">$58,493.09</td>
                                                            <td class="text-success fs-13 fw-semibold">+4.65%</td>
                                                            <td class="text-end">
                                                                <span class="badge bg-info fs-13">Trade</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <div class="bitcoin d-flex align-items-center">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 64 65">
                                                                        <g fill="none" fill-rule="nonzero">
                                                                            <circle cx="32.2" cy="32.4" r="31.7" fill="#F8BF1A"></circle>
                                                                            <path fill="#FFF" d="M14.6 50.2v-8.4h4.9V22.6h-4.9v-8.1h20.5c1.4 0 2.8.4 4.1.9 2.6 1 4.9 2.5 6.7 4.7 1.6 1.9 2.7 4.1 3.3 6.6 1 4.2 1 8.5-.2 12.7-1.6 5.5-5 9.2-10.8 10.5-1 .2-2.1.3-3.1.4H15.4c-.3-.1-.5-.1-.8-.1zm14.9-8.4c1.1 0 2.2.1 3.3 0 1.4-.1 2.7-.6 3.6-1.8.8-1 1.5-2.1 1.9-3.3.8-2.7.5-5.4-.1-8.1-.3-1.6-1.1-3.1-2.1-4.3-.6-.7-1.4-1.5-2.3-1.6-1.4-.3-2.9-.1-4.3-.1v19.2z"></path>
                                                                        </g>
                                                                    </svg>
                                                                    <p class="mb-0 ms-2 fw-semibold">Dogecoin/DOGE</p>
                                                                </div>
                                                            </td>
                                                            <td class="fs-13 fw-semibold">$68,423.16</td>
                                                            <td class="text-success fs-13 fw-semibold">+2.48%</td>
                                                            <td class="text-end">
                                                                <span class="badge bg-info fs-13">Trade</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-5 col-xl-12 col-md-12 col-lg-12 col-sm-12">
                                    <div class="card custom-card overflow-hidden">
                                        <div class="card-header d-flex justify-content-between allign-items-center">
                                            <h3 class="card-title">Recent Activity</h3>
                                            <div class="dropdown">
                                                <button type="button" id="dropdownMenuButton4" data-bs-toggle="dropdown" class="border btn btn-outline-default fs-13 text-dark btn-sm fw-semibold d-flex align-items-center dropdown-toggle" aria-expanded="false">Today</button>
                                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton4">
                                                    <li><a class="dropdown-item" href="javascript:void(0);">Minutes</a></li>
                                                    <li><a class="dropdown-item" href="javascript:void(0);">Hours</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table border-0 mb-0 text-nowrap text-dark">
                                                    <tbody><tr class="border-bottom">
                                                        <td class="recent-activity d-inline-flex border-bottom-0 table-cells">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 128 128">
                                                                <path fill="#f89f36" d="M109.8 75.7c-.8-5.7-3.6-10.1-8.6-13-2.3-1.3-4.8-2.2-7.4-3.3.3-.2.5-.4.7-.5 12.5-6.4 11.4-25.7 2.3-32.3-3.7-2.7-7.8-4.4-12.1-5.4-3.1-.7-6.2-1.2-9.4-1.7 0-5.6.1-13.3.1-19.5H63.7c-.1 6.1-.1 13.6-.2 19.1h-9.4c0-5.5.1-13 .1-19.1H42.6c-.1 6.2-.1 13.9-.2 19.4-8-.1-15.7-.1-23.7-.2 0 4.3-.1 8.3-.1 12.5 1.7 0 3.2 0 4.6.1 1.5 0 3 0 4.4.1 4.1.3 6.2 2.6 6.2 6.6-.2 16.7-.4 33.5-.5 50.2 0 3.7-1.6 5.1-5.2 5.1h-7.8c-.8 4.7-1.6 9.2-2.4 13.9 7.9.1 15.7.2 23.7.3 0 6-.1 13.6-.1 19.9h11.7c.1-6.3.1-13.7.2-19.6 3.3.1 6.3.2 9.4.3 0 6-.1 13.3-.1 19.4h11.7c.1-6.3.1-13.7.2-19.5.4-.1.7-.1 1-.2 5.6-.9 11.3-1.4 16.7-2.7 7.1-1.8 12.7-5.9 15.7-12.9 2.1-5.4 2.6-11.1 1.8-17zM54.3 32.9c7.3 0 14.4-.6 21 2.4 4.4 1.9 6.6 5.5 6.3 9.8-.3 4.6-2.9 7.9-7.6 9.4-6.4 2.1-13.1 2-20 1.7.1-7.6.2-15.2.3-23.3zm25.5 58.4c-6.5 2.9-13.3 2.9-20.2 3-1.9 0-3.8-.1-5.9-.1l.3-25.9c8.9 0 17.7-.7 26 3 4.3 1.9 6.8 5.2 6.8 10.1-.1 4.9-2.7 8-7 9.9z"></path>
                                                            </svg>
                                                            <div class="ms-3">
                                                                <p class="mb-0 fw-semibold">Bitcoin</p>
                                                                <span class="text-muted fs-13">20/04/2020, 14:24:00</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="pe-2">
                                                                <p class="mb-0 fw-semibold fs-13">$12,486.04</p>
                                                                <span class="text-success ms-1 fs-13 fw-semibold">+0.57% <i class="fe fe-arrow-up ms-1"></i></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr class="border-bottom">
                                                        <td class="recent-activity d-inline-flex border-bottom-0 table-cells">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 100 100"><circle cx="50" cy="50" r="49" fill="#345d9d"></circle><path fill="#fff" d="M78.929 67.257a1.501 1.501 0 0 0-1.15-.604c-9.834-.348-19.475-.528-28.824-.694 1.015-4.214 2.219-8.517 3.378-12.788.111-.132.297-.308.325-.331 1.263-.518 2.568-1.052 3.769-1.381 3.707-.887 5.815-3.083 6.262-6.502.192-1.207.79-2.563 1.107-3.835.328-1.108-.846-2.209-1.931-1.801a129.752 129.752 0 0 0-6.411 2.344c.423-1.595.84-3.177 1.254-4.748 1.362-5.167 2.648-10.048 4.042-15.012A1.5 1.5 0 0 0 59.305 20H42.024c-1.981 0-3.021.807-3.362 2.614l-7.957 28.25c-.024.102-.03.225-.151.248-1.658.693-3.508 1.249-5.212 1.946-.961.113-1.886.688-2.067 1.668a92.007 92.007 0 0 0-2.445 7.577 1.5 1.5 0 0 0 2.014 1.791 166.4 166.4 0 0 1 4.828-1.912c-.604 2.211-1.207 4.39-1.81 6.568-.855 3.09-1.711 6.179-2.567 9.359A1.503 1.503 0 0 0 24.743 80h48.996c.687 0 2.51 0 2.987-2.282.292-1.394.712-2.707 1.156-4.097l.326-1.025a1.45 1.45 0 0 0 .052-.228c.139-.928.392-1.871.685-2.963l.232-.873a1.5 1.5 0 0 0-.248-1.275z"></path>
                                                            </svg>
                                                            <div class="ms-3">
                                                                <p class="mb-0 fw-semibold">Litcoin</p>
                                                                <span class="text-muted fs-13">20/04/2020, 14:24:00</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="pe-2">
                                                                <p class="mb-0 fw-semibold fs-13">$8,242.26</p>
                                                                <span class="text-success ms-1 fs-13 fw-semibold">+2.04% <i class="fe ms-1 fe-arrow-up"></i></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr class="border-bottom">
                                                        <td class="recent-activity d-inline-flex border-bottom-0 table-cells">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 128 128">
                                                                <path fill="#6d75b6" d="M65.7 96.4V128l39.2-55.1zM103.4 62.7L65.7 0v45.6zM65.7 49.2v38.9l37.4-21.9zM24.7 62.7L62.4 0v45.6zM62.4 49.2v38.9L24.9 66.2zM62.3 96.4V128L23.1 72.9z"></path>
                                                            </svg>
                                                            <div class="ms-3">
                                                                <p class="mb-0 fw-semibold">Enthereum</p>
                                                                <span class="text-muted fs-13">20/04/2020, 14:24:00</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="pe-2">
                                                                <p class="mb-0 fw-semibold fs-13">$10,429.00</p>
                                                                <span class="text-success ms-1 fs-13 fw-semibold">+0.86% <i class="fe ms-1 fe-arrow-up"></i></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr class="border-bottom">
                                                        <td class="recent-activity d-inline-flex border-bottom-0 table-cells">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 128 128"><path fill="#60bcc3" d="m94.215 63.993 12.982-12.983 12.983 12.983-12.983 12.982zM7.828 64 20.81 51.018 33.792 64 20.81 76.982zM64 94.22 42.48 72.7 29.5 85.68l34.5 34.5 34.5-34.5L85.52 72.7 64 94.22zM64 33.78 85.52 55.3 98.5 42.32 64 7.82l-34.5 34.5L42.48 55.3 64 33.78z" class="color000 svgShape"></path><path fill="#60bcc3" d="m51.173 64 12.82-12.82L76.813 64l-12.82 12.82z" class="color000 svgShape"></path></svg>
                                                            <div class="ms-3">
                                                                <p class="mb-0 fw-semibold">Bainance</p>
                                                                <span class="text-muted fs-13">20/04/2020, 14:24:00</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="pe-2">
                                                                <p class="mb-0 fw-semibold fs-13">$6,326.09</p>
                                                                <span class="text-success ms-1 fs-13 fw-semibold">+2.00% <i class="fe ms-1 fe-arrow-up"></i></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr class="border-bottom">
                                                        <td class="recent-activity d-inline-flex border-bottom-0 table-cells">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 128 128"><path fill="#03a1dc" d="M123 26.8c0 12.5-9.3 24.6-22.9 26.2-2.4.3-4.9.3-7.3.8-7.8 1.6-11.2 11.1-6 17.1 2.1 2.5 5.1 3.4 8.3 3.7 3.3.4 6.8.5 9.9 1.6 10.1 3.4 15.9 10.7 17.6 21.2 2.3 14.2-7.3 27-20.6 30-14.5 3.3-29.5-6.5-32.1-21.1-1.2-6.4.1-12.3 3-17.9 1.2-2.4 2.2-4.7 2.1-7.5-.2-4.4-3-8-7.4-9.5-3.8-1.3-8.1-.1-10.8 3.2-1.7 2.1-3.1 4.5-4.8 6.6-6.9 8.3-15.9 11.2-26.3 8.9-10.5-2.5-17.3-9.3-19.9-19.7C2 55.6 11.4 40.6 26.4 37.8c11-2.1 20 1.5 26.8 10.5 1.4 1.9 2.7 4.1 4.4 5.7 5.5 5.5 15.4 2.8 17.3-4.7.7-2.9.1-5.7-1.3-8.4-2.5-4.8-4.3-9.9-4.1-15.4C69.9 12.8 80 1.9 92.6.2c14.2-1.8 27.3 7.5 30 21.7.2 1.6.3 3.3.4 4.9z"></path></svg>
                                                            <div class="ms-3">
                                                                <p class="mb-0 fw-semibold">Ripple</p>
                                                                <span class="text-muted fs-13">06/04/2022, 10:10:20</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="pe-2">
                                                                <p class="mb-0 fw-semibold fs-13">$4,023.42</p>
                                                                <span class="text-success ms-1 fs-13 fw-semibold">+1.04% <i class="fe ms-1 fe-arrow-up"></i></span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody></table>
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
                        <div class="col-12 col-sm-12">
                            <div class="card custom-card overflow-hidden data-table5">
                                <div class="card-header d-flex justify-content-between allign-items-center">
                                    <h3 class="card-title">Transaction History</h3>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-primary fw-semibold"> <i class="fa fa-eye"></i> View Report</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row d-flex justify-content-between align-items-center">
                                        <div class="col-sm-12 col-md-6 mb-3">
                                            <div class="dataTables_length" id="data-table3_length">
                                                <label class="d-flex align-items-center gap-1">Show
                                                    <select name="data-table3_length" class="form-select form-select-sm select2 select2-hidden-accessible options-width" tabindex="-1" aria-hidden="true">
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
                                                <table id="data-table5" class="table table-bordered p-0 text-nowrap mb-0">
                                                    <thead class="text-dark">
                                                        <tr>
                                                            <th class="bg-light fw-semibold fs-14 w-9">
                                                                Date</th>
                                                            <th class="bg-light fw-semibold fs-14">
                                                                Type</th>
                                                            <th class="bg-light fw-semibold fs-14">
                                                                Asset</th>
                                                            <th class="bg-light fw-semibold fs-14">
                                                                Amount</th>
                                                            <th class="bg-light fw-semibold fs-14">
                                                                Address</th>
                                                            <th class="bg-light fw-semibold fs-14">
                                                                Status</th>
            
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-dark">
                                                        <tr>
                                                            <td class="fw-semibold">
                                                                12-05-2020
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fe fe-download p-2 bg-primary-gradient rounded-circle"></i>
                                                                    <h6 class="mb-0 fw-semibold text-dark ms-2 fs-13">Buy</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold">ETH </td>
                                                            <td class="fw-semibold">10 ETH <i class="fe fe-dollar-sign fs-10 text-muted"></i></td>
                                                            <td class="fw-semibold">
                                                                Nyc0124thgsv
                                                                <a href="javascript:void(0);"><i class="fe fe-link-2 text-primary ms-1"></i></a>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge bg-primary-transparent fw-semibold fs-13">Pending</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">
                                                                20-02-2019
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fe fe-repeat p-2 bg-success-gradient rounded-circle"></i>
                                                                    <h6 class="mb-0 fw-semibold text-dark ms-2 fs-13">Exchange</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold">BTC</td>
                                                            <td class="fw-semibold">05 BTC <i class="fe fe-dollar-sign fs-10 text-muted"></i></td>
                                                            <td class="fw-semibold">
                                                                Nyc0124thgsv
                                                                <a href="javascript:void(0);"><i class="fe fe-link-2 text-primary ms-1"></i></a>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge bg-danger-transparent fw-semibold fs-13">Failed</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">
                                                                22-05-2020
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fe fe-download p-2 bg-primary-gradient rounded-circle"></i>
                                                                    <h6 class="mb-0 fw-semibold text-dark ms-2 fs-13">Buy</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold">DOGE </td>
                                                            <td class="fw-semibold">2,64 DOGE <i class="fe fe-dollar-sign fs-10 text-muted"></i></td>
                                                            <td class="fw-semibold">
                                                                Nyc0124thgsv
                                                                <a href="javascript:void(0);"><i class="fe fe-link-2 text-primary ms-1"></i></a>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge bg-secondary-transparent fw-semibold fs-13">Completed</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">
                                                                24-01-2021
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fe fe-x-circle p-2 bg-danger-gradient rounded-circle"></i>
                                                                    <h6 class="mb-0 fw-semibold text-dark ms-2 fs-13">Discard</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold">AVAX</td>
                                                            <td class="fw-semibold">5,77 AVAX <i class="fe fe-dollar-sign fs-10 text-muted"></i></td>
                                                            <td class="fw-semibold">
                                                                Nyc0124thgsv
                                                                <a href="javascript:void(0);"><i class="fe fe-link-2 text-primary ms-1"></i></a>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge bg-info-transparent fw-semibold fs-11">in progress</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">
                                                                26-05-2020
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fe fe-download p-2 bg-primary-gradient rounded-circle"></i>
                                                                    <h6 class="mb-0 fw-semibold text-dark ms-2 fs-13">Buy</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold">BNB</td>
                                                            <td class="fw-semibold">10 BNB <i class="fe fe-dollar-sign fs-10 text-muted"></i></td>
                                                            <td class="fw-semibold">
                                                                Nyc0124thgsv
                                                                <a href="javascript:void(0);"><i class="fe fe-link-2 text-primary ms-1"></i></a>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge bg-danger-transparent fw-semibold fs-13">Pending</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">
                                                                25-02-2019
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fe fe-repeat p-2 bg-success-gradient rounded-circle"></i>
                                                                    <h6 class="mb-0 fw-semibold text-dark ms-2 fs-13">Exchange</h6>
                                                                </div>
                                                            </td>
                                                            <td class="fw-semibold">BTC</td>
                                                            <td class="fw-semibold">05 BTC <i class="fe fe-dollar-sign fs-10 text-muted"></i></td>
                                                            <td class="fw-semibold">
                                                                Nyc0124thgsv
                                                                <a href="javascript:void(0);"><i class="fe fe-link-2 text-primary ms-1"></i></a>
                                                            </td>
                                                            <td class="fs-15 fw-semibold">
                                                                <span class="badge bg-primary-transparent fw-semibold fs-13">Failed</span>
                                                            </td>
                                                        </tr>
                                                </tbody></table>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="card-footer border-top-0 pt-0">
                                    <div class="d-flex align-items-center">
                                        <div> Showing 1 to 6 of 6 Entries <i class="bi bi-arrow-right ms-2 fw-semibold right-arrow-rotate right-arrow-rotate"></i> </div>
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
                    <!-- End::row-2 -->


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
