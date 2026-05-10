<?php
$files = [
    'application/views/user/layouts/header.php',
    'application/views/thanhtoan/layouts/header.php',
    'application/views/product/layouts/header.php',
    'application/views/news/layouts/header.php',
    'application/views/layouts/header.php',
    'application/views/errors/html/layouts/header.php',
    'application/views/contact/layouts/header.php',
    'application/views/cart/layouts/header.php',
];

$adminLink = '<div><a href="<?php echo base_url(\'admin/\'); ?>" title="Trang Quản Trị"><i class="fas fa-user-shield"></i> Admin</a></div>';
$adminLinkDiv = '<div style="margin-left: 15px;">
									<a href="<?php echo base_url(\'admin/\'); ?>" title="Trang Quản Trị">
										<i class="fas fa-user-shield"></i> Admin
									</a>
								</div>';

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);

    // Replace the block for layout with "<div><a href="..." >Đăng Xuất</a></div>" and "Đăng Ký"
    // For dang-xuat (all variations)
    $content = preg_replace(
        '/(<div><a href="<\?php echo base_url\([\'"]dang-xuat\/?[\'"]\);? \?>">Đăng Xuất<\/a><\/div>\s*)(<\/div>)/',
        "$1\t$adminLink\n\t\t\t\t\t\t\t\t$2",
        $content
    );
    
    // For dang-ky (all variations) inside a div
    $content = preg_replace(
        '/(<div><a href="<\?php echo base_url\([\'"]dang-ky\/?[\'"]\);? \?>">Đăng Ký<\/a><\/div>\s*)(<\/div>)/',
        "$1\t$adminLink\n\t\t\t\t\t\t\t\t$2",
        $content
    );

    // For errors/html/layouts/header.php
    $content = preg_replace(
        '/(<div><a href="#">Đăng Xuất<\/a><\/div>\s*)(<\/div>)/',
        "$1\t$adminLink\n\t\t\t\t\t\t\t\t$2",
        $content
    );
    $content = preg_replace(
        '/(<div><a href="#">Đăng Ký<\/a><\/div>\s*)(<\/div>)/',
        "$1\t$adminLink\n\t\t\t\t\t\t\t\t$2",
        $content
    );

    // For the view_index.php style in product, news, contact headers
    if (strpos($content, '<a href="<?php echo base_url(\'/dang-ky/\') ?>">Đăng Ký</a>') !== false) {
        $content = preg_replace(
            '/(<\?php } \?>\s*<\/div>\s*)(<\/div>)/',
            "$1$adminLinkDiv\n\t\t\t\t\t\t\t$2",
            $content
        );
    }

    file_put_contents($file, $content);
    echo "Updated $file\n";
}
