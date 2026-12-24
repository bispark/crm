
<?php
 $show_profile_tab = "active show";
 $show_change_password_tab = "";
 $show_edit_settings_tab = "";


 if(isset($selected_tab) && $selected_tab == "change_password") {
   $show_change_password_tab = "active show";
   $show_profile_tab = "";
   $show_edit_settings_tab = "";
 }
 else if(isset($selected_tab) && $selected_tab == "edit_settings") {
   $show_edit_settings_tab = "active show";
   $show_profile_tab = "";
   $show_change_password_tab ="";
 }
 ?>
<div class="pagetitle">
      <h1>My Profile</h1>

    </div><!-- End Page Title -->

  <?php show_flash_message()?>

    <section class="section profile">
      <div class="row">


        <div class="col-xl-12">

          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item">
                  <button class="nav-link <?=$show_profile_tab? 'active': ''?>"  data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</button>
                </li>


                <li class="nav-item">
                  <button class="nav-link <?=$show_change_password_tab? 'active': ''?>" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</button>
                </li>

                <li class="nav-item">
                  <button class="nav-link <?=$show_edit_settings_tab? 'active': ''?>" data-bs-toggle="tab" data-bs-target="#profile-edit-settings">Edit Settings</button>
                </li>

              </ul>
              <div class="tab-content pt-2">


                <div class="tab-pane fade profile-edit pt-5 <?=$show_profile_tab?>" id="profile-edit">

                   <?=$profile_tab?>

                </div>



                <div class="tab-pane fade pt-5 <?=$show_change_password_tab ?>" id="profile-change-password">
                 <?=$password_tab?>

                </div>

                <div class="tab-pane fade pt-5 <?=$show_edit_settings_tab ?>" id="profile-edit-settings">
                 <?=$settings_tab?>

                </div>

              </div><!-- End Bordered Tabs -->

            </div>
          </div>

        </div>
      </div>
    </section>
