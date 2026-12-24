

<div class="row mb-5">

<div class="col-sm-6">
  <div  style="width: 28rem;">
      <!-- Card Title with Icon -->
      <div class="d-flex align-items-center gap-5 mb-3">
        <i class="bi bi-clock text-success " style="font-size: 4rem;"></i>

          <?php echo form_open($this->uri->uri_string(), 'class="row g-3 needs-validation" novalidate'); ?>
            <h5 class="card-title text-success">Pause emails for 3 months</h5>
            <p class="card-text text-muted">
              Prefer a break instead of unsubscribing completely? We'll pause all marketing emails for 3 months and you can opt back in anytime.
            </p>

            <button type="submit" class="btn btn-success w-100"  id="pause_subscription" name="pause_subscription" value="pause_subscription" style="margin-top:120px;">PAUSE FOR 3 MONTHS <i class="bi bi-arrow-right ms-2"></i></button>
        </form>


      </div>
  </div>

</div> <!-- end of col -->

<div class="col-sm-6">
  <div  style="width: 28rem;">
      <!-- Card Title with Icon -->
      <div class="d-flex align-items-center gap-5 mb-3">
        <i class="bi bi-people-fill text-success" style="font-size: 4rem;"></i>

        <?php echo form_open($this->uri->uri_string(), 'class="row g-3 needs-validation" novalidate'); ?>

            <h5 class="card-title text-success">Know a better contact?</h5>
            <p class="card-text text-muted">
              If someone else in your business handles these updates, let us know and we'll keep them informed instead.
            </p>
            <div class="mb-1">
              <input type="text" class="form-control" id="other_name" name="other_name" placeholder="Name" required>
            </div>

            <div class="mb-1">
              <input type="email" class="form-control" id="other_email" name="other_email" placeholder="Email" required>
            </div>

            <button type="submit" class="btn btn-success w-100">SUBMIT CONTACT <i class="bi bi-arrow-right ms-2"></i></button>
            </form>


      </div>
  </div>

</div> <!-- end of col -->

<div class="d-flex align-items-center gap-3 mt-5">
  <i class="bx bxs-info-circle text-success fs-2" ></i>
  <div>
    <span class="card-text text-success">These options are completely optional</span>
    <br>
    <span class="card-text text-muted">
      Your unsubscribe request has already been processed and you will no longer receive marketing emails from CV Electronics Ltd.
    </span>
  </div>
</div>


</div> <!-- end of row -->
