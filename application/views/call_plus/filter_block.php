<section class="section ">
      <div class="row">
        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>
             <form action="<?=site_url('call_plus/index/')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">

               <div class="row  mb-4">

     							<div class="col-md-6 col-12 d-flex align-items-center">

     								<input type="text" name="search_text" placeholder="Search by company,  customer number, phone, email..." class="crm-search-input" title="Enter search keyword" value="<?=$search_text?>"/>
			             </div>

   						  </div>

                  <div class="row">
                      <label for="filter_call_date_dmy" class="col-sm-1 col-form-label">Call Date:</label>
                      <div class="col-8 col-sm-2 ">
                        <input type="date" name="filter_call_date_dmy" id="filter_call_date_dmy"  value="<?=get_date_formatted_ymd($filter_call_date_dmy)?>" class="my-2 my-sm-0 form-control"  >
                      </div>

                      <label for="filter_status" class="col-sm-1 col-form-label">Status</label>
                      <div class="col-8 col-sm-2 ">
                        <select name="filter_status" id= "filter_status"  class="form-select" aria-label="" class="my-2 my-sm-0 form-control">
                          <option  value="" <?= !$filter_status ? "selected" : ""?>>All </option>
                          <option  value="pending" <?=$filter_status == 'pending' ? "selected" : ""?>>Pending</option>
                          <option  value="not_pending" <?=$filter_status == 'not_pending' ? "selected" : ""?>>Submitted</option>
                        </select>
                      </div>

                      <label for="filter_user_id" class="col-sm-1 col-form-label">Agent</label>
                      <div class="col-8 col-sm-2 ">
                        <select name="filter_user_id" id= "filter_user_id"  class="form-select" aria-label="" class="my-2 my-sm-0 form-control">
                          <option  value="" <?= !$filter_user_id ? "selected" : ""?>> </option>
                          <?php foreach ($filter_users as $user): ?>
                            <option  value="<?=$user->agent_id?>" <?=$filter_user_id == $user->agent_id ? "selected" : ""?>><?=ucwords_null($user->agent_first_name. " ".$user->agent_last_name)?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>

                      <label for="filter_call_type_id" class="col-sm-1 col-form-label">Call Type</label>
                      <div class="col-8 col-sm-2 ">
                        <select name="filter_call_type_id" id= "filter_call_type_id"  class="form-select" aria-label="" class="my-2 my-sm-0 form-control">
                          <option  value="" <?= !$filter_call_type_id ? "selected" : ""?>>All </option>
                          <?php foreach (get_call_type_id_name_assoc() as $call_type_id => $call_type_name): ?>
                            <option  value="<?=$call_type_id?>" <?=$filter_call_type_id == $call_type_id ? "selected" : ""?>><?=ucwords_null($call_type_name)?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>



                      <?php /*
                      <div class="col-sm-1">
                         <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                         <?php if($filter_call_date_dmy || $filter_user_id) :?>
                           <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                         <?php endif;?>
                      </div>
                      */ ?>
                  </div> <!-- end of row -->
                  <div class="row mb-0 mt-3">
                    <div class="col-sm-10">
                    </div>
                    <div class="col-sm-2">
                      <button type="submit" class="btn btn-outline-primary  my-2 my-sm-0"><i class="bi bi-arrow-right"></i></button>
                      <?php if($filter_call_date_dmy || $filter_user_id || $search_text) :?>
                        <button type="submit" name="clear" value="clear" class="btn btn-outline-secondary ms-2">&times;</button>
                      <?php endif;?>
                    </div>
                 </div> <!-- end of row -->

            </form>
            </div>
          </div>
      </div> <!--end of row-->
</section>
