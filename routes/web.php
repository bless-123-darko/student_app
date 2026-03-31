<?php

/** @var \App\Core\Router $router */

// ── Public ─────────────────────────────────────────────────────────
$router->get('/',              'HomeController@index');
$router->get('/products',      'ProductController@index');
$router->get('/products/{id}', 'ProductController@show');

// ── Auth ────────────────────────────────────────────────────────────
$router->get('/login',    'AuthController@showLogin');
$router->post('/login',   'AuthController@login',    ['CsrfMiddleware']);
$router->get('/register', 'AuthController@showRegister');
$router->post('/register','AuthController@register', ['CsrfMiddleware']);
$router->get('/logout',   'AuthController@logout');

// ── Dashboard redirect ───────────────────────────────────────────────
$router->get('/dashboard', 'HomeController@dashboard', ['AuthMiddleware']);

// ── Buyer ────────────────────────────────────────────────────────────
$router->get('/buyer/dashboard', 'HomeController@buyerDashboard', ['AuthMiddleware']);
$router->get('/buyer/orders',    'OrderController@buyerOrders',   ['AuthMiddleware']);

// ── Cart ─────────────────────────────────────────────────────────────
$router->get('/cart',          'CartController@index',  ['AuthMiddleware']);
$router->post('/cart/add',     'CartController@add',    ['AuthMiddleware']);
$router->post('/cart/update',  'CartController@update', ['AuthMiddleware']);
$router->post('/cart/remove',  'CartController@remove', ['AuthMiddleware']);
$router->post('/cart/clear',   'CartController@clear',  ['AuthMiddleware']);

// ── Orders ───────────────────────────────────────────────────────────
$router->get('/checkout',                     'OrderController@checkout',       ['AuthMiddleware']);
$router->post('/orders/place',                'OrderController@placeOrder',     ['AuthMiddleware', 'CsrfMiddleware']);
$router->get('/orders/{id}',                  'OrderController@show',           ['AuthMiddleware']);
$router->post('/orders/{id}/confirm',         'OrderController@confirmDelivery',['AuthMiddleware', 'CsrfMiddleware']);
$router->post('/orders/{id}/dispute',         'OrderController@raiseDispute',   ['AuthMiddleware', 'CsrfMiddleware']);
$router->post('/orders/{id}/review',          'OrderController@leaveReview',    ['AuthMiddleware', 'CsrfMiddleware']);

// ── Payment callbacks ────────────────────────────────────────────────
$router->get('/payment/callback/paystack',    'OrderController@paystackCallback');
$router->post('/webhooks/paystack',           'OrderController@paystackWebhook');

// ── Chat ─────────────────────────────────────────────────────────────
$router->get('/chat',                   'ChatController@inbox',        ['AuthMiddleware']);
$router->get('/chat/{user_id}',         'ChatController@conversation', ['AuthMiddleware']);
$router->post('/chat/send',             'ChatController@send',         ['AuthMiddleware']);
$router->get('/chat/{user_id}/poll',    'ChatController@poll',         ['AuthMiddleware']);

// ── Seller ───────────────────────────────────────────────────────────
$router->get('/seller/dashboard',            'SellerController@dashboard',    ['AuthMiddleware']);
$router->get('/seller/business/create',      'SellerController@createBusiness',['AuthMiddleware']);
$router->post('/seller/business/store',      'SellerController@storeBusiness', ['AuthMiddleware','CsrfMiddleware']);
$router->get('/seller/business/edit',        'SellerController@editBusiness',  ['AuthMiddleware']);
$router->post('/seller/business/update',     'SellerController@updateBusiness',['AuthMiddleware','CsrfMiddleware']);
$router->get('/seller/products',             'ProductController@sellerList',   ['AuthMiddleware']);
$router->get('/seller/products/create',      'ProductController@create',       ['AuthMiddleware']);
$router->post('/seller/products/store',      'ProductController@store',        ['AuthMiddleware','CsrfMiddleware']);
$router->get('/seller/products/{id}/edit',   'ProductController@edit',         ['AuthMiddleware']);
$router->post('/seller/products/{id}/update','ProductController@update',       ['AuthMiddleware','CsrfMiddleware']);
$router->post('/seller/products/{id}/delete','ProductController@destroy',      ['AuthMiddleware','CsrfMiddleware']);
$router->get('/seller/orders',               'OrderController@sellerOrders',   ['AuthMiddleware']);
$router->post('/seller/orders/{id}/status',  'OrderController@updateStatus',   ['AuthMiddleware','CsrfMiddleware']);
$router->get('/seller/wallet',               'SellerController@wallet',        ['AuthMiddleware']);

// ── Admin ─────────────────────────────────────────────────────────────
$router->get('/admin/dashboard',             'AdminController@dashboard',       ['AuthMiddleware']);
$router->get('/admin/approvals',             'AdminController@approvals',       ['AuthMiddleware']);
$router->get('/admin/users',                 'AdminController@users',           ['AuthMiddleware']);
$router->get('/admin/messages',              'AdminController@messages',        ['AuthMiddleware']);
$router->post('/admin/messages/broadcast',   'AdminController@broadcastToSellers', ['AuthMiddleware', 'CsrfMiddleware']);
$router->get('/admin/sellers/pending',       'AdminController@pendingSellers',  ['AuthMiddleware']);
$router->post('/admin/sellers/{id}/verify',  'AdminController@verifySeller',    ['AuthMiddleware','CsrfMiddleware']);
$router->post('/admin/users/{id}/toggle',    'AdminController@toggleUser',      ['AuthMiddleware','CsrfMiddleware']);
$router->get('/admin/businesses',            'AdminController@businesses',      ['AuthMiddleware']);
$router->post('/admin/businesses/{id}/approve','AdminController@approveBusiness',['AuthMiddleware','CsrfMiddleware']);
$router->get('/admin/orders',                'AdminController@orders',          ['AuthMiddleware']);
$router->get('/admin/disputes',              'AdminController@disputes',        ['AuthMiddleware']);
$router->get('/admin/disputes/{id}',         'AdminController@disputeDetail',   ['AuthMiddleware']);
$router->post('/admin/disputes/{id}/resolve','AdminController@resolveDispute',  ['AuthMiddleware','CsrfMiddleware']);
$router->get('/admin/analytics',             'AdminController@analytics',       ['AuthMiddleware']);
