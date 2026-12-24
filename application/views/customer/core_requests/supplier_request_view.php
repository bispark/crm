<div class="pagetitle"><h1>Supplier Request</div>

<?php show_errors($errors)?>

<section class="section">
      <div class="card">
      				<div class="card-header">
                <img style="width:32px;" src="<?=get_profile_image_url($core_request->user_id)?>" />
                <?= ucwords_null($core_request->from_name) ?> &nbsp;&lt;<?=$core_request->from_email?>&gt;
      					to <?php /*ucwords_null($message->to_name)*/?> &lt;<?=$supplier_request->to_email?>&gt;
                <p class="mt-2">
                  Reply To:
                  <?= ucwords_null($core_request->reply_to_name) ?> &nbsp;&lt;<?=$core_request->reply_to_email?>&gt;
                </p>

      				</div>
              <div class="card-header">
      					Date: <?=get_message_date_formatted_dmy_his(mysql_date_to_utc($supplier_request->modified, $this->config->item('MYSQL_TZ_OFFSET')))?>&nbsp; (<?=get_supplier_request_label($supplier_request->status_id)?>)
                <?php if ($supplier_request->status_id == Supplier_requests::DRAFT): ?>

                  <a class="btn btn-primary ms-5" href="<?=$send_href_url?>" role="button">Send</a>
                  <?php endif; ?>
              </div>


      				 <div class="card-header">
      					 Subject: <?=$core_request->subject?>
      				 </div>
      				 <div class="card-body text-wrap">
      					 <?=$supplier_request->content?>
      				 </div>
               <div class="card-footer">
                 <?php if ($core_request->file_name): ?>
                  Attachments: <br>
                  <a href="<?=site_url('auth/core_request_attachment/'.$core_request->id)?>"><?=$core_request->file_name?></a>
                <?php endif;?>

                <?php if($supplier_request->status_id == Supplier_requests::ERROR): ?>
                  Error:
                  <pre>
                    <?=$supplier_request->error ?>
                  </pre>
                <?php endif; ?>
              </div>

				</div>
</section>
