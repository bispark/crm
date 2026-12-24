<?php /*
<div class="card">
    <h5 class="card-title"><?=$leadinfo->company?></h5>
</div><!-- End Card -->
*/ ?>

<div class="row ">
<div class="card-header"><?=$leadinfo->company?></div>
<div class="col-xl-12">
    <div class="row">
      <div class="col-lg-4">
        <div class="info-box card">
            <h3>Location</h3>
          <p><?=get_lead_address_formatted($leadinfo)?></p>


          <?php if($leadinfo->domain ): ?>
            <h3>Domain</h3>
            <p><?= $leadinfo->domain?></p>
          <?php endif; ?>

          <?php if($leadinfo->description || $leadinfo->tags): ?>
           <h3>Description</h3>
            <p><?=$leadinfo->description ? $leadinfo->description: ''?>
              <?php if($leadinfo->description && $leadinfo->tags): ?>
                <br> ~
              <?php endif; ?>

              <?=$leadinfo->tags?>
            </p>
          <?php endif?>

        </div>
      </div>
      <div class="col-lg-3">
        <div class="info-box card">
          <h3>Contacts</h3>
          <p>
            <?php $str = get_lead_contact_formatted($leadinfo); ?>
            <?php if ($n_contacts >  0): ?>
              <?= $str? $str."<br>": ""?>
              <?php foreach ($contacts as $contact): ?>
                <?=ucwords_null($contact->first_name. " ".$contact->last_name) ?>
                <?=$contact->position ?><br>
                <?=$contact->phone ?> <br>
              <?php endforeach; ?>

              <?php if ($n_contacts >  1): ?>
                <a href="<?=site_url('website_activity_leadinfo/contacts/'.$leadinfo->id)?>"> <?=$n_contacts. " More..."?> </a>
              <?php endif;?>


            <?php else: ?>

              <?= $str? $str: 'na' ?>

            <?php endif; ?>
           </p>
 <?php /*
           <?php if($leadinfo->email): ?>
             <h3>Email</h3>
             <p><?=$leadinfo->email?></p>
           <?php endif; ?> */ ?>

            <?php if($leadinfo->website): ?>
              <h3>Website</h3>
              <p><a target="_blank" href="<?=$leadinfo->website?>"><?=$leadinfo->website?> </a> </p>
            <?php endif; ?>


            <?php if($leadinfo->linkedin || $leadinfo->twitter || $leadinfo->facebook || $leadinfo->instagram): ?>
            <h3>Social</h3>
            <p>
              <?php if($leadinfo->linkedin ): ?>
                <a target="_blank" href="<?= $leadinfo->linkedin?>" >  <i class="bi bi-linkedin"></i> </a>
              <?php endif; ?>
              <?php if($leadinfo->twitter ): ?>
                <a target="_blank" href="<?= $leadinfo->twitter?>" >  <i class="bi bi-twitter"></i> </a>
              <?php endif; ?>
              <?php if($leadinfo->facebook ): ?>
                <a target="_blank" href="<?= $leadinfo->facebook?>" >  <i class="bi bi-facebook"></i> </a>
              <?php endif; ?>
              <?php if($leadinfo->instagram ): ?>
                <a target="_blank" href="<?= $leadinfo->instagram?>" >  <i class="bi bi-instagram"></i> </a>
              <?php endif; ?>


           </p>
         <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-2">
        <div class="info-box card">
          <h3>Sales</h3>
          <p><?=$leadinfo->sales_volume? $leadinfo->sales_volume : 'na'?></p>

          <h3>Founded</h3>
          <p><?=$leadinfo->founding_year? $leadinfo->founding_year : 'na'?></p>


          <?php if($leadinfo->employee_total > 0): ?>
            <h3>Employees Total#</h3>
            <p><?=$leadinfo->employee_count. ' ('.$leadinfo->employee_total.')'?> </p>
          <?php endif; ?>

          <?php if($leadinfo->vat_number ): ?>
            <h3>VAT</h3>
            <p><?=$leadinfo->vat_number?></p>
          <?php endif; ?>
        </div>
      </div>


      <div class="col-lg-3">
        <div class="info-box card">

            <h3>Duration</h3>
          <p><?=date("H\h i\m s\s", $total_duration)?></p>

          <h3>Customer #</h3>
          <p>
            <a target="_blank" href="<?=get_customer_view_url()."?q=".$leadinfo->customer_id?>"><?=$leadinfo->customer_id?></a>
          </p>
          <?php if ($leadinfo->leadinfo_link): ?>
            <h3></h3>
            <p>
              <a target="_blank" href="<?=$leadinfo->leadinfo_link?>" >  <img  src="<?=IMAGE_URL?>leadinfo.png" /> </a>
            </p>
          <?php endif; ?>
        </div>
      </div>




    </div>

  </div>
</div> <!--end of row -->
