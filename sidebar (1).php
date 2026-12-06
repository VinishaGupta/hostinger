<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <div class="app-sidebar-header d-flex flex-stack d-none d-lg-flex pt-8 pb-2" id="kt_app_sidebar_header">
        <a href="#" class="app-sidebar-logo">
             <!--<img alt="Logo" src="digi1.png"  style="width: 100%; max-width: 238px; height: auto;" class=" d-none d-sm-inline app-sidebar-logo-default theme-light-show"/>-->
             <h1 style ="color: #20B34B;" class="m-4 fw-bolder">LivTara</h1>
             <!--<span  style ="color: #20B34B;"> LivTara Foundation</span>-->
            <!--<img alt="Logo" src="123.png" class=" theme-dark-show" /> -->

            <!--<p class="h-25px d-none d-sm-inline app-sidebar-logo-default theme-light-show text-dark fs-2 fw-bolder"></p>-->
            <!--<p class="h-20px h-lg-25px theme-dark-show text-white fs-2 fw-bolder">MULTYDiGiBOOKS</p>-->
        </a>
        <div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-sm btn-icon bg-light btn-color-gray-700 btn-active-color-primary d-none d-lg-flex rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
            <i class="ki-outline ki-text-align-right rotate-180 fs-1"></i>
        </div>
    </div>
    <div class="app-sidebar-navs flex-column-fluid py-6" id="kt_app_sidebar_navs">
        <div id="kt_app_sidebar_navs_wrappers" class="app-sidebar-wrapper hover-scroll-y my-2" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_header" data-kt-scroll-wrappers="#kt_app_sidebar_navs" data-kt-scroll-offset="5px">
            <div id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false" class="app-sidebar-menu-primary menu menu-column menu-rounded menu-sub-indention menu-state-bullet-primary">

                <div class="menu-item mb-2">
                    <div class="menu-heading text-uppercase fs-7 fw-bold">Menu</div>
                    <div class="app-sidebar-separator separator"></div>
                </div>

                <div data-kt-menu-trigger="click" class="menu-item here menu-accordion">
                    <span class="menu-link btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info">
                        <span class="menu-icon">
                            <i class="fa-solid fa-house fs-1"></i>
                        </span>
                        <span class="menu-title">Home</span>
                        <span class="menu-arrow"></span>
                    </span>
                    <div class="menu-sub menu-sub-accordion">
                        <div class="menu-item btn btn-active-light-warning">
                            <a class="menu-link" href="dashboard.php">
                                <span class="menu-bullet me-6">
                                    <span class="svg-icon svg-icon-muted svg-icon-2hx"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor" />
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor" />
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor" />
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title">Main Page</span>
                            </a>
                        </div>
                        <div class="menu-item btn btn-active-light-danger">
                            <a class="menu-link" href="#">
                                <span class="menu-bullet me-6">
                                    <i class="fa-solid fa-cake-candles fs-1"></i>
                                </span>
                                <span class="menu-title">Birthday</span>
                            </a>
                        </div>
                        <div class="menu-item btn btn-active-light-primary">
                            <a class="menu-link" href="#">
                            <!-- <a class="menu-link" href="Hospital/h-hospital.php"> -->
                                <span class="menu-bullet me-6">
                                    <i class="bi bi-h-square fs-1"></i>
                                </span>
                                <span class="menu-title">Medico</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="menu-item here show menu-accordion">
                    <a href="todaySpecial.php" class="menu-link btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info">
                        <span class="menu-icon">
                            <i class="fa-solid fa-newspaper fs-1"></i>
                        </span>
                        <span class="menu-title">Today's Special</span>
                    </a>
                </div>

                <div class="menu-item here show menu-accordion">
                    <!-- <a href="profile-details.php" class="menu-link btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info"> -->
                    <a href="http://livtara.in/php_profile/php_profile/" class="menu-link btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info">
                        <span class="menu-icon">
                            <i class="fa-regular fa-user fs-1"></i>
                        </span>
                        <span class="menu-title">Personal Account</span>
                    </a>
                </div>
                 <div class="menu-item here show menu-accordion">
                    <a href="http://livtara.in/request_form/instructions.php" class="menu-link btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info">
                        <span class="menu-icon">
                        <i class="fa-solid fa-user-plus fs-1"></i>
                        </span>
                        <span class="menu-title">Admin Request</span>
                    </a>
                </div>
                
                <!--<div class="menu-item here show menu-accordion">-->
                <!--    <a href="AnotherAccount.php" class="menu-link btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info">-->
                <!--        <span class="menu-icon">-->
                <!--        <i class="fa-solid fa-user-plus fs-1"></i>-->
                <!--        </span>-->
                <!--        <span class="menu-title">Add Another Account</span>-->
                <!--    </a>-->
                <!--</div>-->


                <div class="menu-item here show menu-accordion">
                    <a href="connectWithUs.php" class="menu-link btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info">
                        <span class="menu-icon">
                            <i class="fa-regular fa-envelope fs-1"></i>
                        </span>
                        <span class="menu-title">Connect with Us</span>
                    </a>
                </div>

                <!-- <div class="menu-item here show menu-accordion">
                     <a href="location.php" class="menu-link d-flex justify-content-between align-items-center text-danger">
                    <a href="#" class="menu-link btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info">
                        <span class="menu-icon">
                            <i class="fa-solid fa-location-dot fs-1"></i>
                        </span>
                        <span class="menu-title">
                            <label class="" for="allowmarketing">Location</label>
                            <div class=" ms-10 form-check form-check-solid form-switch form-check-custom fv-row ">
                                <input class="form-check-input w-40px h-20px border" type="checkbox" id="allowmarketing" checked="checked" />
                            </div>
                        </span>
                    </a>
                </div> -->

                

            </div>
        </div>
    </div>
</div>