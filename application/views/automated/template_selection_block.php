
<section class="section ">

        <div class="card ">
          <div class="card-body">
            <h5 class="card-title"></h5>

               <div class="row mb-3">
                   <label for="message_template_id" class="col-sm-3 col-form-label"><?= isset($message_type_id) ? get_message_type_id_label($message_type_id) : 'Email'  ?> Template</label>



                   <div class="col-8 col-sm-3 ">
				             <select name="message_template_id" id= "message_template_id"  class="form-select" aria-label="" >
											 	<option  value="" <?=!$selected_message_template_id? "selected" : ""?>></option>
                         <?php foreach (array_keys($category_template_assoc) as $category): ?>
                            <optgroup label="<?=$category?>">
                              <?php foreach ($category_template_assoc[$category] as $message_template): ?>
       				                     <option  value="<?=$message_template->id?>" <?=$selected_message_template_id == $message_template->id ? "selected" : ""?>><?=ucwords_null($message_template->name)?></option>
       				               <?php endforeach; ?>

                            </optgroup>
                         <?php endforeach; ?>

				             </select>
									 </div>

               </div>
               <?php if (get_is_admin()): ?>
                 <div class="row mb-3">
                     <label for="sender_id" class="col-sm-3 col-form-label">Sender</label>



                     <div class="col-8 col-sm-3 ">

                       <select name="sender_id" id= "sender_id"  class="form-select" aria-label="" >
                         <?php foreach ($users as $user): ?>
                           <option  value="<?=$user->id?>" <?=$selected_sender_id == $user->id ? "selected" : ""?>><?=ucwords_null($user->first_name. " ".$user->last_name)?></option>
                         <?php endforeach; ?>
                       </select>


  									 </div>

                 </div>
             <?php endif; ?>

          </div> <!-- end of card body -->
        </div> <!-- end of card -->


</section>

<script>
function init_template_selection_block () {
  $j('body').on('change', '#message_template_id', function (e) {
     var selected_message_template_id = this.value;
     $j("#selected_message_template_id").val(selected_message_template_id);
 });

 $j('body').on('change', '#sender_id', function (e) {
   var selected_sender_id = this.value;
   $j("#selected_sender_id").val(selected_sender_id);
});
}
</script>
