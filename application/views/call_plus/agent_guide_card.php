<div class="card info-card revenue-card shadow" >
  <div class="card-body"  >
    <?php /*
      <h5 class="card-title text-nowrap" >CV Key Selling Points</h5>

      <ul class="list-group">

        <li class="list-group-item list-group-item-info">Free Collection</li>
        <li class="list-group-item list-group-item-info">24 Month Warranty</li>
        <li class="list-group-item list-group-item-info">Plug & Play</li>
        <li class="list-group-item list-group-item-info">Save Time, Money & Environment </li>

      </ul>


      <h5 class="card-title text-nowrap" >Must Asks</h5>

      <ul class="list-group">

        <li class="list-group-item list-group-item-primary">Have you got a fault? Is it Intermittent / Permanent?</li>
        <li class="list-group-item list-group-item-primary">Reg. Number?, Year?, Vehicle?</li>
        <li class="list-group-item list-group-item-primary">Diagnostic?</li>
        <li class="list-group-item list-group-item-primary">Repair Form? </li>

      </ul>
      */ ?>
      <?php if($call_plus_instruction_1 && $call_plus_instruction_1->label): ?>
        <h5 class="card-title text-nowrap" ><?=$call_plus_instruction_1->label?></h5>
        <?=$call_plus_instruction_1->value?>
      <?php endif;?>
      <?php if($call_plus_instruction_2 && $call_plus_instruction_2->label): ?>
        <h5 class="card-title text-nowrap" ><?=$call_plus_instruction_2->label?></h5>
        <?=$call_plus_instruction_2->value?>
      <?php endif;?>
      <?php if($call_plus_instruction_3 && $call_plus_instruction_3->label): ?>
        <h5 class="card-title text-nowrap" ><?=$call_plus_instruction_3->label?></h5>
        <?=$call_plus_instruction_3->value?>
      <?php endif;?>


  </div> <!-- end of card body -->
</div>
