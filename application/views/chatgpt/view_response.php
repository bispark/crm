<div class="pagetitle "><h1>ChatGPT ~ Response</h1>
	<nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?=site_url('chatgpt')?>">ChatGPT ~ Query</a></li>
			<li class="breadcrumb-item active">Response</li>
		</ol>
	</nav>
</div>


    <?php show_flash_message()?>

		<section class="section dashboard mt-4">

			<div class="card mt-0">
				<div class="card-body">

					<p class="pt-5 pb-3">
						<span class="text-muted"><?=nl2br($chatgpt_query->chatgpt_prompt_direction_text)?> </span>
						<br>
						<br>
							<i class="bi bi-quote"></i>&nbsp;<?=nl2br($chatgpt_query->query)?>
					</p>
					 <p class=" alert alert-info  ">
					   <?=nl2br($chatgpt_query->response)?>
						 <a href="#"  data-chatgpt_query_id="<?=$chatgpt_query->id?>" class="copy_btn" >
								<i style=" margin-left:10px" class="bi bi-clipboard"></i>

							</a>
					 </p>

		 </div> <!-- end of card body -->
	 </div> <!-- end of card -->

	  </section>
