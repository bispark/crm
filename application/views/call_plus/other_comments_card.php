

<div class="card info-card revenue-card shadow" >
  <div class="card-body"  >
    <div class=" d-flex  justify-content-between align-items-center">
      <h5 class="card-title text-nowrap" >Comments</h5>
    </div>

      <div class="row">
        <div class="col-lg-12">


            <div  class="row" >
                <div class="col-11">

									<?= form_textarea( array(
										'name' => 'call_type_other_comments',
												'id'          => 'call_type_other_comments',
											'value'       =>	 set_value('call_type_other_comments', $call_plus_form ? $call_plus_form->call_type_other_comments: ''),
												'rows'        => '5',
												'cols'        => '10',
												'class' => "form-control",
												'style'=>"height: 50px",
												'placeholder' => '',
												'onblur'=>"crm.util.validate_input(this, 'comments')",
												'onchange'=>"set_field_modified('is_call_type_other_comments_modified')"
									));?>




					        <?=info_box("info_call_type_other_comments", 'Max. 250 characters.') ?>
					        <div class="clearfix"></div>
					        <?=error_box("check_call_type_other_comments", form_error('call_type_other_comments')) ?>
					        <div class="clearfix"></div>
              </div> <!--end of col -->

              <div class="col-1">

								<input  type="checkbox"  name="is_call_type_other_comments_modified" id="is_call_type_other_comments_modified"   value="1" <?=set_checkbox('is_call_type_other_comments_modified',1, get_is_field_modified($call_plus_form, 'call_type_other_comments', false))?>/>

							</div>

            </div> <!--end of row -->



      </div> <!-- end of  col 12-->
    </div> <!-- end of row -->



  </div> <!-- end of card body -->
</div>
