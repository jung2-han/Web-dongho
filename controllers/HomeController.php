<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class HomeController {
    public static function index() {
        // Sản phẩm mới nhất
        $newProducts  = Product::all(12, 0);

        // Đồng hồ nam/nữ (dùng slug danh mục 'nam' / 'nu')
        $maleProducts   = Product::byCategorySlug('nam', 8, 0);
        $femaleProducts = Product::byCategorySlug('nu', 8, 0);

        // Truyền xuống view
        require __DIR__ . '/../views/home.php';
    }
}
