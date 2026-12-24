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
                  <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                  <p class="text-center small">Enter your <?=$this->config->item('application_name')?> credentials to login</p>
                </div>

                <?php show_errors($errors)?>
                <?php show_flash_message()?>

                <?php echo form_open(base_url('auth/login/'), 'class="row g-3 needs-validation" novalidate'); ?>


                  <div class="col-12">
                    <label for="email" class="form-label">User Id</label>
                    <div class="input-group has-validation">
                      <span class="input-group-text" id="inputGroupPrepend">@</span>
                      <input type="email" name="email" class="form-control"  id ="email" required>
                      <div class="invalid-feedback">Please enter your registered email.</div>
                    </div>
                  </div>

                  <div class="col-12">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id ="password" required>
                    <div class="invalid-feedback">Please enter your password!</div>
                  </div>

                  <div class="col-12">
                    <div class="col-12 forgot-password" >
                      <a href="<?=site_url('auth/forgot_password')?>">Forgot password?</a>
                    </div>
                    <div class="col-12" >
                      <p class="small mb-0 info-label">
                      </p>
                    </div>

                  </div>
                  <div class="col-12">
                    <button class="btn btn-primary w-100" type="submit">Login</button>
                  </div>

                </form>

              </div>
            </div>


          </div>
        </div>
      </div> <!-- end of container inside -->

  </section>
  <section class="section register  d-flex flex-column align-items-center justify-content-center py-4">
    <div class="credits">&copy; Copyright <a href="https://cvelectronics.co.uk/">CV Electronics</a>. All Rights Reserved</div>
  </section>


</div>
