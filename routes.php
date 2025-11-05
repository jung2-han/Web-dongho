<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
function resolve_route(string $r): array {
  $map = [
    ''              => ['ProductController','home'],
    'products'      => ['ProductController','list'],
    'product'       => ['ProductController','detail'],   // ?id=
    'product/review/add' => ['ProductController','addReview'],
    'search'        => ['ProductController','search'],
  'search/suggest' => ['ProductController','suggest'],

    'login'         => ['AuthController','login'],
    'register'      => ['AuthController','register'],
    'logout'        => ['AuthController','logout'],
    'forgot'        => ['AuthController','forgot'],

    'cart'          => ['CartController','index'],
    'cart/add'      => ['CartController','add'],
    'cart/update'      => ['CartController','update'],
  'cart/update-all'  => ['CartController','updateAll'],
    'cart/remove'      => ['CartController','remove'], 
    'cart/del'      => ['CartController','delete'],
    'cart/inc'      => ['CartController','inc'],
    'cart/dec'      => ['CartController','dec'],
    'my-orders'     => ['OrderController','index'],
    'checkout'      => ['CartController','checkout'],
    'checkout/submit'  => ['CartController','submitCheckout'],
    // Admin
    'admin'               => ['AdminController','dashboard'],
    'admin/stats'         => ['AdminController','stats'],
  'admin/stats/export'  => ['AdminController','exportStats'],
    'admin/products'      => ['AdminController','products'],
    'admin/product/new'   => ['AdminController','productForm'],
    'admin/product/edit'  => ['AdminController','productForm'], // ?id=
    'admin/product/save'  => ['AdminController','productSave'],
    'admin/product/del'   => ['AdminController','productDelete'],

    'admin/categories'    => ['AdminController','categories'],
    'admin/category/save' => ['AdminController','categorySave'],
    'admin/category/del'  => ['AdminController','categoryDelete'],

    'admin/orders'        => ['AdminController','orders'],
    'admin/order/view'    => ['AdminController','orderView'],   // ?id=
    'admin/order/update-status' => ['AdminController','orderUpdateStatus'],
    'admin/review/del'    => ['AdminController','reviewDelete'],
    
    'admin/users'         => ['AdminController','users'],
    'admin/user/save'     => ['AdminController','userSave'],
    'admin/user/del'      => ['AdminController','userDelete'],
    'admin/user/update-role' => ['AdminController','userUpdateRole'],
    
    'admin/reviews'       => ['AdminController','reviews'],
    'account'        => ['AccountController','index'],
    //user
    'account/info'   => ['AccountController','info'],
    'account/edit'   => ['AccountController','edit'],
    'account/update' => ['AccountController','update'],

    'about' => ['PageController', 'about'],

    'news' => ['PageController', 'news'],


  ];
  return $map[$r] ?? $map[''];
}
