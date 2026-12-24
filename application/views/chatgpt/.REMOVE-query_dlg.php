
<script >
	var chatgpt_prompt_direction_id_rules = "<?= $this->config->item('chatgpt_prompt_direction_id_rules'); ?>";
	var query_rules = "<?= $this->config->item('chatgpt_query_rules'); ?>"
</script>

<div class="d-flex justify-content-between align-items-center">

	<div class="pagetitle my-4">
		<h1>ChatGPT ~ Query</h1>
	</div>


</div>

<section class="section ">

		  <?php show_flash_message()?>


        <div class="card mt-4" >
          <div class="card-body" style="padding-top:20px;">


             <form action="<?=site_url('chatgpt/index')?>" class="needs-validation" novalidate method="post" accept-charset="utf-8">
               <div class="row mb-3">
                   <label for="chatgpt_prompt_direction_id" class="col-md-4 col-lg-3 col-form-label">Direction for ChatGPT: <span class="crm-required">*</span></label>


									 <div class="col-md-8 col-lg-4">
				             <select onblur="crm.util.validate_input(this, 'prompt direction')" name="chatgpt_prompt_direction_id" id= "chatgpt_prompt_direction_id"  class="form-select" aria-label="" >
											 <option  value=""  >Select </option>
								       <?php foreach ($chatgpt_prompt_directions as $prompt_direction): ?>
				                 <option  value="<?=$prompt_direction->id?>"
													 <?= set_select("chatgpt_prompt_direction_id", $prompt_direction->id, true)?>>
													 <?=$prompt_direction->text?>
													 </option>
				               <?php endforeach; ?>
				             </select>

										 <?=info_box("info_chatgpt_prompt_direction_id", '') ?>
										 <div class="clearfix"></div>
										 <?=error_box("check_chatgpt_prompt_direction_id", form_error('chatgpt_prompt_direction_id')) ?>
										 <div class="clearfix"></div>
									 </div>
               </div>

							 <div class="row mb-3">
								 <label for="query" class="col-md-4 col-lg-3 col-form-label">Your Query: <span class="crm-required">*</span></label>
								 <?php
								 $args = array(
									 'name' => 'query',
											 'id'          => 'query',
										 'value'       =>	set_value('query', ''),
											 'rows'        => '5',
											 'cols'        => '12',
											 'class' => "form-control",
											 'onblur'=>"crm.util.validate_input(this, 'query')"
								 );

								 ?>
								 <div class="col-md-8 col-lg-4">
									 <?= form_textarea( $args);?>

									 <?=info_box("info_query", 'Input your query.') ?>
									 <div class="clearfix"></div>
									 <?=error_box("check_query", form_error('query')) ?>
									 <div class="clearfix"></div>
								 </div>
               </div>

							<div class="row mt-5">
								<div class="col-10 col-sm-9 "> </div>
								<div class="col-sm-3">

									<input type="submit" name="submit"  value="Submit" class="btn btn-primary" /> &nbsp;
									<button type="button" class="btn btn-default btn-secondary" data-bs-dismiss="modal">Cancel</button>


								</div>
						 	</div>

             </form>

          </div> <!-- end of card body -->
        </div> <!-- end of card -->


	 </section>
