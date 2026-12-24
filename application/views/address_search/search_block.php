
<?php if(isset($included_script)): ?>
  <?=$included_script?>
<?php endif; ?>

<?php $prefix = isset($id_prefix) ? $id_prefix."_" : ""; ?>

<section class="section ">

        <div class="card ">
          <div class="card-body">


							<div class=" col-md-8 <?=$col_lg?>  d-flex align-items-center">

								<input type="text" id="<?=$prefix?>search_text" placeholder="Search address by postcode, address line, company" class="crm-search-input" title="Enter search keyword" value="" onblur='$j(".<?=$prefix?>search_address_btn").trigger("click"); '/>
						    <button  name="search_btn" title="Search" class="crm-search-button <?=$prefix?>search_address_btn"><i class="bi bi-search"></i></button>

                <button  style="display:none;" name="clear" id ="<?=$prefix?>clear_address_search_btn" class="btn btn-outline-secondary ms-4">&times;</button>

               </div>

               <div class="col-md-8 col-lg-7 " id="<?=$prefix?>address_list"></div>



</div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
