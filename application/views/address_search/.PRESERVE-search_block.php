
<?php if(isset($included_script)): ?>
  <?=$included_script?>
<?php endif; ?>

<section class="section ">

        <div class="card ">
          <div class="card-body">

						<div class="row ">
							<div class=" col-md-8 <?=$col_lg?>  d-flex align-items-center">
								<input type="text" id="search_text" placeholder="Search address by postcode, address line, company" class="crm-search-input" title="Enter search keyword" value="" onblur='$j(".search_address_btn").trigger("click"); '/>
						    <button  name="search_btn" title="Search" class="crm-search-button search_address_btn"><i class="bi bi-search"></i></button>
						   </div>

               <div class="col-md-8 col-lg-7 " id="address_list">

						</div>

</div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
