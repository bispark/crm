

<?php /*
<div class="pagetitle mb-4"><h1><?=$customer->company ? ucwords($customer->company) : ''?></h1></div>

<?php show_errors($errors)?>
*/ ?>
<div style="border: 0px solid red; position:sticky;  top:60px;    z-index:995;  background-color:#fff;">
  <div class="card-body">
    <?= isset($customer_tags)? $customer_tags : ''?>
    <h1 class="pagetitle  mt-2"><?=$customer->company ? ucwords($customer->company) : ''?> </h1>


     <nav class="mb-4">
  		<ol class="breadcrumb">
  			<li class="breadcrumb-item"><a href="<?=site_url('customer')?>">Customers</a></li>
        <?php
          $nav_label = $selected_tab;
          if($selected_tab == 'info') {
            $nav_label = "Overview";
          }
          if($selected_tab == 'score') {
            $nav_label = "Customer Score";
          }
          if($selected_tab == 'fleet_detail') {
            $nav_label = "Fleet Info";
          }
          if($selected_tab == 'catalog_request') {
            $nav_label = "Catalogue Requests";
          }
          if($selected_tab == 'mailchimp_insights') {
            $nav_label = "Mailchimp Insights";
          }
          if($selected_tab == 'core_request') {
            $nav_label = "Core Requests";
          }
          if($selected_tab == 'order_history') {
            $nav_label = "Order History";
          }
          if($selected_tab == 'website_activity') {
            $nav_label = "Website Activities";
          }
          if($selected_tab == 'short_messages_mms') {
            $nav_label = "SMS";
          }
          if($selected_tab == 'short_messages_whatsapp') {
            $nav_label = "WhatsApp";
          }
          if($selected_tab == 'website_activity_vq') {
            $nav_label = "Website Activity (VQ)";
          }
          if($selected_tab == 'website_activity_leadinfo') {
            $nav_label = "Website Activity (Leadinfo)";
          }


        ?>
  			<li class="breadcrumb-item active"><?=ucwords($nav_label)?></li>
  		</ol>
  	</nav>
    <?=$tab_nav ?>
  </div>
</div>
<section class="section contact mt-auto-removed" >
      <div class="card" >
            <div class="card-body">
              <?php /* <h5 class="card-title">Spends</h5> */ ?>
              <div class="tab-content pt-2" >
                <div class="tab-pane fade active show"  role="tabpanel" aria-labelledby="info">

                 <?= isset($tab_cont)? $tab_cont: ""?>
                </div>
              </div>

            </div>
          </div>

    </section>
