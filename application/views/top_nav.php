
<style>
  div#im_alert img{ max-width:100%;}
</style>

<script>
window.addEventListener("load", (event) => {

  setShowClearPartNumberBtn(false);

  var search_input = document.getElementById("search_text");
  if(search_input) {
    search_input.addEventListener("keypress", function(event) {
      if (event.key === "Enter") {
        doSearch();
      }
    });
  }

  var part_number_search_input = document.getElementById("part_number_search_text");
  if(part_number_search_input) {
    part_number_search_input.addEventListener("keypress", function(event) {
      if (event.key === "Enter") {

        doPartNumberSearch();
      }
      setShowClearPartNumberBtn(true);
    });
  }


});

function doSearch() {
  var input_txt = document.getElementById("search_text").value;
  input_txt = input_txt.replace(/\(/g, "BRACKETOPEN");
  input_txt = input_txt.replace(/\)/g, "BRACKETCLOSE");
  var search_text = encodeURIComponent(input_txt);
  window.location.href = "<?=site_url('search/do/')?>"+search_text;
}
function clearSearch() {
  window.location.href = "<?=site_url('search/do/')?>";
}
function doPartNumberSearch() {
  var input_txt = document.getElementById("part_number_search_text").value;
  input_txt = input_txt.replace(/\(/g, "BRACKETOPEN");
  input_txt = input_txt.replace(/\)/g, "BRACKETCLOSE");

  var part_number_search_text = encodeURIComponent(input_txt);
  if(part_number_search_text) {
    window.location.href = "<?=site_url('admin/product/search_part/')?>"+part_number_search_text;
  }

}
function clearPartNumberSearch() {
  var part_number_search_input = document.getElementById("part_number_search_text");
  part_number_search_input.value="";
  setShowClearPartNumberBtn(false);

}
function setShowClearPartNumberBtn (flag) {
  var part_number_search_input = document.getElementById("part_number_search_text");
  var part_number_search_text = part_number_search_input ? part_number_search_input.value : "";
  if(part_number_search_text) {
    flag = true;
  }

  var clear_part_number_search_btn = document.getElementById("clear_part_number_search_btn");
  if(clear_part_number_search_btn) {
    clear_part_number_search_btn.style.display = flag? 'block' : 'none';
  }

}

</script>
<?php
$this->load->helper('im');
$total_unread_im = im_count_unread_all(get_user_id());
?>
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="<?=site_url('')?>" class="logo d-flex align-items-center">
        <img src="<?=IMAGE_URL?>logo.png" alt="">
        <span class="d-none d-lg-block"><?=$this->config->item('application_name')?></span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>


    </div><!-- End Logo -->



    <div id="cloudtalk_alert"></div>
    <div id="im_alert" ></div>
    <audio  id="alert_sound" src="<?=RESOURCES_URL."audio/alert-sound.mp3"?>"></audio>


    <?php if (isset($show_nav_search_bar) && $show_nav_search_bar): ?>


      <div class="search-bar search-form d-flex align-items-center">
        <div  class="d-flex align-items-center  " style="width:40%">
          <input type="text" name="search_text" id="search_text" placeholder="Search leads & customers" title="Search leads & customers" value="<?=isset($search_text) ? $search_text: ''?>"/>
          <button type="button" onclick="doSearch()" title="Search"><i class="bi bi-search"></i></button>
          <?php if(isset($search_text) && $search_text) :?>
            <button type="button" onclick="clearSearch()" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>
          <?php endif;?>


        </div>
        <div  class=" d-flex align-items-center ms-3" style="width:40%">
          <input type="text" name="part_number_search_text" id="part_number_search_text" placeholder="Search by part (or OEM part) number" title="Search by part number" value="<?=isset($part_number_search_text) ? $part_number_search_text: ''?>"/>
          <button type="button" onclick="doPartNumberSearch()" title="Search"><i class="bi bi-search"></i></button>

          <button type="button" id="clear_part_number_search_btn" onclick="clearPartNumberSearch()" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>

        </div>



      </div><!-- End Search Bar -->
<?php /*
      <div class="search-bar">
        <div  class="search-form d-flex align-items-center ">
          <input type="text" name="part_number_search_text" id="part_number_search_text" placeholder="Search by part number" title="Search by part number" value="<?=isset($part_number_search_text) ? $part_number_search_text: ''?>"/>
          <button type="button" onclick="doPartNumberSearch()" title="Search"><i class="bi bi-search"></i></button>

          <button type="button" id="clear_part_number_search_btn" onclick="clearPartNumberSearch()" name="clear" value="clear" class="btn btn-outline-secondary ms-4">&times;</button>

        </div>
      </div><!-- End Search Bar -->
      */ ?>

   <?php endif; ?>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        <?php if (ENVIRONMENT == 'development' || ENVIRONMENT == 'sandbox'): ?>

        <li class="nav-item dropdown pe-3 pt-3">
          <a target="_blank" class="nav-link nav-icon d-none d-sm-block" href="<?=site_url('call_plus/edit/'.time())?>" >
                    <i style="color:red;" class="bi bi-telephone-inbound "></i>
           </a><!-- End Messages Icon -->
         </li>
       <?php endif; ?>


        <?php if (get_allow_im_popup() == VALUE_YES): ?>

          <!-- desktop only -->

          <li class="nav-item dropdown pe-3 pt-3">
            <a class="nav-link nav-icon d-none d-sm-block" href="<?=site_url('im')?>" >
                      <i class="bi bi-chat-left-text"></i>
                      <?php $display= $total_unread_im > 0 ? 'block': 'none'; ?>
                      <span style="display:<?=$display?>" class="badge bg-danger badge-number im-total-unread-count"><?=$total_unread_im?></span>

              </a><!-- End Messages Icon -->
            </li>



          <!-- mobile only -->
          <li class="nav-item dropdown pe-3 pt-3">
            <a class="nav-link nav-icon d-block d-sm-none"  data-bs-toggle="dropdown">
                      <i class="bi bi-chat-left-text"></i>
                      <?php $display_mobile= $total_unread_im > 0 ? 'block': 'none'; ?>
                      <span  style="display:<?=$display_mobile?>" class="badge bg-danger badge-number im-total-unread-count"><?=$total_unread_im?></span>

              </a><!-- End Messages Icon -->


              <?=im_get_user_and_group_list_dropdown()?>

           </li>

       <?php endif; ?>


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


<?=$this->load->view('call_log/cloudtalk_alert_script', array(), true)?>
<?=$this->load->view('im/im_alert_script', array(), true)?>
