<?php
/*
 * Created on April 09, 2024
 *
 * www.bispark.com
 *
 */
?>
<script >

	var email_rules = "<?= $this->config->item('unsubscribe_email_rules'); ?>";

</script>


<div class="container">
  <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">

      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

            <div class="d-flex justify-content-center py-4">
              <a href="https://cvelectronics.co.uk" class="logo d-flex align-items-center w-auto">
                <img src="<?=IMAGE_URL?>logo.png" alt="">
                <span class="d-none d-lg-block"><?=$this->config->item('application_name')?></span>
              </a>
            </div><!-- End Logo -->

            <div class="card mb-3">

              <div class="card-body">

                <div class="pt-4 pb-2">
                  <h5 class="card-title text-center pb-0 fs-4">Unsubscribe</h5>
                  <p class="text-center small">Enter  email id & security code. </p>
                </div>

                <?php show_errors($errors)?>


								<form action="<?=site_url('auth/unsubscribe/')?>" method="post" class="row g-3 needs-validation" accept-charset="utf-8" novalidate>

                  <div class="col-12">
                    <label for="email" class="form-label">Email:</label>
                    <div class="input-group has-validation">
                      <input type="email" name="email" class="form-control"  id ="email" value="<?=set_value('email')?>" required>
                      <div class="invalid-feedback">Please enter email to be unsubscribed.</div>

                    </div>

										<div class="row gy-2">
                      <div class="col-md-6">
                          <label for="captcha" class="form-label">Security Code:</label>
                        	<input type="text" name="captcha" id="captcha"  class="form-control"  required>
													<?=error_box("check_captcha", form_error('captcha')) ?>
                      </div>

                      <div class="col-md-6 ">
												<label for="captcha_img" class="form-label"></label>
												<div id="captcha_img" ><?php echo $captcha_html; ?></div>
												<?php /*
												<?=info_box("info_captcha", '<div >Type the security code as displayed in the image</div>') ?>

												<?=error_box("check_captcha", form_error('captcha')) ?>
												*/?>

                      </div>

                    </div> <!--end of row -->

										<div class="col-12">
                      <div class="col-12" >
												<?php /*
                        <p class="small mb-0 my-sm-4 info-label" >Once you request a reset password, an email with instructions and link to change the password are
												sent your email. Please remember to check spam folders if you did not receive the  mail.</p>
												*/ ?>
										  </div>

                    </div>

                  </div> <!-- end of card body -->



									<div class="col-12" align="center">
										<button type="submit" class="btn btn-primary">Submit</button>
										<a href="<?=site_url("/")?>" class="btn btn-outline-primary">Cancel</a>
									</div>

                </form>

              </div>
            </div>


          </div> <!--end of row -->
        </div> <!-- end of container inside -->
  </section>

</div> <!-- end of container outside -->


  <section class="section register  d-flex flex-column align-items-center justify-content-center py-4">
    <div class="credits">&copy; Copyright CV Electronics. All Rights Reserved</div>
  </section>
