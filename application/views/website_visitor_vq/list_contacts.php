<?php
/*
 * Created on August 05, 2023
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>



<div class="pagetitle">
	<h1>Contacts</h1>
	<nav><ol class="breadcrumb"></ol></nav>
</div><!-- End Page Title -->



<?php show_flash_message()?>


<?php show_errors($errors)?>



<section class="section dashboard">

  <div class="row">

    <!-- Left side columns -->
    <div class="col-lg-12">
      <div class="row">
        <!-- Recent Sales -->
        <div class="col-12" >
          <div class="card recent-sales overflow-auto" >
            <?php if (empty($records)): ?>

                <?php show_info("No records found.") ?>
            <?php else: ?>

            <div class="card-body sortable searchable fixed-columns" >
              <div class="row">
                <div class="col-6">
                    <h5 class="card-title"><span>Showing <?=$from_record?>-<?=$to_record?> of <?=$total_rows?></span></h5>
                </div>
								<div class="col-6" >
                    <h5 class="card-title" style=" float: right "><span ><?= $vq_lead->company?></span></h5>
                </div>

              </div>

              <table class="table table-borderless datatable table-striped">
                <thead>
                  <tr>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "first_name");?>
                      <a href="<?= base_url('website_visitor_vq/contacts/'.$vq_lead->id).'/sort_col/first_name/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Name
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "position");?>
                      <a href="<?= base_url('website_visitor_vq/contacts/'.$vq_lead->id).'/sort_col/position/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Position
                      </a>
                    </th>
										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "phone");?>
                      <a href="<?= base_url('website_visitor_vq/contacts/'.$vq_lead->id).'/sort_col/phone/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Phone
                      </a>
                    </th>
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "email");?>
                      <a href="<?= base_url('website_visitor_vq/contacts/'.$vq_lead->id).'/sort_col/email/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Email
                      </a>
                    </th>

                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($records as $record):?>
                    <tr>

											<td >
												<?=ucwords_null($record->first_name. " ".$record->last_name)?>
											</td>
											<td>
													<?= $record->position?>
											</td>
											<td>
													<?=$record->phone?>
											</td>
											<td>
													<?=$record->email?>
											</td>

                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>

            </div> <!-- end of card body -->

          <?php endif; ?>

          </div>
        </div><!-- End Recent Sales -->



      </div>
    </div><!-- End Left side columns -->


	</div><!-- End of  row -->

 </section>

 <?php echo isset($pagination_block)? $pagination_block : ''?>
