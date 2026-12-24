<table class="table table-borderless datatable ">
  <thead>
    <tr style="border:1px solid #e9ecef;background: #e9ecef;">
      <th colspan="3">
        Closed Orders: <?=$order_closed_year?>
      </th>


    </tr>
    <tr>

      <th scope="col">

      </th>



      <th scope="col">
        Vehicle Registration Year
      </th>

      <th scope="col">
        Units Serviced
      </th>

      <th scope="col">
        Percentage
      </th>


    </tr>

  </thead>
  <tbody>
      <tr style="border:1px solid #e9ecef;background: #e9ecef;">
        <td>
        
        </td>
        <td>
          Highest Result: <?=$summary->highest_quantity_year?>
        </td>
        <td>
          Year Variance: <?=$summary->variance?>
        </td>
        <td>
          Significant Range ( >10% ): <?=@implode(", ", $summary->significant_range)?>
        </td>
    </tr>

    <?php foreach ($closed_year_records as $record):?>

      <tr>
        <td></td>
        <td><?=$record->reg_data_year?></td>
        <td><?=$record->year_total?></td>
        <td><?=$record->year_percentage?></td>
      </tr>


    <?php endforeach; ?>



  </tbody>
</table>
