<style>
.nav-content2 {
  padding-left: 30px!important;
}
.nav-sub-item {
  font-size:12px!important;
}

.outline-badge {
  border: 1px solid rgba(var(--bs-danger-rgb),var(--bs-bg-opacity))!important;
  background-color: white!important;
  color: black;
}
<?php
$this->load->model('customers');
$this->load->model('part_groups');
$total_unread_mms = count_unread_short_messages(MESSAGE_TYPE_MMS);
$total_unread_whatsapp = count_unread_short_messages(MESSAGE_TYPE_WHATSAPP);


$total_unconfirmed_quotes = count_unconfirmed_quotes();

$total_callbacks_pending = count_pending_callbacks();
?>

</style>
<!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <?php if(get_is_non_engineer()): ?>

        <li class="nav-item">
          <a class="nav-link  <?=($selected_mi == 'dashboard') ? '': 'collapsed'?>" href="<?=site_url('dashboard')?>">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
          </a>
        </li>

          <li class="nav-item">
            <a class="nav-link  <?=($selected_mi == 'call_plus') ? '': 'collapsed'?>" href="<?=site_url('call_plus')?>">
              <i class="bi bi-telephone-inbound"></i>
              <span>Call Plus</span>
            </a>
          </li>


        <li class="nav-item">
          <a class="nav-link  <?=($selected_mi == 'callback') ? '': 'collapsed'?>" href="<?=site_url('callback')?>">
            <i class="bi  bi-stickies"></i>
            <span>Call Backs</span>
            <?php if ($total_callbacks_pending > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_callbacks_pending?></span>
            <?php endif; ?>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'message_content') ? '': 'collapsed'?>" href="<?=site_url('message_content')?>">
            <i class="bi bi-file-text"></i>
            <span>Library</span>
          </a>

        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'chatgpt') ? '': 'collapsed'?>" href="<?=site_url('chatgpt')?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-openai me-2" viewBox="0 0 16 16">
              <path d="M14.949 6.547a3.94 3.94 0 0 0-.348-3.273 4.11 4.11 0 0 0-4.4-1.934A4.1 4.1 0 0 0 8.423.2 4.15 4.15 0 0 0 6.305.086a4.1 4.1 0 0 0-1.891.948 4.04 4.04 0 0 0-1.158 1.753 4.1 4.1 0 0 0-1.563.679A4 4 0 0 0 .554 4.72a3.99 3.99 0 0 0 .502 4.731 3.94 3.94 0 0 0 .346 3.274 4.11 4.11 0 0 0 4.402 1.933c.382.425.852.764 1.377.995.526.231 1.095.35 1.67.346 1.78.002 3.358-1.132 3.901-2.804a4.1 4.1 0 0 0 1.563-.68 4 4 0 0 0 1.14-1.253 3.99 3.99 0 0 0-.506-4.716m-6.097 8.406a3.05 3.05 0 0 1-1.945-.694l.096-.054 3.23-1.838a.53.53 0 0 0 .265-.455v-4.49l1.366.778q.02.011.025.035v3.722c-.003 1.653-1.361 2.992-3.037 2.996m-6.53-2.75a2.95 2.95 0 0 1-.36-2.01l.095.057L5.29 12.09a.53.53 0 0 0 .527 0l3.949-2.246v1.555a.05.05 0 0 1-.022.041L6.473 13.3c-1.454.826-3.311.335-4.15-1.098m-.85-6.94A3.02 3.02 0 0 1 3.07 3.949v3.785a.51.51 0 0 0 .262.451l3.93 2.237-1.366.779a.05.05 0 0 1-.048 0L2.585 9.342a2.98 2.98 0 0 1-1.113-4.094zm11.216 2.571L8.747 5.576l1.362-.776a.05.05 0 0 1 .048 0l3.265 1.86a3 3 0 0 1 1.173 1.207 2.96 2.96 0 0 1-.27 3.2 3.05 3.05 0 0 1-1.36.997V8.279a.52.52 0 0 0-.276-.445m1.36-2.015-.097-.057-3.226-1.855a.53.53 0 0 0-.53 0L6.249 6.153V4.598a.04.04 0 0 1 .019-.04L9.533 2.7a3.07 3.07 0 0 1 3.257.139c.474.325.843.778 1.066 1.303.223.526.289 1.103.191 1.664zM5.503 8.575 4.139 7.8a.05.05 0 0 1-.026-.037V4.049c0-.57.166-1.127.476-1.607s.752-.864 1.275-1.105a3.08 3.08 0 0 1 3.234.41l-.096.054-3.23 1.838a.53.53 0 0 0-.265.455zm.742-1.577 1.758-1 1.762 1v2l-1.755 1-1.762-1z"/>
            </svg>
            <span>ChatGPT</span>
          </a>

        </li><!-- End Components Nav -->




        <li class="nav-item">
          <a class="nav-link  <?=($selected_mi == 'short_message_mms') ? '': 'collapsed'?>" href="<?=site_url('short_message/inbox/'.MESSAGE_TYPE_MMS)?>">
            <i class="bi bi-chat-left-text"></i>
            <span>Short Messages</span>
            <?php if ($total_unread_mms > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_unread_mms?></span>
            <?php endif; ?>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link  <?=($selected_mi == 'short_message_whatsapp') ? '': 'collapsed'?>" href="<?=site_url('short_message/inbox/'.MESSAGE_TYPE_WHATSAPP)?>">
            <i class="bi bi-whatsapp"></i>
            <span>WhatsApp</span>
            <?php if ($total_unread_whatsapp > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_unread_whatsapp?></span>
            <?php endif; ?>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link  <?=($selected_mi == 'call_log') ? '': 'collapsed'?>" href="<?=site_url('call_log/index')?>">
            <i class="bi bi-telephone-plus"></i>
            <span>AI Call Summaries</span>

          </a>
        </li>
      <?php endif; ?> <!-- end of non engineer nav -->



        <li class="nav-item">
          <a class="nav-link  <?=($selected_mi == 'vehicle_data') ? '': 'collapsed'?>" href="<?=site_url('vehicle_data')?>">
            <i class="bi bi-car-front"></i>
            <span>Vehicle Data</span>
          </a>
        </li>


        <?php if(get_is_non_engineer()): ?>
        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'website_visitor_vq') ? '': 'collapsed'?>" href="<?=site_url('website_visitor_vq')?>">
            <i class="bi bi-globe"></i>
            <span>Website Visitors (VQ)</span>
          </a>

        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'website_visitor_leadinfo') ? '': 'collapsed'?>" href="<?=site_url('website_visitor_leadinfo')?>">
            <i class="bi bi-globe"></i>
            <span>Website Visitors (Leadinfo)</span>
          </a>

        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'linkly') ? '': 'collapsed'?>" href="<?=site_url('linkly')?>">
            <i class="bi bi-globe"></i>
            <span>Linkly</span>
          </a>

        </li><!-- End Components Nav -->



        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'customer') ? '': 'collapsed'?>" href="<?=site_url('customer')?>">
            <i class="bi bi-people"></i>
            <span>Customers</span>
          </a>

        </li><!-- End Components Nav -->


        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'contact') ? '': 'collapsed'?>" href="<?=site_url('contact')?>">
            <i class="bi bi-telephone"></i>
            <span>Contacts</span>
          </a>

        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'order_item') ? '': 'collapsed'?>" href="<?=site_url('order_item')?>">
            <i class="bi bi-card-list"></i>
            <span>Line Items</span>
          </a>

        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'fleet_detail') ? '': 'collapsed'?>" href="<?=site_url('fleet_detail')?>">
            <i class="bi bi-truck"></i>
            <span>Fleet Info</span>
          </a>

        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'core_request') ? '': 'collapsed'?>" href="<?=site_url('core_request')?>">
            <img style="width:25px;" class="me-1" src="<?=IMAGE_URL.'core-request-25.png' ?>">
            <span>Core Requests</span>
          </a>

        </li><!-- End Components Nav -->


        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'collections') ? '': 'collapsed'?>" href="<?=site_url('collections')?>">
            <i class="bi bi-collection"></i>
            <span>Collections</span>
          </a>

        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'missed_opportunity') ? '': 'collapsed'?>" href="<?=site_url('missed_opportunity')?>">
            <i class="bi bi-exclamation-triangle"></i>
            <span>Missed Opportunities</span>
          </a>
        </li><!-- End Components Nav -->

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'campaign') ? '': 'collapsed'?>" href="<?=site_url('campaign')?>">
            <img style="width:16px;" class="me-2" src="<?=IMAGE_URL.'campaign-16.png' ?>">
            <span>Campaigns</span>
          </a>
        </li><!-- End Components Nav -->

        <?php $total_pending_catalog_requests = count_pending_catalog_requests();
        ?>
        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'catalog_request') ? '': 'collapsed'?>" href="<?=site_url('catalog_request')?>">
            <i class="bi bi-card-image"></i>
            <span>Catalogue Requests</span>
            <?php if ($total_pending_catalog_requests > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 1rem !important;"><?=$total_pending_catalog_requests?></span>
            <?php endif; ?>
          </a>
        </li>

        <?php $total_pending_task_count = count_pending_tasks();


          $total_welcome_1_count = count_pending_welcome_emails(Customers::WELCOME_STAGE_1);
          $total_welcome_2_count = count_pending_welcome_emails(Customers::WELCOME_STAGE_2);
          $total_welcome_3_count = count_pending_welcome_emails(Customers::WELCOME_STAGE_3);
          $total_welcome = $total_welcome_1_count + $total_welcome_2_count + $total_welcome_3_count;


          $total_lapsed_enquiries_count = count_lapsed_enquiries();

          $total_lapsed_1_count_uk =  count_lapsed_customers(Customers::LAPSED_STAGE_1, Customers::ANY_GRADE, Customers::COUNTRY_UK);
          $total_lapsed_2_count_uk = count_lapsed_customers(Customers::LAPSED_STAGE_2, Customers::ANY_GRADE, Customers::COUNTRY_UK);
          $total_lapsed_3_non_bronze_copper_count_uk =  count_lapsed_customers(Customers::LAPSED_STAGE_3, Customers:: NON_BRONZE_NON_COPPER_GRADE, Customers::COUNTRY_UK);
          $total_lapsed_3_bronze_count_uk =  count_lapsed_customers(Customers::LAPSED_STAGE_3, Customers:: BRONZE_GRADE, Customers::COUNTRY_UK);
          $total_lapsed_3_copper_count_uk =  count_lapsed_customers(Customers::LAPSED_STAGE_3, Customers:: COPPER_GRADE, Customers::COUNTRY_UK);
          $total_lapsed_uk = $total_lapsed_1_count_uk + $total_lapsed_2_count_uk + $total_lapsed_3_non_bronze_copper_count_uk + $total_lapsed_3_bronze_count_uk + $total_lapsed_3_copper_count_uk;


          $total_lapsed_1_count_non_uk =  count_lapsed_customers(Customers::LAPSED_STAGE_1, Customers::ANY_GRADE, Customers::COUNTRY_NON_UK);
          $total_lapsed_2_count_non_uk = count_lapsed_customers(Customers::LAPSED_STAGE_2, Customers::ANY_GRADE, Customers::COUNTRY_NON_UK);
          $total_lapsed_3_non_bronze_copper_count_non_uk =  count_lapsed_customers(Customers::LAPSED_STAGE_3, Customers:: NON_BRONZE_NON_COPPER_GRADE, Customers::COUNTRY_NON_UK);
          $total_lapsed_3_bronze_count_non_uk =  count_lapsed_customers(Customers::LAPSED_STAGE_3, Customers:: BRONZE_GRADE, Customers::COUNTRY_NON_UK);
          $total_lapsed_3_copper_count_non_uk =  count_lapsed_customers(Customers::LAPSED_STAGE_3, Customers:: COPPER_GRADE, Customers::COUNTRY_NON_UK);
          $total_lapsed_non_uk = $total_lapsed_1_count_non_uk + $total_lapsed_2_count_non_uk + $total_lapsed_3_non_bronze_copper_count_non_uk + $total_lapsed_3_bronze_count_non_uk + $total_lapsed_3_copper_count_non_uk;


          $total_auto_lapsed_1_count =  count_auto_lapsed_customers(Customers::AUTO_LAPSED_STAGE_1);
        //  $total_auto_lapsed_2_count = count_auto_lapsed_customers(Customers::AUTO_LAPSED_STAGE_2);
        //  $total_auto_lapsed = $total_auto_lapsed_1_count + $total_auto_lapsed_2_count;
          $total_auto_lapsed_scheduled_messages_count = count_auto_lapsed_scheduled_messages();
          $total_auto_lapsed = $total_auto_lapsed_1_count;


          $total_auto_lapsed_catalogs = count_auto_lapsed_catalog_customers();
          $total_auto_lapsed_scheduled_catalogs_count  = count_auto_lapsed_scheduled_catalog_requests();



        ?>

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'task') ? '': 'collapsed'?>" href="<?=site_url('task')?>">
            <i class="bi bi-list-check"></i>
            <span>To Do List</span>
            <?php if ($total_pending_task_count > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_pending_task_count?></span>
            <?php endif; ?>
          </a>
        </li><!-- End Components Nav -->

      <?php endif; ?> <!-- end of non engineer -->

      <?php $exempted_roles = array(Users::SENIOR_ENGINEER_ROLE); ?>
      <?php if(get_is_non_engineer($exempted_roles)): ?>


      <?php   $total_pending_conclusions_count = count_pending_followup_request_conclusions(); ?>
        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'followup_request') ? '': 'collapsed'?>" href="<?=site_url('followup_request')?>">
            <i class="bi bi-file-earmark-text"></i>
            <span>Follow Up Requests</span>
            <?php if ($total_pending_conclusions_count > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_pending_conclusions_count?></span>
            <?php endif; ?>
          </a>
        </li><!-- End Components Nav -->

        <?php endif; ?> <!-- end of non engineer -->

        <?php if(get_is_non_engineer()): ?> <!-- start of non engineer -->

        <?php $arr = count_new_potential_leads(); ?>

        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#forms-nav10" data-bs-toggle="collapse" href="#">
            <i class="bi bi-check2-square" ></i><span>Potential</span>
            <?php if ($arr['total_new_potential_count'] > 0): ?>
              <span class="badge bg-danger badge-number" style="margin-left: 2rem !important;"><?=$arr['total_new_potential_count']?></span>
            <?php endif; ?>
            <i class="bi bi-chevron-down ms-auto"></i>
          </a>

          <ul id="forms-nav10"  class="nav-content <?=in_array($selected_mi, array('enquiry', 'marketing_lead', 'vq_lead', 'leadinfo')) ? '': 'collapse'?> " >

            <li>
              <a  href="<?=site_url('enquiry')?>">
                <i class="bi bi-check2-square"></i>
                <span>Enquiries</span>
                <?php if ($arr['new_enquiries_count'] > 0): ?>
                  <span class="badge bg-danger badge-number ms-4 outline-badge" ><?=$arr['new_enquiries_count']?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('marketing_lead')?>">
                <i class="bi bi-check2-square"></i>
                <span>Marketing</span>
                <?php if ($arr['new_marketing_leads_count'] > 0): ?>
                  <span class="badge bg-danger badge-number ms-3 outline-badge"><?=$arr['new_marketing_leads_count']?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('vq_lead')?>">
                <i class="bi bi-check2-square"></i>
                <span>VQ</span>
                <?php if ($arr['new_vq_leads_count'] > 0): ?>
                  <span class="badge bg-danger badge-number outline-badge"  style="margin-left: 4rem !important;"><?=$arr['new_vq_leads_count']?></span>
                <?php endif; ?>
              </a>
            </li>

            <li>
              <a  href="<?=site_url('leadinfo')?>">
                <i class="bi bi-check2-square"></i>
                <span>Leadinfo</span>
                <?php if ($arr['new_leadinfo_count'] > 0): ?>
                  <span class="badge bg-danger badge-number outline-badge"  style="margin-left: 4rem !important;"><?=$arr['new_leadinfo_count']?></span>
                <?php endif; ?>
              </a>
            </li>



          </ul>
        </li>




        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#forms-nav11" data-bs-toggle="collapse" href="#">
            <i class="bi bi-list-check" ></i><span>Welcome Emails</span>
            <?php if ($total_welcome > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 1.0rem !important;"><?=$total_welcome?></span>
            <?php endif; ?>
            <i class="bi bi-chevron-down ms-auto"></i>
          </a>

          <ul id="forms-nav11"  class="nav-content <?=in_array($selected_mi,
          array(
          'automated_welcome_'.Customers::WELCOME_STAGE_1,
          'automated_welcome_'.Customers::WELCOME_STAGE_2,
          'automated_welcome_'.Customers::WELCOME_STAGE_3
         )) ? '': 'collapse'?> " >


            <li>
              <a  href="<?=site_url('automated/welcome/'.Customers::WELCOME_STAGE_1)?>">
                <i class="bi bi-checked"></i>
                <span>Welcome Stage <?=Customers::WELCOME_STAGE_1?></span>
                <?php if ($total_welcome_1_count > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::WELCOME_STAGE_1)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_welcome_1_count?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/welcome/'.Customers::WELCOME_STAGE_2)?>">
                <i class="bi bi-checked"></i>
                <span>Welcome Stage <?=Customers::WELCOME_STAGE_2?></span>
                <?php if ($total_welcome_2_count > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::WELCOME_STAGE_2)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_welcome_2_count?></span>
                <?php endif; ?>
              </a>
            </li>

            <li>
              <a  href="<?=site_url('automated/welcome/'.Customers::WELCOME_STAGE_3)?>">
                <i class="bi bi-checked"></i>
                <span>Welcome Stage Final</span>
                <?php if ($total_welcome_3_count > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::WELCOME_STAGE_3)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_welcome_3_count?></span>
                <?php endif; ?>
              </a>
            </li>

          </ul>
        </li>



        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#forms-nav21" data-bs-toggle="collapse" href="#">
            <i class="bi bi-stopwatch" ></i><span>Lapsed Reports<br>(GB)</span>
            <?php if ($total_lapsed_uk > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 0.5rem !important;"><?=$total_lapsed_uk?></span>
            <?php endif; ?>
            <i class="bi bi-chevron-down ms-auto"></i>
          </a>

          <ul id="forms-nav21"  class="nav-content <?=in_array($selected_mi,
          array(
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_1.'_'.Customers:: ANY_GRADE.'_'.Customers::COUNTRY_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_2.'_'.Customers:: ANY_GRADE.'_'.Customers::COUNTRY_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_3.'_'.Customers:: ANY_GRADE.'_'.Customers::COUNTRY_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_3.'_'.Customers:: NON_BRONZE_NON_COPPER_GRADE.'_'.Customers::COUNTRY_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_3.'_'.Customers:: BRONZE_GRADE.'_'.Customers::COUNTRY_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_3.'_'.Customers:: COPPER_GRADE.'_'.Customers::COUNTRY_UK,

         )) ? '': 'collapse'?> " >


            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_1.'/'.Customers::ANY_GRADE.'/'.Customers::COUNTRY_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_1?> (GB)</span>
                <?php if ($total_lapsed_1_count_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_1)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_1_count_uk?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_2.'/'.Customers::ANY_GRADE.'/'.Customers::COUNTRY_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_2?> (GB)</span>
                <?php if ($total_lapsed_2_count_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_2)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_2_count_uk?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_3.'/'.Customers::NON_BRONZE_NON_COPPER_GRADE.'/'.Customers::COUNTRY_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_3?> Non Bronze/Copper (GB)</span>
                <?php if ($total_lapsed_3_non_bronze_copper_count_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_3)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_3_non_bronze_copper_count_uk?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_3.'/'.Customers::BRONZE_GRADE.'/'.Customers::COUNTRY_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_3?> Bronze (GB)</span>
                <?php if ($total_lapsed_3_bronze_count_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_3)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_3_bronze_count_uk?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_3.'/'.Customers::COPPER_GRADE.'/'.Customers::COUNTRY_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_3?> Copper (GB)</span>
                <?php if ($total_lapsed_3_copper_count_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_3)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_3_copper_count_uk?></span>
                <?php endif; ?>
              </a>
            </li>



          </ul>
        </li>

        <!--  rest of the world -->
        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#forms-nav22" data-bs-toggle="collapse" href="#">
            <i class="bi bi-stopwatch" ></i><span>Lapsed Reports<br>(ROW)</span>
            <?php if ($total_lapsed_non_uk > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 0.5rem !important;"><?=$total_lapsed_non_uk?></span>
            <?php endif; ?>
            <i class="bi bi-chevron-down ms-auto"></i>
          </a>

          <ul id="forms-nav22"  class="nav-content <?=in_array($selected_mi,
          array(
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_1.'_'.Customers:: ANY_GRADE.'_'.Customers::COUNTRY_NON_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_2.'_'.Customers:: ANY_GRADE.'_'.Customers::COUNTRY_NON_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_3.'_'.Customers:: ANY_GRADE.'_'.Customers::COUNTRY_NON_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_3.'_'.Customers:: NON_BRONZE_NON_COPPER_GRADE.'_'.Customers::COUNTRY_NON_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_3.'_'.Customers:: BRONZE_GRADE.'_'.Customers::COUNTRY_NON_UK,
          'automated_lapsed_customers_'.Customers::LAPSED_STAGE_3.'_'.Customers:: COPPER_GRADE.'_'.Customers::COUNTRY_NON_UK,
          /*'automated_email_open_report',*/
         )) ? '': 'collapse'?> " >


            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_1.'/'.Customers::ANY_GRADE.'/'.Customers::COUNTRY_NON_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_1?> (ROW)</span>
                <?php if ($total_lapsed_1_count_non_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_1)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_1_count_non_uk?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_2.'/'.Customers::ANY_GRADE.'/'.Customers::COUNTRY_NON_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_2?> (ROW)</span>
                <?php if ($total_lapsed_2_count_non_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_2)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_2_count_non_uk?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_3.'/'.Customers::NON_BRONZE_NON_COPPER_GRADE.'/'.Customers::COUNTRY_NON_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_3?> Non Bronze/Copper (ROW)</span>
                <?php if ($total_lapsed_3_non_bronze_copper_count_non_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_3)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_3_non_bronze_copper_count_non_uk?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_3.'/'.Customers::BRONZE_GRADE.'/'.Customers::COUNTRY_NON_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_3?> Bronze (ROW)</span>
                <?php if ($total_lapsed_3_bronze_count_non_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_3)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_3_bronze_count_non_uk?></span>
                <?php endif; ?>
              </a>
            </li>
            <li>
              <a  href="<?=site_url('automated/lapsed_customers/'.Customers::LAPSED_STAGE_3.'/'.Customers::COPPER_GRADE.'/'.Customers::COUNTRY_NON_UK)?>">
                <i class="bi bi-checked"></i>
                <span>Lapsed Stage <?=Customers::LAPSED_STAGE_3?> Copper (ROW)</span>
                <?php if ($total_lapsed_3_copper_count_non_uk > 0): ?>
                  <span class="badge <?=get_lapsed_bg_color(Customers::LAPSED_STAGE_3)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_lapsed_3_copper_count_non_uk?></span>
                <?php endif; ?>
              </a>
            </li>



          </ul>
        </li>



        <!-- auto lapsed -->



      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav23" data-bs-toggle="collapse" href="#">
          <i class="bi bi-stopwatch" ></i><span>Auto Lapsed Emails</span>
          <?php if ($total_auto_lapsed > 0): ?>
            <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_auto_lapsed?></span>
          <?php endif; ?>

          <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="forms-nav23"  class="nav-content <?=in_array($selected_mi,
        array(
        'auto_lapsed_customers_'.Customers::AUTO_LAPSED_STAGE_1,
        'auto_lapsed_scheduled_messages',

       )) ? '': 'collapse'?> " >


          <li>
            <a  href="<?=site_url('auto_lapsed/index/'.Customers::AUTO_LAPSED_STAGE_1)?>">
              <i class="bi bi-checked"></i>
              <span>Auto Lapsed Email Reports </span>
              <?php if ($total_auto_lapsed > 0): ?>
                <span class="badge <?=get_lapsed_bg_color(Customers::AUTO_LAPSED_STAGE_1)?> badge-number"  style="margin-left: 1.75rem !important;"><?=$total_auto_lapsed?></span>
              <?php endif; ?>
            </a>
          </li>
          <li>
            <a  href="<?=site_url('auto_lapsed/scheduled_messages')?>">
              <i class="bi bi-checked"></i>
              <span>Auto Lapsed Scheduled Emails </span>

              <?php if ($total_auto_lapsed_scheduled_messages_count > 0): ?>
                <span class="badge bg-secondary badge-number"  style="margin-left: 1.75rem !important;"><?=$total_auto_lapsed_scheduled_messages_count?></span>
              <?php endif; ?>

            </a>
          </li>



        </ul>
      </li>


      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav232" data-bs-toggle="collapse" href="#">
          <i class="bi bi-stopwatch" ></i><span>Auto Lapsed Catalogues</span>
          <?php if ($total_auto_lapsed_catalogs > 0): ?>
            <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_auto_lapsed_catalogs?></span>
          <?php elseif( $total_auto_lapsed_scheduled_catalogs_count > 0): ?>
            <span class="badge bg-secondary badge-number"  style="margin-left: 1.75rem !important;"><?=$total_auto_lapsed_scheduled_catalogs_count?></span>
          <?php endif; ?>

          <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="forms-nav232"  class="nav-content <?=in_array($selected_mi,
        array(
        'auto_lapsed_catalog_customers',
        'auto_lapsed_catalog_scheduled',

       )) ? '': 'collapse'?> " >


          <li>
            <a  href="<?=site_url('auto_lapsed_catalog/index/')?>">
              <i class="bi bi-checked"></i>
              <span>Auto Lapsed Catalogue Reports </span>
              <?php if ($total_auto_lapsed_catalogs > 0): ?>
                <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_auto_lapsed_catalogs?></span>
              <?php endif; ?>
            </a>
          </li>

          <li>
            <a  href="<?=site_url('auto_lapsed_catalog/scheduled_catalog_requests')?>">
              <i class="bi bi-checked"></i>
              <span>Auto Lapsed Scheduled Catalogue Requests </span>

              <?php if ($total_auto_lapsed_scheduled_catalogs_count > 0): ?>
                <span class="badge bg-secondary badge-number"  style="margin-left: 1.75rem !important;"><?=$total_auto_lapsed_scheduled_catalogs_count?></span>
              <?php endif; ?>

            </a>
          </li>


        </ul>
      </li>





        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'automated_lapsed_enquiries') ? '': 'collapsed'?>" href="<?=site_url('automated/lapsed_enquiries')?>">
            <i class="bi bi-stopwatch"></i>
            <span>Lapsed Enquiries</span>
            <?php if ($total_lapsed_enquiries_count > 0): ?>
              <span class="badge bg-danger badge-number"  style="margin-left: 0.8rem !important;"><?=$total_lapsed_enquiries_count?></span>
            <?php endif; ?>
          </a>
        </li><!-- End Components Nav -->




        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-journal-text"></i><span>Reports</span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="forms-nav" class="nav-content  <?=str_starts_with($selected_mi, 'report')? '': 'collapse'?> " data-bs-parent="#sidebar-nav">

            <li>
              <a href="<?=site_url('report/new_accounts')?>">
                <i class="bi bi-journal-text" ></i><span>New Accounts</span>
              </a>
            </li>

              <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#forms-nav2" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-plus nav-sub-item" ></i><span>Review & Call </span><i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="forms-nav2"  class="nav-content <?=str_ends_with($selected_mi, '-call-date') || str_ends_with($selected_mi, '-review-date')? '': 'collapse'?>  nav-content2" >
                  <li>
                    <a href="<?=site_url('report/account_review_date')?>">
                      <i class="bi bi-journal-text "></i><span>Account Review Date</span>
                    </a>
                  </li>

                  <li>
                    <a href="<?=site_url('report/welcome_call_date')?>">
                      <i class="bi bi-journal-text "></i><span>Welcome Call Date</span>
                    </a>
                  </li>

                  <li>
                    <a href="<?=site_url('report/next_performance_review_date')?>">
                      <i class="bi bi-journal-text "></i><span>Next Performance Review Date</span>
                    </a>
                  </li>

                </ul>
              </li>

              <li class="nav-item">
                <a class="nav-link collapsed" data-bs-target="#forms-nav3" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-plus nav-sub-item" ></i><span>Fleet / Spend</span><i class="bi bi-chevron-down ms-auto"></i>
                </a>

                <ul id="forms-nav3" class="nav-content <?=str_ends_with($selected_mi, 'fleet-spend')? '': 'collapse'?> nav-content2" >
                  <li>
                    <a href="<?=site_url('report/fleet_spend')?>" >
                      <i class="bi bi-journal-text "></i><span>Fleet & Spend</span>
                    </a>
                  </li>
                  <li>
                    <a href="<?=site_url('report/product_fleet_spend')?>">
                      <i class="bi bi-journal-text "></i><span>Fleet, Product & Spend</span>
                    </a>
                  </li>

                </ul>
             </li>


            <li class="nav-item">
              <a class="nav-link collapsed" data-bs-target="#forms-nav4" data-bs-toggle="collapse" href="#">
                <i class="bi bi-plus nav-sub-item"></i><span>Next Contact</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>

              <ul id="forms-nav4" class="nav-content <?=str_starts_with($selected_mi, 'report-next-contact')? '': 'collapse'?> nav-content2" >
                <li>
                  <a href="<?=site_url('report/next_contact_date/all')?>">
                    <i class="bi bi-journal-text "></i><span>Next Contact Date</span>
                  </a>
                </li>
                <li>
                  <a href="<?=site_url('report/next_contact_date/calls')?>">
                    <i class="bi bi-journal-text "></i><span>Next Contact - Calls</span>
                  </a>
                </li>

                <li>
                  <a href="<?=site_url('report/next_contact_date/emails')?>">
                    <i class="bi bi-journal-text "></i><span>Next Contact - Emails</span>
                  </a>
                </li>

                <li>
                  <a href="<?=site_url('report/next_contact_date/platinum')?>">
                    <i class="bi bi-journal-text "></i><span>Next Contact - Platinum</span>
                  </a>
                </li>
              </ul>
            </li>



            <li class="nav-item">
              <a class="nav-link collapsed" data-bs-target="#forms-nav5" data-bs-toggle="collapse" href="#">
                <i class="bi bi-plus nav-sub-item"></i><span>Results</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>

              <ul id="forms-nav5" class="nav-content <?=str_ends_with($selected_mi, 'results')? '': 'collapse'?> nav-content2" >
                <li>
                  <a href="<?=site_url('report/callback_results')?>">
                    <i class="bi bi-journal-text "></i><span>Call Back Results</span>
                  </a>
                </li>

                <li>
                  <a href="<?=site_url('report/welcome_call_results')?>">
                    <i class="bi bi-journal-text "></i><span>Welcome Call Results</span>
                  </a>
                </li>

                <li>
                  <a href="<?=site_url('report/lapsed_call_results')?>">
                    <i class="bi bi-journal-text "></i><span>Lapsed Call Results</span>
                  </a>
                </li>

                <li>
                  <a href="<?=site_url('report/marketing_call_results')?>">
                    <i class="bi bi-journal-text "></i><span>Marketing Email Results</span>
                  </a>
                </li>

              </ul>
            </li>



            <li class="nav-item">
              <a class="nav-link collapsed" data-bs-target="#forms-nav6" data-bs-toggle="collapse" href="#">
                <i class="bi bi-plus nav-sub-item" ></i><span>Spends Since</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>

              <ul id="forms-nav6" class="nav-content <?=str_ends_with($selected_mi, 'mc-campaigns') || str_ends_with($selected_mi, 'call-spend')? '': 'collapse'?> nav-content2" >
                <li>
                  <a href="<?=site_url('report/welcome_call_spend')?>">
                    <i class="bi bi-journal-text "></i><span>Spends Since Welcome Call</span>
                  </a>
                </li>
                <li>
                  <a href="<?=site_url('report/lapsed_call_spend')?>">
                    <i class="bi bi-journal-text "></i><span>Spends Since Lapsed Call</span>
                  </a>
                </li>

                <li>
                  <a href="<?=site_url('report/mc_campaigns')?>">
                    <i class="bi bi-journal-text "></i><span>Spends Since Campaign</span>
                  </a>
                </li>

              </ul>
           </li>
           <li>
             <a href="<?=site_url('report/product_codes')?>">
               <i class="bi bi-journal-text"></i><span>Make/Model</span>
             </a>
           </li>

           <li>
             <a href="<?=site_url('report/part_numbers')?>">
               <i class="bi bi-journal-text"></i><span>Part Numbers</span>
             </a>
           </li>

           <li>
             <a href="<?=site_url('report/traffic_lights')?>">
               <i class="bi bi-journal-text"></i><span>Traffic Lights</span>
             </a>
           </li>
           <li>
             <a href="<?=site_url('report/frequency_amber')?>">
               <i class="bi bi-journal-text"></i><span>Frequency Amber</span>
             </a>
           </li>

           <li>
             <a href="<?=site_url('report/email_open')?>">
               <i class="bi bi-journal-text"></i><span>Email Open</span>
             </a>
           </li>
           <li>
             <a href="<?=site_url('report/notes_history')?>">
               <i class="bi bi-journal-text"></i><span>Notes List </span>
             </a>
           </li>

           <li>
             <a href="<?=site_url('report/customer_unsubscriptions')?>">
               <i class="bi bi-journal-text"></i><span>Customer Unsubscriptions</span>
             </a>
           </li>
           <li>
             <a href="<?=site_url('report/enquiry_unsubscriptions')?>">
               <i class="bi bi-journal-text"></i><span>Enquiry Unsubscriptions</span>
             </a>
           </li>

           <li>
             <a href="<?=site_url('report/catalog_sent_dates')?>">
               <i class="bi bi-journal-text"></i><span>Catalogue Sent Date</span>
             </a>
           </li>

           <li>
             <a href="<?=site_url('report/feedback_stats')?>">
               <i class="bi bi-journal-text"></i><span>Product Review Stats</span>
             </a>
           </li>

           <li>
             <a href="<?=site_url('report/job_notes')?>">
               <i class="bi bi-journal-text"></i><span>Job Notes</span>
             </a>
           </li>

           <li>
             <a href="<?=site_url('report/fleet_additions')?>">
               <i class="bi bi-journal-text"></i><span>Fleet Additions</span>
             </a>
           </li>

          </ul>
        </li><!-- End Forms Nav -->

    <?php endif; ?> <!-- end of non-engineer nav -->

        <?php if (get_is_non_engineer()) :?>
          <li class="nav-heading">Administration</li>
        <?php endif; ?>

        <?php if (get_is_admin()) :?>
          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'admin-dashboard') ? '': 'collapsed'?>" href="<?=site_url('admin/dashboard')?>">
              <i class="bi bi-grid"></i>
              <span>Dashboard</span>
            </a>
          </li>




          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#forms-nav-part-analysis" data-bs-toggle="collapse" href="#">
              <i class="bi bi-bar-chart-line" ></i><span>Part Analysis</span>

              <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="forms-nav-part-analysis"  class="nav-content <?=in_array($selected_mi,
            array(
              'part_group',
              'assign_part_group',
             'part_analysis_by_time_period',
             'part_analysis_by_custom_date',
             'part_analysis_by_month',

           )) ? '': 'collapse'?> " >


           <li>
             <a  href="<?=site_url('admin/part_group')?>">
               <i class="bi bi-checked"></i>
               <span>Part Groups</span>

             </a>
           </li>

           <li>
             <a  href="<?=site_url('admin/part_group/assign')?>">
               <i class="bi bi-checked"></i>
               <span>Assign Part Groups</span>

             </a>
           </li>

           <li>
             <a  href="<?=site_url('admin/part_analysis/by_time_period')?>">
               <i class="bi bi-checked"></i>
               <span>Analysis By Time Period</span>

             </a>
           </li>
           <li>
             <a  href="<?=site_url('admin/part_analysis/by_custom_date')?>">
               <i class="bi bi-checked"></i>
               <span>Analysis By Custom  Date</span>

             </a>
           </li>



           <li>
             <a  href="<?=site_url('admin/part_analysis_by_month/index/'.Part_groups::TYPE_PRIMARY)?>">
               <i class="bi bi-checked"></i>
               <span>Analysis By Month (Primary)</span>

             </a>
           </li>

           <li>
             <a  href="<?=site_url('admin/part_analysis_by_month/index/'.Part_groups::TYPE_SECONDARY)?>">
               <i class="bi bi-checked"></i>
               <span>Analysis By Month (Secondary)</span>

             </a>
           </li>


          </ul>
        </li>


          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#forms-nav-line-item-analysis" data-bs-toggle="collapse" href="#">
              <i class="bi bi-bar-chart-line" ></i><span>Line Item Analysis</span>

              <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="forms-nav-line-item-analysis"  class="nav-content <?=in_array($selected_mi,
            array(
              'admin-line-item-analysis-line-item-groups',
            'admin-line-item-analysis',

           )) ? '': 'collapse'?> " >


           <li>
             <a  href="<?=site_url('admin/line_item_analysis/part_groups')?>">
               <i class="bi bi-checked"></i>
               <span>Primary Part Groups</span>

             </a>
           </li>

           <li>
             <a  href="<?=site_url('admin/line_item_analysis/index')?>">
               <i class="bi bi-checked"></i>
               <span>Analysis ~ All Parts</span>

             </a>
           </li>

          </ul>
        </li>




          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'label') ? '': 'collapsed'?>" href="<?=site_url('admin/label')?>">
              <i class="bi bi-upc-scan"></i>
              <span>Labels</span>
            </a>
          </li>

          <?php endif; ?>


          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#forms-nav-engineering" data-bs-toggle="collapse" href="#">
              <i class="bi bi-gear-wide-connected" ></i><span>Engineering</span>

              <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="forms-nav-engineering"  class="nav-content <?=in_array($selected_mi,
            array(
              'admin-engineering-jobs',
            'admin-workflow-jobs-open', 'admin-workflow-next-job-recommendations',
            'admin-workflow-engineers-available', 'admin-worksheet', 'core_product'
           )) ? '': 'collapse'?> " >

           <?php if(get_is_senior_engineer()): ?>
             <li>
               <a  href="<?=site_url('admin/workflow/jobs_open/all/'.get_user_id())?>">
                 <i class="bi bi-checked"></i>
                 <span>My Dashboard</span>
               </a>
             </li>
             <li>
               <a  href="<?=site_url('admin/workflow/jobs_open/all/none')?>">
                 <i class="bi bi-checked"></i>
                 <span>Overall Dashboard</span>
               </a>
             </li>
           <?php else: //non engineers, engineers?>

             <li>
               <a  href="<?=site_url('admin/workflow/jobs_open')?>">
                 <i class="bi bi-checked"></i>
                 <span>
                  Dashboard
                 </span>

               </a>
             </li>

           <?php endif; ?>


             <?php if (get_is_admin()) :?>

               <li>
                 <a  href="<?=site_url('admin/workflow/next_job_recommendations')?>">
                   <i class="bi bi-checked"></i>
                   <span>Workflow</span>

                 </a>
               </li>

           <li>
             <a  href="<?=site_url('admin/worksheet')?>">
               <i class="bi bi-checked"></i>
               <span>Report Data</span>

             </a>
           </li>


           <li>
             <a  href="<?=site_url('admin/engineering/jobs')?>">
               <i class="bi bi-checked"></i>
               <span>Jobs</span>

             </a>
           </li>


              <li>
                <a  href="<?=site_url('admin/workflow/engineers_available')?>">
                  <i class="bi bi-checked"></i>
                  <span>Calendar </span>

                </a>
              </li>
            <?php endif; ?>

            <li>
              <a  href="<?=site_url('core_product/index')?>">
                <i class="bi bi-checked"></i>
                <span>Core Products</span>

              </a>
            </li>

            </ul>

          </li>



          <?php if (get_is_admin()) :?>
            <li class="nav-item">
              <a class="nav-link <?=($selected_mi == 'order_file') ? '': 'collapsed'?>" href="<?=site_url('admin/order_file')?>">
                <i class="bi bi-upload"></i>
                <span>File Uploads</span>
              </a>
            </li>
          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'supplier') ? '': 'collapsed'?>" href="<?=site_url('admin/supplier')?>">
              <i class="bi bi-shop"></i>
              <span>Suppliers</span>
            </a>
          </li>
        <?php endif;?>


           <?php if (get_is_admin() || get_is_manager()) :?>


          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'user') ? '': 'collapsed'?>" href="<?=site_url('admin/user')?>">
              <i class="bi bi-person"></i>
              <span>Users</span>
            </a>
          </li>
          <?php endif; ?>
           <?php if (get_is_admin() ) :?>

          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'internal_message_group') ? '': 'collapsed'?>" href="<?=site_url('admin/internal_message_group')?>">
              <i class="bi bi-person-plus"></i>
              <span> Internal Message Groups</span>
            </a>
          </li>
          <?php endif; ?>

        <?php if ( get_is_manager() || get_is_admin()) :?>
          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'insurance_quote') ? '': 'collapsed'?>" href="<?=site_url('admin/insurance_quote')?>">
              <i class="bi bi-nut"></i>
              <span>Insurance Quotes</span>
              <?php if ($total_unconfirmed_quotes > 0): ?>
                <span class="badge bg-danger badge-number"  style="margin-left: 1.75rem !important;"><?=$total_unconfirmed_quotes?></span>
              <?php endif; ?>
            </a>
          </li>

       <?php endif; ?>

       <?php if ( get_is_admin()) :?>
         <li class="nav-item">
           <a class="nav-link <?=($selected_mi == 'core_product_group') ? '': 'collapsed'?>" href="<?=site_url('admin/core_product_group')?>">
             <i class="bi bi-nut"></i>
             <span>Core Product Groups</span>
           </a>
         </li>

      <?php endif; ?>


      <?php if (get_is_non_engineer()) :?>
        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'product') ? '': 'collapsed'?>" href="<?=site_url('admin/product')?>">
            <i class="bi bi-nut"></i>
            <span>Products</span>
          </a>
        </li>


        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'email_block') ? '': 'collapsed'?>" href="<?=site_url('admin/email_block')?>">
            <i class="bi bi-bricks"></i>
            <span>Email Blocks</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'message_template') ? '': 'collapsed'?>" href="<?=site_url('admin/message_template')?>">
            <i class="bi bi-layers"></i>
            <span>Message Templates</span>
          </a>
        </li><!-- End Contact Page Nav -->

      <?php endif; ?> <!-- end of non-engineer nav -->

        <?php if (get_is_admin()) :?>
          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'catalog_template') ? '': 'collapsed'?>" href="<?=site_url('admin/catalog_template')?>">
              <i class="bi bi-layers"></i>
              <span>Catalog Templates</span>
            </a>
          </li>
      <?php endif; ?>

        <?php if (get_is_admin()) :?>

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'email_flow') ? '': 'collapsed'?>" href="<?=site_url('admin/email_flow')?>">
            <i class="bi bi-bar-chart-steps"></i>
            <span>Email Flows</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?=($selected_mi == 'catalog_flow') ? '': 'collapsed'?>" href="<?=site_url('admin/catalog_flow')?>">
            <i class="bi bi-bar-chart-steps"></i>
            <span>Catalogue Flows</span>
          </a>
        </li>




          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'platform') ? '': 'collapsed'?>" href="<?=site_url('admin/platform')?>">
              <i class="bi bi-newspaper"></i>
              <span>Platforms</span>
            </a>
          </li>



          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'callback_result_tag') ? '': 'collapsed'?>" href="<?=site_url('admin/callback_result_tag')?>">
              <i class="bi bi-tags"></i>
              <span>Callback Result Tags</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'catalog_request_reason') ? '': 'collapsed'?>" href="<?=site_url('admin/catalog_request_reason')?>">
              <i class="bi bi-tags"></i>
              <span> Catalogue Request Reasons</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'leadinfo_tag_url') ? '': 'collapsed'?>" href="<?=site_url('admin/leadinfo_tag_url')?>">
              <i class="bi bi-tags"></i>
              <span>Leadinfo Tags</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'label_template') ? '': 'collapsed'?>" href="<?=site_url('admin/label_template')?>">
              <i class="bi bi-layers"></i>
              <span>Label Templates</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'chatgpt_prompt_direction') ? '': 'collapsed'?>" href="<?=site_url('admin/chatgpt_prompt_direction')?>">
              <i class="bi bi-layers"></i>
              <span>ChatGPT Prompt Directions</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'chatgpt_prompt_template') ? '': 'collapsed'?>" href="<?=site_url('admin/chatgpt_prompt_template')?>">
              <i class="bi bi-layers"></i>
              <span>ChatGPT Prompt Templates</span>
            </a>
          </li>
        <?php endif; ?>

        <?php if (get_is_non_engineer()) :?>
          <li class="nav-item">
            <a class="nav-link <?=($selected_mi == 'cron') ? '': 'collapsed'?>" href="<?=site_url('admin/cron')?>">
              <i class="bi bi-gear-wide"></i>
              <span>Cron Jobs</span>
            </a>
          </li>
       <?php endif; ?>

        <?php if (get_is_admin()) :?>

          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-gear"></i><span>Settings</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="tables-nav" class="nav-content  <?=str_starts_with($selected_mi, 'setting')? '': 'collapse'?> " data-bs-parent="#sidebar-nav">
              <li>
                <a href="<?=site_url('admin/setting/worksheet_api_key')?>">
                  <i class="bi bi-circle"></i><span>Worksheet API Key</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/fixably_api_key')?>">
                  <i class="bi bi-circle"></i><span>Fixably API Key</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/openai_api_key')?>">
                  <i class="bi bi-circle"></i><span>OpenAI API Key</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/tawlkto_api_key')?>">
                  <i class="bi bi-circle"></i><span>Tawlkto API Key</span>
                </a>
              </li>


              <li>
                <a href="<?=site_url('admin/setting/twilio_api_key')?>">
                  <i class="bi bi-circle"></i><span>Twilio API Key</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/ups_api_key')?>">
                  <i class="bi bi-circle"></i><span>UPS API Key</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/ups_capital_api_key')?>">
                  <i class="bi bi-circle"></i><span>UPS Capital API Key</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/repair_request_templates')?>">
                  <i class="bi bi-circle"></i><span>Repair Request Templates</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/delivery_confirmation_template')?>">
                  <i class="bi bi-circle"></i><span>Delivery Confirmation Template</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/part_analysis_chatgpt_template')?>">
                  <i class="bi bi-circle"></i><span>Part Analysis ChatGPT Template</span>
                </a>
              </li>



              <li>
                <a href="<?=site_url('admin/setting/refresh_crm')?>">
                  <i class="bi bi-circle"></i><span>Refresh CRM</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/import')?>">
                  <i class="bi bi-circle"></i><span>Import Leads</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/auto_lapsed_schedule_interval')?>">
                  <i class="bi bi-circle"></i><span>Auto Lapsed Schedule</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/report_exclusion')?>">
                  <i class="bi bi-circle"></i><span>Report Exclusions</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/order_item_exclusion')?>">
                  <i class="bi bi-circle"></i><span>Line Item Exclusions</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/parts_exclusion')?>">
                  <i class="bi bi-circle"></i><span>Parts Exclusions</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/parts_summary')?>">
                  <i class="bi bi-circle"></i><span>Productive Times</span>
                </a>
              </li>
              <li>
                <a href="<?=site_url('admin/setting/tracking_number_exclusion')?>">
                  <i class="bi bi-circle"></i><span>Tracking Number Exclusions</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/subcategory_url')?>">
                  <i class="bi bi-circle"></i><span>Subcategory Pages</span>
                </a>
              </li>


              <li>
                <a href="<?=site_url('admin/setting/grade_contact_margin')?>">
                  <i class="bi bi-circle"></i><span>Contact Date Margins</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/data_table_attributes')?>">
                  <i class="bi bi-circle"></i><span>Data Table Attributes</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/priority_weightages')?>">
                  <i class="bi bi-circle"></i><span>Priority Weightages</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/default_label_template')?>">
                  <i class="bi bi-circle"></i><span>Default Label Template</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/call_plus_instructions')?>">
                  <i class="bi bi-circle"></i><span>Call Plus Instructions</span>
                </a>
              </li>

              <li>
                <a href="<?=site_url('admin/setting/fleet_ranking')?>">
                  <i class="bi bi-circle"></i><span>Fleet Rankings</span>
                </a>
              </li>


              <li>
                <a href="<?=site_url('admin/setting/call_logs')?>">
                  <i class="bi bi-circle"></i><span>Call Logs</span>
                </a>
              </li>

            </ul>
          </li><!-- End Tables Nav -->
     <?php endif; ?>




    </ul>



  </aside><!-- End Sidebar-->
