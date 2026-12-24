<div class="card info-card revenue-card shadow">



  <div class="d-flex justify-content-between align-items-center  " >
  		<div ></div>

  </div>
                <div class="card-body">

                  <div class=" d-flex align-items-center">
                    <h5 class="card-title text-nowrap" >Call Backs <span>| Required</span></h5>

                    <h1 class="ms-5 "><?=$all_notes_count > 0 ? $all_notes_count : '' ?></h1>
                      <?php if ($allow_edit): ?>
                    	   <button type="button" class="btn btn-outline-primary edit_callback_note_btn ms-5" data-id="" >+ New Note</button>
                      <?php endif; ?>
                  </div>

                  <?php if ($all_notes_count <= 0): ?>
                    <p class="card-text">No call backs pending. </p>
                  <?php else: ?>


                  <div  style="max-height:200;  overflow-y: scroll">
                    <table class="table table-borderless datatable table-striped">
                      <thead>
                      </thead>
                      <tbody>
                        <?php foreach ($user_notes_list as $type_key=>$notes_arr): ?>
                          <?php foreach ($notes_arr as $note):?>
                          <tr>
                            <td>
                              <?php if (isset($note->customer_id) && $note->customer_id): ?>
                                <a  href="<?=site_url('customer/details/'.$note->customer_id)?>">
                                <?=$note->customer_first_name? ucfirst_null($note->customer_first_name): "" ?>
                                <?=$note->customer_last_name? ucfirst_null($note->customer_last_name) : "" ?>
                               </a>
                             <?php elseif (isset($note->enquiry_id) && $note->enquiry_id):?>
                                 <a href="<?=site_url("enquiry/notes/".$note->enquiry_id)?>"><?=$note->enquiry_contact_name?></a>
                              <?php elseif (isset($note->vq_lead_id) && $note->vq_lead_id):?>
                                 <a href="<?=site_url("vq_lead/notes/".$note->vq_lead_id)?>"><?=$note->vq_lead_contact_name?></a>
                              <?php elseif (isset($note->marketing_lead_id) && $note->marketing_lead_id):?>
                                 <a  href="<?=site_url("marketing_lead/notes/".$note->marketing_lead_id)?>"><?=$note->marketing_lead_contact_name?></a>
                              <?php endif;?>
                             </td>


                             <td>
                               <?php if (isset($note->customer_company) && $note->customer_company): ?>
                                 <div><?=ucwords_null($note->customer_company)?></div>
                               <?php elseif (isset($note->enquiry_company) && $note->enquiry_company): ?>
                                 <div ><?=ucwords_null($note->enquiry_company)?></div>
                               <?php elseif (isset($note->vq_lead_company) && $note->vq_lead_company): ?>
                                 <div ><?=ucwords_null($note->vq_lead_company)?></div>
                               <?php elseif (isset($note->marketing_lead_company) && $note->marketing_lead_company): ?>
                                 <div ><?=ucwords_null($note->marketing_lead_company)?></div>
                               <?php endif;?>
                             </td>

                            <td><?=$note->text?></td>
                            <td>
                              <?= $note->created ? utc_to_london_formatted_dmyhi(strtotime($note->created)): '' ?>
                            </td>
                            <td>

                              <?php if ($allow_edit): ?>

                                <?php if (isset($note->customer_id) && $note->customer_id):?>
                                  <a href="#" class="edit_note_btn"   title="Edit" data-customer_id="<?=$note->customer_id?>"  data-note_id="<?=$note->id?>" ><i  class="bi bi-pencil-square"></i></a>
                                 <?php endif;?>
                                <?php if (isset($note->enquiry_id) && $note->enquiry_id):?>
                                  <a href="#" class="edit_enquiry_note_btn"   title="Edit" data-enquiry_id="<?=$note->enquiry_id?>"  data-note_id="<?=$note->id?>" ><i  class="bi bi-pencil-square"></i></a>
                                 <?php endif;?>
                                <?php if (isset($note->vq_lead_id) && $note->vq_lead_id):?>
                                  <a href="#" class="edit_vq_lead_note_btn"   title="Edit" data-vq_lead_id="<?=$note->vq_lead_id?>"  data-note_id="<?=$note->id?>" ><i  class="bi bi-pencil-square"></i></a>
                                 <?php endif;?>
                                <?php if (isset($note->marketing_lead_id) && $note->marketing_lead_id):?>
                                  <a href="#" class="edit_marketing_lead_note_btn"   title="Edit" data-marketing_lead_id="<?=$note->marketing_lead_id?>"  data-note_id="<?=$note->id?>" ><i  class="bi bi-pencil-square"></i></a>
                                 <?php endif;?>

                               <?php endif;?>


                            </td>


                          </tr>
                          <?php endforeach; ?>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                  <?php endif; ?>

                </div> <!--end of card body -->

</div>
