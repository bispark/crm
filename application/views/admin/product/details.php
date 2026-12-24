<div class="pagetitle">

	<div class=" d-flex justify-content-between align-items-center">
		<h1><?=$product->part_number?></h1>
		<button type="button" class="btn btn-primary edit_product_btn" data-id="<?=$product->id?>">Edit Product</button>

	</div>

</div><!-- End Page Title -->

<section class="section dashboard">
  <div class="row">
    <!-- Left side columns -->
    <div class="col-lg-12">

      <!-- Card with an image on left -->
      <div class="card mb-3  mt-3">
        <div class="row mt-3">

          <div class="col-md-7 " >
            <div class="card-body">
              <h5 class="card-title"></h5>
              <p class="card-text"> <?=$product->description ? $product->description: 'No details.'?></p>
            </div>
						<?php if ($product->oem_part_numbers): ?>
							<div class="card-body">
	              <h5 class="card-title">OEM Part Numbers</h5>
	              <p class="card-text"><?=$product->oem_part_numbers? $product->oem_part_numbers: "" ?></p>
	            </div>
					  <?php endif; ?>

						<?php if ($product->equivalent_part_numbers): ?>
							<div class="card-body">
	              <h5 class="card-title">Equivalent Part Numbers</h5>
	              <p class="card-text"><?=$product->equivalent_part_numbers? $product->equivalent_part_numbers: "" ?></p>
	            </div>
					  <?php endif; ?>
						<?php if (!empty($linked_part_numbers)): ?>
							<div class="card-body">
	              <h5 class="card-title">Linked Part Numbers</h5>
	              <p class="card-text"><?=@implode (", ", $linked_part_numbers)?>
									<a href="<?=site_url('admin/product/linked_products/'.$product->id)?>"  title="linked products" ><i  class="bi bi-link-45deg"></i></a>
								</p>
	            </div>
					  <?php endif; ?>
						<div class="card-body">
              <h5 class="card-title">Faults</h5>
              <p class="card-text"><?=$product->faults? $product->faults: "No details." ?></p>
            </div>
						<div class="card-body">
              <h5 class="card-title">Services</h5>
              <p class="card-text"><?=$product->services? $product->services: "No details" ?></p>
            </div>
						<div class="card-body">
              <h5 class="card-title">Additional Services</h5>
              <p class="card-text"><?=$product->additional_services? $product->additional_services: "No details." ?></p>
            </div>

						<div class="card-body">
              <h5 class="card-title">Performance</h5>
						 <p>
							<ul class="list-group">
									<li class="list-group-item d-flex justify-content-between align-items-center">
									 Total Units
									 <span><?=$total_units?></span>
								 </li>
						 </ul>
					 </p>
							<?php if(!empty($performance_arr)): ?>

								<ul class="list-group">
									<?php foreach ($performance_arr as $service_type=>$performance): ?>
										<li class="list-group-item d-flex justify-content-between align-items-center">
										 <?=$service_type?>
										 <span><?=$performance?>&nbsp;%</span>
									 </li>
							 <?php endforeach; ?>
							 </ul>

							<?php endif; ?>


            </div>

          </div>
          <div class="col-md-5 ">

            <img style=""  class="mx-auto d-block" src="<?=get_large_product_image_url_for_product($product)?>" />


  				<div class="card mt-5">
					 <div class="card-body">

							<ul class="list-group">
								<li class="list-group-item d-flex justify-content-between align-items-center">
								 Website&nbsp;&nbsp;
								 <?php $url = $product ? $product->url : '';?>
								 <span><?=$url ? '<a target="_blank" href="'.$url.'" >'.$url.'</a>': 'na' ?></span>
							 </li>
							 <li class="list-group-item d-flex justify-content-between align-items-center">
								Category
								<?php $category = $product ? $product->category : '';?>
								<span><?=$category? $category: "na" ?></span>
							</li>
							<li class="list-group-item d-flex justify-content-between align-items-center">
							 Subcategory
							 <?php $subcategory = $product ? $product->subcategory : '';?>
							 <span><?=$subcategory? $subcategory: "na" ?></span>
						 </li>
			          <li class="list-group-item d-flex justify-content-between align-items-center">
			            Make
			            <span><?= $make ? $make: 'na'?></span>
			          </li>


			          <li class="list-group-item d-flex justify-content-between align-items-center">
			            Model
			            <span><?= $model ? $model: 'na'?></span>
			          </li>
								<li class="list-group-item d-flex justify-content-between align-items-center">
									Year <span><?=$year  ? $year: 'na'?></span>
								</i>
							</ul>
						</div>
					</div>
				</div>

        </div>
      </div><!-- End Card with an image on left -->



    </div> <!-- end of col -->
  </div> <!-- end of row -->
</section>

<form name="dlg_form" id="dlg_form" action="post" onsubmit="return false;">
	<span id="dlg" class="closeable_dlg"></span>
</form>
