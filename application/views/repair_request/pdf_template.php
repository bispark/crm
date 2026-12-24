<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Request Form</title>
    <style>
        /* Optional internal CSS for general table styling on a web page */
        .letterhead-container {
            width: 100%;
            max-width: 600px; /* Common width for email templates */
            margin: 0 auto;
            border-collapse: collapse; /* Removes spacing between borders */
            font-family: Arial, sans-serif;
        }
        .header-row td {
            padding: 10px;
            vertical-align: top; /* Align content to the top of the cell */
        }
        .logo-cell {
            width: 150px; /* Fixed width for the logo column */
        }
        .company-info-cell {
            text-align: right;
        }
        .company-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333333;
            margin: 0;
        }
        .company-address {
            font-size: 0.9rem;
            color: #666666;
            margin: 0;
        }
        .content-area {
            padding: 20px 10px;
            border-top: 1px solid #dddddd; /* Separator line below header */
        }
    </style>
</head>
<body>

    <table class="letterhead-container" border="0" cellpadding="0" cellspacing="0">
        <tr class="header-row">
            <td class="logo-cell">
                <img src="<?=IMAGE_URL?>cve-logo-large.png" alt="CV Electronics Logo" width="360px" style="display: block; border: 0;">
            </td>
            <td class="company-info-cell">
                <p class="company-name">CV Electronics</p>
                <p class="company-address">01246 925500 <br>
                   sales@cvelectronics.co.uk | cvelectronics.co.uk</p>
            </td>
        </tr>

        <!-- Main Content Area -->
        <tr>
            <td colspan="2" class="content-area">
                <h1>Repair Request Form</h1>


            </td>
        </tr>
        <tr>
          <td>Contact Name </td> <td><?=$repair_request_values['contact_name']?></td>
        </tr>
        <tr>
          <td>Company </td> <td><?=$repair_request_values['company']?></td>
        </tr>
        <tr>
          <td>Address (Line 1) </td> <td><?=$repair_request_values['address1']?></td>
        </tr>
        <tr>
          <td>Address (Line 2) </td> <td><?=$repair_request_values['address2']?></td>
        </tr>
        <tr>
          <td>Postcode / Zip </td> <td><?=$repair_request_values['postcode']?></td>
        </tr>
        <tr>
          <td>County / State </td> <td><?=$repair_request_values['state']?></td>
        </tr>
        <tr>
          <td>Country </td> <td><?=$repair_request_values['country']?></td>
        </tr>
        <tr>
          <td>Contact Phone </td> <td><?=$repair_request_values['phone']?></td>
        </tr>
        <tr>
          <td>Email </td> <td><?=$repair_request_values['email']?></td>
        </tr>

        <tr>
          <td>Vehicle Make </td> <td><?=$repair_request_values['make']?></td>
        </tr>
        <tr>
          <td>Vehicle Model </td> <td><?=$repair_request_values['model']?></td>
        </tr>
        <tr>
          <td>Vehicle Reg Number </td> <td><?=$repair_request_values['reg_number']?></td>
        </tr>
        <tr>
          <td>Vehicle Chassis Number </td> <td><?=$repair_request_values['chassis_number']?></td>
        </tr>
        <tr>
          <td> Is Your Return Address Same as Collection Address?</td> <td><?=$repair_request_values['is_return_collection_address_same'] == VALUE_YES ? 'Yes' : ''?></td>
        </tr>
        <tr>
          <td>Is Your Billing Address Same as Collection Address? </td> <td><?=$repair_request_values['is_billing_collection_address_same'] == VALUE_YES ? 'Yes' : ''?></td>
        </tr>
        <tr>
          <td>Are Your Full Vehicle Diagnostics Printed & Attached?</td> <td><?=$repair_request_values['is_vehicle_diagnostices_attached'] == VALUE_YES ? 'Yes' : ''?></td>
        </tr>
        <tr>
          <td>Description of Item/s for Repair </td> <td><?=$repair_request_values['repair_description']?></td>
        </tr>
        <tr>
          <td>Description of Fault/s</td> <td><?=$repair_request_values['fault_description']?></td>
        </tr>
        <tr>
          <td>CVE Order Reference</td> <td><?=$repair_request_values['cve_order_reference']?></td>
        </tr>
        <tr>
          <td>Your Order Number</td> <td><?=$repair_request_values['customer_reference']?></td>
        </tr>

    </table>

</body>
</html>
