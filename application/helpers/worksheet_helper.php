<?php
/*
* Created on April 10, 2026
*
* Bispark Software Services
* www.bispark.com
*/

function worksheet_create_if_not_exist ($name) {
  	$ci = & get_instance();
    $ci->load->model('worksheets');

    $worksheet = $ci->worksheets->get_by_name($name);
    if (!is_null($worksheet)) {
      return $worksheet->id;
    }

    return $ci->worksheets->create(array('name' => $name));
}

function worksheet_add_or_update_column ($worksheet_id, $title, $sequence) {
  	$ci = & get_instance();
    $ci->load->model('worksheet_columns');

    $worksheet_column = $ci->worksheet_columns->get_by_worksheet_id_title($worksheet_id, $title);
    if (is_null($worksheet_column)) {
      return  $ci->worksheet_columns->create(array('worksheet_id' => $worksheet_id, 'title' => $title, "sequence"=>$sequence));
    }

    $ci->worksheet_columns->update($worksheet_column->id, array( "sequence"=>$sequence));
    return $worksheet_column->id;
}

function worksheet_add_or_update_cell ( $row_index, $worksheet_column_id, $value) {
  	$ci = & get_instance();
    $ci->load->model('worksheet_cells');

    $worksheet_cell = $ci->worksheet_cells->get_by_row_index_column_id($row_index, $worksheet_column_id);
    if (is_null($worksheet_cell)) {
      return $ci->worksheet_cells->create(array('worksheet_column_id' => $worksheet_column_id, "row_index"=>$row_index, 'value' => $value));
    }

    $ci->worksheet_cells->update($worksheet_cell->id, array('value' => $value));
    return $worksheet_cell->id;
}

function worksheet_save_data($worksheet_name, $data) {
  $ci = & get_instance();
  $ci->load->model('worksheets');
  $ci->load->model('worksheet_columns');
  if(!$worksheet_name) {
    throw new Exception("Worksheet name is required.");
  }
  if(empty($data)) {
      throw new Exception("No data found.");
  }

  $ci->worksheets->delete_by_name($worksheet_name);

	$worksheet_id = worksheet_create_if_not_exist($worksheet_name);


  //$attributes = get_object_vars($data[0]);

  $column_titles = array_keys($data[0]);
  $col_sequence = 1;
  $column_title_id_assoc = array();
  foreach ($column_titles as $column_title) {
    $column_title_id_assoc[$column_title]	= worksheet_add_or_update_column($worksheet_id, $column_title, $col_sequence);
    $col_sequence++;
  }




  $row_index = 1;
  foreach ($data as $row_object) {
    //skip first row, it is title row
  //  if($row_index > 0) {
      foreach ($row_object as $column_title => $value) {
        $worksheet_column_id = isset($column_title_id_assoc[$column_title])? $column_title_id_assoc[$column_title]: '';
        if(!$worksheet_column_id) {
          $worksheet_column_id =  $ci->worksheet_columns->get_by_worksheet_id_title($worksheet_id, $column_title);
        }

        worksheet_add_or_update_cell($row_index, $worksheet_column_id, $value);
      }
    //}

    $row_index++;
  }
}
