<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/home', 'front\MainController::index');
/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('MainController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->addPlaceholder('uuid', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}');
// $routes->get('/', 'front\MainController::underconstruction');
$routes->get('/landing', 'front\MainController::underconstruction');
$routes->get('/', 'Home::index');
$routes->get('testMail', 'Home::sendMail');
$routes->get('debug/profiles', 'Debug::profiles');
$routes->get('about', 'Home::about');
$routes->get('contact-us', 'Home::contact');
$routes->get('bride_groom', 'Home::bride_groom');
$routes->get('search_profile', 'Home::search_profile');
$routes->get('view_profile/(:num)', 'Home::view_profile/$1');
$routes->get('view_detail/(:num)', 'Home::view_detail/$1');
$routes->get('service', 'Home::service');
$routes->get('blogs', 'Home::blogs');
$routes->get('single-blog', 'Home::single_blog');
$routes->get('login', 'Home::login');
$routes->get('otp', 'Home::otp');
$routes->get('coming_soon', 'Home::coming_soon');
$routes->get('thanks-register', 'Home::thanks_register');
$routes->get('thanks-profile', 'Home::thanks_profile');
$routes->get('interest-send', 'Home::interest_send');
$routes->get('interest', 'Home::interest');
$routes->get('forgot-password', 'Home::forgot_password');
$routes->get('reset-password', 'Home::reset_password');
$routes->get('update-password', 'Home::update_password');
$routes->get('settings', 'Home::settings');
$routes->get('logout', 'Home::logout');
$routes->get('register', 'Home::register');
$routes->get('dashboard', 'Home::dashboard');
$routes->get('/faqs', 'Home::faq');
$routes->get('detailnews/(:num)', 'front\MainController::detailnews/$1');
$routes->get('/logout', 'Home::logout');
$routes->get('/test-mail', 'Home::test_mail');
$routes->get('terms-and-condition', 'Home::termsandcondition');
$routes->get('privacy-policy', 'Home::privacypolicy');


$routes->get('directory/export', 'DirectoryExcel::exportExcel');

$routes->add('detailnews/(:num)', 'front\MainController::detailnews/$1');
$routes->get('events', 'front\MainController::events');
$routes->get('calendar/events', 'front\MainController::calendar_events');

$routes->get('event/(:any)', 'front\MainController::event_detail/$1');
// Static pages

$routes->get('feed', 'front\MainController::rss_feed');
// $routes->get('/home', 'StaticPages::home');
$routes->get('/news_get_filter/(:num)', 'front\MainController::news_get_filter/$1');
$routes->post('categorySearch', 'front\MainController::categorySearch/$1');
$routes->post('send-request', 'Home::sendRequest');

$routes->group('profile', function ($routes) {
    $routes->get('create-profile', 'Home::create_profile');
    $routes->get('edit-profile', 'Home::edit_profile');
    $routes->get('my-profile', 'Home::my_profile'); // Change this to 'get'
    // Change this to 'get'
});


$routes->group('blog', function ($routes) {
    $routes->get('/', 'Home::blogs');
    $routes->get('(:any)', 'Home::single_blog/$1');
});


$routes->group('auth', function ($routes) {
    $routes->get('login', 'Login::index', ['filter' => 'redirect_dashboard']);
    $routes->get('register', 'Login::register', ['filter' => 'redirect_dashboard']);
    $routes->get('logout', 'Login::logout');
    $routes->post('login/check', 'Login::auth_check');
    $routes->post('register/check', 'Login::auth_register');
    $routes->get('edit-signup', 'Home::edit_signup');

    // Redirect to a named route
    $routes->addRedirect('admin', 'login');
});

$routes->group('blog', function ($routes) {
    $routes->get('blogs', 'Home::blogs');
    $routes->get('single_blog/(:num)', 'Home::single_blog/$1');
});

$routes->group('directory', function ($routes) {
    $routes->get('qr-code/(:num).png', 'DirectoryHome::generateQrCode/$1');
});

$routes->get('redirect-to-dashboard', 'Login::user_dashboard');

$routes->group('admin', ['namespace' => 'App\Controllers\admin'], static function ($routes) {
    $routes->get('dashboard', 'admin::index');
    $routes->post('profiles/monthly', 'admin::getProfilesByMonth');
    $routes->group('messenger', static function ($routes) {
        $routes->get('bulk-mail', 'bulk_messenger::bulk_mail',);
        $routes->post('send-bulk-mail', 'bulk_messenger::send_bulk_mail/$1');
    });
    $routes->group('all-master', ['namespace' => 'App\Controllers\admin\master'], static function ($routes) {
        // $routes->get('locations', 'location::index');
        $routes->get('departments', 'departments::index');

        $routes->group('directory', static function ($routes) {
            $routes->get('/', 'directory::index', ['as' => 'directory.index']);
            $routes->get('dashboard', 'directory::dashboard', ['as' => 'directory.dashboard']);
            $routes->get('search', 'directory::search', ['as' => 'directory.search']);
            $routes->get('recent', 'directory::recent', ['as' => 'directory.recent']);
            $routes->get('view/(:num)', 'directory::view/$1', ['as' => 'directory.view']);
            $routes->get('create', 'directory::new', ['as' => 'directory.new']);
            $routes->get('bulk-upload', 'directory::new_bulk', ['as' => 'directory.bulk-upload']);
            $routes->post('add-designer-comment', 'directory::add_designer_comments');
            $routes->post('add-comment-log', 'directory::add_commentlog');
            $routes->post('edit-designer-comment', 'directory::edit_designer_comments');
            $routes->post('delete-designer-comment', 'directory::delete_designer_comments');
            $routes->post('add-payment-comment', 'directory::add_payment_comments');

            $routes->group('edit', static function ($routes) {
                $routes->get('(:num)', 'directory::edit/$1', ['as' => 'directory.update']);

                $routes->get('logo-details/(:num)', 'directory::edit_logo_details/$1');
                $routes->post('logo-details', 'directory::postedit_logo_details');

                $routes->get('ebook-image/(:num)', 'directory::edit_ebook_image/$1');
                $routes->post('ebook-image', 'directory::postedit_ebook_image');

                $routes->get('company-details/(:num)', 'directory::edit_company_details/$1');
                $routes->post('company-details', 'directory::postedit_company_details');

                $routes->get('customer-details/(:num)', 'directory::edit_customer_details/$1');
                $routes->post('customer-details', 'directory::postedit_customer_details');

                $routes->get('address-details/(:num)', 'directory::edit_address_details/$1');
                $routes->post('address-details', 'directory::postedit_address_details');

                $routes->get('email-setup/(:num)', 'directory::edit_email_setup/$1');
                $routes->post('email-setup', 'directory::postedit_email_setup');

                $routes->get('delivery-address/(:num)', 'directory::edit_delivery_details/$1');
                $routes->post('delivery-address', 'directory::postedit_delivery_details');

                $routes->get('link-details/(:num)', 'directory::edit_link_details/$1');
                $routes->post('link-details', 'directory::postedit_link_details');

                $routes->get('directory-status/(:num)', 'directory::edit_directory_status/$1');
                $routes->post('directory-status', 'directory::postedit_directory_status');

                $routes->get('keywords/(:num)', 'directory::edit_keywords/$1');
                $routes->post('keywords', 'directory::postedit_keywords');
            });

            $routes->post('delete', 'directory::delete', ['as' => 'directory.delete']);


            $routes->post('create', 'directory::create');
            $routes->post('bulk-upload', 'directory::bulk_upload');
            $routes->post('update', 'directory::update');
            $routes->post('change-status', 'directory::change_status');
            $routes->post('send-mail', 'directory::send_mail');
            $routes->post('create-invoice', 'directory::create_invoice');
            $routes->post('get-invoice', 'directory::get_invoices');
            $routes->get('invoice/(:num)', 'directory::generate_invoice/$1');
        });

        $routes->group('directory-category', static function ($routes) {
            $routes->get('/', 'DirectoryCategory::index', ['as' => 'DirectoryCategory.index']);
            $routes->get('create', 'DirectoryCategory::new', ['as' => 'DirectoryCategory.new']);
            $routes->get('update/(:num)', 'DirectoryCategory::edit/$1', ['as' => 'DirectoryCategory.update']);
            $routes->get('delete/(:num)', 'DirectoryCategory::delete/$1', ['as' => 'DirectoryCategory.delete']);
        });

        $routes->group('directory-sub-category', static function ($routes) {
            $routes->get('/', 'DirectorySubCategory::index', ['as' => 'DirectorySubCategory.index']);
        });

        $routes->get('newscategory', 'NewsCategory::index');
        $routes->get('role-permissions/(:num)', 'RolePermissions::index/$1');


        $routes->group('sub-roles', static function ($routes) {
            $routes->get('/', 'subroles::index', ['as' => 'subroles.index']);
            $routes->get('create', 'subroles::new', ['as' => 'subroles.new']);
            $routes->get('update/(:num)', 'subroles::edit/$1', ['as' => 'subroles.edit']);
        });

        $routes->group('config', static function ($routes) {
            $routes->get('/', 'config::index', ['as' => 'config.index']);
            $routes->get('create', 'config::new', ['as' => 'config.new']);
            $routes->get('update/(:num)', 'config::edit/$1', ['as' => 'config.edit']);
        });
    });


    $routes->group('management', ['namespace' => 'App\Controllers\admin\master'], static function ($routes) {
        $routes->get('users', 'UserMangement::index');
    });

    $routes->group('management', ['namespace' => 'App\Controllers\admin\master'], static function ($routes) {
        $routes->get('users_list', 'UserListMangement::index');
        $routes->post('users-delete', 'UserListMangement::delete_user');
        $routes->post('users-update', 'UserListMangement::update_user');

    });

    $routes->group('management', ['namespace' => 'App\Controllers\admin\master'], static function ($routes) {
        $routes->get('request_list', 'RequestListMangement::index');
        $routes->get('request_profile/(:num)', 'RequestListMangement::viewProfile/$1');
        $routes->post('update-request', 'RequestListMangement::update_request');
        $routes->post('delete-request', 'RequestListMangement::delete_request');
    });

    $routes->group('management', ['namespace' => 'App\Controllers\admin\master'], static function ($routes) {
        $routes->get('users_profile', 'UserProfileManagement::index');
        $routes->get('profile/(:any)', 'UserProfileManagement::profile_management/$1');
        $routes->get('edit_profile/(:any)', 'UserProfileManagement::edit_profile/$1');
        $routes->get('download_pdf/(:num)', 'UserProfileManagement::download_pdf/$1');
        $routes->post('update_profile', 'UserProfileManagement::update_profile');
        $routes->post('updatestatus', 'UserProfileManagement::update_status');
        $routes->get('request', 'UserProfileManagement::request_list');
    });

    $routes->group('cms-page', ['namespace' => 'App\Controllers\admin\cms'], static function ($routes) {
        $routes->group('blog', static function ($routes) {
            $routes->get('/', 'blog::index', ['as' => 'blog.index']);
            $routes->get('create', 'blog::create', ['as' => 'blog.create']);
            $routes->get('view/(:num)', 'blog::view/$1', ['as' => 'blog.view']);
            $routes->get('update/(:num)', 'blog::update/$1', ['as' => 'blog.update']);
        });
        $routes->group('highlights', static function ($routes) {
            $routes->get('/', 'highlights::index', ['as' => 'highlights.index']);
            $routes->get('create', 'highlights::create', ['as' => 'highlights.create']);
            $routes->get('view/(:num)', 'highlights::view/$1', ['as' => 'highlights.view']);
            $routes->get('update/(:num)', 'highlights::update/$1', ['as' => 'highlights.update']);
        });

        $routes->group('testimonial', static function ($routes) {
            $routes->get('/', 'testimonial::index', ['as' => 'testimonial.index']);
            $routes->get('create', 'testimonial::create', ['as' => 'testimonial.create']);
            $routes->get('view/(:num)', 'testimonial::view/$1', ['as' => 'testimonial.view']);
            $routes->get('update/(:num)', 'testimonial::update/$1', ['as' => 'testimonial.update']);
        });

        $routes->group('about', static function ($routes) {
            $routes->get('/', 'about::index', ['as' => 'about.index']);
            $routes->get('create', 'about::create', ['as' => 'about.create']);
            $routes->get('view/(:num)', 'about::view/$1', ['as' => 'about.view']);
            $routes->get('update/(:num)', 'about::update/$1', ['as' => 'about.update']);
        });

        $routes->group('howitworks', static function ($routes) {
            $routes->get('/', 'howitworks::index', ['as' => 'howitworks.index']);
            $routes->get('create', 'howitworks::create', ['as' => 'howitworks.create']);
            $routes->get('view/(:num)', 'howitworks::view/$1', ['as' => 'howitworks.view']);
            $routes->get('update/(:num)', 'howitworks::update/$1', ['as' => 'howitworks.update']);
        });
        $routes->group('recentcouples', static function ($routes) {
            $routes->get('/', 'recentcouples::index', ['as' => 'recentcouples.index']);
            $routes->get('create', 'recentcouples::create', ['as' => 'recentcouples.create']);
            $routes->get('view/(:num)', 'recentcouples::view/$1', ['as' => 'recentcouples.view']);
            $routes->get('update/(:num)', 'recentcouples::update/$1', ['as' => 'recentcouples.update']);
        });

        $routes->group('banners', static function ($routes) {
            $routes->get('/', 'banners::index', ['as' => 'banners.index']);
            $routes->get('create', 'banners::create', ['as' => 'banners.create']);
            $routes->get('view/(:num)', 'banners::view/$1', ['as' => 'banners.view']);
            $routes->get('update/(:num)', 'banners::update/$1', ['as' => 'banners.update']);
        });

        $routes->group('project', static function ($routes) {
            $routes->get('/', 'projects::index', ['as' => 'projects.index']);
            $routes->get('create', 'projects::create', ['as' => 'projects.create']);
            $routes->get('view/(:num)', 'projects::view/$1', ['as' => 'projects.view']);
            $routes->get('update/(:num)', 'projects::update/$1', ['as' => 'projects.update']);
            $routes->group('gallery', static function ($routes) {
                $routes->get('(:num)', 'projects::gallery/$1', ['as' => 'projects.gallery.index']);
                $routes->post('create', 'projects::create_gallery', ['as' => 'projects.gallery.create']);
                $routes->post('update/(:num)', 'projects::update_gallery/$1', ['as' => 'projects.gallery.update']);
                $routes->post('delete', 'projects::delete_gallery', ['as' => 'projects.gallery.delete']);
            });
        });


    });

    $routes->group('enquiries', static function ($routes) {
        $routes->get('faq', 'enquiries::faq');
        $routes->get('contact-enquiry-us', 'enquiries::contact_enquiry_us');
        $routes->get('service-enquiry-us', 'enquiries::service_enquiry_us');
    });

});

$routes->group('forms', static function ($routes) {
    $routes->group('public', static function ($routes) {
        $routes->post('login', 'Home::user_login');
        $routes->post('register', 'Home::user_register');
        $routes->post('createprofile', 'Home::handle_profile');
        $routes->post('editprofile', 'Home::handle_edit_profile');
        $routes->post('forgot', 'Home::forgot');
        $routes->post('reset', 'Home::reset');
        $routes->post('otp', 'Home::verifyotp');
        $routes->post('contact-us', 'Home::post_contactus');
        $routes->post('enquiry', 'Home::post_enquiry');
        $routes->post('updateProfile', 'Home::updateProfile');
    });
});


$routes->group('api', static function ($routes) {
    $routes->group('admin', ['namespace' => 'App\Controllers\API\admin'], static function ($routes) {
        $routes->group('contactenquiries', static function ($routes) {
            $routes->post('delete_contact_us', 'ContactEnquiries::delete_contact_us');
            $routes->post('delete_service_enquiry', 'Services::delete_service_enquiry'); // Fix extra 'enquiries/' in the route
        });
         $routes->group('serviceenquiries', static function ($routes) {
            $routes->post('delete_service_enquiry', 'Services::delete_service_enquiry'); // Fix extra 'enquiries/' in the route
        });
    });
});

$routes->group('api', static function ($routes) {
    $routes->group('admin', ['namespace' => 'App\Controllers\API\admin'], static function ($routes) {
        $routes->group('all-master', ['namespace' => 'App\Controllers\admin\master'], static function ($routes) {
            $routes->group('users', static function ($routes) {
                $routes->post('create', 'UserMangement::create');
                $routes->post('update', 'UserMangement::update');
                $routes->post('delete', 'UserMangement::delete');
            });

        // $routes->group('enquiries', static function ($routes) {
        //     $routes->post('delete_contact_us', 'Enquiries::delete_contact_us');
        //     $routes->post('enquiries/delete', 'Enquiries::delete_enquiry');
        // });


            $routes->group('sub-roles', static function ($routes) {
                $routes->post('create', 'subroles::create');
                $routes->post('update', 'subroles::update');
                $routes->post('delete', 'subroles::delete');
            });
            $routes->group('config', static function ($routes) {
                $routes->post('create', 'config::create');
                $routes->post('update', 'config::update');
                $routes->post('delete', 'config::delete');
            });
            $routes->group('role-permissions', static function ($routes) {
                $routes->post('handler', 'RolePermissions::PermissonHandler');
            });
            $routes->group('newscategory', static function ($routes) {
                $routes->post('create', 'NewsCategory::create');
                $routes->post('update', 'NewsCategory::update');
                $routes->post('delete', 'NewsCategory::delete');
            });
            $routes->group('services', static function ($routes) {
                $routes->post('create', 'services::create');
                $routes->post('update', 'services::update');
                $routes->post('delete', 'services::delete');
            });


            $routes->group('departments', static function ($routes) {
                $routes->post('create', 'departments::create');
                $routes->post('update', 'departments::update');
                $routes->post('delete', 'departments::delete');
            });
            $routes->group('directory-category', static function ($routes) {
                $routes->post('create', 'DirectoryCategory::create');
                $routes->post('update', 'DirectoryCategory::update');
                $routes->post('delete', 'DirectoryCategory::delete');
            });
            $routes->group('directory-sub-category', static function ($routes) {
                $routes->post('create', 'DirectorySubCategory::create');
                $routes->post('update', 'DirectorySubCategory::update');
                $routes->post('delete', 'DirectorySubCategory::delete');
            });





            $routes->group('cms', static function ($routes) {
                $routes->group('faq', static function ($routes) {
                    $routes->post('create', 'master::create_cms_faq');
                    $routes->post('update', 'master::update_cms_faq');
                    $routes->post('delete', 'master::delete_cms_faq');
                });
                $routes->group('ads', ['namespace' => 'App\Controllers\admin\cms'], static function ($routes) {
                    $routes->post('create', 'ads::create_ads');
                    $routes->post('update', 'ads::update_ads');
                    $routes->post('delete', 'ads::delete_ads');
                });
                $routes->group('deals', ['namespace' => 'App\Controllers\admin\cms'], static function ($routes) {
                    $routes->post('create', 'best_deals::create_deal');
                    $routes->post('update', 'best_deals::update_deal');
                    $routes->post('delete', 'best_deals::delete_deal');
                });
            });
        });



        $routes->group('datatables', static function ($routes) {
            $routes->post('news', 'datatables::news_datatable');
            $routes->post('directory', 'datatables::directory_datatable');
            $routes->post('directory-search', 'datatables::directory_datatable_search');
            $routes->post('directory/recent', 'datatables::recent_directory_datatable');
            $routes->post('directory/viewlogs', 'datatables::directory_viewlogs');
            $routes->post('directory/addlog', 'datatables::directory_viewlogs');
            $routes->post('directory/designerlogs', 'datatables::directory_designerlogs');
            $routes->post('directory/pcomments', 'datatables::directory_paymentlogs');

            $routes->post('directory-category', 'datatables::directory_category_datatable');
            $routes->post('directory-sub-category', 'datatables::directory_sub_category_datatable');
        });



        $routes->group('cms', ['namespace' => 'App\Controllers\admin\cms'], static function ($routes) {

            $routes->group('about', static function ($routes) {
                $routes->get('/', 'about::index', ['as' => 'about.index']);
                $routes->get('create', 'about::create', ['as' => 'about.create']);
                $routes->get('view/(:num)', 'about::view/$1', ['as' => 'about.view']);
                $routes->get('update/(:num)', 'about::update/$1', ['as' => 'about.update']);
            });

            $routes->group('howitworks', static function ($routes) {
                $routes->get('/', 'howitworks::index', ['as' => 'howitworks.index']);
                $routes->get('create', 'howitworks::create', ['as' => 'howitworks.create']);
                $routes->get('view/(:num)', 'howitworks::view/$1', ['as' => 'howitworks.view']);
                $routes->get('update/(:num)', 'howitworks::update/$1', ['as' => 'howitworks.update']);
            });
            $routes->group('recentcouples', static function ($routes) {
                $routes->get('/', 'recentcouples::index', ['as' => 'recentcouples.index']);
                $routes->get('create', 'recentcouples::create', ['as' => 'recentcouples.create']);
                $routes->get('view/(:num)', 'recentcouples::view/$1', ['as' => 'recentcouples.view']);
                $routes->get('update/(:num)', 'recentcouples::update/$1', ['as' => 'recentcouples.update']);
            });

            $routes->group('banners', static function ($routes) {
                $routes->get('/', 'banners::index', ['as' => 'banners.index']);
                $routes->get('create', 'banners::create', ['as' => 'banners.create']);
                $routes->get('view/(:num)', 'banners::view/$1', ['as' => 'banners.view']);
                $routes->get('update/(:num)', 'banners::update/$1', ['as' => 'banners.update']);
            });

            $routes->group('highlights', static function ($routes) {
                $routes->get('/', 'highlights::index', ['as' => 'highlights.index']);
                $routes->get('create', 'highlights::create', ['as' => 'highlights.create']);
                $routes->get('view/(:num)', 'highlights::view/$1', ['as' => 'highlights.view']);
                $routes->get('update/(:num)', 'highlights::update/$1', ['as' => 'highlights.update']);
            });

            $routes->group('testimonial', static function ($routes) {
                $routes->get('/', 'testimonial::index', ['as' => 'testimonial.index']);
                $routes->get('create', 'testimonial::create', ['as' => 'testimonial.create']);
                $routes->get('view/(:num)', 'testimonial::view/$1', ['as' => 'testimonial.view']);
                $routes->get('update/(:num)', 'testimonial::update/$1', ['as' => 'testimonial.update']);
            });
    
            $routes->group('service', static function ($routes) {
                $routes->get('/', 'service::index', ['as' => 'service.index']);
                $routes->get('create', 'service::create', ['as' => 'service.create']);
                $routes->get('view/(:num)', 'service::view/$1', ['as' => 'service.view']);
                $routes->get('update/(:num)', 'service::update/$1', ['as' => 'service.update']);
            });
    
            $routes->group('blog', static function ($routes) {
                $routes->get('/', 'blog::index', ['as' => 'blog.index']);
                $routes->get('create', 'blog::create', ['as' => 'blog.create']);
                $routes->get('view/(:num)', 'blog::view/$1', ['as' => 'blog.view']);
                $routes->get('update/(:num)', 'blog::update/$1', ['as' => 'blog.update']);
            });
    
    
    
            $routes->group('project', static function ($routes) {
                $routes->get('/', 'projects::index', ['as' => 'projects.index']);
                $routes->get('create', 'projects::create', ['as' => 'projects.create']);
                $routes->get('view/(:num)', 'projects::view/$1', ['as' => 'projects.view']);
                $routes->get('update/(:num)', 'projects::update/$1', ['as' => 'projects.update']);
                $routes->group('gallery', static function ($routes) {
                    $routes->get('(:num)', 'projects::gallery/$1', ['as' => 'projects.gallery.index']);
                    $routes->post('create', 'projects::create_gallery', ['as' => 'projects.gallery.create']);
                    $routes->post('update/(:num)', 'projects::update_gallery/$1', ['as' => 'projects.gallery.update']);
                    $routes->post('delete', 'projects::delete_gallery', ['as' => 'projects.gallery.delete']);
                });
            });
    
            $routes->group('homeservice', static function ($routes) {
                $routes->get('/', 'homeservice::index', ['as' => 'homeservice.index']);
                $routes->get('create', 'homeservice::create', ['as' => 'homeservice.create']);
                $routes->get('view/(:num)', 'homeservice::view/$1', ['as' => 'homeservice.view']);
                $routes->get('update/(:num)', 'homeservice::update/$1', ['as' => 'homeservice.update']);
                $routes->group('gallery', static function ($routes) {
                    $routes->get('(:num)', 'homeservice::gallery/$1', ['as' => 'homeservice.gallery.index']);
                    $routes->post('create', 'homeservice::create_gallery', ['as' => 'homeservice.gallery.create']);
                    $routes->post('update/(:num)', 'homeservice::update_gallery/$1', ['as' => 'homeservice.gallery.update']);
                    $routes->post('delete', 'homeservice::delete_gallery', ['as' => 'homeservice.gallery.delete']);
                });
            });
            $routes->get('faq', 'faq::index');
            $routes->get('ads', 'ads::index');
        });
    

        $routes->group('cms', ['namespace' => 'App\Controllers\API\admin\cms'], static function ($routes) {
            $routes->group('events', static function ($routes) {
                $routes->post('create', 'events::create');
                $routes->post('update', 'events::update');
                $routes->post('delete', 'events::delete');
            });
            $routes->group('news-frames', static function ($routes) {
                $routes->post('create', 'news_frames::create');
                $routes->post('update', 'news_frames::update');
                $routes->post('delete', 'news_frames::delete');
            });

            $routes->group('blog', static function ($routes) {
                $routes->post('create', 'blog::create');
                $routes->post('view', 'blog::view');
                $routes->post('update', 'blog::update');
                $routes->post('delete', 'blog::delete');
            });

            $routes->group('about', static function ($routes) {
                $routes->post('create', 'about::create');
                $routes->post('view', 'about::view');
                $routes->post('update', 'about::update');
                $routes->post('delete', 'about::delete');
            });

            $routes->group('howitworks', static function ($routes) {
                $routes->post('create', 'howitworks::create');
                $routes->post('view', 'howitworks::view');
                $routes->post('update', 'howitworks::update');
                $routes->post('delete', 'howitworks::delete');
            });
            $routes->group('recentcouples', static function ($routes) {
                $routes->post('create', 'recentcouples::create');
                $routes->post('view', 'recentcouples::view');
                $routes->post('update', 'recentcouples::update');
                $routes->post('delete', 'recentcouples::delete');
            });
            $routes->group('banners', static function ($routes) {
                $routes->post('create', 'banners::create');
                $routes->post('view', 'banners::view');
                $routes->post('update', 'banners::update');
                $routes->post('delete', 'banners::delete');
            });

            $routes->group('highlights', static function ($routes) {
                $routes->post('create', 'highlights::create');
                $routes->post('view', 'highlights::view');
                $routes->post('update', 'highlights::update');
                $routes->post('delete', 'highlights::delete');
            });

            $routes->group('testimonial', static function ($routes) {
                $routes->post('create', 'testimonial::create');
                $routes->post('view', 'testimonial::view');
                $routes->post('update', 'testimonial::update');
                $routes->post('delete', 'testimonial::delete');
            });

            $routes->group('project', static function ($routes) {
                $routes->post('create', 'project::create');
                $routes->post('view', 'project::view');
                $routes->post('update', 'project::update');
                $routes->post('delete', 'project::delete');
            });

        });

        $routes->group('dashboard', static function ($routes) {
            $routes->group('news', static function ($routes) {
                $routes->post('publish-month-wise', 'dashboard::news_publish_monthly');
                $routes->post('category-wise', 'dashboard::category_wise');
                $routes->post('news-analytics-by-category', 'dashboard::news_analytics');
            });
            $routes->group('directory', static function ($routes) {

                $routes->post('category-wise', 'dashboard::directory_category_wise');
                $routes->post('publish-month-wise', 'dashboard::directory_publish_monthly');
                $routes->post('publish-year-wise', 'dashboard::directory_publish_year');
            });
        });
    });

    $routes->group('frontend', ['namespace' => 'App\Controllers\API\frontend'], static function ($routes) {

        $routes->get('getconfig', 'FrontService::getconfig');
        $routes->post('contactus', 'FrontService::contact_us');

        $routes->group('news', static function ($routes) {
            $routes->get('all', 'FrontService::news_get_all');
            $routes->get('get/(:num)', 'FrontService::news_get_single/$1');
            $routes->get('category/(:any)', 'FrontService::news_get_by_category/$1');
            $routes->get('categories', 'FrontService::news_get_by_categories');
            $routes->post('posts', 'FrontService::fetch_posts');
        });

        $routes->group('sponsor', static function ($routes) {
            $routes->get('all', 'FrontService::sponsor_get_all');
        });

        $routes->group('events', static function ($routes) {
            $routes->get('all', 'FrontService::events_get_all');
            $routes->get('get/(:num)', 'FrontService::events_get_single/$1');
        });

        $routes->group('directory', static function ($routes) {
            $routes->post('image_upload', 'FrontService::upload_directory_image');
            $routes->get('category1', 'FrontService::directory_get_by_category1');
            $routes->get('get-category', 'FrontService::directory_get_by_category2');
            $routes->get('get-category-by-sub/(:num)', 'FrontService::directory_get_by_subcategory/$1');
        });
    });



    $routes->group('geo', ['namespace' => 'App\Controllers\API\Services'], static function ($routes) {
        $routes->group('countries', static function ($routes) {
            $routes->get('/', 'Geoservice::Getcountries');
            $routes->post('states', 'Geoservice::Getstates');
            $routes->post('state/cities', 'Geoservice::Getcities');
        });
    });
});