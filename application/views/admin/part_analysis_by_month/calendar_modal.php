<style>
.ui-datepicker {
  width: 100% !important;
}

.ui-datepicker th,
.ui-datepicker td {
    text-align: center !important;
}

/* Center the text inside the clickable day links */
.ui-datepicker td span,
.ui-datepicker td a {
    text-align: center !important;
    display: block; /* Ensures the text centers relative to the whole cell width */
}
/* Style for Sundays */
.holiday .ui-state-default {
    background-image: none !important;
    background-color: #ffb3b3 !important;
    color: #990000 !important;
}
.ui-state-active {
    background-image: none !important;
    background-color: #ffffff !important;
    color: #990000 !important;
}

.ui-datepicker .ui-datepicker-calendar .ui-state-highlight a,
.ui-datepicker .ui-datepicker-calendar .ui-state-active a {
    background: #ff5722 !important;
    color: #ffffff !important;
}

</style>


<div class="modal fade" id="calendar_modal" tabindex="-1" role="dialog" aria-labelledby="calendar" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" >Set Holidays</h5>
        <button type="button" class="btn-close reset_holidays_btn" data-bs-dismiss="modal" aria-label="Close">
        </button>
      </div>
      <div class="modal-body">
        <div id="datepicker"></div>
      </div>
      <div class="modal-footer">

        <button type="button" class="btn btn-primary" data-month = "<?=$filter_month?>" data-year = "<?=$filter_year?>" id="update_holidays_btn">Save</button>
        <button type="button" class="btn btn-default btn-secondary reset_holidays_btn" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>
