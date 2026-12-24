


<section class="section ">

        <div class="card ">
          <div class="card-body">


							<div class=" col-md-8 <?=$col_lg?> d-flex align-items-center">

								<input type="text" id="customer_search_text" placeholder="Search customer by name, company, email, phone..." class="crm-search-input" title="Enter search keyword" value="" onblur='$j(".search_address_btn").trigger("click"); '/>
						    <button  name="search_customer_btn" title="Search" class="crm-search-button search_customer_btn"
                data-call_uuid="<?=isset($call_uuid)? $call_uuid : ''?>"
                >
                  <i class="bi bi-search"></i>
                </button>
                <button  style="display:none;" name="clear" id ="clear_customer_search_btn" class="btn btn-outline-secondary  ms-4">&times;</button>
						   </div>

               <div class="col-md-8 col-lg-7 " id="customer_list"></div>



</div> <!-- end of card body -->
</div> <!-- end of card -->


</section>
