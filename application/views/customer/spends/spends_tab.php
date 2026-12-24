<section class="section ">
      <div class="row">
          <?=$date_filter ?>

      </div> <!--end of row-->


    </section>

    <section class="section dashboard">

      <div class="row">


        <div class="card">

                <div class="card-body">
                  <h5 class="card-title"><?=$spends_title?> </h5>
                  <?php if($total_spend <= 0): ?>
                    <?php show_info("No records found.") ?>
                  <?php else: ?>
                    <ul class="list-group">
                      <?php foreach ($assoc as $brand=>$spend): ?>
                          <?php if($spend > 0): ?>
                          <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?=$brand?></span>
                            <span ><?=number_format($spend,2)?></span>
                          </li>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>

                </div>

              </div>



    </section>
