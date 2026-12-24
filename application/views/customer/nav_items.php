<?php
function get_nav_cls ($selected_tab, $tab) {
  return $tab == $selected_tab ?  "active" : "";
}
function get_tab_pane_cls ($selected_tab, $tab) {
  return $tab == $selected_tab ?  "active show" : "";
}

 ?>
 <style>
 .fixed-space {
   margin-right:30px;
 }
 </style>
<li class="nav-item fixed-space" role="presentation">

  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "info")?>"  href="<?=site_url("customer/details/$customer->id/info")?>"  role="tab" >
  <i class="bi bi-info-circle"></i>
    <span class="ms-1">Overview</span>
  </a>
</li>

<?php  if ($has_website_activity_vq):  ?>
  <li class="nav-item fixed-space" role="presentation">

    <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "website_activity_vq")?>"  href="<?=site_url("customer/details/$customer->id/website_activity_vq")?>"  role="tab" >
    <i class="bi bi-activity"></i>
      <span class="ms-1">Website Activities (VQ) </span>
    </a>
  </li>

<?php  endif; ?>

<?php  if ($has_website_activity_leadinfo):  ?>
  <li class="nav-item fixed-space" role="presentation">

    <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "website_activity_leadinfo")?>"  href="<?=site_url("customer/details/$customer->id/website_activity_leadinfo")?>"  role="tab" >
    <i class="bi bi-activity"></i>
      <span class="ms-1">Website Activities (Leadinfo) </span>
    </a>
  </li>

<?php  endif;  ?>

<li class="nav-item fixed-space" role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "mailchimp_insights")?>"  href="<?=site_url("customer/details/$customer->id/mailchimp_insights")?>"  role="tab" >
     <i class="bx bxl-mailchimp" style="font-size: 22px;"></i>
    <span class="ms-1">Mailchimp Insights</span>

  </a>
</li>

<li class="nav-item fixed-space" role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "notes")?>"  href="<?=site_url("customer/details/$customer->id/notes")?>"  role="tab" >
     <i class="bi bi-stickies"></i>
    <span class="ms-1">Notes</span>

  </a>
</li>
<li class="nav-item fixed-space" role="presentation">
  <a class="nav-link w-100   <?=get_nav_cls($selected_tab, "usage")?>"  href="<?=site_url("customer/details/$customer->id/usage")?>"  role="tab" >
    <i class="bi bi-clipboard-data"></i>
    <span class="ms-1">Usage</span>
  </a>

</li>
<li class="nav-item fixed-space" role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "spends")?>"  href="<?=site_url("customer/details/$customer->id/spends")?>"  role="tab" >

    <i class="bi bi-cash-stack" ></i>
    <span class="ms-1">Spends</span>
  </a>
</li>
<li class="nav-item fixed-space" role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "recommendation")?>"  href="<?=site_url("customer/details/$customer->id/recommendation")?>"  role="tab" >

    <i class="bi bi-hand-thumbs-up" ></i>
    <span class="ms-1">Recommendation</span>

  </a>
</li>
<li class="nav-item fixed-space" role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "messages")?>"  href="<?=site_url("customer/details/$customer->id/messages")?>"  role="tab" >

    <i class="bi bi-envelope" ></i>
    <span class="ms-1">Emails</span>
  </a>
</li>


<li class="nav-item fixed-space" role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "short_messages_mms")?>"  href="<?=site_url("customer/details/$customer->id/short_messages_mms/any/".MESSAGE_TYPE_MMS)?>"  role="tab" >

    <i class="bi bi-chat-left-text" ></i>
    <span class="ms-1">SMS</span>
  </a>
</li>
<li class="nav-item fixed-space" role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "short_messages_whatsapp")?>"  href="<?=site_url("customer/details/$customer->id/short_messages_whatsapp/any/".MESSAGE_TYPE_WHATSAPP)?>"  role="tab" >

    <i class="bi bi-whatsapp" ></i>
    <span class="ms-1">WhatsApp</span>
  </a>
</li>



<li class="nav-item " role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "score")?>"  href="<?=site_url("customer/details/$customer->id/score")?>"  role="tab" >

    <i class="bi bi-check2-circle"></i>
    <span class="ms-1">Customer Score</span>
  </a>
</li>
<li class="nav-item " role="presentation">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "core_request")?>"  href="<?=site_url("customer/details/$customer->id/core_request")?>"  role="tab" >
    <img style="width:25px;" class="me-1" src="<?=IMAGE_URL.'core-request-25.png' ?>">
    <?php /*<i class="bi bi-question-square"></i> */ ?>
    <span class="ms-1">Core Requests</span>
  </a>
</li>
<li class="nav-item " role="presentation" style="margin-left:30px;">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "order_history")?>"  href="<?=site_url("customer/details/$customer->id/order_history")?>"  role="tab" >

    <i class="bi bi-card-list"></i>
    <?php /*<i class="bi bi-question-square"></i> */ ?>
    <span class="ms-1">Order History</span>
  </a>
</li>
<li class="nav-item " role="presentation" style="margin-left:30px;">
  <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "collections")?>"  href="<?=site_url("customer/details/$customer->id/collections")?>"  role="tab" >

    <i class="bi bi-card-list"></i>
    <?php /*<i class="bi bi-question-square"></i> */ ?>
    <span class="ms-1">Collections</span>
  </a>
</li>
<?php  if ($has_fleet_info):  ?>
  <li class="nav-item fixed-space" role="presentation">

    <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "fleet_detail")?>"  href="<?=site_url("customer/details/$customer->id/fleet_detail")?>"  role="tab" >
    <i class="bi bi-truck"></i>
      <span class="ms-1">Fleet Info </span>
    </a>
  </li>

<?php  endif;  ?>
<?php  if ($has_catalog_requests):  ?>
  <li class="nav-item fixed-space" role="presentation">

    <a class="nav-link w-100 <?=get_nav_cls($selected_tab, "catalog_request")?>"  href="<?=site_url("customer/details/$customer->id/catalog_request")?>"  role="tab" >
    <i class="bi bi-card-image"></i>
      <span class="ms-1">Catalogue Requests </span>
    </a>
  </li>

<?php  endif;  ?>
