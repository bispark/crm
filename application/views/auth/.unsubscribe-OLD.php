<?php
/*
 * Created on February 14, 2024
 *
 * www.bispark.com
 *
 */
?>

<div class="container">
  <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-1">

      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-lg-8 col-md-12 d-flex flex-column align-items-center justify-content-center">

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

                </div>

                <?php show_errors($errors)?>
								<?php if(isset($message) && $message): ?>
									<?php show_info($message) ?>
								<?php endif;?>
								<p>
									For any queries please contact <a href="https://cvelectronics.co.uk/contact/" >CV Electronics.</a>
								</p>



              </div>
            </div>


          </div> <!--end of row -->
        </div> <!-- end of container inside -->
  </section>

</div> <!-- end of container outside -->


  <section class="section register  d-flex flex-column align-items-center justify-content-center py-4">
    <div class="credits">&copy; Copyright <a href="https://cvelectronics.co.uk" >CV Electronics</a>. All Rights Reserved</div>
  </section>
