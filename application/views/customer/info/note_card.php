<?php if (!empty($notes)): ?>
<div class="card border border-danger" >
          <div class="card-header"><?=$notes_card_label?></div>
          <div class="card-body table-responsive">
            <?php /* <h5 class="card-title">Card with header and footer</h5> */ ?>
            <table class="table table-borderless datatable">
              <thead>
                <tr>
                  <th scope="col">CVE Agent </th>
                  <th scope="col">Note Date </th>
                  <th scope="col">Original Note </th>
                  <th scope="col">Call Back Required </th>
                  <th scope="col">Welcome Call </th>
                  <th scope="col">Lapsed Call </th>
                  <th scope="col">Marketing Email </th>
                  <th scope="col">CloudTalk AI </th>
                  <th scope="col"> </th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($notes as $note):?>
                  <tr>
                    <td>
                      <img style="width:32px;" src="<?=get_profile_image_url($note->user_id)?>" />
                      <?= ucwords_null($note->first_name." ".$note->last_name)?></td>

                      <td><?=get_message_date_formatted_dmy_his(mysql_date_to_utc($note->created, '+0')) ?></td>
                    <td>
                      <?=strlen($note->text) > 0 ? substr($note->text, 0, 80)."..." : $note->text ?></td>
                    <td>
                      <?=$note->callback_required == VALUE_YES ? "Yes" : "No"?>
                    </td>


                    <td><?=$note->welcome_call == VALUE_YES ? "Yes" : "No"?></td>

                    <td><?=$note->lapsed_call == VALUE_YES ? "Yes" : "No"?></td>

                    <td><?=$note->marketing_call == VALUE_YES ? "Yes" : "No"?></td>

                    <td><?=$note->cloudtalk_call == VALUE_YES ? "Yes" : "No"?></td>

                    <td>
                      <a href="#" class="edit_note_btn" title="Edit" data-customer_id="<?=$customer->id?>"  data-note_id="<?=$note->id?>" id="edit_note_btn"><i  class="bi bi-pencil-square"></i></a>

                    </td>

                  </tr>
                <?php endforeach; ?>

              </tbody>
            </table>
        </div>
</div>
<?php endif; ?>
