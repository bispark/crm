<?php
/*
 * Created on October 29, 2026
 *
 * Bispark Software Services
 * www.bispark.com
 */
?>

<?php


$is_completed_YES = $spares_shipment->is_completed == VALUE_YES;

$disabled = $is_completed_YES ? 'disabled': '';

 ?>


<div class="d-flex justify-content-between align-items-center " >
  <div class="pagetitle "><h1>Core Spare Parts - #<?=$spares_shipment->id?> <?=$is_completed_YES ? '(Completed)' : ''?></h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?=site_url('collections/list_spares_shipments')?>">Core Spares</a></li>
        <li class="breadcrumb-item active">Core Spare Parts</li>
      </ol>
    </nav>
  </div>

    <button <?=$disabled?> type="button"  class="btn btn-primary edit_btn" data-spares_shipment_id="<?=$spares_shipment_id?>" data-_id="">+ Add Core Spare Parts</button>

</div>




  <?php show_flash_message()?>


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
                    <h5 class="card-title"><span>Showing  <?=count($records)?> records.</span></h5>
                </div>

              </div>

              <table class="table table-borderless datatable table-striped">
                <thead>
                  <tr>

<?php /*
                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "id");?>
                      <a href="<?= base_url('collections/list_spares_shipment_parts/'.$spares_shipment_id).'/sort_col/id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        #
                      </a>
                    </th>
                    */?>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "part_code");?>
                      <a href="<?= base_url('collections/list_spares_shipment_parts/'.$spares_shipment_id).'/sort_col/part_code/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        CVE Part Code
                      </a>
                    </th>

										<th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "part_name");?>
                      <a href="<?= base_url('collections/list_spares_shipment_parts/'.$spares_shipment_id).'/sort_col/part_name/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Part Name
                      </a>
                    </th>
										<th scope="col">
											<?php $link_obj =get_link_obj($sort_col, $sort_order, "core_product_group_name");?>
											<a href="<?= base_url('collections/list_spares_shipment_parts/'.$spares_shipment_id).'/sort_col/core_product_group_name/sort_order/'.$link_obj->next_order.'/'?>">
												<?=$link_obj->img?>
											 Core Product Group
											</a>
										</th>


                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "purchase_condition_id");?>
                      <a href="<?= base_url('collections/list_spares_shipment_parts/'.$spares_shipment_id).'/sort_col/purchase_condition_id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Purchase Condition
                      </a>
                    </th>

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "order_id");?>
                      <a href="<?= base_url('collections/list_spares_shipment_parts/'.$spares_shipment_id).'/sort_col/order_id/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Job Number
                      </a>
                    </th>

                    <?php /*

                    <th scope="col">
                      <?php $link_obj =get_link_obj($sort_col, $sort_order, "is_completed");?>
                      <a href="<?= base_url('collections/list_spares_shipment_parts/'.$spares_shipment_id).'/sort_col/is_completed/sort_order/'.$link_obj->next_order.'/'?>">
                        <?=$link_obj->img?>
                        Completed
                      </a>
                    </th>
                    */ ?>



                    <th scope="col"></th>

                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($records as $record):?>

                    <tr>

                      <?php /*
                      <td>
                        <?=$record->id?>
                      </td>
                      */ ?>
                      <td><?=$record->part_code ?></td>
                      <td><?=$record->part_name ?></td>
                      <td><?=$record->core_product_group_name ?></td>
                      <td><?=get_core_product_purchase_conditions_label($record->purchase_condition_id) ?></td>

                      <td><?=$record->order_id > 0 ?  $record->order_id : ''?></td>
                      <?php /*
                      <td><?=$record->is_completed == VALUE_YES ? 'Yes' : 'No'?></td>
                      */ ?>

                      <td>
                        <?php if(!$is_completed_YES ): ?>
										      <a href="#" class="edit_btn" title="Edit"  data-spares_shipment_id="<?=$spares_shipment_id?>" data-id="<?=$record->id?>" ><i  class="bi bi-pencil-square ms-2"></i></a>
                          <a href="#" title="Delete" class="delete_btn" data-id="<?=$record->id?>" ><i  class="bi bi-trash ms-2 "></i></a>
                        <?php endif; ?>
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




  </div>
 </section>

 <?php echo isset($pagination_block)? $pagination_block : ''?>
 <form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
		<span id="dlg" class="closeable_dlg"></span>
	</form>
