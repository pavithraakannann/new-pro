<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            padding: 0;
            margin: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        table,
        th,
        tr {
            border: none;
            padding: none;
            margin: none;
        }

        .header {
            background-color: red;
            padding: 40px;
            font-size: 50px;
            font-weight: bold;
            color: white;
        }

        .w-100 {
            width: 100%;
        }

        .pt-2 {
            padding-top: 12px;
        }

        .mt-2 {
            margin-top: 12px;
        }

        .heading {
            font-size: 18px;
            font-weight: bold;
        }

        .text-top {
            vertical-align: top;
        }

        .price {
            font-size: 30px;
            font-weight: bold;
        }

        .border-right {
            border-right: 1px solid #efefef;
        }

        .ps-3 {
            padding-left: 30px;
        }

        .text-orange {
            color: red;
        }

        .text-end {
            text-align: end;
        }

        .pcell {
            padding-top: 12px !important;
            padding-bottom: 12px !important;
            border-bottom: 1px solid #efefef !important;
        }

        .container {
            padding: 0 50px;
        }

        .pe-2 {
            padding-right: 1rem;
        }
    </style>
</head>

<body>

    <table class="w-100">
        <tbody>
            <tr>
                <td class="header">Skymatrimony INVOICE</td>
            </tr>

        </tbody>
    </table>

    <div class="container">
        <table cellspacing="0" cellpadding="5" class="w-100" style="padding-top: 30px; border-bottom: 1px solid #efefef;">
            <tbody>
                <tr>
                    <td class="pt-2" colspan="3"><span class="heading">Company name </span> &nbsp; : &nbsp;<?= $directory->company_name ?></td>
                </tr>

                <tr style="margin-top: 10px;">
                    <td class="pt-2 border-right" style="width: 40%;">
                        <div>


                            <span class="heading">Billing Address </span> <br>
                            <div>
                                <?= $directory->address . ", " . $directory->postal_code . ", " . $directory->country ?>
                            </div>

                            <br>
                            <div class="mt-2">
                                <span class="heading">Mobile</span> &nbsp; : &nbsp; <?= $directory->phone_no ?>
                            </div>
                            <div class="mt-2">
                                <span class="heading">Email</span> &nbsp; : &nbsp; <?= $directory->email_id ?>
                            </div>

                        </div>
                    </td>
                    <td class="  text-top ps-3 border-right" style="width: 30%;">




                        <div>
                            <span class="heading ">Invoice Number</span> <br> &nbsp; <?= $invoice->invoice_id ?>
                        </div>
                        <div class="mt-2">
                            <span class="heading ">Date of Issue</span> <br> &nbsp; <?= $invoice->created_on ?>
                        </div>


                    </td>
                    <td class="pt-2 ps-3 text-top" style="width: 30%;">
                        <div class="pt-2">



                            <div class="mt-2">
                                <span class="heading ">Invoice Total </span> <br>

                                <span class="price">
                                    <span style="font-family: DejaVu Sans, sans-serif;">$</span> <?= $invoice->grand_total ?>
                                </span>
                            </div>


                        </div>
                    </td>

                </tr>

            </tbody>
        </table>

        <table class="w-100 " cellspacing="0" cellpadding="10" style="margin-top: 100px;">
            <thead>
                <tr>

                    <td><b class="text-orange">Product Name</b></td>
                    <td><b class="text-orange"></b></td>
                    <td class=" text-orange"><b>Price</b></td>
                    <td class=" text-orange"><b>Quantity</b></td>
                    <td class=" text-orange"><b>Amount</b></td>
                </tr>
            </thead>
            <tbody>


                <?php foreach ($products as &$product) : ?>
                    <tr>
                        <td colspan="2" > <?= $product->product ?> </td>
                        <td> $ <?= $product->cost ?></td>
                        <td>  <?= $product->quantity ?></td>
                        <td> $ <?= $product->sub_total ?></td>
                        <td> $ <?= $product->cost ?></td>
                    </tr>
                <?php endforeach; ?>





                <tr>
                    <td align="right" class="text-end pcell pe-2" colspan="4"><b>Sub-Total</b></td>
                    <td class="text-end pcell"><span style="font-family: DejaVu Sans, sans-serif;">$</span><?= $invoice->sub_total ?></td>
                </tr>
                <tr>
                    <td align="right" class="text-end pcell pe-2" colspan="4"><b>TAX ( 13% )</b></td>
                    <td class="text-end pcell"><span style="font-family: DejaVu Sans, sans-serif;">$</span><?= $invoice->tax_amount ?></td>
                </tr>




                <tr>
                    <td align="right" class="text-end pcell pe-2" colspan="4"><b>Grand Total</b></td>
                    <td class="text-end pcell"><span style="font-family: DejaVu Sans, sans-serif;">$</span><?= $invoice->grand_total ?>
                    </td>
                </tr>





            </tbody>
        </table>

        <table class="w-100" cellspacing="0" cellpadding="10" style=" margin-top: 120px;">
            <tbody>
                <tr>

                    <td></td>

                </tr>
                <tr>

                    <td align="right" cellpadding="10"><span style="margin-top:300px" class="heading">Stamp/Signature </span></td>
                </tr>
            </tbody>
        </table>
    </div>


    <footer>
        <table cellspacing="0" cellpadding="5" class="w-100" style=" margin-top: 60px;">
            <tbody>
                <tr>
                    <td class="header" style="text-align: center;margin-bottom: 0;"> <img width="250" src="https://skymatrimony.com/admin/assets/images/logo.png" alt="Footer Logo"></td>
                </tr>
            </tbody>
        </table>
    </footer>
</body>

</html>