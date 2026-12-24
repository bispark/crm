<?php /*
<div class="card">
    <h5 class="card-title"><?=$vq_lead->company?></h5>
</div><!-- End Card -->
*/ ?>

<div class="row ">
<div class="card-header"><?=$vq_lead->company?></div>
<div class="col-xl-12">
    <div class="row">
      <div class="col-lg-4">
        <div class="info-box card">
            <h3>Location</h3>
          <p><?=get_lead_address_formatted($vq_lead)?></p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="info-box card">
          <h3>Contacts</h3>
          <p>
            <?php $str = get_lead_contact_formatted($vq_lead); ?>
            <?php if ($n_contacts >  0): ?>
              <?= $str? $str."<br>": ""?>
              <?php foreach ($contacts as $contact): ?>
                <?=ucwords_null($contact->first_name. " ".$contact->last_name) ?>
                <?=$contact->position ?><br>
                <?=$contact->phone ?> <br>
              <?php endforeach; ?>

              <?php if ($n_contacts >  1): ?>
                <a href="<?=site_url('website_visitor_vq/contacts/'.$vq_lead->id)?>"> <?=$n_contacts. " More..."?> </a>
              <?php endif;?>


            <?php else: ?>

              <?= $str? $str: 'na' ?>

            <?php endif; ?>


          </p>
        </div>
      </div>
      <div class="col-lg-2">
        <div class="info-box card">
          <h3>Size</h3>
          <p><?=$vq_lead->size? $vq_lead->size : 'na'?></p>
        </div>
      </div>


      <div class="col-lg-3">
        <div class="info-box card">
          <h3>Duration</h3>
          <p><?=date("H\h i\m s\s", $total_duration)?></p>

          <h3>Customer #</h3>
          <p>
            <a target="_blank" href="<?=get_customer_view_url()."?q=".$vq_lead->customer_id?>"><?=$vq_lead->customer_id?></a>
          </p>
        </div>
      </div>




    </div>

  </div>
</div> <!--end of row -->
