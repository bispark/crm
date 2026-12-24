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
