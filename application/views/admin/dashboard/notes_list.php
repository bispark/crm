
<div class="card info-card revenue-card shadow">
  <div class="card-body"  >
    <div class=" d-flex align-items-center">
      <h5 class="card-title text-nowrap" >Call Back Required</h5>

      <h1 class="ms-5 "><?=$all_notes_count?></h1>
    </div>


    <?php if($all_notes_count <= 0): ?>
      <h5 class="card-title"><span>There are no pending call back notes.</span></h5>
    <?php endif; ?>


  </div> <!--end of card body -->
</div> <!-- End of  Card -->

  <div class="row  d-flex justify-content-around"  >

  <?php $cnt = 0; foreach ($notes as $type_key=>$notes_arr): ?>
  <?php  foreach ($notes_arr as $note): ?>
    <div class="col-12 col-xxl-6">
      <?php /*style1="min-height: 20vh !important;" */ ?>
        <div class="card info-card revenue-card shadow " >
          <div class="card-body" >
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                <img src="<?=get_profile_image_url($note->user_id, $note->avatar)?>" style="position:relative; width:100%;" alt="" class="rounded-circle">
              </div>
              <div class="ps-3">
                <!-- <h4>Loreum ipsum elite loreum</h4> -->
                <span class="text-muted-1 small-1 pt-2 ps-1"><?=$note->text?></span>

              </div>
            </div>
             <footer >
               <div class="form-check mt-3" >
                   <input class="form-check-input callback_required" type="checkbox" name="callback_required" data-id ="<?=$note->id?>" data-note_type="<?=$type_key?>" id="callback_required_<?=$type_key.'-'.$note->id?>"  value="1"  checked  >
                   <label class="form-check-label small-1" for="callback_required_<?=$note->id?>" >
                     <?php if (isset($note->customer_id) && $note->customer_id): ?>
                       <a  href="<?=site_url('customer/details/'.$note->customer_id)?>">
                       <?=$note->customer_first_name? ucfirst_null($note->customer_first_name):"" ?>
                       <?=$note->customer_last_name? ucfirst_null($note->customer_last_name):"" ?>
                      </a>

                  <?php endif;?>
                   </label>
                   <span style="float:right; margin-left:50px;" class="small-1 text-muted-1"> <?= get_message_date_formatted(mysql_date_to_utc($note->created, '+0'))?></span>
               </div>
               <?php if (isset($note->customer_company) && $note->customer_company): ?>
                 <div class="text-muted-1 small-1"><?=ucwords_null($note->customer_company)?></div>
               <?php endif;?>
               <?php if (isset($note->enquiry_company) && $note->enquiry_company): ?>
                 <div class="text-muted-1 small-1"><?=ucwords_null($note->enquiry_company)?></div>
               <?php endif;?>
               <?php if (isset($note->vq_lead_company) && $note->vq_lead_company): ?>
                 <div class="text-muted-1 small-1"><?=ucwords_null($note->vq_lead_company)?></div>
               <?php endif;?>
               <?php if (isset($note->marketing_lead_company) && $note->marketing_lead_company): ?>
                 <div class="text-muted-1 small-1"><?=ucwords_null($note->marketing_lead_company)?></div>
                 <?php endif;?>
               <?php /* ?>

               <?php if (!$has_more_notes && $cnt ==  count($notes_arr) - 1): ?>
                 <div style="float: right">...</div>
               <?php endif; ?>
               <?php */ ?>
               <?php if (isset($note->customer_id) && $note->customer_id):?>
                 <a style="float: right" href="<?=site_url("customer/details/".$note->customer_id."/notes")?>"><i  class="bi bi-arrow-up-right-square"></i></a>
                <?php endif;?>
               <?php if (isset($note->enquiry_id) && $note->enquiry_id):?>
                 <a style="float: right" href="<?=site_url("enquiry/notes/".$note->enquiry_id)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
                <?php endif;?>
               <?php if (isset($note->vq_lead_id) && $note->vq_lead_id):?>
                 <a style="float: right" href="<?=site_url("vq_lead/notes/".$note->vq_lead_id)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
                <?php endif;?>
               <?php if (isset($note->marketing_lead_id) && $note->marketing_lead_id):?>
                 <a style="float: right" href="<?=site_url("marketing_lead/notes/".$note->marketing_lead_id)?>"><i  class="bi bi-arrow-up-right-square"></i></a>
                <?php endif;?>
              </footer>
        </div>

      </div>
    </div>


  <?php  endforeach; ?>
<?php $cnt++; endforeach ?>

</div>


<?php /* if (!$has_more_notes): ?>
  <div style="float: right">
    <p>...</p>

  </div>
<?php endif; */ ?>
