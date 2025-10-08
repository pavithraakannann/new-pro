<?= $this->extend('layout/admin/main') ?>
<?= $this->section('head') ?>


<link rel="stylesheet" href="<?= base_url('frontend/assets/css/ck-content.css') ?>">
<style>
    .ck-editor__editable {
        min-height: 200px;
    }

    .ck-content p {
        color: black;
        font-size: 14px;
        font-weight: 400;
        line-height: 24px;
    }

    .create-directory {
        color: white;
        background: rgb(28 28 28 / var(--tw-text-opacity));
        border: rgb(28 28 28 / var(--tw-text-opacity));
    }

    .whitespace-wrap {
        white-space: normal;
    }

    .break-word {
        word-break: break-all;
    }


    table thead tr th,
    table tfoot tr th {
        color: #1c1c1ccc !important;
    }

    .view-order-log-btn {
        white-space: nowrap !important;
    }

    .view-pcomments-btn {
        white-space: nowrap !important;
    }

    .old-cc-box {
        width: 400px;
        white-space: pre-line;
    }

    .vertical-box {
        height: 50vh;
        overflow: scroll;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 gap-7">
    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
        <h2 class="text-lg font-semibold">View Directory</h2>
        <div class="flex gap-3">
            <a href="<?= base_url('admin/all-master/directory/dashboard') ?>" class="btn px-2 py-[5px] text-xs create-directory">Dashboard</a>
            <a href="<?= base_url('admin/all-master/directory/search') ?>" target="_blank" class="btn px-2 py-[5px] text-xs create-directory">Unknown Directory</a>
            <a href="<?= base_url('admin/all-master/directory') ?>" class="btn px-2 py-[5px] text-xs create-directory">Back</a>
        </div>
    </div>

    <div x-data="{activeTab:'profile'}" class="tabs flex flex-col">
        <div class="grid grid-cols-1 md:grid-cols-4 justify-between gap-4 items-center mb-5">
            <div class="tabs-list md:col-span-3 flex text-sm flex-nowrap overflow-auto">
                <!-- <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? ' btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2  font-normal">
                    Overview
                </button> -->
                <button @click="activeTab = 'profile'" :class="activeTab === 'profile' ? ' btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent font-semibold text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2  font-normal">
                    Profile
                </button>
                <button @click="activeTab = 'targets'" data-id="<?= $directory->id ?>" data-container="#order-log-container" :class="activeTab === 'targets' ? ' btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent font-semibold text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2  font-normal view-order-log-btn">
                    Comments
                </button>
                <button @click="activeTab = 'followup'" data-id="<?= $directory->id ?>" data-container="#follow-up-container" :class="activeTab === 'followup' ? ' btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent font-semibold text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2  font-normal view-order-log-btn" data-followup="true">
                    Follow up
                </button>
                <button @click="activeTab = 'design'" data-id="<?= $directory->id ?>" :class="activeTab === 'design' ? ' btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent font-semibold text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2  font-normal view-designer-log-btn">
                    Designer
                </button>
                <button @click="activeTab = 'budget'" :class="activeTab === 'budget' ? ' btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent font-semibold text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2  font-normal">
                    Settings
                </button>
                <button @click="activeTab = 'pcomments'" data-id="<?= $directory->id ?>" :class="activeTab === 'pcomments' ? 'btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent font-semibold text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2 my-1 font-normal view-pcomments-btn">
                    Payment comments
                </button>
                <button @click="activeTab = 'mail'" :class="activeTab === 'mail' ? 'btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent font-semibold text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2 my-1 font-normal">
                    Mail
                </button>
                <button @click="activeTab = 'invoice'" :class="activeTab === 'invoice' ? 'btn bg-black text-white  px-2 py-[5px] text-xs border-lightpurple-200  ' : 'border-transparent font-semibold text-black hover:text-black  hover:font-semibold'" class="border-b-2 mx-2 my-1 font-normal load-invoice" data-id="<?= $directory->id ?>">
                    Invoices
                </button>
                <!-- <button @click="activeTab = 'oldcomments'" data-id="<?= $directory->id ?>" :class="activeTab === 'oldcomments' ? 'border-black text-black dark:border-lightpurple-200 dark:text-lightpurple-200 font-semibold' : 'border-transparent text-black/80 hover:text-black dark:text-white/40 dark:hover:text-lightpurple-200 hover:font-semibold'" class="border-b-2 mx-2 my-1 font-normal view-order-log-btn" data-oldcomments="true">
                    Old Comments
                </button> -->

            </div>
            <div class="flex gap-2 justify-center md:justify-end flex-none items-center">
                <button class="flex items-center gap-1 py-1 px-2 text-black/80 hover:text-black dark:text-white/40 dark:hover:text-white transition-all duration-300 update-status-btn" data-id="<?= $directory->id ?>">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.5 3.5C8.5 3.22386 8.27614 3 8 3C7.72386 3 7.5 3.22386 7.5 3.5V7.5H3.5C3.22386 7.5 3 7.72386 3 8C3 8.27614 3.22386 8.5 3.5 8.5H7.5V12.5C7.5 12.7761 7.72386 13 8 13C8.27614 13 8.5 12.7761 8.5 12.5V8.5H12.5C12.7761 8.5 13 8.27614 13 8C13 7.72386 12.7761 7.5 12.5 7.5H8.5V3.5Z" fill="currentcolor"></path>
                    </svg>
                    <p>Add comments</p>
                </button>
            </div>

        </div>
        <div class="tab-content">
            <div x-show="activeTab === 'overview'" class="flex flex-col gap-7">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 ">
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Company Details</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/company-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>


                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class=" min-w-[150px]">Company Id</td>
                                    <td class="whitespace-wrap"> <?= $directory->company_id ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Company name</td>
                                    <td class="whitespace-wrap"><?= $directory->company_name ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Category Name</td>
                                    <td class="whitespace-wrap"><?= $Options['categories'][$directory->cat_id] ?? "" ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Sub Category</td>
                                    <td class="whitespace-wrap"><?= $directory->sub_cat_name == 'Others' ? '' : $directory->sub_cat_name ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Listing Type</td>
                                    <td class="whitespace-wrap"><?= $directory->listing_type ?></td>
                                </tr>


                            </tbody>
                        </table>

                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Customer Details</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/customer-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class=" min-w-[150px]">Customer name</td>
                                    <td><?= $directory->contact_person ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Number</td>
                                    <td><?= $directory->phone_no ?> <div class="btn py-1 px-3 text-xs"><?= $directory->phoneno_status ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Alter Customer</td>
                                    <td><?= $directory->alter_contact ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">SMS Number</td>
                                    <td><?= $directory->mobile_no ?> <div class="btn py-1 px-3 text-xs"><?= $directory->mobileno_status ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Extra Customer</td>
                                    <td> <?= $directory->alternumber ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Video Link</td>
                                    <td class="whitespace-wrap break-word"> <?= $directory->video_link ?> <div class="btn py-1 px-3 text-xs"><?= $directory->video_status ?></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Address Details</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/address-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>

                                <?php foreach ($addresses as $address): ?>
                                    <tr>
                                        <td class=" min-w-[150px] "><?= $address->type ?></td>
                                        <td class="whitespace-wrap break-word"><?= $address->address ?> <span class="btn py-1 px-3 text-xs"><?= $address->status ?></span> </td>
                                    </tr>
                                <?php endforeach; ?>
                                <!-- <tr>
                                    <td class=" min-w-[150px]"> Street</td>
                                    <td class=""><?= $directory->street ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]"> City</td>
                                    <td class=""><?= $directory->city ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]"> State</td>
                                    <td class=""><?= $directory->state ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]"> Postal code</td>
                                    <td class=""><?= $directory->postal_code ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Country</td>
                                    <td class=""><?= $directory->country ?></td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Email Setup</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/email-setup/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>

                                <?php foreach ($emails as $mail): ?>
                                    <tr>
                                        <td class=" min-w-[150px]"><?= $mail->type ?></td>
                                        <td class="whitespace-wrap break-word"><?= $mail->email ?> <span class="btn py-1 px-3 text-xs"><?= $mail->status ?></span> </td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">

                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Delivery Address</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/delivery-address/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class=" min-w-[150px]">Street</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->delivery_street ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">City</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->delivery_city ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Postal code</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->delivery_pcode ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">State</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->delivery_state ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Link Details</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/link-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class=" min-w-[150px]">Email Contact</td>
                                    <td><?= $directory->emailcontact ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Email id</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->email_id ?> <div class="btn py-1 px-3 text-xs"><?= $directory->email_id_status ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Alter Email Contact</td>
                                    <td><?= $directory->alter_contact ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Alter Email</td>
                                    <td><?= $directory->alter_email ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Website</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->website_url ?> <div class="btn py-1 px-3 text-xs"><?= $directory->website_status ? 'ON' : 'OFF' ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Thedi Website</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->skymatrimony_web_url ?> <div class="btn py-1 px-3 text-xs"><?= $directory->skymatrimony_web_status ? 'ON' : 'OFF' ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Ebook</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->ebook_url ?> <div class="btn py-1 px-3 text-xs"><?= $directory->ebook_url_status ? 'ON' : 'OFF' ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Email Des</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->email_describ ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Directory web status</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/directory-status/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class="min-w-[150px]">Directory Status</td>
                                    <td class="btn py-1 px-3 text-xs"><?= $directory->status == 1 ? 'ON' : 'OFF' ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Directory username</td>
                                    <td class=""><?= $directory->email_id ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Directory Password</td>
                                    <td class=""><?= $directory->password ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Directory login Status</td>
                                    <td class="btn py-1 px-3 text-xs"><?= $directory->status == 1 ? "Active" : 'Deactive' ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Last login</td>
                                    <td class=""> <?= $directory->posted_date ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Book AD Year</td>
                                    <td class=""><?= $directory->s_year ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Twilio</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/keywords/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class="min-w-[150px]">keyword1</td>
                                    <td><?= $directory->keyword1  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword2</td>
                                    <td><?= $directory->keyword2  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword3</td>
                                    <td><?= $directory->keyword3  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword4</td>
                                    <td><?= $directory->keyword4  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword5</td>
                                    <td><?= $directory->keyword5  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword6</td>
                                    <td><?= $directory->keyword6  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword7</td>
                                    <td><?= $directory->keyword7  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword8</td>
                                    <td><?= $directory->keyword8  ?></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">QR Code</h2>
                            <div>
                                <a aria-role="button" download href="<?= base_url("directory/qr-code/$directory->id.png") ?>" class="btn py-1 px-3 text-xs">Download</a>
                            </div>
                        </div>

                        <img src="<?= base_url("directory/qr-code/$directory->id.png") ?>" alt="" srcset="">

                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Directory Image (Logo)</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/logo-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <div class="flex flex-col gap-4 mb-4">
                            <div class="flex items-start gap-2 cursor-pointer group">
                                <img class=" flex-none rounded-lg w-full overflow-hidden object-cover" src="<?= base_url("uploads/directory-img/" . $directory->img) ?>" alt />

                            </div>

                        </div>


                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Ebook Image</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/ebook-image/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>

                        <div class="flex flex-col gap-4 mb-4">
                            <div class="flex items-start gap-2 cursor-pointer group">
                                <img class=" flex-none rounded-lg w-full overflow-hidden object-cover" src="<?= base_url("uploads/directory-img/" . $directory->book_img) ?>" alt />

                            </div>

                        </div>


                    </div>
                </div>

            </div>
            <div x-show="activeTab === 'profile'" class="flex flex-col gap-7">
                <div class="bg-lightwhite dark:bg-white/5 rounded-2xl p-6">
                    <div class="flex items-start justify-between gap-4 mb-[2px]">
                        <h2 class="text-lg font-semibold"><?= $directory->company_name ?></h2>
                        <img class="w-[42px] h-[42px] flex-none rounded-full overflow-hidden object-cover" src="<?= base_url("uploads/directory-img/" . $directory->img) ?>" alt />
                    </div>
                    <div class="flex items-end gap-4 justify-between">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 lg:gap-0 lg:flex lg:divide-x divide-[#000000]/10 dark:divide-white/10">

                            <div class="lg:pr-7">
                                <p class="mb-1">Category</p>
                                <p class="text-lg font-semibold"><?= $Options['categories'][$directory->cat_id] ?? "" ?></p>
                            </div>
                            <div class="lg:px-7">
                                <p class="mb-1">Sub Category</p>
                                <p class="text-lg font-semibold"><?= $directory->sub_cat_name ?></p>
                            </div>
                            <div class="lg:pl-7">
                                <p class="mb-1">List Sub Category</p>
                                <p class="text-lg font-semibold"><?= $directory->listing_type ?></p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
                    <div class="p-6 bg-lightwhite dark:bg-white/5 rounded-2xl">
                        <h2 class="text-sm font-semibold mb-4">Contact Details</h2>

                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        Contact name
                                    </td>
                                    <td class=""><?= $directory->contact_person ?></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        Email id
                                    </td>
                                    <td class=""><?= $directory->email_id ?> <br> <?= $directory->emailcontact ?> <br><?= $directory->alter_email ?></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        Contact number
                                    </td>
                                    <td class=""><?= $directory->phone_no ?> <br> <?= $directory->alter_contact ?></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        Company address
                                    </td>
                                    <td class="">
                                        <address><?= $directory->address ?>,<br>
                                            <?= $directory->city ?>,<?= $directory->state ?>,<?= $directory->street ?><br>
                                            <?= $directory->country ?> <?= $directory->postal_code ?>
                                        </address>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        Delivery address
                                    </td>
                                    <td class="">
                                        <address><br>
                                            <?= $directory->delivery_city ?>,<br><?= $directory->delivery_state ?><br><?= $directory->delivery_street ?><br>
                                            <?= $directory->delivery_pcode ?>
                                        </address>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        Company website
                                    </td>
                                    <td class=""><?= $directory->website_url ?></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        skymatrimony website
                                    </td>
                                    <td class=""><?= $directory->skymatrimony_web_url ?></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        Ebook website
                                    </td>
                                    <td class=""><?= $directory->ebook_url ?></td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap min-w-[150px]">
                                        Geo Coordinates
                                    </td>
                                    <td class="">[<?= $directory->lat ?? 0 ?>,<?= $directory->lon ?? 0 ?>]</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                    <div class="p-6 bg-lightwhite dark:bg-white/5 rounded-2xl">
                        <h2 class="text-sm font-semibold mb-4">Directory Image</h2>
                        <div class="flex flex-col gap-4 mb-4">
                            <div class="flex items-start gap-2 cursor-pointer group">
                                <img class=" flex-none rounded-lg w-full overflow-hidden object-cover" src="<?= base_url("uploads/directory-img/" . $directory->img) ?>" alt />

                            </div>

                        </div>
                        <h2 class="text-sm font-semibold mb-4">Ebook Image</h2>
                        <div class="flex flex-col gap-4 mb-4">
                            <div class="flex items-start gap-2 cursor-pointer group">
                                <img class=" flex-none rounded-lg w-full overflow-hidden object-cover" src="<?= base_url("uploads/directory-img/" . $directory->book_img) ?>" alt />

                            </div>

                        </div>

                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 ">
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Company Details</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/company-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>


                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class=" min-w-[150px]">Company Id</td>
                                    <td class="whitespace-wrap"> <?= $directory->company_id ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Company name</td>
                                    <td class="whitespace-wrap"><?= $directory->company_name ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Category Name</td>
                                    <td class="whitespace-wrap"><?= $Options['categories'][$directory->cat_id] ?? "" ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Sub Category</td>
                                    <td class="whitespace-wrap"><?= $directory->sub_cat_name == 'Others' ? '' : $directory->sub_cat_name ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Listing Type</td>
                                    <td class="whitespace-wrap"><?= $directory->listing_type ?></td>
                                </tr>


                            </tbody>
                        </table>

                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Customer Details</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/customer-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class=" min-w-[150px]">Customer name</td>
                                    <td><?= $directory->contact_person ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Number</td>
                                    <td><?= $directory->phone_no ?> <div class="btn py-1 px-3 text-xs"><?= $directory->phoneno_status ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Alter Customer</td>
                                    <td><?= $directory->alter_contact ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">SMS Number</td>
                                    <td><?= $directory->mobile_no ?> <div class="btn py-1 px-3 text-xs"><?= $directory->mobileno_status ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Extra Customer</td>
                                    <td> <?= $directory->alternumber ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Video Link</td>
                                    <td class="whitespace-wrap break-word"> <?= $directory->video_link ?> <div class="btn py-1 px-3 text-xs"><?= $directory->video_status ?></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Address Details</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/address-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>

                                <?php foreach ($addresses as $address): ?>
                                    <tr>
                                        <td class=" min-w-[150px] "><?= $address->type ?></td>
                                        <td class="whitespace-wrap break-word"><?= $address->address ?> <span class="btn py-1 px-3 text-xs"><?= $address->status ?></span> </td>
                                    </tr>
                                <?php endforeach; ?>
                                <!-- <tr>
                                    <td class=" min-w-[150px]"> Street</td>
                                    <td class=""><?= $directory->street ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]"> City</td>
                                    <td class=""><?= $directory->city ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]"> State</td>
                                    <td class=""><?= $directory->state ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]"> Postal code</td>
                                    <td class=""><?= $directory->postal_code ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Country</td>
                                    <td class=""><?= $directory->country ?></td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Email Setup</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/email-setup/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>

                                <?php foreach ($emails as $mail): ?>
                                    <tr>
                                        <td class=" min-w-[150px]"><?= $mail->type ?></td>
                                        <td class="whitespace-wrap break-word"><?= $mail->email ?> <span class="btn py-1 px-3 text-xs"><?= $mail->status ?></span> </td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">

                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Delivery Address</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/delivery-address/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class=" min-w-[150px]">Street</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->delivery_street ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">City</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->delivery_city ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Postal code</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->delivery_pcode ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">State</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->delivery_state ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Link Details</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/link-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class=" min-w-[150px]">Email Contact</td>
                                    <td><?= $directory->emailcontact ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Email id</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->email_id ?> <div class="btn py-1 px-3 text-xs"><?= $directory->email_id_status ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Alter Email Contact</td>
                                    <td><?= $directory->alter_contact ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Alter Email</td>
                                    <td><?= $directory->alter_email ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Website</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->website_url ?> <div class="btn py-1 px-3 text-xs"><?= $directory->website_status ? 'ON' : 'OFF' ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Thedi Website</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->skymatrimony_web_url ?> <div class="btn py-1 px-3 text-xs"><?= $directory->skymatrimony_web_status ? 'ON' : 'OFF' ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Ebook</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->ebook_url ?> <div class="btn py-1 px-3 text-xs"><?= $directory->ebook_url_status ? 'ON' : 'OFF' ?></td>
                                </tr>
                                <tr>
                                    <td class=" min-w-[150px]">Email Des</td>
                                    <td class="whitespace-wrap break-word"><?= $directory->email_describ ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Directory web status</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/directory-status/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class="min-w-[150px]">Directory Status</td>
                                    <td class="btn py-1 px-3 text-xs"><?= $directory->status == 1 ? 'ON' : 'OFF' ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Directory username</td>
                                    <td class=""><?= $directory->email_id ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Directory Password</td>
                                    <td class=""><?= $directory->password ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Directory login Status</td>
                                    <td class="btn py-1 px-3 text-xs"><?= $directory->status == 1 ? "Active" : 'Deactive' ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Last login</td>
                                    <td class=""> <?= $directory->posted_date ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">Book AD Year</td>
                                    <td class=""><?= $directory->s_year ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Twilio</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/keywords/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <table class="table-hover text-xs">

                            <tbody>
                                <tr>
                                    <td class="min-w-[150px]">keyword1</td>
                                    <td><?= $directory->keyword1  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword2</td>
                                    <td><?= $directory->keyword2  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword3</td>
                                    <td><?= $directory->keyword3  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword4</td>
                                    <td><?= $directory->keyword4  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword5</td>
                                    <td><?= $directory->keyword5  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword6</td>
                                    <td><?= $directory->keyword6  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword7</td>
                                    <td><?= $directory->keyword7  ?></td>
                                </tr>
                                <tr>
                                    <td class="min-w-[150px]">keyword8</td>
                                    <td><?= $directory->keyword8  ?></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">QR Code</h2>
                            <div>
                                <a aria-role="button" download href="<?= base_url("directory/qr-code/$directory->id.png") ?>" class="btn py-1 px-3 text-xs">Download</a>
                            </div>
                        </div>

                        <img src="<?= base_url("directory/qr-code/$directory->id.png") ?>" alt="" srcset="">

                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Directory Image (Logo)</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/logo-details/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>
                        <div class="flex flex-col gap-4 mb-4">
                            <div class="flex items-start gap-2 cursor-pointer group">
                                <img class=" flex-none rounded-lg w-full overflow-hidden object-cover" src="<?= base_url("uploads/directory-img/" . $directory->img) ?>" alt />

                            </div>

                        </div>


                    </div>
                    <div class="border bg-lightwhite dark:bg-white/5 dark:border-white/10 border-black/20 p-5 rounded-md">
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold mb-4">Ebook Image</h2>
                            <div>
                                <a aria-role="button" href="<?= base_url('admin/all-master/directory/edit/ebook-image/' . $directory->id) ?>" class="btn py-1 px-3 text-xs">Edit</a>
                            </div>
                        </div>

                        <div class="flex flex-col gap-4 mb-4">
                            <div class="flex items-start gap-2 cursor-pointer group">
                                <img class=" flex-none rounded-lg w-full overflow-hidden object-cover" src="<?= base_url("uploads/directory-img/" . $directory->book_img) ?>" alt />

                            </div>

                        </div>


                    </div>
                </div>

            </div>
            <div x-show="activeTab === 'targets'">

                <div class="flex justify-end mb-3 gap-3">

                    <button type="button" class="btn reload-fup" id="comment-reload-btn" data-container="#order-log-container" data-tab="comment" data-id="<?= $directory->id  ?>">Reload</button>

                </div>
                <div class=" mx-auto space-y-7 grid grid-cols-1  dark:bg-white/5 p-5 rounded-lg vertical-box">
                    <table class="table-hover ">
                        <thead>
                            <tr>
                                <th>Posted by</th>
                                <th>Reason</th>
                                <th>Message</th>
                                <th>Created On</th>
                            </tr>
                        </thead>
                        <tbody id="order-log-container">


                        </tbody>
                    </table>
                </div>
            </div>
            <div x-show="activeTab === 'followup'">

                <div class="flex justify-end mb-3 gap-3">

                    <button type="button" class="btn reload-fup" id="reload-fup-btn" data-container="#follow-up-container" data-tab="followup" data-id="<?= $directory->id  ?>">Reload</button>

                </div>
                <div class=" mx-auto space-y-7 grid grid-cols-1  dark:bg-white/5 p-5 rounded-lg vertical-box">
                    <table class="table-hover ">
                        <thead>
                            <tr>
                                <th>Posted by</th>
                                <th>Reason</th>
                                <th>Message</th>
                                <th>Reminder Date</th>
                            </tr>
                        </thead>
                        <tbody id="follow-up-container">


                        </tbody>
                    </table>
                </div>
            </div>
            <div x-show="activeTab === 'oldcomments'">
                <div class="flex justify-end mb-3 gap-3">
                    <button type="button" class="btn " data-id="<?= $directory->id  ?>">Reload</button>
                </div>

                <div class="mx-auto space-y-7 grid grid-cols-1 dark:bg-white/5 p-5 rounded-lg vertical-box vertical-box">
                    <table class="table-hover text-xs">
                        <thead>
                            <tr>
                                <th>Posted by</th>
                                <th>Message</th>
                                <th>Created On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($old_comments)): ?>
                                <?php foreach ($old_comments as $comment): ?>
                                    <tr>
                                        <td><?= esc($comment->updated_by) ?></td>
                                        <td class="old-cc-box"><?= esc($comment->comments) ?></td>
                                        <td><?= esc(date('d/m/Y', strtotime($comment->date))) ?></td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5">No old comments found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>


            <div x-show="activeTab === 'design'">
                <div class="flex justify-end mb-3 gap-3">

                    <button type="button" class="btn reload-dc" id="reload-dc">Reload</button>
                    <button type="button" class="btn" data-bs-toggle="modal" data-directory="<?= $directory->id ?>" data-bs-target="#designerlog-status-modal">Add a Designer comment</button>
                </div>
                <div class=" mx-auto space-y-7 grid grid-cols-1  dark:bg-white/5 p-5 rounded-lg">
                    <table class="table-hover ">
                        <thead>
                            <tr>
                                <th>Customer ID</th>
                                <th>Designer</th>
                                <th>Comment</th>
                                <th>Created On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="designer-log-container">


                        </tbody>
                    </table>
                </div>
            </div>
            <div x-show="activeTab === 'budget'">
                <form action="<?= base_url('admin/all-master/directory/change-status') ?>" data-reload="true" method="POST" class="grid grid-flow-row gap-7 fetch-form">
                    <input type="hidden" name="id" value="<?= $directory->id ?>">
                    <div class="relative rounded-lg px-5 py-4 w-full bg-white dark:bg-white/5 border border-black/20 dark:border-white/10">

                        <div class="flex items-center gap-6">
                            <div class="flex items-center">
                                <input id="address_status" type="checkbox" name="address_status" <?= $directory->address_status == "ON" ? 'checked' : '' ?> value="1" class="w-[18px] h-[18px] text-black bg-white border-black/20 dark:bg-black dark:border-white/20 rounded focus:ring-0 focus:outline-0 focus:outline-offset-0 focus:ring-offset-0">
                                <label for="address_status" class="ml-2">Address Visibility</label>
                            </div>
                        </div>

                    </div>
                    <div class="relative rounded-lg px-5 py-4 w-full bg-white dark:bg-white/5 border border-black/20 dark:border-white/10">

                        <div class="flex items-center gap-6">
                            <div class="flex flex items-center">
                                <input id="email" type="checkbox" name="email_status" <?= $directory->email_id_status == "ON" ? 'checked' : '' ?> value="1" class="w-[18px] h-[18px] text-black bg-white border-black/20 dark:bg-black dark:border-white/20 rounded focus:ring-0 focus:outline-0 focus:outline-offset-0 focus:ring-offset-0">
                                <label for="email" class="ml-2">Email Visibility</label>
                            </div>
                        </div>
                    </div>
                    <div class="relative rounded-lg px-5 py-4 w-full bg-white dark:bg-white/5 border border-black/20 dark:border-white/10">
                        <div class="flex items-center gap-6">
                            <div class="flex flex items-center">
                                <input id="phono" type="checkbox" name="phone_status" <?= $directory->phoneno_status == "ON" ? 'checked' : '' ?> value="1" class="w-[18px] h-[18px] text-black bg-white border-black/20 dark:bg-black dark:border-white/20 rounded focus:ring-0 focus:outline-0 focus:outline-offset-0 focus:ring-offset-0">
                                <label for="phono" class="ml-2">Phone Number Visibility</label>
                            </div>

                        </div>
                    </div>
                    <div class="relative rounded-lg px-5 py-4 w-full bg-white dark:bg-white/5 border border-black/20 dark:border-white/10">
                        <div class="flex items-center gap-6">
                            <div class="flex flex items-center">
                                <input id="websitestatus" type="checkbox" name="website_status" <?= $directory->website_status == "1" ? 'checked' : '' ?> value="1" class="w-[18px] h-[18px] text-black bg-white border-black/20 dark:bg-black dark:border-white/20 rounded focus:ring-0 focus:outline-0 focus:outline-offset-0 focus:ring-offset-0">
                                <label for="websitestatus" class="ml-2">Website Visibility</label>
                            </div>

                        </div>
                    </div>
                    <div class="msg-block">

                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>
            <div x-show="activeTab === 'pcomments'">
                <div class="flex justify-end mb-3 gap-3">
                    <button type="button" class="btn reload-pc" id="reload-pc">Reload</button>
                    <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#pcomments-status-modal">Add a payment comment</button>
                </div>
                <div class=" mx-auto space-y-7 grid grid-cols-1  dark:bg-white/5 p-5 rounded-lg">
                    <table class="table-hover text-xs">
                        <thead>
                            <tr>
                                <th>Customer ID</th>
                                <th>Updated By</th>
                                <th>Comment</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="pcomments-log-container">


                        </tbody>
                    </table>
                </div>
            </div>
            <div x-show="activeTab === 'mail'">
                <form action="<?= base_url('admin/all-master/directory/send-mail') ?>" method="post" class="fetch-form">
                    <div class="mb-4 border border-black/20 dark:border-white/10 rounded-lg">
                        <div class="py-2.5 px-4 border-b border-black/20 dark:border-white/10 flex flex-wrap items-center gap-y-3 gap-x-12">
                            <p class="text-black/50 dark:text-white/20">TO</p>
                            <div class="flex flex-wrap gap-2 flex-1">
                                <input type="text" class="form-input" name="to_address" value="<?= $directory->email_id ?>">
                            </div>
                        </div>
                        <div class="p-4 flex gap-4">
                            <p class="text-black/50 dark:text-white/20">Subject</p>
                            <input type="text" class="form-input flex-1" required autocomplete="off" name="subject">
                        </div>
                    </div>
                    <div class="border border-black/20 dark:border-white/10 rounded-lg">

                        <div class="relative">
                            <div class="bg-white dark:bg-black text-black dark:text-white rounded-lg sticky-top" id="document-editor__toolbar"></div>
                            <textarea name="message" class="form-input w-full" rows="16" id="editor"></textarea>
                        </div>


                        <div class="py-[18px] px-7 flex flex-wrap items-center justify-end gap-4">

                            <div class="flex gap-4">

                                <button class="btn flex items-center gap-2">Send</button>
                            </div>
                        </div>
                    </div>
                    <div class="msg-block">

                    </div>
                </form>
            </div>
            <div x-show="activeTab === 'invoice'">

                <div class="flex justify-end mb-4 gap-4">
                    <button class="btn    load-invoice" id="load-invoice" data-id="<?= $directory->id ?>">
                        Reload
                    </button>
                    <button class="btn text-black dark:text-black border bg-lightgreen-100 dark:bg-lightgreen-100 border-lightgreen-100 hover:bg-lightgreen-200 hover:text-black dark:hover:bg-transparent dark:hover:text-white create-invoice-btn" data-id="<?= $directory->id ?>">
                        Create an Invoice
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table-hover text-xs">
                        <thead>
                            <tr>
                                <th class="flex items-center">
                                    <label for="all" class="ml-4 block">Invoice ID</label>
                                </th>
                                <th>File </th>
                                <th>Grand Total</th>
                                <th>Created Time</th>

                            </tr>
                        </thead>
                        <tbody id="invoices_wrapper">


                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>


</div>
<!-- Add Log Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="update-status-modal" tabindex="-1" aria-labelledby="edit-modalLabel" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/20 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Add Comments <span id="order-id"> </span></h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("admin/all-master/directory/add-comment-log") ?>" data-trigger="#comment-reload-btn" id="add-log-form" method="post" data-reload="false" class="flex gap-3 flex-col fetch-form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-lg-4 control-label mb-2">Reason</label>
                        <?= form_dropdown('reason', $Options['reason'], '', ' class="form-select py-2.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;"'); ?>
                    </div>
                    <div class="form-group">
                        <label class="col-lg-4 control-label">Posted by</label>
                        <input name="postedby" required="" type="text" required placeholder="Posted by" class="form-input mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ">
                    </div>
                    <div class="relative ">
                        <textarea id="floating_filled" required name="comments" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/20 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/20 dark:focus:border-white/10 peer" placeholder=" "></textarea>
                        <label for="floating_filled" class="absolute text-sm text-black/80 dark:text-white/40 duration-300 transform -translate-y-2 scale-90 top-6 z-10 origin-[0] left-5 peer-focus:text-black/80 dark:peer-focus:text-white/40 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-90 peer-focus:-translate-y-2">
                            Comments
                        </label>
                    </div>

                    <div class="relative rounded-lg px-5 py-4 w-full bg-white dark:bg-white/5 border border-black/20 dark:border-white/10">
                        <div class="flex items-center gap-6">
                            <div class="flex flex items-center">
                                <input id="has_remainder" type="checkbox" name="has_remainder" value="1" class="w-[18px] h-[18px] text-black bg-white border-black/20 dark:bg-black dark:border-white/20 rounded focus:ring-0 focus:outline-0 focus:outline-offset-0 focus:ring-offset-0">
                                <label for="has_remainder" class="ml-2">Add Reminder</label>
                            </div>

                        </div>
                    </div>
                    <div class="relative reminderinput hidden">
                        <label for="remainder_date" class=" text-sm text-black/80 dark:text-white/40 duration-300 transform  left-5 peer-focus:text-black/80 dark:peer-focus:text-white/40  mb-2 ">
                            Reminder date
                        </label>
                        <input type="datetime-local" name="remainder_date" min="<?= date('Y-m-d') ?>" class="reminderinput relative rounded-lg px-5 py-4 w-full bg-white dark:bg-white/5 border border-black/20 dark:border-white/10">

                    </div>



                    <input type="hidden" name="id" id="form-order-id">
                    <div class="msg-block">

                    </div>

                    <div class="flex justify-end items-center mt-8 gap-4">
                        <button type="submit" class="btn">Save</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>
<!-- Add Designer Log Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="designerlog-status-modal" tabindex="-1" aria-labelledby="edit-modalLabel" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/20 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Add Designer comment <span class="order-id"> </span></h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("admin/all-master/directory/add-designer-comment") ?>" data-trigger="#reload-dc" data-closemodal="#designerlog-status-modal" method="post" data-reload="false" class="flex gap-3 flex-col fetch-form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-lg-4 control-label">Designer</label>
                        <input name="designer" required="" type="text" required placeholder="Designer name.. " class="form-input mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ">
                    </div>
                    <div class="relative ">
                        <textarea id="floating_filled" required name="comments" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/20 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/20 dark:focus:border-white/10 peer" placeholder=" "></textarea>
                        <label for="floating_filled" class="absolute text-sm text-black/80 dark:text-white/40 duration-300 transform -translate-y-2 scale-90 top-6 z-10 origin-[0] left-5 peer-focus:text-black/80 dark:peer-focus:text-white/40 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-90 peer-focus:-translate-y-2">
                            Comments
                        </label>
                    </div>






                    <input type="hidden" name="id" id="adc-id" value="<?= $directory->id ?>">
                    <div class="msg-block">

                    </div>

                    <div class="flex justify-end items-center mt-8 gap-4">
                        <button type="submit" class="btn">Save</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

<!-- Add Designer Log Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="pcomments-status-modal" tabindex="-1" aria-labelledby="edit-modalLabel" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/20 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Add payment comment <span class="order-id"> </span></h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("admin/all-master/directory/add-payment-comment") ?>" data-trigger="#reload-pc" method="post" data-reload="false" class="flex gap-3 flex-col fetch-form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-lg-4 control-label">Posted By</label>
                        <input name="posted_by" required="" type="text" required placeholder=" Name.. " class="form-input mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ">
                    </div>
                    <div class="relative ">
                        <textarea id="floating_filled" required name="comments" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/20 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/20 dark:focus:border-white/10 peer" placeholder=" "></textarea>
                        <label for="floating_filled" class="absolute text-sm text-black/80 dark:text-white/40 duration-300 transform -translate-y-2 scale-90 top-6 z-10 origin-[0] left-5 peer-focus:text-black/80 dark:peer-focus:text-white/40 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-90 peer-focus:-translate-y-2">
                            Comments
                        </label>
                    </div>






                    <input type="hidden" name="id" value="<?= $directory->id ?>">
                    <div class="msg-block">

                    </div>

                    <div class="flex justify-end items-center mt-8 gap-4">
                        <button type="submit" class="btn">Save</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

<!-- Edit Designer Log Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="designerlog-edit-modal" tabindex="-1" aria-labelledby="designerlog-edit-modal" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/20 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Edit Designer comment</h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white reload-dc" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("admin/all-master/directory/edit-designer-comment") ?>" data-closemodal="#designerlog-edit-modal" data-trigger="#reload-dc" data-resetinput="disable" method="post" data-reload="false" class="flex gap-3 flex-col fetch-form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="col-lg-4 control-label">Designer</label>
                        <input name="designer" id="edit-designer-name" required="" type="text" required placeholder="Designer name.. " class="form-input mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ">
                    </div>
                    <div class="relative ">
                        <textarea id="edit-designer-comments" required name="comments" rows="2" class="block rounded-lg px-5 pb-4 pt-[38px] w-full text-black dark:text-white bg-white dark:bg-white/5 border border-black/20 dark:border-white/10 appearance-none focus:outline-none focus:ring-0 focus:border-black/20 dark:focus:border-white/10 peer" placeholder=" "> </textarea>
                        <label class="absolute text-sm text-black/80 dark:text-white/40 duration-300 transform -translate-y-2 scale-90 top-6 z-10 origin-[0] left-5 peer-focus:text-black/80 dark:peer-focus:text-white/40 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-90 peer-focus:-translate-y-2">
                            Comments
                        </label>
                    </div>






                    <input type="hidden" name="id" id="edit-designer-id">
                    <div class="msg-block">

                    </div>

                    <div class="flex justify-end items-center mt-8 gap-4">
                        <button type="submit" class="btn">Save</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>


<!-- DELETE Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="designerlog-delete-modal" tabindex="-1" aria-labelledby="delete-modal" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-lg my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/10 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Delete Comment</h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("admin/all-master/directory/delete-designer-comment") ?>" method="post" data-closemodal="#designerlog-delete-modal" data-reload="false" data-trigger="#reload-dc" class="flex  flex-col fetch-form" enctype="multipart/form-data">
                    <div class="flex items-center rounded border border-lightyellow p-3 justify-center text-black dark:text-white">
                        <span class="pr-2">Are you sure do want to delete this ?</span>
                    </div>
                    <input type="hidden" name="id" id="delete-designer-id">
                    <div class="msg-block">

                    </div>

                    <div class="flex justify-end items-center mt-8 gap-4">
                        <button type="button" class="btn !bg-lightred !text-white" data-bs-dismiss="modal">Discard</button>
                        <button type="submit" class="btn">Delete</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

<!-- Create Invoice Modal -->
<div class="modal fade fixed inset-0 bg-black/60 dark:bg-white/10 z-[999] hidden overflow-y-auto" id="create-invoice-modal" tabindex="-1" aria-labelledby="create-modalLabel" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog flex items-center justify-center min-h-screen px-4">
        <div class="modal-content bg-white dark:bg-black relative shadow-3xl border-0 p-0 rounded-lg overflow-hidden w-full max-w-4xl my-8">
            <div class="modal-header flex bg-white dark:bg-black border-b border-black/20 dark:border-white/10 items-center justify-between px-5 py-3">
                <h5 class="font-semibold text-lg">Create Invoice <span class="order-id"> </span></h5>
                <button type="button" class="text-black/80 dark:text-white/40 hover:text-black dark:hover:text-white" data-bs-dismiss="modal">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                        <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5">
                <form action="<?= base_url("admin/all-master/directory/create-invoice") ?>" data-trigger="#load-invoice" data-closemodal="#create-invoice-modal" method="post" data-reload="false" class="flex gap-3 flex-col fetch-form" enctype="multipart/form-data" id="invoice-form">


                    <table class="table-hover text-xs text-xs px-4  mb-3">
                        <thead>
                            <tr>
                                <th class="py-2">Product</th>
                                <th class="py-2">Cost</th>
                                <th class="py-2">Quantity</th>
                                <th class="py-2">Action</th>

                            </tr>
                        </thead>
                        <tbody id="products_wrapper">
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4">&nbsp;</th>

                            </tr>
                            <tr>
                                <th colspan="2"></th>
                                <th>Subtotal</th>

                                <th id="invoice_subtotal">$0.00</th>
                            </tr>

                            <tr>
                                <th colspan="2"></th>
                                <th>TAX ( 13% ) </th>

                                <th id="invoice_tax">$0.00</th>
                            </tr>
                            <tr>
                                <th colspan="2"></th>
                                <th>Total</th>

                                <th id="invoice_total">$0.00</th>
                            </tr>
                        </tfoot>
                    </table>

                    <input type="hidden" name="id" id="form-invoice-id">
                    <div class="msg-block">

                    </div>
                    <div class="flex justify-between items-center mt-8 ">
                        <button type="button" class="btn py-1 px-3 text-[11.5px] add-product-input">Add a product</button>
                        <div class="flex justify-end gap-4">
                            <button type="button" class="btn !bg-lightred !text-white" data-bs-dismiss="modal">Discard</button>
                            <button type="submit" class="btn">Save</button>
                        </div>

                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('footer') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script>
    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
    $(document).ready(() => {
        const forms = {
            __init: () => {
                $('.fetch-form').submit(async function(e) {
                    try {
                        e.preventDefault();
                        $(this).children('.msg-block').html("");
                        console.log(this);
                        const url = $(this).attr('action');;
                        const formdata = new FormData(this);
                        const reload = $(this).data('reload');
                        const resetinput = $(this).data('resetinput');
                        const triggerEl = $(this).data('trigger');
                        const closemodal = $(this).data('closemodal');

                        const options = {
                            method: 'POST',
                            mode: 'cors',
                            cache: 'no-cache',
                            credentials: 'same-origin',
                            body: formdata,
                        }
                        const rawdata = await fetch(url, options);
                        let res = await rawdata.json();

                        if (res.status === "success") {
                            $(this).children('.msg-block').html(forms.html_success(res.msg));


                            if (triggerEl) {
                                $(triggerEl).trigger('click')
                            }

                            if (reload == true) {
                                await sleep(1000);
                                window.location.reload();
                            }
                            if (resetinput != 'disable') {

                                this.reset();
                                $(this).find("input,select,textarea").trigger('change');
                                $(this).find("input,textarea").val('').html('');
                            }


                            await sleep(1000)


                            setTimeout(() => {
                                $(this).children('.msg-block').html("");
                            }, 2000)

                            if (closemodal) {
                                bootstrap.Modal.getInstance(closemodal).hide()
                            }
                            updateStatus?.modal.hide();

                        } else if (res.status === "bad") {

                            if (typeof res.errors === "string") {
                                $(this).children('.msg-block').html(forms.html_error(res.errors));
                            } else {
                                let errors = Object.values(res.errors);
                                $(this).children('.msg-block').html(forms.html_error(errors.join("<br>")));
                            }

                        }
                    } catch (e) {
                        console.log(e);
                        return Promise.reject(new Error("fetch error"))
                    }

                })
                $(document).on("click", ".remove-parent", function() {
                    $(this).parent().remove();
                })
            },
            html_error: (data) => {
                return `<div class="mt-3 flex items-center rounded bg-lightred p-3 text-white"><div>${data} </div> <button type="button" class="ml-auto hover:opacity-50 rotate-0 hover:rotate-180 transition-all duration-300 remove-parent">
                    <svg class="w-5 h-5" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M24.2929 6.29289L6.29289 24.2929C6.10536 24.4804 6 24.7348 6 25C6 25.2652 6.10536 25.5196 6.29289 25.7071C6.48043 25.8946 6.73478 26 7 26C7.26522 26 7.51957 25.8946 7.70711 25.7071L25.7071 7.70711C25.8946 7.51957 26 7.26522 26 7C26 6.73478 25.8946 6.48043 25.7071 6.29289C25.5196 6.10536 25.2652 6 25 6C24.7348 6 24.4804 6.10536 24.2929 6.29289Z" fill="currentcolor"></path>
                    <path d="M7.70711 6.29289C7.51957 6.10536 7.26522 6 7 6C6.73478 6 6.48043 6.10536 6.29289 6.29289C6.10536 6.48043 6 6.73478 6 7C6 7.26522 6.10536 7.51957 6.29289 7.70711L24.2929 25.7071C24.4804 25.8946 24.7348 26 25 26C25.2652 26 25.5196 25.8946 25.7071 25.7071C25.8946 25.5196 26 25.2652 26 25C26 24.7348 25.8946 24.4804 25.7071 24.2929L7.70711 6.29289Z" fill="currentcolor"></path>
                    </svg>
                    </button></div>`;
            },
            html_success: (data) => {
                return `<div class="rounded bg-lightgreen-100 p-3 mt-3 text-black">${data}</div>`;
            }
        }
        forms.__init();




        const orderLog = {
            modal: false,
            isfollowup: false,
            loading: false,
            status: new Map(),
            __init: function() {

                $('body').on('click', '.view-order-log-btn', function() {

                    $('#order-id').html('#' + $(this).data("id"))

                    const container = $(this).data('container')

                    orderLog.isfollowup = $(this).data("followup")
                    $(container).html('');
                    orderLog.ping($(this).data("id"), $(this).data("followup"), container)

                });

                $('.reload-fup').click(function() {
                    if (!orderLog.loading) {
                        const container = $(this).data('container')
                        $(container).html('');
                        orderLog.ping($(this).data("id"), orderLog.isfollowup, container)
                    }


                })


            },
            ping: async function(order_id, followup, container) {
                try {
                    orderLog.loading = true;
                    const url = `<?= base_url('api/admin/datatables/directory/viewlogs') ?>`
                    const formdata = new FormData();

                    formdata.set('id', order_id)
                    formdata.set('orderdir', 'desc')
                    formdata.set('followup', followup ?? false)
                    const options = {
                        method: 'POST',
                        mode: 'cors',
                        cache: 'no-cache',
                        credentials: 'same-origin',
                        body: formdata,
                    }
                    const rawdata = await fetch(url, options);
                    let res = await rawdata.json();

                    if (res.status === "success") {
                        const comments = res.data;

                        comments.forEach(comment => {
                            this.renderComments(comment, container, followup ?? false)
                        });
                    }
                } catch (e) {
                    console.log(e);
                    return Promise.reject(new Error("fetch error"))
                } finally {
                    orderLog.loading = false;
                }
            },
            renderComments: function(data, container, followup) {

                console.log(followup)
                let template = `<tr>
                                <td>${data.postedby}</td>  
                                <td>${data.reason }</td>  
                                <td class="whitespace-wrap break-word">${data.comment}</td>`

                if (followup) {
                    template += `<td class="whitespace-nowrap">${data.remainder_date}</td></tr>`
                } else {
                    template += `<td class="whitespace-nowrap">${data.created_at}</td></tr>`
                }

                $(container).append(template)
            }
        }
        orderLog.__init();

        const designerLog = {
            id: null,
            modal: false,
            editmodal: false,
            deletemodal: false,
            status: new Map(),
            __init: function() {
                this.modal = new bootstrap.Modal('#designerlog-status-modal', {
                    backdrop: true
                })
                this.editmodal = new bootstrap.Modal('#designerlog-edit-modal', {
                    backdrop: true
                })
                this.deletemodal = new bootstrap.Modal('#designerlog-delete-modal', {
                    backdrop: true
                })

                const myModalEl = document.getElementById('designerlog-status-modal')
                myModalEl.addEventListener('hide.bs.modal', event => {
                    designerLog.ping()
                })
                myModalEl.addEventListener('show.bs.modal', event => {
                    // console.log()

                    $('#adc-id').val($(event.relatedTarget).data('directory'))
                })

                $('body').on('click', '.view-designer-log-btn', function() {

                    $('.order-id').html('#' + $(this).data("id"))

                    designerLog.id = $(this).data("id")
                    designerLog.ping()


                });

                $('.reload-dc').click(() => {
                    designerLog.ping()
                })

                $('body').on('click', '.edit-designer-btn', function() {
                    const parent = $(this).parent();
                    const cid = parent.data('id')
                    const comments = parent.data('comments')
                    const designer = parent.data('designer')
                    console.log({
                        cid,
                        comments,
                        designer
                    })
                    $('#edit-designer-name').val(designer)
                    $('#edit-designer-comments')[0].value = comments
                    $('#edit-designer-id').val(cid)
                    designerLog.editmodal?.show()
                })
                $('body').on('click', '.delete-designer-btn', function() {
                    const parent = $(this).parent();
                    const cid = parent.data('id')



                    $('#delete-designer-id').val(cid)
                    designerLog.deletemodal?.show()
                })


            },
            ping: async function() {
                try {

                    const url = `<?= base_url('api/admin/datatables/directory/designerlogs') ?>`
                    const formdata = new FormData();

                    formdata.set('id', this.id)
                    formdata.set('orderdir', 'desc')
                    const options = {
                        method: 'POST',
                        mode: 'cors',
                        cache: 'no-cache',
                        credentials: 'same-origin',
                        body: formdata,
                    }
                    const rawdata = await fetch(url, options);
                    let res = await rawdata.json();

                    if (res.status === "success") {
                        const comments = res.data;
                        $('#designer-log-container').html('')
                        comments.forEach(comment => {
                            this.renderComments(comment)
                        });
                    }
                } catch (e) {
                    console.log(e);
                    return Promise.reject(new Error("fetch error"))
                }
            },
            renderComments: function(data) {

                const template = `<tr>
                                    <td>${data.dir_id}</td>
                                    <td>${data.designer}</td>  
                                    <td class="whitespace-wrap break-word">${data.comments}</td>
                                    <td class="whitespace-nowrap">${data.created_on}</td>
                                    <td class="whitespace-nowrap" data-id="${data.id}" data-comments="${data.comments}" data-designer="${data.designer}">
                                    <button class="btn  py-1 px-3 text-xs edit-designer-btn">Edit</button>
                                    <button class="btn  py-1 px-3 text-xs delete-designer-btn">Delete</button>
                                    </td>
                                </tr>`
                $('#designer-log-container').append(template)
            }


        }
        designerLog.__init();

        const pcomments = {
            id: null,
            modal: false,
            editmodal: false,
            status: new Map(),
            __init: function() {
                this.modal = new bootstrap.Modal('#pcomments-status-modal', {
                    backdrop: true
                })


                const myModalEl = document.getElementById('pcomments-status-modal')
                myModalEl.addEventListener('hide.bs.modal', event => {
                    pcomments.ping()
                })

                $('body').on('click', '.view-pcomments-btn', function() {

                    $('.order-id').html('#' + $(this).data("id"))

                    pcomments.id = $(this).data("id")
                    pcomments.ping()


                });

                $('.reload-pc').click(() => {
                    pcomments.ping()
                })




            },
            ping: async function() {
                try {

                    const url = `<?= base_url('api/admin/datatables/directory/pcomments') ?>`
                    const formdata = new FormData();

                    formdata.set('id', this.id)
                    formdata.set('orderdir', 'desc')
                    const options = {
                        method: 'POST',
                        mode: 'cors',
                        cache: 'no-cache',
                        credentials: 'same-origin',
                        body: formdata,
                    }
                    const rawdata = await fetch(url, options);
                    let res = await rawdata.json();

                    if (res.status === "success") {
                        const comments = res.data;
                        $('#pcomments-log-container').html('')
                        comments.forEach(comment => {
                            this.renderComments(comment)
                        });
                    }
                } catch (e) {
                    console.log(e);
                    return Promise.reject(new Error("fetch error"))
                }
            },
            renderComments: function(data) {

                const template = `<tr>
                                    <td>${data.dir_id}</td>
                                    <td>${data.posted_by}</td>  
                                    <td class="whitespace-wrap break-word">${data.comments}</td>
                                    <td class="whitespace-nowrap">${data.created_on}</td>
                                </tr>`
                $('#pcomments-log-container').append(template)
            }


        }
        pcomments.__init();

        const updateStatus = {
            modal: false,
            status: new Map(),
            __init: function() {
                this.modal = new bootstrap.Modal('#update-status-modal', {
                    backdrop: true
                })




                $('body').on('click', '.update-status-btn', function() {
                    const tr = $(this);
                    $('#order-id').html('#' + tr.data("id"))
                    $('#form-order-id').val(tr.data("id"))

                    updateStatus.modal?.show();
                });
                $('#has_remainder').change(function() {
                    if ($(this).is(':checked')) {
                        $('.reminderinput').removeClass('hidden').attr('required', 'required')

                        $('#add-log-form').data('trigger', '#reload-fup-btn')
                    } else {
                        $('.reminderinput').addClass('hidden').removeAttr('required')
                        $('#add-log-form').data('trigger', '#comment-reload-btn')
                    }
                })


            },


        }
        updateStatus.__init();

        const invoice = {
            modal: false,
            loading: false,
            __init: function() {
                this.modal = new bootstrap.Modal('#create-invoice-modal', {
                    backdrop: true
                })
                $(document).on('click', '.delete-tr', function(e) {
                    const tr = $(e.currentTarget).closest('tr').remove();
                    invoice.calculate();

                })
                $('body').on('click', '.create-invoice-btn', function() {
                    const tr = $(this);
                    $('.order-id').html('#' + tr.data("id"))
                    $('#form-invoice-id').val(tr.data("id"))
                    invoice.modal?.show();
                    $('#products_wrapper').html('');
                    invoice.addProductInput();
                });
                $('body').on('click', '.load-invoice', function() {
                    if (!invoice.loading) {
                        $('#invoices_wrapper').html('');
                        invoice.fetchInvoices($(this).data('id'))
                    }

                });
                $('body').on('remove', '#products_wrapper>tr', function() {
                    invoice.calculate();
                });


                $('body').on('keyup change', '.ch-inv', invoice.calculate);
                $(document).on('click', '.add-product-input', function(e) {
                    invoice.addProductInput();
                })
            },
            calculate: function() {
                const formData = new FormData($('#invoice-form')[0]);
                const product_cost = []
                const product_qty = []

                for (const [
                        key,
                        value
                    ] of formData.entries()) {
                    const vi = parseInt(value);
                    if (key == "product_cost[]") {
                        product_cost.push(isNaN(vi) ? 0 : vi)
                    } else if (key == "product_qty[]") {
                        product_qty.push(isNaN(vi) ? 0 : vi)
                    }

                }
                let subtotal = 0;
                for (let i = 0; i < product_cost.length; i++) {
                    subtotal += (product_cost[i] * product_qty[i])
                }
                const tax = (subtotal / 100) * 13
                const total = subtotal + tax

                $("#invoice_subtotal").html(`$${subtotal.toFixed(2)}`)
                $("#invoice_tax").html(`$${tax.toFixed(2)}`)
                $("#invoice_total").html(`$${total.toFixed(2)}`)

            },
            addProductInput: function() {
                const template = `<tr>
                                    <td class="whitespace-nowrap py-2">
                                        <input name="product_name[]" required type="text" placeholder="Product name.. " class="form-input mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ">
                                    </td>
                                    <td class="py-2">
                                        <input name="product_cost[]" required type="number" min="1" max="5000000" placeholder="Cost in integer  ..." class="form-input ch-inv mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none;">
                                    </td>
                                    <td class="py-2">
                                        <input name="product_qty[]" required type="number" min="1" max="5000000" placeholder="Quantity in integer  ..." class="form-input ch-inv mt-2 py-1.5 px-4 w-full text-black dark:text-white border border-black/20 dark:border-white/10 rounded-lg placeholder:text-black/50 dark:placeholder:text-white/20 focus:border-black dark:focus:border-white/10 focus:ring-0 focus:shadow-none; ">
                                    </td>
                                    <td class="whitespace-nowrap py-2">
                                        <button type="button" class="btn py-1 px-3 text-[11.5px] delete-tr">Delete</button>
                                    </td>

                                </tr>`;
                $('#products_wrapper').append(template);
            },
            fetchInvoices: async function(dir_id) {
                try {
                    invoice.loading = true;
                    const url = `<?= base_url('admin/all-master/directory/get-invoice') ?>`
                    const formdata = new FormData();

                    formdata.set('id', dir_id)

                    const options = {
                        method: 'POST',
                        mode: 'cors',
                        cache: 'no-cache',
                        credentials: 'same-origin',
                        body: formdata,
                    }
                    const rawdata = await fetch(url, options);
                    let res = await rawdata.json();

                    if (res.status === "success") {
                        const invoices = res.data;

                        invoices.forEach(voice => {
                            this.renderInvoices(voice)
                        });
                    }
                } catch (e) {
                    console.log(e);
                    return Promise.reject(new Error("fetch error"))
                } finally {
                    invoice.loading = false;
                }
            },
            renderInvoices: function(data) {
                const template = `<tr class="group text-xs border-b border-black/20 dark:border-white/5">
                                <td class="whitespace-nowrap">
                                    <span class="ml-4">${data.invoice_id}</span>
                                </td>
                                <td class="whitespace-nowrap">
                                    <a href="/admin/all-master/directory/invoice/${data.id}" target="_blank" class="flex items-center">
                                        <div class="flex items-center gap-2 ">
                                            <div class="w-6 h-6 p-1 bg-lightpurple-100 flex-none rounded-lg">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.5 2V5.5H13L9.5 2Z" fill="#1C1C1C"></path>
                                                    <path d="M12.5 5.70711V8C12.5 8.27614 12.7239 8.5 13 8.5C13.2761 8.5 13.5 8.27614 13.5 8V5.5C13.5 5.36739 13.4473 5.24021 13.3536 5.14645L9.85355 1.64645C9.75979 1.55268 9.63261 1.5 9.5 1.5L3.5 1.5C3.08579 1.5 2.79289 1.79289 2.79289 1.79289C2.5 2.08579 2.5 2.5 2.5 2.5V8C2.5 8.27614 2.72386 8.5 3 8.5C3.27614 8.5 3.5 8.27614 3.5 8V2.5H9.29289L12.5 5.70711Z" fill="#1C1C1C"></path>
                                                    <path d="M9.5 6H13C13.2761 6 13.5 5.77614 13.5 5.5C13.5 5.22386 13.2761 5 13 5H10V2C10 1.72386 9.77614 1.5 9.5 1.5C9.22386 1.5 9 1.72386 9 2V5.5C9 5.77614 9.22386 6 9.5 6Z" fill="#1C1C1C"></path>
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2.5 13.5V10.5C2.5 10.2239 2.72386 10 3 10H4C4 10 4.62132 10 5.06066 10.4393C5.06066 10.4393 5.5 10.8787 5.5 11.5C5.5 11.5 5.5 12.1213 5.06066 12.5607C5.06066 12.5607 4.62132 13 4 13H3.5V13.5C3.5 13.7761 3.27614 14 3 14C2.72386 14 2.5 13.7761 2.5 13.5ZM4 12H3.5V11H4C4 11 4.20711 11 4.35355 11.1464C4.35355 11.1464 4.5 11.2929 4.5 11.5C4.5 11.5 4.5 11.7071 4.35355 11.8536C4.35355 11.8536 4.20711 12 4 12Z" fill="#1C1C1C"></path>
                                                    <path d="M11.25 10.5V13.5C11.25 13.7761 11.4739 14 11.75 14C12.0261 14 12.25 13.7761 12.25 13.5V11H13.5C13.7761 11 14 10.7761 14 10.5C14 10.2239 13.7761 10 13.5 10H11.75C11.4739 10 11.25 10.2239 11.25 10.5Z" fill="#1C1C1C"></path>
                                                    <path d="M13.25 11.75H11.75C11.4739 11.75 11.25 11.9739 11.25 12.25C11.25 12.5261 11.4739 12.75 11.75 12.75H13.25C13.5261 12.75 13.75 12.5261 13.75 12.25C13.75 11.9739 13.5261 11.75 13.25 11.75Z" fill="#1C1C1C"></path>
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.125 14C6.84886 14 6.625 13.7761 6.625 13.5V10.5C6.625 10.2239 6.84886 10 7.125 10H8C8 10 8.82843 10 9.41421 10.5858C9.41421 10.5858 10 11.1716 10 12C10 12 10 12.8284 9.41421 13.4142C9.41421 13.4142 8.82843 14 8 14H7.125ZM8 13H7.625V11H8C8 11 8.41421 11 8.70711 11.2929C8.70711 11.2929 9 11.5858 9 12C9 12 9 12.4142 8.70711 12.7071C8.70711 12.7071 8.41421 13 8 13Z" fill="#1C1C1C"></path>
                                                </svg>
                                            </div>
                                            <p class="flex-1">${data.invoice_id}.pdf</p>
                                        </div>
                                    </a>
                                </td>
                                <td class="whitespace-nowrap">$${data.grand_total}</td>
                                <td class="whitespace-nowrap">
                                    <div class="flex items-center gap-1">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.5 2V1.5C10.5 1.22386 10.7239 1 11 1C11.2761 1 11.5 1.22386 11.5 1.5V2H13C13 2 13.4142 2 13.7071 2.29289C13.7071 2.29289 14 2.58579 14 3V13C14 13 14 13.4142 13.7071 13.7071C13.7071 13.7071 13.4142 14 13 14H3C3 14 2.58579 14 2.29289 13.7071C2.29289 13.7071 2 13.4142 2 13V3C2 3 2 2.58579 2.29289 2.29289C2.29289 2.29289 2.58579 2 3 2H4.5V1.5C4.5 1.22386 4.72386 1 5 1C5.27614 1 5.5 1.22386 5.5 1.5V2H10.5ZM3 6V13H13V6H3ZM13 5H3V3H4.5V3.5C4.5 3.77614 4.72386 4 5 4C5.27614 4 5.5 3.77614 5.5 3.5V3H10.5V3.5C10.5 3.77614 10.7239 4 11 4C11.2761 4 11.5 3.77614 11.5 3.5V3H13V5Z" fill="currentColor" fill-opacity="0.4"></path>
                                        </svg>
                                        <p>${data.created_on}</p>
                                    </div>
                                </td>

                            </tr>`;
                $('#invoices_wrapper').append(template);
            }
        }

        invoice.__init();
    });
</script>

<script src="<?= base_url('admin/assets/js/ckeditor/build/ckeditor.js') ?>"></script>
<style src="<?= base_url('admin/assets/js/ckeditor/build/style.css') ?>"></style>
<script>
    $(document).ready(function() {
        const ckcss = {
            "--ck-color-button-default-hover-background": "#a5b4fc",
            '--ck-color-button-default-active-background': '#a5b4fc',
            "--ck-color-base-foreground": "#fafafa",
            "--ck-color-base-background": "#fff",
            "--ck-color-base-border": "#1c1c1ccc",
            "--ck-color-base-action": "#53a336",
            "--ck-color-base-focus": "#6cb5f9",
            "--ck-color-base-text": "#000",
            "--ck-color-base-active": "#2977ff",
            "--ck-color-base-active-focus": "#0d65ff",
            "--ck-color-base-error": "#db3700",
            "--ck-color-focus-border-coordinates": "218,81.8%,56.9%",
            "--ck-color-focus-border": "#a5b4fc",
            "--ck-color-focus-outer-shadow": "red",
            "--ck-color-focus-disabled-shadow": "rgba(119,186,248,.3)",
            "--ck-color-focus-error-shadow": "rgba(255,64,31,.3)",
            "--ck-color-text": "var(--ck-color-base-text)",
            "--ck-color-shadow-drop": "rgba(0,0,0,.15)",
            "--ck-color-shadow-drop-active": "rgba(0,0,0,.2)",
            "--ck-color-shadow-inner": "rgba(0,0,0,.1)",
            "--ck-color-button-default-background": "transparent",
            "--ck-color-button-default-disabled-background": "transparent",
            "--ck-color-button-on-background": "#f0f7ff",
            "--ck-color-button-on-hover-background": "#a5b4fc",
            "--ck-color-button-on-active-background": "#a5b4fc",
            "--ck-color-button-on-disabled-background": "#f0f2f4",
            "--ck-color-button-on-color": "#000",
            "--ck-color-button-action-background": "var(--ck-color-base-action)",
            "--ck-color-button-action-hover-background": "#4d9d30",
            "--ck-color-button-action-active-background": "#4d9d30",
            "--ck-color-button-action-disabled-background": "#7ec365",
            "--ck-color-button-action-text": "var(--ck-color-base-background)",
            "--ck-color-button-save": "#008a00",
            "--ck-color-button-cancel": "#db3700",
            "--ck-color-switch-button-off-background": "#939393",
            "--ck-color-switch-button-off-hover-background": "#7d7d7d",
            "--ck-color-switch-button-on-background": "var(--ck-color-button-action-background)",
            "--ck-color-switch-button-on-hover-background": "#4d9d30",
            "--ck-color-switch-button-inner-background": "var(--ck-color-base-background)",
            "--ck-color-switch-button-inner-shadow": "rgba(0,0,0,.1)",
            "--ck-color-dropdown-panel-background": "#fff",
            "--ck-color-dropdown-panel-border": "var(--ck-color-base-border)",
            "--ck-color-input-background": "var(--ck-color-base-background)",
            "--ck-color-input-border": "var(--ck-color-base-border)",
            "--ck-color-input-error-border": "var(--ck-color-base-error)",
            "--ck-color-input-text": "var(--ck-color-base-text)",
            "--ck-color-input-disabled-background": "#f2f2f2",
            "--ck-color-input-disabled-border": "var(--ck-color-base-border)",
            "--ck-color-input-disabled-text": "#757575",
            "--ck-color-list-background": "#fafafa",
            "--ck-color-list-button-hover-background": "var(--ck-color-button-default-hover-background)",
            "--ck-color-list-button-on-background": "var(--ck-color-button-on-color)",
            "--ck-color-list-button-on-background-focus": "var(--ck-color-button-on-color)",
            "--ck-color-list-button-on-text": "#fff",
            "--ck-color-panel-background": "var(--ck-color-base-background)",
            "--ck-color-panel-border": "var(--ck-color-base-border)",
            "--ck-color-toolbar-background": "#252525",
            "--ck-color-toolbar-border": "var(--ck-color-base-border)",
            "--ck-color-tooltip-background": "var(--ck-color-base-text)",
            "--ck-color-tooltip-text": "var(--ck-color-base-background)",
            "--ck-color-engine-placeholder-text": "#707070",
            "--ck-color-upload-bar-background": "#6cb5f9",
            "--ck-color-link-default": "#0000f0",
            "--ck-color-link-selected-background": "rgba(31,176,255,.1)",
            "--ck-color-link-fake-selection": "rgba(31,176,255,.3)",
            "--ck-color-highlight-background": "#ff0",
            "--ck-color-light-red": "#fcc",
            "ck-disabled-opacity": ".5",
            "ck-focus-outer-shadow-geometry": "0 0 0 3px",
            "ck-focus-outer-shadow": "var(--ck-focus-outer-shadow-geometry) var(--ck-color-focus-outer-shadow)",
            "ck-focus-disabled-outer-shadow": "var(--ck-focus-outer-shadow-geometry) var(--ck-color-focus-disabled-shadow)",
            "ck-focus-error-outer-shadow": "var(--ck-focus-outer-shadow-geometry) var(--ck-color-focus-error-shadow)",
            "ck-focus-ring": "1px solid var(--ck-color-focus-border)",
            "ck-font-size-base": "13px",
            "ck-line-height-base": "1.84615",
            "ck-font-face": "Helvetica,Arial,Tahoma,Verdana,Sans-Serif",
            "ck-font-size-tiny": "0.7em",
            "ck-font-size-small": "0.75em",
            "ck-font-size-normal": "1em",
            "ck-font-size-big": "1.4em",
            "ck-font-size-large": "1.8em",
            "ck-ui-component-min-height": "2.3em",
            "--ck-color-focus-outer-shadow": "#1c1c1ccc"
        };
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: {
                    items: [
                        'undo', 'redo',
                        '|', 'heading',
                        '|', 'fontfamily', 'fontsize', 'fontColor', 'fontBackgroundColor',
                        '|', 'bold', 'italic', 'strikethrough', 'subscript', 'superscript', 'code',
                        '|', 'link', 'blockQuote', 'codeBlock',
                        '|', 'bulletedList', 'numberedList', 'todoList', 'outdent', 'indent',
                    ],
                    shouldNotGroupWhenFull: false
                }

            })
            .then(editor => {
                window.editor = editor;

                editor.model.document.on('change:data', () => {
                    $('#editor').html(editor.getData())
                });
                //Set a custom container for the toolbar.
                //console.log(editor.ui.view.toolbar.element);
                document.querySelector('#document-editor__toolbar').appendChild(editor.ui.view.toolbar.element);
                $(":root").css(ckcss);
                $('.ck.ck-toolbar').css('background', "inherit").css('border', 'none').css('--ck-color-base-background', '#282828')
                console.log($('.ck .ck-list').css('background', "#282828"))


                // document.querySelector('.ck.ck-toolbar').classList.add('ck-reset_all');
            })
            .catch(handleSampleError);

        function handleSampleError(error) {
            const issueUrl = 'https://github.com/ckeditor/ckeditor5/issues';

            const message = [
                'Oops, something went wrong!',
                `Please, report the following error on ${ issueUrl } with the build id "1ftwbosfobib-32rhnh6therg" and the error stack trace:`
            ].join('\n');

            console.error(message);
            console.error(error);
        }
        $('#editor').change(() => {
            window.editor.setData('');
        })

    })
</script>

<?= $this->endSection() ?>