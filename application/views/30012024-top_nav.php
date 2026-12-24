
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="<?=site_url('')?>" class="logo d-flex align-items-center">
        <img src="<?=IMAGE_URL?>logo.png" alt="">
        <span class="d-none d-lg-block"><?=$this->config->item('application_name')?></span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <?php if (isset($show_nav_search_bar) && $show_nav_search_bar): ?>
      <div class="search-bar">
        <form action="<?=site_url('customer/search/')?>" class="search-form d-flex align-items-center needs-validation" novalidate method="post" accept-charset="utf-8">
          <input type="text" name="search_text" placeholder="Search" title="Enter search keyword">
          <button type="submit" title="Search"><i class="bi bi-search"></i></button>
        </form>
      </div><!-- End Search Bar -->
   <?php endif; ?>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">



        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
         <img src="<?=get_my_avatar()?>" alt="Profile" class="rounded-circle">

            <span class="d-none d-md-block dropdown-toggle ps-2"><?=ucfirst(get_first_name())?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
             <li class="dropdown-header">
               <h6><?=ucwords_null(get_first_name()." ".get_last_name())?></h6>
               <span></span>
             </li>
             <li>
               <hr class="dropdown-divider">
             </li>

             <li>
               <a class="dropdown-item d-flex align-items-center" href="<?=site_url("account")?>">
                 <i class="bi bi-person"></i>
                 <span>My Profile</span>
               </a>
             </li>


             <li>
               <a class="dropdown-item d-flex align-items-center" href="<?=site_url("auth/logout")?>">
                 <i class="bi bi-box-arrow-right"></i>
                 <span>Sign Out</span>
               </a>
             </li>

           </ul>

        </li>
      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->
