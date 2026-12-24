--
-- Database: utf8-unicode_ci `crm`
--

-- --------------------------------------------------------

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


-- --------------------------------------------------------
--drop table IF  EXISTS `core_product_spares_shipment_parts`;
--drop table IF  EXISTS `spares_shipment_parts`;
drop table IF  EXISTS `core_product_groups`;
drop table IF  EXISTS `core_products`;
drop table IF  EXISTS `service_type_ai_analysis`;
drop table IF  EXISTS `holidays`;
drop table IF  EXISTS `fleet_additions`;
drop table IF  EXISTS `private_files`;
drop table IF  EXISTS `service_type_summary`
drop table IF  EXISTS `part_analysis_summary`;
drop table IF  EXISTS `collection_request_stats`;
drop table IF  EXISTS `order_files`;
drop table IF  EXISTS `fleet_details`;
drop table IF  EXISTS `worksheet_cells`;
drop table IF  EXISTS `worksheet_columns`;
drop table IF  EXISTS `worksheets`;
drop table IF  EXISTS `catalog_templates`;
drop table IF  EXISTS `subcategory_urls`;
drop table IF  EXISTS `custom_fields`;
drop table IF  EXISTS `call_plus_forms`;
drop table IF  EXISTS `repair_requests`;
drop table IF  EXISTS `followup_requests`;
drop table IF  EXISTS `catalog_request_reasons`;
drop table IF  EXISTS `catalog_requests`;
drop table IF  EXISTS `internal_message_groups`;
drop table IF  EXISTS `internal_message_reads`;
drop table IF  EXISTS `internal_message_hides`;
drop table IF  EXISTS `internal_messages`;
drop table IF  EXISTS `linkly_stats`;
drop table IF  EXISTS `user_live_calls`;
drop table IF  EXISTS `live_calls`;
drop table IF  EXISTS `leadinfo_tag_urls`;
drop table IF  EXISTS `chatgpt_prompt_directions`;
drop table IF  EXISTS `chatgpt_prompt_templates`;
drop table IF  EXISTS `chatgpt_queries`;
drop table IF  EXISTS `message_contents`;
drop table IF  EXISTS `email_flow_templates`;
drop table IF  EXISTS `email_flows`;
drop table IF  EXISTS `catalog_flows`;
drop table IF  EXISTS `catalog_flow_templates`;
drop table IF  EXISTS `inprogress_time_slots`;
drop table IF  EXISTS `inprogress_engineer12_time_slots`;
drop table IF  EXISTS `availabilities`;
drop table IF  EXISTS `call_logs`;
drop table IF  EXISTS `insurance_quotes`;
drop table IF  EXISTS `short_urls`;
drop table IF  EXISTS `parts_summary`;
drop table IF  EXISTS `excluded_parts`;
drop table IF  EXISTS `vehicle_details`;
drop table IF  EXISTS `api_stats`;
drop table IF  EXISTS `spares_shipments`;
drop table IF  EXISTS `short_message_attachments`;
drop table IF  EXISTS `short_campaign_messages`;
drop table IF  EXISTS `customer_short_messages`;
drop table IF  EXISTS `enquiry_short_messages`;
drop table IF  EXISTS `contact_short_messages`;
drop table IF  EXISTS `short_messages`;
drop table IF  EXISTS `short_campaigns`;
drop table IF  EXISTS `customer_messages`;
drop table IF  EXISTS `enquiry_messages`;
drop table IF  EXISTS `campaign_messages`;
drop table IF  EXISTS `campaigns`;
drop table IF  EXISTS `tasks`;
drop table IF  EXISTS `missed_opportunities`;
drop table IF  EXISTS `import_logs`;
drop table IF  EXISTS `marketing_lead_notes`;
drop table IF  EXISTS `marketing_leads`;
drop table IF  EXISTS `vq_lead_notes`;
drop table IF  EXISTS `leadinfo_notes`;
drop table IF  EXISTS `leadinfo_page_views`;
drop table IF  EXISTS `enquiry_notes`;
drop table IF  EXISTS `enquiries`;
drop table IF  EXISTS `contacts`;
drop table IF  EXISTS `pickups`;
drop table IF  EXISTS `supplier_requests`;
drop table IF  EXISTS `suppliers`;
drop table IF  EXISTS `core_requests`;
drop table IF  EXISTS `customer_campaign_notes`;
drop table IF  EXISTS `email_blocks`;
drop table IF  EXISTS `session_pages`;
drop table IF  EXISTS `lead_sessions`;
drop table IF  EXISTS `lead_contacts`;
drop table IF  EXISTS `vq_leads`;
drop table IF  EXISTS `leadinfo_details`;
drop table IF  EXISTS `trackings`;
drop table IF  EXISTS `webhook_actions`;
drop table IF  EXISTS `notes`;
drop table IF  EXISTS `user_skills`;
drop table IF  EXISTS `users`;
drop table IF  EXISTS `shipments`;
drop table IF  EXISTS `fixably_notes`;
drop table IF  EXISTS `items`;
drop table IF  EXISTS `parts`;
drop table IF  EXISTS `invoices`;
drop table IF  EXISTS `orders`;
drop table IF  EXISTS `customers`;
drop table IF  EXISTS `products`;
drop table IF  EXISTS `platforms`;
drop table IF  EXISTS `part_group_vehicle_types`;
drop table IF  EXISTS `part_groups`;
drop table IF  EXISTS `callback_result_tags`;
drop table IF  EXISTS `message_templates`;
drop table IF  EXISTS `label_templates`;
drop table IF  EXISTS `linked_accounts`;
drop table IF  EXISTS `settings`;
drop table IF  EXISTS `unsubscriptions`;


-- --------------------------------------------------------
--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `password` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(64) COLLATE utf8_unicode_ci NOT NULL,

  `first_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `last_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `avatar` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `new_password_key` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `new_password_requested` datetime DEFAULT NULL,



  `is_active` tinyint(1)  NOT NULL DEFAULT '1',
  `allow_cloudtalk_popup` unsigned tinyint(1)  NOT NULL DEFAULT '2',
  `allow_call_plus` unsigned tinyint(1)  NOT NULL DEFAULT '2',
  `allow_im` unsigned tinyint(1)  NOT NULL DEFAULT '2',
  `allow_goods_inward` unsigned tinyint(1)  NOT NULL DEFAULT '2',
  `redirect_im_alert` unsigned tinyint(1)  NOT NULL DEFAULT '2',
  `role` tinyint(1) unsigned  NOT NULL DEFAULT '2',
  `team_id` tinyint(1) unsigned  NOT NULL DEFAULT '1',
  `availability_hours` decimal(10,2) unsigned  NOT NULL DEFAULT '8',
  `availability_days` varchar(64) COLLATE utf8_unicode_ci DEFAULT '1,2,3,4,5',
  `allowed_im_receiver_ids` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `last_ip` varchar(40) COLLATE utf8_unicode_ci NOT NULL,
  `last_login_ts` int(11) unsigned default 0,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `user_skills`
--

CREATE TABLE IF NOT EXISTS `user_skills` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `part_number_or_pattern` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `products`
--

CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `part_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `oem_part_numbers` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',
  `equivalent_part_numbers` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',
  `url` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `description` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT '',
  `category` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `subcategory` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `price`  decimal(10,2)  DEFAULT '0.0' ,
  `image` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `sequence` smallint  DEFAULT '1',
  `is_repair` tinyint(1)  NOT NULL DEFAULT '2',
  `is_exchange` tinyint(1)  NOT NULL DEFAULT '2',
  `is_new` tinyint(1)  NOT NULL DEFAULT '1',
  `is_recomended` tinyint(1)  NOT NULL DEFAULT '2',

  `services` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `additional_services` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `faults` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',
  `tags`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;





-- --------------------------------------------------------
--
-- Table structure for table `platforms`
--

CREATE TABLE IF NOT EXISTS `platforms` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `callback_result_tags`
--

CREATE TABLE IF NOT EXISTS `callback_result_tags` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;





-- --------------------------------------------------------
--
-- Table structure for table `customers`
--

CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) unsigned NOT NULL,
  `job_title` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `platform` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `account_manager` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `has_linkedin_profile` tinyint(1)  NOT NULL DEFAULT '2',
  `feedback_obtainer` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `feedback_date` datetime  DEFAULT '0000-00-00 00:00:00',

  `product_review` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `review_received_date` datetime  DEFAULT '0000-00-00 00:00:00',


  `account_review_ts` int(11) unsigned default 0,
  `welcome_call_ts` int(11) unsigned default 0,
  `next_contact_ts` int(11) unsigned default 0,

  `total_closed` mediumint unsigned  default 0,
  `total_spend` decimal(10,2)  DEFAULT '0.0' ,
  `delay_percent` decimal(10,2)  DEFAULT '0.0' ,
  `latest_order_closed_ts` int(11) unsigned default 0,
  `latest_note_ts` int(11) unsigned default 0,
  `performance_score` decimal(10,2)  DEFAULT '0.0' ,


  `account_review_completed` tinyint(1)  NOT NULL DEFAULT '2',
  `welcome_call_completed` tinyint(1)  NOT NULL DEFAULT '2',

  `last_performance_review_date` datetime DEFAULT '0000-00-00 00:00:00',
  `next_performance_review_date` datetime DEFAULT '0000-00-00 00:00:00',

  `first_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `last_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `phone2` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `billing_address1` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `billing_address2` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `billing_address3` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `billing_city` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `billing_state` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `billing_zip` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `billing_country` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `shipping_address1` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `shipping_address2` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `shipping_address3` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `shipping_city` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `shipping_state` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `shipping_zip` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `shipping_country` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',


  `customer_type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `lead` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `account_type` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',


  `welcome_box_sent` tinyint(1)  NOT NULL DEFAULT '2',
  `welcome_pack_sent` tinyint(1)  NOT NULL DEFAULT '2',


  `mercedes` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `volvo` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `daf` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `man` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `iveco` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `renault` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `scania` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',

  `account_ts` int(11) unsigned default 0,
  `api_ts` int(11) unsigned default 0,

  -- 2 = pending, 3 = processing ... --
  `welcome_email_status` tinyint(1)  NOT NULL DEFAULT '0',
  `welcome_email_ts` int(11) unsigned default 0,

  `welcome_mms_status` tinyint(1)  NOT NULL DEFAULT '0',
  `welcome_mms_ts` int(11) unsigned default 0,

  `welcome_stage_ts` int(11) unsigned default 0,
  `welcome_stage` tinyint(1)  NOT NULL DEFAULT '0',


  `lapsed_email_ts` int(11) unsigned default 0,
  `lapsed_stage_ts` int(11) unsigned default 0,
  -- lapsed stages - 1,2,3 --
  `lapsed_stage` tinyint(1)  NOT NULL DEFAULT '0',


  `last_email_flow_email_ts` int(11) unsigned default 0,
  -- `email_flow_id` int(11)  unsigned  DEFAULT '0',
  `email_flow_template_id` int(11)  unsigned  DEFAULT '0',
  `last_email_flow_template_id` int(11)  unsigned  DEFAULT '0',

  `email_flow_schedule_date` date  DEFAULT NULL,



  `last_catalog_flow_catalog_ts` int(11) unsigned default 0,
  `catalog_flow_template_id` int(11)  unsigned  DEFAULT '0',
  `last_catalog_flow_template_id` int(11)  unsigned  DEFAULT '0',

   `catalog_flow_schedule_date` date  DEFAULT NULL,



  `welcome_skip_till_next_order` tinyint(1) unsigned  NOT NULL DEFAULT '2',

  `skipped_ts` int(11) unsigned  DEFAULT '0',
  `auto_lapsed_skipped_ts` int(11) unsigned  DEFAULT '0',
  `auto_lapsed_catalog_skipped_ts` int(11) unsigned  DEFAULT '0',




  `exclude` tinyint(1)  NOT NULL DEFAULT '2',

  `email_reference_90` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',


  `created_user_id` int(11) unsigned DEFAULT '0',

  `fleet_update_ts` int(11) unsigned  DEFAULT '0',



  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) unsigned NOT NULL,
  `customer_id` int unsigned  NOT NULL,
  `status_id` smallint(1)  NOT NULL DEFAULT '0',
  `is_closed` tinyint(1)  NOT NULL DEFAULT '2',
  `is_draft` tinyint(1)  NOT NULL DEFAULT '2',
  `is_inside` tinyint(1)  NOT NULL DEFAULT '2',
  `order_ts` int(11) unsigned default 0,
  `inside_ts` int(11) unsigned default 0,
  `api_ts` int(11) unsigned default 0,
  `closed_ts` int(11) unsigned default 0,
  `total_price` decimal(10,2)  DEFAULT '0.0' ,
  `total_price0` decimal(10,2)  DEFAULT '0.0' ,
  `internal_reference` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `customer_reference` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `collection_arranged` tinyint(1) unsigned NOT NULL DEFAULT '2',

  `make` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `model` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `chassis_number` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `reg_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',


  `service_type` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',


  `engineer_id` int(11) unsigned  default 0,
  `engineer2_id` int(11) unsigned  default 0,
  `ordered_by_user_id` int(11) unsigned  default 0,



  `engineer_inprogress` tinyint(1)  NOT NULL DEFAULT '2',
  `engineer2_inprogress` tinyint(1)  NOT NULL DEFAULT '2',

  `job_completion_ts` int(11) unsigned default 0,
  `job_assigned_ts` int(11) unsigned default 0,
  `job_assigned2_ts` int(11) unsigned default 0,


  `queue_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `status_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',


  `warranty_reference_1` int(11) unsigned  default 0,
  `warranty_reference_2` int(11) unsigned  default 0,

  `latest_fixably_note_ts` int(11) unsigned default 0,


  `n_labels_generated` mediumint unsigned  default 0,

  `job_location` tinyint(1) unsigned  DEFAULT '1',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;





-- --------------------------------------------------------
--
-- Table structure for table `items`
--

CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) unsigned NOT NULL,
  `order_id` int unsigned  NOT NULL,
  `part_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `code` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `name` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `category` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `vehicle_type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `product_term` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `manufacturer` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `total_price` decimal(10,2)  DEFAULT '0.0' ,
  `total_price0` decimal(10,2)  DEFAULT '0.0' ,
  `quantity` mediumint unsigned  default 0,
  `exclude` tinyint(1)  NOT NULL DEFAULT '2',

  `product_created_ts` int(11) unsigned default 0,
  `is_on_website` tinyint(1)  unsigned DEFAULT '2',



  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `fixably_notes`
--

CREATE TABLE IF NOT EXISTS `fixably_notes` (
  `id` int(11) unsigned NOT NULL,
  `order_id` int unsigned  NOT NULL,
  `type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `text` varchar(2048) COLLATE utf8_unicode_ci DEFAULT '',
  -- created ts = api_ts --
  `api_ts` int(11) unsigned default 0,
  `is_public` tinyint(1)  unsigned DEFAULT '2',
  `created_by_user_id` int(11) unsigned default 0,

  PRIMARY KEY (`id`),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `parts`
--

CREATE TABLE IF NOT EXISTS `parts` (
  `id` int(11) unsigned NOT NULL,
  `part_number` varchar(32) COLLATE utf8_unicode_ci  NOT NULL,

  `master_part_number` varchar(32) COLLATE utf8_unicode_ci  DEFAULT '' ,
  `primary_group_id` int(11)  unsigned default 0,
  `secondary_group_id` int(11)  unsigned default 0,

  `api_ts` int(11) unsigned default 0,
  `code` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `name` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `vehicle_type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `product_term` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `category` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `manufacturer` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `product_created_ts` int(11) unsigned default 0,
  `is_on_website` tinyint(1)  unsigned DEFAULT '2',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `parts_summary`
--

CREATE TABLE IF NOT EXISTS `parts_summary` (
  `id` int(11) unsigned NOT NULL   AUTO_INCREMENT,
  `part_number` varchar(32) COLLATE utf8_unicode_ci  NOT NULL,
  `number_of_makes`  mediumint unsigned  default 0,
  `min_price0` decimal(10,2)  DEFAULT '0.0' ,
  `max_price0` decimal(10,2)  DEFAULT '0.0' ,
  `repair_time` decimal(10,2)  DEFAULT '0.0' ,
  `warranty_time` decimal(10,2)  DEFAULT '0.0' ,
  `never_use_default_time` tinyint(1)  unsigned DEFAULT '2',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;








-- --------------------------------------------------------
--
-- Table structure for table `shipments`
--

CREATE TABLE IF NOT EXISTS `shipments` (
  `id` int(11) unsigned NOT NULL,
  `order_id` int unsigned  NOT NULL,
  `tracking_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `sender_address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `sender_address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `sender_city`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `sender_state`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `sender_country`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `sender_zip` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',

  `recipient_address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `recipient_address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `recipient_city`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `recipient_state`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `recipient_country`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `recipient_zip` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',

  `is_label_uploaded` tinyint(1)  NOT NULL DEFAULT '2',
  `is_excluded` tinyint(1)  NOT NULL DEFAULT '2',

  `status` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `created_ts` int(11) unsigned default 0,

  PRIMARY KEY (`id`),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `invoices`
--

CREATE TABLE IF NOT EXISTS `invoices` (
  `id` int(11) unsigned NOT NULL,
  `order_id` int unsigned  NOT NULL,
  `api_ts` int(11) unsigned default 0,
  `paid_ts` int(11) unsigned default 0,

  `total_price` decimal(10,2)  DEFAULT '0.0' ,
  `total_price0` decimal(10,2)  DEFAULT '0.0' ,
  `total_paid` decimal(10,2)  DEFAULT '0.0' ,
  `total_paid0` decimal(10,2)  DEFAULT '0.0' ,
  `total_outstanding` decimal(10,2)  DEFAULT '0.0' ,
  `total_outstanding0` decimal(10,2)  DEFAULT '0.0' ,

  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;





-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE IF NOT EXISTS `settings` (
  `id` smallint unsigned  NOT NULL  AUTO_INCREMENT,
  `key` smallint  DEFAULT '0',
  `value` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',



  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE IF NOT EXISTS `notes` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `customer_id` int unsigned  NOT NULL,
  `callback_required` tinyint(1)  NOT NULL DEFAULT '2',
  `callback_completed` tinyint(1)  NOT NULL DEFAULT '2',
  `welcome_call` tinyint(1)  NOT NULL DEFAULT '2',
  `lapsed_call` tinyint(1)  NOT NULL DEFAULT '2',
  `marketing_call` tinyint(1)  NOT NULL DEFAULT '2',
  `cloudtalk_call` tinyint(1)  NOT NULL DEFAULT '2',

  `callback_result` tinyint(1)  NOT NULL DEFAULT '2',
  `welcome_call_result` tinyint(1)  NOT NULL DEFAULT '2',
  `lapsed_call_result` tinyint(1)  NOT NULL DEFAULT '2',
  `marketing_call_result` tinyint(1)  NOT NULL DEFAULT '2',
  `cloudtalk_call_result` tinyint(1)  NOT NULL DEFAULT '2',


  `text` varchar(2048) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `welcome_call_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `lapsed_call_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `marketing_call_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `cloudtalk_call_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  `callback_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `welcome_call_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `lapsed_call_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `marketing_call_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `cloudtalk_call_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `note_type` tinyint(1)  NOT NULL DEFAULT '0',


  `callback_result_ts` int(11) unsigned default 0,
  `welcome_call_ts` int(11) unsigned default 0,
  `lapsed_call_ts` int(11) unsigned default 0,
  `marketing_call_ts` int(11) unsigned default 0,
  `cloudtalk_call_ts` int(11) unsigned default 0,



  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------

--
-- Table structure for table `webhook_actions`
--

CREATE TABLE IF NOT EXISTS `webhook_actions` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `action_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `entity_type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `entity_id` int(11) unsigned NOT NULL,
  `order_id` int(11) unsigned default 0,



  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `message_templates`
--

CREATE TABLE IF NOT EXISTS `message_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `subject` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `content` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `category` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `reference` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `type_id` tinyint(1)  NOT NULL DEFAULT '1',
  `call_plus_type_id` tinyint(1)  NOT NULL DEFAULT '1',

  `vehicle_make_id` SMALLINT (5)  unsigned  DEFAULT '1',
  `context_id` SMALLINT (5)  unsigned  DEFAULT '1',
  `exclude` tinyint(1)  NOT NULL DEFAULT '2',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-------------------------------------------------------
--
-- Table structure for table `message_contents`
--

CREATE TABLE IF NOT EXISTS `message_contents` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `text` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `category` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-------------------------------------------------------
--
-- Table structure for table `chatgpt_prompt_directions`
--

CREATE TABLE IF NOT EXISTS `chatgpt_prompt_directions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `text` MEDIUMTEXT  CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-------------------------------------------------------
--
-- Table structure for table `chatgpt_queries`
--

CREATE TABLE IF NOT EXISTS `chatgpt_queries` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `chatgpt_prompt_direction_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `query` MEDIUMTEXT  CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `response` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `linked_accounts`
--

CREATE TABLE IF NOT EXISTS `linked_accounts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned  NOT NULL,
  `child_id` int unsigned  NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (parent_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (child_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `trackings`
--

CREATE TABLE IF NOT EXISTS `trackings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `tracking_number`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `tag`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',


  `api_ts` int(11) unsigned default 0,
  `estimated_delivery_ts` int(11) unsigned default 0,


  `signed_by`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `service`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `received_by`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `received_address`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `delivery_ts` int(11) unsigned default 0,

  `content_type`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `pod_url`  varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',




  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `vq_leads`
--

CREATE TABLE IF NOT EXISTS `vq_leads` (
  `id` int(11) unsigned NOT NULL,
  `company`  varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `city`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `state`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `country`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `industry`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `address`  varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `email`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `phone`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `size` mediumint unsigned  default 0,
  `api_ts` int(11) unsigned default 0,
  `page_count` int(11) unsigned default 0,
  `customer_id` int(11) unsigned default 0,
  `is_deleted` tinyint(1)  NOT NULL DEFAULT '2',

  `is_potential` tinyint(1)  NOT NULL DEFAULT '2',
  `potential_ts` int(11) unsigned default 0,
  `agent_action` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `has_linkedin_profile` tinyint(1)  NOT NULL DEFAULT '2',
  `contact_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `postcode` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `job_title` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `is_completed` tinyint(1)  NOT NULL DEFAULT '2',

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `lead_sessions`
--

CREATE TABLE IF NOT EXISTS `lead_sessions` (
  `id` int(11) unsigned NOT NULL,
  `vq_lead_id` int(11) unsigned NOT NULL,
  `api_ts`  int(11) unsigned default 0,
  `duration`  mediumint unsigned default 0,
  `source`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`),
  FOREIGN KEY (vq_lead_id) REFERENCES vq_leads(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `lead_contacts`
--

CREATE TABLE IF NOT EXISTS `lead_contacts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vq_lead_id` int(11) unsigned NOT NULL,
  `first_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `last_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `position` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `linkedin` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `twitter` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`),
  FOREIGN KEY (vq_lead_id) REFERENCES vq_leads(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `session_pages`
--

CREATE TABLE IF NOT EXISTS `session_pages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `lead_session_id` int(11) unsigned NOT NULL,
  `path`  varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `duration`  mediumint unsigned default 0,
  `is_reviewed` tinyint(1)  NOT NULL DEFAULT '2',

  PRIMARY KEY (`id`),
  FOREIGN KEY (lead_session_id) REFERENCES lead_sessions(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `email_blocks`
--

CREATE TABLE IF NOT EXISTS `email_blocks` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `url` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `alignment` varchar(16) COLLATE utf8_unicode_ci DEFAULT 'left',
  `image` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `image_width` SMALLINT (5)  unsigned NOT NULL DEFAULT '360',
  `fit_to_device_width` tinyint(1)  NOT NULL DEFAULT '2',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `customer_campaign_notes`
--

CREATE TABLE IF NOT EXISTS `customer_campaign_notes` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `customer_id` int(11) unsigned  NOT NULL,
  `campaign_id` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `note_id` int(11) unsigned  NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (note_id) REFERENCES notes(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `suppliers`
--

CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(64) COLLATE utf8_unicode_ci NOT NULL,

  `first_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `last_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  `note` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `core_requests`
--

CREATE TABLE IF NOT EXISTS `core_requests` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `customer_id` int unsigned  NOT NULL,
  `job_number` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `part_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `part_description` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `quantity` mediumint  NOT NULL DEFAULT '0',

  `note` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `file_name` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  `make` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `model` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `chassis_number` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',

  `subject` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `from_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `from_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `reply_to_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `reply_to_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',



  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `supplier_requests`
--


CREATE TABLE IF NOT EXISTS `supplier_requests` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `supplier_id` int unsigned  NOT NULL,
  `core_request_id` int unsigned  NOT NULL,

  `status_id` tinyint(1)  NOT NULL DEFAULT '1',
  `price` decimal(10,2)  DEFAULT '0.0' ,
  `tracking_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `courier` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  `content` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `error` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `attempts` tinyint(1)  NOT NULL DEFAULT '0',

  `to_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `to_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',


  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE,
  FOREIGN KEY (core_request_id) REFERENCES core_requests(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `enquiries`
--


CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `contact_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `country` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `address` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `postcode` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `job_title` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `industry` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `interest` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `message` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `agent_action` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `user_id` int(11) unsigned DEFAULT 0,
  `customer_id` int(11) unsigned default 0,
  `has_linkedin_profile` tinyint(1)  NOT NULL DEFAULT '2',
  `api_ts` int(11) unsigned default 0,
  `is_completed` tinyint(1)  NOT NULL DEFAULT '2',
  `lapsed_stage_ts` int(11) unsigned default 0,
  `skipped_ts` int(11) unsigned  DEFAULT '0',
  `vrm` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `email_reference_90` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  `lead` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',

  `data_source_id`  smallint unsigned DEFAULT '0',


  `exclude_from_lapsed` tinyint(1) unsigned  NOT NULL DEFAULT '2',
  `note` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',

  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------

--
-- Table structure for table `enquiry_notes`
--

CREATE TABLE IF NOT EXISTS `enquiry_notes` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `enquiry_id` int unsigned  NOT NULL,
  `callback_required` tinyint(1)  NOT NULL DEFAULT '2',
  `callback_completed` tinyint(1)  NOT NULL DEFAULT '2',
  `callback_result` tinyint(1)  NOT NULL DEFAULT '2',

  `text` varchar(2048) COLLATE utf8_unicode_ci DEFAULT '',

  `callback_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_ts` int(11) unsigned default 0,


  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (enquiry_id) REFERENCES enquiries(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `contacts`
--


CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `first_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `last_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `email` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  `address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `city` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `state` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `postcode` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `country` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',



  `can_delete` tinyint(1) unsigned DEFAULT '2',

  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------

--
-- Table structure for table `vq_lead_notes`
--

CREATE TABLE IF NOT EXISTS `vq_lead_notes` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `vq_lead_id` int unsigned  NOT NULL,
  `callback_required` tinyint(1)  NOT NULL DEFAULT '2',

  `callback_result` tinyint(1)  NOT NULL DEFAULT '2',

  `text` varchar(2048) COLLATE utf8_unicode_ci DEFAULT '',

  `callback_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_ts` int(11) unsigned default 0,


  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (vq_lead_id) REFERENCES vq_leads(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `marketing_leads`
--


CREATE TABLE IF NOT EXISTS `marketing_leads` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `contact_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `country` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `address` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `city` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `postcode` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `job_title` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `industry` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `campaign_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `vehicles` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `sites` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',

  `agent_action` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `customer_id` int(11) unsigned default 0,
  `has_linkedin_profile` tinyint(1)  NOT NULL DEFAULT '2',
  `is_completed` tinyint(1)  NOT NULL DEFAULT '2',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------

--
-- Table structure for table `marketing_lead_notes`
--

CREATE TABLE IF NOT EXISTS `marketing_lead_notes` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `marketing_lead_id` int unsigned  NOT NULL,
  `callback_required` tinyint(1)  NOT NULL DEFAULT '2',

  `callback_result` tinyint(1)  NOT NULL DEFAULT '2',

  `text` varchar(2048) COLLATE utf8_unicode_ci DEFAULT '',

  `callback_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_ts` int(11) unsigned default 0,


  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (marketing_lead_id) REFERENCES marketing_leads(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `leadinfo_details`
--

CREATE TABLE IF NOT EXISTS `leadinfo_details` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `company`  varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `description`  varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `comments`  varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `city`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `state`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `country`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `industry`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `address1`  varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `address2`  varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `tags`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  `email`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `phone`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `employee_count` mediumint unsigned  default 0,
  `employee_total` mediumint unsigned  default 0,
  `linkedin`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `twitter`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `instagram`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `facebook`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `website`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `leadinfo_link`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  `domain`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `vat_number`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `founding_year`  smallint(4) unsigned DEFAULT '0',
  `sales_volume` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  `api_ts` int(11) unsigned default 0,
  `api_id` int(11) unsigned default 0,
  `first_visit_ts` int(11) unsigned default 0,
  `last_visit_ts` int(11) unsigned default 0,

  `page_count` smallint(4) unsigned DEFAULT '0',
  `session_count` smallint(4) unsigned DEFAULT '0',
  `duration` int(11) unsigned default 0,

  `customer_id` int(11) unsigned default 0,


  `is_potential` tinyint(1)  NOT NULL DEFAULT '2',
  `potential_ts` int(11) unsigned default 0,
  `agent_action` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `contact_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `postcode` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `job_title` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `has_linkedin_profile` tinyint(1)  NOT NULL DEFAULT '2',
  `is_completed` tinyint(1)  NOT NULL DEFAULT '2',

  `catalog_note`  varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `leadinfo_page_views`
--

CREATE TABLE IF NOT EXISTS `leadinfo_page_views` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `leadinfo_details_id` int(11) unsigned NOT NULL,
  `url`  varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `referrer`  varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `page_title`  varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `duration`  mediumint unsigned default 0,
  `visit_ts` int(11) unsigned default 0,
  `is_reviewed` tinyint(1)  NOT NULL DEFAULT '2',

  PRIMARY KEY (`id`),
  FOREIGN KEY (leadinfo_details_id) REFERENCES leadinfo_details(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------

--
-- Table structure for table `leadinfo_notes`
--

CREATE TABLE IF NOT EXISTS `leadinfo_notes` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `leadinfo_details_id` int unsigned  NOT NULL,
  `callback_required` tinyint(1)  NOT NULL DEFAULT '2',

  `callback_result` tinyint(1)  NOT NULL DEFAULT '2',

  `text` varchar(2048) COLLATE utf8_unicode_ci DEFAULT '',

  `callback_result_text` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_tag` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `callback_result_ts` int(11) unsigned default 0,


  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (leadinfo_details_id) REFERENCES leadinfo_details(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;





-- --------------------------------------------------------

--
-- Table structure for table `import_logs`
--

CREATE TABLE IF NOT EXISTS `import_logs` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `file_name` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `status_id` tinyint(1)  NOT NULL DEFAULT '1',
  `error` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,

  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `missed_opportunities`
--

CREATE TABLE IF NOT EXISTS `missed_opportunities` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `part_description` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `fault` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `contact_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `vehicle` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `customer_id` int(11) unsigned default 0,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



---------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE IF NOT EXISTS `tasks` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int unsigned  NOT NULL,
  `assigner_id` int unsigned  NOT NULL,
  `status_id` tinyint(1)  NOT NULL DEFAULT '1',

  `title` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `description` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',

  `is_reviewed` tinyint(1)  NOT NULL DEFAULT '2',
  `review_note` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',



  `completed_ts` int(11) unsigned default 0,
  `review_ts` int(11) unsigned default 0,

  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (assigner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `campaigns`
--

CREATE TABLE IF NOT EXISTS `campaigns` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `message_template_id` int(11) unsigned  DEFAULT NULL,


  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `note` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `from_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `from_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `reply_to_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `reply_to_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  `schedule_hour` smallint(2) unsigned default 0,
  `schedule_date` date  DEFAULT NULL,

  `status_id` tinyint(1)  NOT NULL DEFAULT '2',
  `type_id` tinyint(1)  NOT NULL DEFAULT '1',

  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (message_template_id) REFERENCES message_templates(id) ON DELETE SET NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `campaign_messages`
--


CREATE TABLE IF NOT EXISTS `campaign_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `campaign_id` int (11) unsigned  NOT NULL,


  `status_id` tinyint(1)  NOT NULL DEFAULT '2',
  `open_count` smallint  DEFAULT '0',

  `subject` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `content` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `error` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `attempts` tinyint(1)  NOT NULL DEFAULT '0',

  `to_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `to_email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  `sent_ts` int(11) unsigned default 0,

  `attachment_location` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',


  `custom_key` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `custom_value` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',


  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (campaign_id) REFERENCES campaigns(id) ON DELETE CASCADE

) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `customer_messages`
--


CREATE TABLE IF NOT EXISTS `customer_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `customer_id` int (11) unsigned  NOT NULL,
  `message_id` int (11) unsigned  NOT NULL,


  PRIMARY KEY (`id`),
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (message_id) REFERENCES campaign_messages(id) ON DELETE CASCADE

) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `enquiry_messages`
--


CREATE TABLE IF NOT EXISTS `enquiry_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `enquiry_id` int (11) unsigned  NOT NULL,
  `message_id` int (11) unsigned  NOT NULL,


  PRIMARY KEY (`id`),
  FOREIGN KEY (enquiry_id) REFERENCES enquiries(id) ON DELETE CASCADE,
  FOREIGN KEY (message_id) REFERENCES campaign_messages(id) ON DELETE CASCADE

) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `vehicle_details`
--

CREATE TABLE IF NOT EXISTS `vehicle_details` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `vin` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `vrm` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `class` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `make` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `model` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `year` varchar(8) COLLATE utf8_unicode_ci DEFAULT '',

  `attempts` tinyint(1)  NOT NULL DEFAULT '0',

  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `linked_products`
--

CREATE TABLE IF NOT EXISTS `linked_products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned  NOT NULL,
  `child_id` int unsigned  NOT NULL,

  PRIMARY KEY (`id`),
  FOREIGN KEY (parent_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (child_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `excluded_parts`
--


CREATE TABLE IF NOT EXISTS `excluded_parts` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `part_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `api_stats`
--

CREATE TABLE IF NOT EXISTS `api_stats` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `date` date  DEFAULT NULL,
  `count` int(11) unsigned  DEFAULT 0,
  `type_id` tinyint(1)  NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `unsubscriptions`
--

CREATE TABLE IF NOT EXISTS `unsubscriptions` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `email` varchar(64) COLLATE utf8_unicode_ci NOT NULL,

  `other_name` varchar(128) COLLATE utf8_unicode_ci default '',
  `other_email` varchar(64) COLLATE utf8_unicode_ci default '',
  'subscription_resume_date' date  DEFAULT NULL,
  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `short_campaigns`
--

CREATE TABLE IF NOT EXISTS `short_campaigns` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `message_template_id` int(11) unsigned  DEFAULT NULL,


  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `note` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  `from_phone` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `from_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',


  `schedule_hour` smallint(2) unsigned default 0,
  `schedule_date` date  DEFAULT NULL,

  `status_id` tinyint(1)  NOT NULL DEFAULT '2',
  `type_id` tinyint(1)  NOT NULL DEFAULT '1',

  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (message_template_id) REFERENCES message_templates(id) ON DELETE SET NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `short_messages`
--


CREATE TABLE IF NOT EXISTS `short_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,

  'message_type_id' tinyint(1)  unsigned DEFAULT '1',

  `status_id` tinyint(1)  NOT NULL DEFAULT '2',

  `content` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `content_variables` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `error` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,

  ---`image_1` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  ---`image_2` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  ---`image_3` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `message_ts` int(11) unsigned default 0,

  `from_phone` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `to_phone` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `to_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `is_read` tinyint(1)  NOT NULL DEFAULT '1',

  `sid` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `api_ts` int(11) unsigned default 0,



  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `short_message_attachments`
--


CREATE TABLE IF NOT EXISTS `short_message_attachments` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `short_message_id` int (11) unsigned  NOT NULL,
  `file_name` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `content_type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `uploaded_order_id` int unsigned  default '0',


  PRIMARY KEY (`id`),
  FOREIGN KEY (short_message_id) REFERENCES short_messages(id) ON DELETE CASCADE

) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `customer_short_messages`
--


CREATE TABLE IF NOT EXISTS `customer_short_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `customer_id` int (11) unsigned  NOT NULL,
  `short_message_id` int (11) unsigned  NOT NULL,


  PRIMARY KEY (`id`),
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (short_message_id) REFERENCES short_messages(id) ON DELETE CASCADE

) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `enquiry_short_messages`
--


CREATE TABLE IF NOT EXISTS `enquiry_short_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `enquiry_id` int (11) unsigned  NOT NULL,
  `short_message_id` int (11) unsigned  NOT NULL,


  PRIMARY KEY (`id`),
  FOREIGN KEY (enquiry_id) REFERENCES enquiries(id) ON DELETE CASCADE,
  FOREIGN KEY (short_message_id) REFERENCES short_messages(id) ON DELETE CASCADE

) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `contact_short_messages`
--


CREATE TABLE IF NOT EXISTS `contact_short_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `contact_id` int (11) unsigned  NOT NULL,
  `short_message_id` int (11) unsigned  NOT NULL,


  PRIMARY KEY (`id`),
  FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE,
  FOREIGN KEY (short_message_id) REFERENCES short_messages(id) ON DELETE CASCADE

) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `short_campaign_messages`
--


CREATE TABLE IF NOT EXISTS `short_campaign_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `short_campaign_id` int (11) unsigned  NOT NULL,
  `short_message_id` int (11) unsigned  NOT NULL,


  PRIMARY KEY (`id`),
  FOREIGN KEY (short_campaign_id) REFERENCES short_campaigns(id) ON DELETE CASCADE,
  FOREIGN KEY (short_message_id) REFERENCES short_messages(id) ON DELETE CASCADE

) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `spares_shipments`
--

CREATE TABLE IF NOT EXISTS `spares_shipments` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `order_id` int unsigned  default '0',
  `tracking_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `collection_type_id` smallint(4) unsigned DEFAULT '197',
  `reference_date` date  DEFAULT NULL,
  `is_completed` tinyint(1)  NOT NULL DEFAULT '2',
  `is_royal_mail` tinyint(1)  NOT NULL DEFAULT '2',


  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `short_urls`
--

CREATE TABLE IF NOT EXISTS `short_urls` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `url` varchar(1000) COLLATE utf8_unicode_ci DEFAULT '',
  `open_count` int(11)  DEFAULT '0',


  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `call_logs`
--


CREATE TABLE IF NOT EXISTS `call_logs` (
  `id` int(11) unsigned NOT NULL,
  `user_id` int(11) unsigned  NOT NULL,

  `note_id` int(11) unsigned default 0,
  `customer_id` int(11) unsigned default 0,

  `api_ts` int(11) unsigned default 0,
  `contact_name` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `contact_phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `tags` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `summary` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  'type' varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `talking_time` smallint(5) unsigned default 0,
  `waiting_time` smallint(5) unsigned default 0,
  `wrapup_time` smallint(5) unsigned default 0,


  `is_deleted` tinyint(1)  NOT NULL DEFAULT '2',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `inprogress_time_slots`
--


CREATE TABLE IF NOT EXISTS `inprogress_time_slots` (
`id` int(11) unsigned NOT NULL  AUTO_INCREMENT,
`order_id` int unsigned  NOT NULL,


`start_ts` int(11) unsigned default 0,
`end_ts` int(11) unsigned default 0,

PRIMARY KEY (`id`),
FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


--------------------------------------------------------
--
-- Table structure for table `inprogress_engineer12_time_slots`
--


CREATE TABLE IF NOT EXISTS `inprogress_engineer12_time_slots` (
`id` int(11) unsigned NOT NULL  AUTO_INCREMENT,
`order_id` int unsigned  NOT NULL,

`engineer12_id` int(11) unsigned   NOT NULL,

`start_ts` int(11) unsigned default 0,
`end_ts` int(11) unsigned default 0,

PRIMARY KEY (`id`),
FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
FOREIGN KEY (engineer12_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `availabilities`
--


CREATE TABLE IF NOT EXISTS `availabilities` (
  `id` int(11) unsigned NOT NULL  AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `hours`  decimal(10,2)  DEFAULT '0.0' ,
  `date` date  DEFAULT NULL,
  `status_id` smallint(1) unsigned NOT NULL DEFAULT '1',
  `reason` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `email_flows`
--

CREATE TABLE IF NOT EXISTS `email_flows` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `description` varchar(126) COLLATE utf8_unicode_ci DEFAULT '',
  `is_default` tinyint(1)  NOT NULL DEFAULT '2',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `catalog_flows`
--

CREATE TABLE IF NOT EXISTS `catalog_flows` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `description` varchar(126) COLLATE utf8_unicode_ci DEFAULT '',
  `is_default` tinyint(1)  NOT NULL DEFAULT '2',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `email_flow_templates`
--

CREATE TABLE IF NOT EXISTS `email_flow_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `email_flow_id` int(11) unsigned NOT NULL,
  `message_template_id` int(11) unsigned NOT NULL,

  `priority` smallint  DEFAULT '1',

  PRIMARY KEY (`id`),
  FOREIGN KEY (email_flow_id) REFERENCES email_flows(id) ON DELETE CASCADE,
  FOREIGN KEY (message_template_id) REFERENCES message_templates(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `catalog_flow_templates`
--

CREATE TABLE IF NOT EXISTS `catalog_flow_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `catalog_flow_id` int(11) unsigned NOT NULL,
  `catalog_template_id` int(11) unsigned NOT NULL,

  `priority` smallint  DEFAULT '1',

  PRIMARY KEY (`id`),
  FOREIGN KEY (catalog_flow_id) REFERENCES catalog_flows(id) ON DELETE CASCADE,
  FOREIGN KEY (catalog_template_id) REFERENCES catalog_templates(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


- --------------------------------------------------------
--
-- Table structure for table `leadinfo_tag_urls`
--

CREATE TABLE IF NOT EXISTS `leadinfo_tag_urls` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `tag` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `url` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




- --------------------------------------------------------
--
-- Table structure for table `live_calls`
--

CREATE TABLE IF NOT EXISTS `live_calls` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `event` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `call_uuid` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `call_id` int(11) unsigned default 0,
  `agent_first_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `agent_last_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `agent_email` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',

  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `linkly_stats`
--


CREATE TABLE IF NOT EXISTS `linkly_stats` (
  `id` int(11) unsigned  NOT NULL,
  `name` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `clicks_today` int(11) unsigned  DEFAULT 0,
  `clicks_previous_day` int(11) unsigned  DEFAULT 0,
  `clicks_thirty_days` int(11) unsigned  DEFAULT 0,
  `clicks_total` int(11) unsigned  DEFAULT 0,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `internal_messages`
--


CREATE TABLE IF NOT EXISTS `internal_messages` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `to_user_id` int(11) unsigned  DEFAULT 0,
  `to_group_id` int(11) unsigned  DEFAULT 0,
  `reply_to_message_id` int(11) unsigned  DEFAULT 0,


  `content` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,


  `original_file_names` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',

  `sent_ts` int(11) unsigned default 0,

  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `internal_message_groups`
--


CREATE TABLE IF NOT EXISTS `internal_message_groups` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `admin_user_id` int(11) unsigned  NOT NULL,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `user_ids` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `is_active` tinyint(1)  NOT NULL DEFAULT '1',
  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  FOREIGN KEY (admin_user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `internal_message_reads`
--


CREATE TABLE IF NOT EXISTS `internal_message_reads` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `internal_message_id` int(11) unsigned  NOT NULL,
  `read_ts` int(11) unsigned  DEFAULT 0,

  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (internal_message_id) REFERENCES internal_messages(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `internal_message_hides`
--


CREATE TABLE IF NOT EXISTS `internal_message_hides` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `internal_message_id` int(11) unsigned  NOT NULL,

  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (internal_message_id) REFERENCES internal_messages(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `catalog_templates`
--

CREATE TABLE IF NOT EXISTS `catalog_templates` (
  `id` int(11) unsigned NOT NULL,
  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `vehicle_make_id` SMALLINT (5)  unsigned  DEFAULT '1',

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `catalog_requests`
--


CREATE TABLE IF NOT EXISTS `catalog_requests` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `customer_id` int(11) unsigned default 0,
  `enquiry_id` int(11) unsigned default 0,
  `marketing_lead_id` int(11) unsigned default 0,
  `contact_id` int(11) unsigned default 0,
  `name_prefix` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `first_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `last_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `city` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `state` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `postcode` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `country` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `template_id` int(11) unsigned default 0,
  `template_name` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `reason` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `internal_reference` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `is_first_class` tinyint(1) unsigned  NOT NULL DEFAULT '2',
  `use_stannp` tinyint(1) unsigned  NOT NULL DEFAULT '1',

  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `sent_ts` int(11) unsigned default 0,
  `status_id` tinyint(1)  NOT NULL DEFAULT '2',
  `campaign_type_id` tinyint(1)  NOT NULL DEFAULT '1',

  `error` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,

  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `catalog_request_reasons`
--

CREATE TABLE IF NOT EXISTS `catalog_request_reasons` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `part_groups`
--

CREATE TABLE IF NOT EXISTS `part_groups` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `type_id` tinyint(1)  NOT NULL DEFAULT '1',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `line_item_groups`
--
/*
CREATE TABLE IF NOT EXISTS `line_item_groups` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
*/

-- --------------------------------------------------------
--
-- Table structure for table `line_item_group_vehicle_types`
--

/*
CREATE TABLE IF NOT EXISTS `line_item_group_vehicle_types` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `line_item_group_id` int(11) unsigned NOT NULL,
  `vehicle_type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`),
  FOREIGN KEY (line_item_group_id) REFERENCES line_item_groups(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
*/


-- --------------------------------------------------------
--
-- Table structure for table `part_group_vehicle_types`
--

CREATE TABLE IF NOT EXISTS `part_group_vehicle_types` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `part_group_id` int(11) unsigned NOT NULL,
  `vehicle_type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`),
  FOREIGN KEY (part_group_id) REFERENCES part_groups(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `followup_requests`
--




CREATE TABLE IF NOT EXISTS `followup_requests` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned  NOT NULL,
  `part_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `engineer_id` int(11) unsigned  default 0,
  `reason` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `conclusion` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `call_plus_forms`
--

CREATE TABLE IF NOT EXISTS `call_plus_forms` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `user_id` int(11) unsigned  NOT NULL,
  `call_uuid` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `call_id` int(11) unsigned default 0,


  `contact_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `first_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `last_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `email` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `called_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `phone` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `phone2` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `company` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `city` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `state` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `postcode` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `country` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',


  `job_title` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `email_template_id` int(11) unsigned default 0,
  `review_email_template_id` int(11) unsigned default 0,
  `repair_email_template_id` int(11) unsigned default 0,
  `warranty_email_template_id` int(11) unsigned default 0,


  `short_message_template_id` int(11) unsigned default 0,

  `fleets` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,

  `customer_id` int(11) unsigned default 0,
  `enquiry_id` int(11) unsigned default 0,
  `is_new_customer` tinyint(1)  NOT NULL DEFAULT '1',
  `call_type_id` tinyint(1)  NOT NULL DEFAULT '1',

  `welcome_box_sent` tinyint(1)  NOT NULL DEFAULT '2',
  `welcome_pack_sent` tinyint(1)  NOT NULL DEFAULT '2',
  `customer_type` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `lead` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `account_type` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',



  `fields_modified` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `campaigns_reached` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',


  `note` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  `is_pending` tinyint(1)  NOT NULL DEFAULT '1',

  `call_type_other_comments` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  --`missed_opportunity_fault` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `missed_opportunity_part_description` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  --`missed_opportunity_vehicle` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `missed_opportunity_id` int(11) unsigned default 0,

  `reg_followup_message_template_id` int(11) unsigned default 0,
  `reg_followup_part_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `reg_followup_comments` varchar(126) COLLATE utf8_unicode_ci DEFAULT '',
  `reg_followup_all_products` tinyint(1) unsigned NOT NULL DEFAULT '2',
  `reg_followup_filter_make` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `reg_followup_filter_model` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `reg_followup_filter_year` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `reg_followup_search_text` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `reg_followup_action_id`  smallint(2) unsigned NOT NULL DEFAULT '12',





  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,



  PRIMARY KEY (`id`),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


- --------------------------------------------------------
--
-- Table structure for table `user_live_calls`
--

CREATE TABLE IF NOT EXISTS `user_live_calls` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `live_call_id` int(11) unsigned NOT NULL,
  `is_calling_notified` tinyint(1)  NOT NULL DEFAULT '2',
  `is_answering_notified` tinyint(1)  NOT NULL DEFAULT '2',


  PRIMARY KEY (`id`),
  FOREIGN KEY (live_call_id) REFERENCES live_calls(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;






-- --------------------------------------------------------
--
-- Table structure for table `custom_fields`
--

CREATE TABLE IF NOT EXISTS `custom_fields` (
  `id` smallint unsigned  NOT NULL  AUTO_INCREMENT,
  `name` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',
  `label` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',
  `value` MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,



  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `subcategory_urls`
--

CREATE TABLE IF NOT EXISTS `subcategory_urls` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `subcategory_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `url` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `label_templates`
--

CREATE TABLE IF NOT EXISTS `label_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `part_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `product_name` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',
  `qrcode_path` varchar(512) COLLATE utf8_unicode_ci DEFAULT '',


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `pickups`
--

CREATE TABLE IF NOT EXISTS `pickups` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `company`  varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `contact_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `city`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `postcode` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `state`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `country`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `phone`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `pickup_date`  date  DEFAULT NULL,
  `hr_earliest`   varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `hr_latest`  varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `min_earliest`   varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `min_latest`  varchar(16) COLLATE utf8_unicode_ci DEFAULT '',

  `n_packages` smallint  DEFAULT '1',
  `weight_kg` decimal(10,2) unsigned  NOT NULL DEFAULT '0',
  `order_id` int(11) unsigned default 0,
  `collection_reference`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `service_type_id` tinyint(1)  NOT NULL DEFAULT '2',
  `special_instruction`  varchar(512) COLLATE utf8_unicode_ci DEFAULT '',

  `prn`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `error`  varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',



  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `insurance_quotes`
--

CREATE TABLE IF NOT EXISTS `insurance_quotes` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned  NOT NULL,
  `quote_id`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `tracking_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `origin_address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `origin_address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `origin_city`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `origin_state`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `origin_country`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `origin_postcode` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',

  `destination_address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `destination_address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `destination_city`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `destination_state`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `destination_country`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `destination_postcode` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',

  `shipper_address1` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `shipper_address2` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `shipper_city`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `shipper_state`  varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `shipper_country`  varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `shipper_postcode` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',

  `shipper_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `consignee_name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `bill_of_landing_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `reference_id` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `insured_value_gbp` decimal(10,2) unsigned  NOT NULL DEFAULT '0',
  `premium_amount` decimal(10,2) unsigned  NOT NULL DEFAULT '0',
  `gross_premium_amount` decimal(10,2) unsigned  NOT NULL DEFAULT '0',
  `tax` decimal(10,2) unsigned  NOT NULL DEFAULT '0',

  `quote_start_ts` int(11) unsigned default 0,
  `quote_end_ts` int(11) unsigned default 0,


  `shipped_ts` int(11) unsigned default 0,
  `status_id` smallint(1)  NOT NULL DEFAULT '1',

  `created_ts` int(11) unsigned default 0,

  `created` datetime  NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `repair_requests`
--


CREATE TABLE IF NOT EXISTS `repair_requests` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `order_id` int(11) unsigned  NOT NULL,
  `user_id` int(11) unsigned  NOT NULL,

  `uid` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',



  `status_id` tinyint(1)  NOT NULL DEFAULT '2',
  `form_type_id` tinyint(1)  NOT NULL DEFAULT '1',

  `insurance_type_id` tinyint(1)  NOT NULL DEFAULT '1',

  `campaign_message_id` int(11) unsigned default 0,

  `t_c_accepted` tinyint(1)  NOT NULL DEFAULT '2',
  `t_c_accept_ts` int(11) unsigned default 0,

  `ups_label_downloaded` tinyint(1)  NOT NULL DEFAULT '2',
  `ups_label_download_ts` int(11) unsigned default 0,

  `ups_label_mail_scheduled` tinyint(1)  NOT NULL DEFAULT '2',

  `completed_form_uploaded` tinyint(1)  NOT NULL DEFAULT '2',

  `is_form_already_completed` tinyint(1)  NOT NULL DEFAULT '2',

  `preferred_email` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `fleet_details`
--


CREATE TABLE IF NOT EXISTS `fleet_details` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `fleet_number` int(11) unsigned  NOT NULL,

  `specification` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `reg_number` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `make` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `year` varchar(8) COLLATE utf8_unicode_ci DEFAULT '',
  `haulier` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `livery` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',


  `approach` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `approach_date` date  DEFAULT NULL,
  `has_linkedin_profile` tinyint(1)  NOT NULL DEFAULT '2',

  `customer_id` int(11) unsigned default 0,


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `worksheets`
--


CREATE TABLE IF NOT EXISTS `worksheets` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------
--
-- Table structure for table `worksheet_columns`
--


CREATE TABLE IF NOT EXISTS `worksheet_columns` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `worksheet_id` int(11) unsigned  NOT NULL,
  `title` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',
  `sequence` smallint(3) unsigned  NOT NULL default '0',

  PRIMARY KEY (`id`),
  FOREIGN KEY (worksheet_id) REFERENCES worksheets(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `worksheet_cells`
--


CREATE TABLE IF NOT EXISTS `worksheet_cells` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `worksheet_column_id` int(11) unsigned  NOT NULL,
  `row_index` int(11) unsigned  NOT NULL,
  `value` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`),
  FOREIGN KEY (worksheet_column_id) REFERENCES worksheet_columns(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `collection_request_stats`
--


CREATE TABLE IF NOT EXISTS `collection_request_stats` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `part_analysis_summary`
--

CREATE TABLE IF NOT EXISTS `part_analysis_summary` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `time_period_id` tinyint(1)  NOT NULL DEFAULT '1',
  `master_part_number` varchar(32) COLLATE utf8_unicode_ci  DEFAULT '' ,
  `primary_group_id` int(11)  unsigned default 0,
  `secondary_group_id` int(11)  unsigned default 0,
  `part_group_name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',

  `repair_quantity` smallint  unsigned default 0,
  `ber_u_s_quantity` smallint  unsigned default 0,
  `outright_quantity` smallint  unsigned default 0,
  `new_quantity` smallint  unsigned default 0,
  `warranty_accepted_quantity` smallint  unsigned default 0,
  `warranty_rejected_quantity` smallint  unsigned default 0,
  `exchange_quantity` smallint  unsigned default 0,
  `total_quantity` smallint  unsigned default 0,

  `repair_quantity_prev` smallint  unsigned default 0,
  `ber_u_s_quantity_prev` smallint  unsigned default 0,
  `outright_quantity_prev` smallint  unsigned default 0,
  `new_quantity_prev` smallint  unsigned default 0,
  `warranty_accepted_quantity_prev` smallint  unsigned default 0,
  `warranty_rejected_quantity_prev` smallint  unsigned default 0,
  `exchange_quantity_prev` smallint  unsigned default 0,
  `total_quantity_prev` smallint  unsigned default 0,

  `warranty_accepted_timeframe`  smallint unsigned default '0',
  `warranty_rejected_timeframe`  smallint unsigned default '0',
  `warranty_accepted_timeframe_prev`  smallint unsigned default '0',
  `warranty_rejected_timeframe_prev`  smallint unsigned default '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;




-- --------------------------------------------------------
--
-- Table structure for table `core_product_groups`
--

CREATE TABLE IF NOT EXISTS `core_product_groups` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `description` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',

  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `core_products`
--

CREATE TABLE IF NOT EXISTS `core_products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `part_id` int(11) unsigned NOT NULL,
  `order_id` int unsigned  default '0',
  `core_product_group_id` int(11) unsigned NOT NULL,
  `purchase_condition_id` smallint  DEFAULT '1',
  `is_tested` tinyint(1)  NOT NULL DEFAULT '2',
  `note` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `location` varchar(32) COLLATE utf8_unicode_ci DEFAULT '',
  `is_completed` tinyint(1)  NOT NULL DEFAULT '2',
  `is_ber` tinyint(1)  NOT NULL DEFAULT '2',

  `spares_shipment_id` int(11) unsigned default 0,
  `is_temporary` tinyint(1)  NOT NULL DEFAULT '2',



  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (core_product_group_id) REFERENCES core_product_groups(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



/*
-- --------------------------------------------------------
--
-- Table structure for table `spares_shipment_parts`
--

CREATE TABLE IF NOT EXISTS `spares_shipment_parts` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `part_id` int(11) unsigned NOT NULL,
  `spares_shipment_id` int unsigned  default '0',
  `core_product_group_id` int(11) unsigned NOT NULL,
  `order_id` int unsigned  default '0',
  `purchase_condition_id` smallint  DEFAULT '1',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  FOREIGN KEY (part_id) REFERENCES parts(id) ON DELETE CASCADE,
  FOREIGN KEY (spares_shipment_id) REFERENCES spares_shipments(id) ON DELETE CASCADE,
  FOREIGN KEY (core_product_group_id) REFERENCES core_product_groups(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



-- --------------------------------------------------------
--
-- Table structure for table `core_product_spares_shipment_parts`
--

CREATE TABLE IF NOT EXISTS `core_product_spares_shipment_parts` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `core_product_id` int(11) unsigned NOT NULL,
  `spares_shipment_part_id` int unsigned   NOT NULL,


  PRIMARY KEY (`id`),
  FOREIGN KEY (spares_shipment_part_id) REFERENCES spares_shipment_parts(id) ON DELETE CASCADE,
  FOREIGN KEY (core_product_id) REFERENCES core_products(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

*/


-- --------------------------------------------------------
--
-- Table structure for table `order_files`
--


CREATE TABLE IF NOT EXISTS `order_files` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `file_name` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `format` varchar(16) COLLATE utf8_unicode_ci DEFAULT '',
  `order_id` int unsigned  NOT NULL,

  `upload_method` tinyint(1)  NOT NULL DEFAULT '1',

  `api_ts` int(11) unsigned default 0,
  PRIMARY KEY (`id`),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `private_files`
--


CREATE TABLE IF NOT EXISTS `private_files` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `file_name` varchar(256) COLLATE utf8_unicode_ci DEFAULT '',
  `file_data` MEDIUMBLOB  NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `fleet_additions`
--


CREATE TABLE IF NOT EXISTS `fleet_additions` (
  `id` int(11) unsigned  NOT NULL  AUTO_INCREMENT,
  `customer_id` int(11) unsigned NOT NULL,
  `call_uuid` varchar(128) COLLATE utf8_unicode_ci DEFAULT '',
  `item_id` int(11) unsigned DEFAULT '0',

  `user_id` int(11) unsigned DEFAULT '0',
  `added_vehicle_types` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '',
  `is_actioned` tinyint(1)  NOT NULL DEFAULT '2',


  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,


  PRIMARY KEY (`id`),
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;





-- --------------------------------------------------------
--
-- Table structure for table `service_type_summary`
--

CREATE TABLE IF NOT EXISTS `service_type_summary` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `service_type` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `part_group_id` int(11)  unsigned default 0,
  `year` smallint(4)  unsigned default 0,
  `m1_quantity` smallint(2)  unsigned default 0,
  `m2_quantity` smallint(2)  unsigned default 0,
  `m3_quantity` smallint(2)  unsigned default 0,
  `m4_quantity` smallint(2)  unsigned default 0,
  `m5_quantity` smallint(2)  unsigned default 0,
  `m6_quantity` smallint(2)  unsigned default 0,
  `m7_quantity` smallint(2)  unsigned default 0,
  `m8_quantity` smallint(2)  unsigned default 0,
  `m9_quantity` smallint(2)  unsigned default 0,
  `m10_quantity` smallint(2)  unsigned default 0,
  `m11_quantity` smallint(2)  unsigned default 0,
  `m12_quantity` smallint(2)  unsigned default 0,



  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-- --------------------------------------------------------
--
-- Table structure for table `service_type_ai_analysis`
--

CREATE TABLE IF NOT EXISTS `service_type_ai_analysis` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `service_type` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `year` smallint(4)  unsigned default 0,
  `csv` TEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `query` TEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `response` TEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  `part_group_type_id` tinyint(1)  NOT NULL DEFAULT '1',




  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


-------------------------------------------------------
--
-- Table structure for table `chatgpt_prompt_templates`
--

CREATE TABLE IF NOT EXISTS `chatgpt_prompt_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(64) COLLATE utf8_unicode_ci DEFAULT '',
  `content` MEDIUMTEXT  CHARACTER SET utf8 COLLATE utf8_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;


- --------------------------------------------------------
--
-- Table structure for table `holidays`
--


CREATE TABLE IF NOT EXISTS `holidays` (
  `date` date  DEFAULT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;






-- --------------------------------------------------------
--
-- Indexes
--

CREATE INDEX idx_product_part_number ON products (part_number);
CREATE INDEX idx_vehicle_details_vrm ON vehicle_details (vrm);
CREATE INDEX idx_tracking_number ON trackings (tracking_number);

CREATE INDEX idx_master_part_number_time_period_id ON part_analysis_summary (master_part_number, time_period_id);
CREATE INDEX idx_primary_group_d_time_period_id ON part_analysis_summary (primary_group_id, time_period_id);
CREATE INDEX idx_secondary_group_id_time_period_id ON part_analysis_summary (secondary_group_id, time_period_id);



CREATE INDEX idx_parts_part_number ON parts (part_number);
CREATE INDEX idx_items_part_number ON items (part_number);





ALTER TABLE `service_type_ai_analysis` ADD `part_group_type_id` tinyint(1)  NOT NULL   default '1';


/*
ALTER TABLE `parts` ADD `product_term` varchar(64) COLLATE utf8_unicode_ci DEFAULT '';
ALTER TABLE `parts` ADD `category` varchar(32) COLLATE utf8_unicode_ci DEFAULT '';
ALTER TABLE `parts` ADD `manufacturer` varchar(32) COLLATE utf8_unicode_ci DEFAULT '';

ALTER TABLE `parts` ADD `product_created_ts` int(11) unsigned  default '0';
ALTER TABLE `parts` ADD `is_on_website` tinyint(1) unsigned    default '2';

ALTER TABLE `notes` ADD `callback_completed` tinyint(1) unsigned    default '2';
ALTER TABLE `enquiry_notes` ADD `callback_completed` tinyint(1) unsigned    default '2';






ALTER TABLE `unsubscriptions` ADD `subscription_resume_date` date   default NULL;
ALTER TABLE `unsubscriptions` ADD `other_name` varchar(128) COLLATE utf8_unicode_ci DEFAULT '';
ALTER TABLE `unsubscriptions` ADD `other_email` varchar(64) COLLATE utf8_unicode_ci DEFAULT '';
ALTER TABLE `repair_requests` ADD `preferred_email` varchar(64) COLLATE utf8_unicode_ci DEFAULT '';

ALTER TABLE `users` ADD `team_id` tinyint(1) unsigned    default '1';




ALTER TABLE `users` ADD `allowed_im_receiver_ids` varchar(512) COLLATE utf8_unicode_ci DEFAULT '';
ALTER TABLE `orders` ADD `customer_reference` varchar(64) COLLATE utf8_unicode_ci DEFAULT '';



ALTER TABLE `fleet_additions` ADD `is_actioned` tinyint   NOT NULL default '2';
ALTER TABLE `enquiries` ADD `note` varchar(1024) COLLATE utf8_unicode_ci DEFAULT '';



ALTER TABLE `enquiries` ADD `data_source_id` smallint unsigned default '0';

ALTER TABLE `orders` ADD `ordered_by_user_id` int(11) unsigned  default '0';
ALTER TABLE `fixably_notes` ADD `created_by_user_id` int(11) unsigned  default '0';





*/
