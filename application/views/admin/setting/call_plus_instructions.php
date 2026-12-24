


<div class="pagetitle"><h1>Call Plus Instructions</h1></div>
<?php show_flash_message()?>

<section class="section dashboard">
  <?php echo form_open(base_url('admin/setting/call_plus_instructions/'), 'class="row my-4 needs-validation" novalidate'); ?>
  <?php for ($n = 0; $n < $n_blocks; $n++): $block_n = $n+1; ?>

  <div class="card" >
    <div class="card-body">
    <h5 class="card-title">Instruction (<?=$block_n?>)</h5>
    <div class="row mb-3">
			<label for="call_plus_instruction_<?=$block_n?>_title" class="col-6 col-md-4  col-form-label">Title</label>
			<div class="col-12 col-md-12">
			  <?= form_textarea( array(
          'name' => "call_plus_instruction_".$block_n."_title",
              'id'          => "call_plus_instruction_".$block_n."_title",
            'value'       =>	$block_titles[$n],
              'rows'        => '1',
              'cols'        => '8',
              'class' => "form-control",

        ));?>
				<?=info_box("info_call_plus_instruction_".$block_n."_title", '') ?>
				<div class="clearfix"></div>
				<?=error_box("check_call_plus_instruction_".$block_n."_title", form_error("call_plus_instruction_".$block_n."_title")) ?>
				<div class="clearfix"></div>
			</div>
		</div>
    <div class="row mb-3">
			<label for="call_plus_instruction_<?=$block_n?>_content" class="col-6 col-md-4  col-form-label">Content</label>
			<div class="col-12 col-md-12">
			  <?= form_textarea( array(
          'name' => "call_plus_instruction_".$block_n."_content",
              'id'          => "call_plus_instruction_".$block_n."_content",
            'value'       =>	$block_content[$n],
              'rows'        => '5',
              'cols'        => '10',
              'class' => "form-control",

        ));?>
				<?=info_box("info_call_plus_instruction_".$block_n."_content", '') ?>
				<div class="clearfix"></div>
				<?=error_box("check_call_plus_instruction_".$block_n."_content", form_error("call_plus_instruction_".$block_n."_content")) ?>
				<div class="clearfix"></div>
			</div>
		</div>

  </div> <!--end of card body -->
  </div> <!--end of card  -->
  <?php endfor; ?>


		<div class="row mt-5">
		 <label  class="col-7 col-md-5  col-form-label"></label>
		 <div class="col-5 col-md-5 ">
			 <button type="submit" class="btn btn-primary">Save</button>
		 </div>
		</div>

	</form><!-- end of form open -->
</section>
