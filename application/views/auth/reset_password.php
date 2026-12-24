<?php
/*
 * Created on May 22, 2023
 *
 * www.bispark.com
 *
 */
?>
<script >

	var password_rules = "<?= $this->config->item('reset_password_rules'); ?>";
	var confirm_password_rules = "<?= $this->config->item('reset_confirm_password_rules'); ?>";

</script>

<div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">


              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Reset Password</h5>

                  </div>

										<?php echo form_open($this->uri->uri_string(), 'class="row g-3 needs-validation" novalidate'); ?>


                    <div class="col-12">
                      <label for="password" class="form-label">New Password: <span class="crm-required">*</span></label>
											<input type="password" name="password" id="password" class="form-control"  value="<?=set_value('password')?>"
										 	 onblur="crm.util.validate_input(this, 'password')"
										  />
										  <?=info_box("info_password", '') ?>
										  <div class="clearfix"></div>
										  <?=error_box("check_password", form_error('password')) ?>
										  <div class="clearfix"></div>
                    </div>

                    <div class="col-12">
                      <label for="confirm_password" class="form-label">Confirm New Password: <span class="crm-required">*</span></label>

											<input type="password" name="confirm_password" id="confirm_password" class="form-control"  value="<?=set_value('confirm_password')?>"
										 	 onblur="crm.util.validate_input(this, 'password',null, {password:$j('#password').val()})"
										  />
										  <?=info_box("info_confirm_password", '') ?>
										  <div class="clearfix"></div>
										  <?=error_box("check_confirm_password", form_error('confirm_password')) ?>
										  <div class="clearfix"></div>

                    </div>






                    <div class="col-12" align="center">
											<button type="submit" class="btn btn-primary">Submit</button>
											<a type="button"  href="<?=site_url("/")?>" class="btn btn-outline-primary">Cancel</a>
                    </div>

                  </form>

                </div>
              </div> <!-- end of card -->

              <div class="credits">
              </div>

            </div> <!-- end of col lg 4 -->
          </div> <!-- end of row -->
        </div> <!-- end of inner container -->

      </section>

    </div> <!-- end of outer container -->
