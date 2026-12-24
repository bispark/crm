<script>
var SPARES_SHIPMENT_UPDATE_URL = '<?=site_url('collections/list_spares_shipments')?>';
var PICKUPS_UPDATE_URL = '<?=site_url('collections/list_pickups')?>';

</script>


<div class="d-flex justify-content-between align-items-center">
	<div class="pagetitle">
			<div class="btn-group mt-2" role="group" aria-label="Basic radio toggle button group">
				<input type="radio" class="btn-check collection_nav_btn" name="collection_entity_type" value="1" id="collection_type_tab" autocomplete="off"
					onclick="window.location.href = '<?=site_url('collections/index')?>'" <?= $tab_type == COLLECTION_TYPE?  'checked' : ''?>>
				<label class="btn btn-outline-primary" for="collection_type_tab">Collections</label>


				<input type="radio" class="btn-check collection_nav_btn" name="collection_entity_type"   value="2" id="core_spares_type_tab" autocomplete="off"
				onclick="window.location.href = '<?=site_url('collections/list_spares_shipments')?>'" <?= $tab_type == CORE_SPARES_TYPE?  'checked' : ''?>>
				<label class="btn btn-outline-primary" for="core_spares_type_tab">Core Spares</label>

				<input type="radio" class="btn-check collection_nav_btn" name="collection_entity_type"   value="3" id="pickup_type_tab" autocomplete="off"
				onclick="window.location.href = '<?=site_url('collections/list_pickups')?>'" <?= $tab_type == PICKUP_TYPE?  'checked' : ''?>>
				<label class="btn btn-outline-primary" for="pickup_type_tab">Pickups</label>
		</div>
	</div><!-- End Page Title -->
	<?php if($tab_type == PICKUP_TYPE): ?>
		<button type="button"  class="btn btn-primary edit_btn_pickup" data-spares_shipment_id ="">+ New Pickup</button>
	<?php else: ?>
		<button type="button"  class="btn btn-primary edit_btn" data-spares_shipment_id ="">+ Track Core Spares</button>

	<?php endif; ?>

</div>

	<section class="section mt-3">

		<?php if($tab_type == CORE_SPARES_TYPE): ?>

		<div class="row mt-2 " >
			<div class="card ">
				<div class="card-body">
					<div class="text-muted mt-3 col-12 col-md-12">
						<span class=" me-3">Refresh parcel status. May take a few minutes to complete.</span>
						<div class="d-block d-md-none ">&nbsp;</div>
						<button  name="run" class="btn btn-primary refresh-shipments" >
							<i class="bi bi-bootstrap-reboot"></i>
						</button>
					</div>
		   </div>
		</div>
	</div>

		<div class="row ">
				<?php show_flash_message()?>
				<h6 id="response-text"></h6>

		</div>
	<?php endif; ?>

	<?php if($tab_type != PICKUP_TYPE): ?>
		<div class="row">
			<div class="card ">
				<div class="card-body">
					<h5 class="card-title"></h5>
					 <form action="<?=site_url('collections/index')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
						 <div class="row mb-3">


										 <label for="filter_tracking_tag" class="col-sm-2 col-form-label">Parcel Status</label>

										 <div class="col-8 col-sm-3 ">
											 <select name="filter_tracking_tag" id= "filter_tracking_tag"  class="form-select" aria-label="" >
													<option  value="" <?=!$filter_tracking_tag? "selected" : ""?>>All (<?=$all_count?>)</option>
												 <?php foreach ($tracking_tags as $tag=>$count): ?>
													 <option  value="<?=$tag?>" <?=$filter_tracking_tag == $tag ? "selected" : ""?>><?=get_parcel_status_label($tag)?> (<?=$count?>)</option>
												 <?php endforeach; ?>
											 </select>
										 </div>


										 <div class="col-sm-2">
												<button type="submit" class="btn btn-outline-primary my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
												<?php if($filter_tracking_tag) :?>
													<button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2 ">&times;</button>
												<?php endif;?>
										 </div>



						 </div>
					 </form>

				</div> <!-- end of card body -->
			</div> <!-- end of card -->


		</div> <!--end of row-->
	<?php endif; ?>


	</section>
