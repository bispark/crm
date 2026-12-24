
<?php if(!empty($idle_engineers)): ?>
<div class="card info-card revenue-card shadow">
            <div class="card-body">
              <div class=" d-flex justify-content-between align-items-center">
                <h5 class="card-title">Engineers Available </h5>
              </div>




                <div class=" d-flex justify-content-left1 align-items-center1 flex-wrap">
                  <?php foreach ($idle_engineers as $arr): ?>
                    <?php $availability_url = site_url('admin/availability/index/'.$arr['engineer_id']);?>
                    <button type="button"  class="btn btn-light me-5 mt-2 border-dark" onclick="window.location.href='<?=$availability_url?>'">
                      <?php /*
                      <?=$arr['name']?> <span class="badge  bg-dark ms-3" style="--bs-bg-opacity: .5;"><?=$arr['since']?></span>
                      */ ?>

                      <?php /*
                      <?=$arr['name']?> <span class="badge  bg-dark ms-3" style="--bs-bg-opacity: .5;"><?=$arr['last_inprogress_duration']?></span>
                      */ ?>


                      <?=$arr['name']?> <span class="badge  bg-dark ms-3" style="--bs-bg-opacity: .5;"><?=$arr['last_paused_duration']?></span>

                    </button>
                  <?php endforeach; ?>


                </div>



              </div> <!--end of card body -->



</div> <!--end of card -->
<?php endif; ?>
