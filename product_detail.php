<?php 
require_once __DIR__ . '/connect.php'; 
session_start(); 

// Lấy thông tin user
$user_data = null;
if (isset($_SESSION["username"])) {
    $user_info = "SELECT * FROM login WHERE username = '" . $_SESSION["username"] . "'";
    $result_user = mysqli_query($conn, $user_info);
    $user_data = mysqli_fetch_array($result_user);
}

// Lấy id sản phẩm từ URL
$product_id = $_GET['id'] ?? 0;
$product_id = (int)$product_id; // tránh lỗi SQL Injection

// Truy vấn sản phẩm
$sql = "SELECT id, name, price, old_price, image_url, description FROM products WHERE id = $product_id LIMIT 1";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Sản phẩm không tồn tại'; ?> - AppleStore</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/logo1.png">
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="top-row">
            <div class="left-section">
                <a href="index.php" class="logo-container" style="cursor: pointer;" title="Về trang chủ">
                    <div class="logo-box">
                        <div class="logo-wave">M</div>
                    </div>
                    <span class="logo-text">AppleStore</span>
                </a>
                <div class="apple-reseller">
                    <i class="bi bi-apple"></i>
                    <div class="reseller-text">
                        <span>Authorised</span>
                        <span>Reseller</span>
                    </div>
                </div>
            </div>
            <div class="search-section">
                <div class="search-bar">
                    <i class="search-icon bi bi-search"></i>
                    <input type="text" placeholder="Bạn tìm gì..." class="search-input">
                </div>
            </div>
            <div class="right-section">
                <div class="cart-account">
                    <div class="cart">
                        <i class="bi bi-cart"></i>
                        <span>Giỏ hàng</span>
                    </div>
                    <div class="account">
                        <?php if ($user_data): ?>
                            <i class="bi bi-person-circle"></i>
                            <ul class="account-menu">
                                <li><span style="color: #fff; font-weight: 600;"><?php echo htmlspecialchars($user_data['fullname']); ?></span></li>
                                <?php if ($user_data['usertype'] == 'admin'): ?>
                                    <li><a href="../admin/adminhome.php">Quản trị</a></li>
                                <?php endif; ?>
                                <li><a href="../logout/logout.php">Đăng xuất</a></li>
                            </ul>
                        <?php else: ?>
                            <i class="bi bi-person-circle"></i>
                            <ul class="account-menu">
                                <li><a href="../login/login.php">Đăng nhập</a></li>
                                <li><a href="../register/register.php">Đăng ký</a></li>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom-row">
            <nav class="nav-menu">
                <a href="product.php?category=iphone" class="nav-item">iPhone</a>
                <a href="product.php?category=ipad" class="nav-item">iPad</a>
                <a href="product.php?category=am-thanh" class="nav-item">Âm thanh</a>
                <a href="#" class="nav-item">Tin Tức</a>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main>
        <div class="container my-5">
            <?php if ($product): ?>
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Trang chủ</a></li>
                        <li class="breadcrumb-item"><a href="product.php" class="text-decoration-none">Sản phẩm</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
                    </ol>
                </nav>

                <div class="row">
                    <!-- Hình ảnh sản phẩm -->
                    <div class="col-lg-6">
                        <div class="product-image-container">
                            <div class="main-image mb-3">
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="img-fluid rounded shadow-lg product-main-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <!-- Thumbnail carousel -->
                            <div class="thumbnail-carousel">
                                <div class="d-flex gap-2 overflow-auto pb-2">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="thumbnail-img active" alt="View 1">
                                    <img src="https://shopdunk.com/images/thumbs/0028457_midnight_550.jpeg" class="thumbnail-img" alt="View 2">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="thumbnail-img" alt="View 3">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="thumbnail-img" alt="View 4">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thông tin sản phẩm -->
                    <div class="col-lg-6">
                        <div class="product-info">
                            <h2 class="h3 fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h2>
                            
                            <!-- Giá sản phẩm -->
                            <div class="price-section mb-4">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <span class="current-price"><?php echo number_format($product['price'], 0, ',', '.'); ?>₫</span>
                                    <?php if ($product['old_price']): ?>
                                        <span class="old-price"><?php echo number_format($product['old_price'], 0, ',', '.'); ?>₫</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Dung lượng -->
                            <div class="storage-section mb-4">
                                <label class="form-label fw-semibold">Dung Lượng:</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    <button class="btn btn-outline-primary storage-btn active" data-storage="128">128GB</button>
                                    <button class="btn btn-outline-secondary storage-btn" data-storage="256">256GB</button>
                                    <button class="btn btn-outline-secondary storage-btn" data-storage="512">512GB</button>
                                    <button class="btn btn-outline-secondary storage-btn" data-storage="1024">1TB</button>
                                </div>
                            </div>

                            <!-- Màu sắc -->
                            <div class="color-section mb-4">
                                <label class="form-label fw-semibold">Màu sắc:</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    <div class="color-option active" data-color="purple" style="background-color: #8B5CF6; width: 40px; height: 40px; border-radius: 50%; border: 3px solid #007bff; cursor: pointer;"></div>
                                    <div class="color-option" data-color="blue" style="background-color: #60A5FA; width: 40px; height: 40px; border-radius: 50%; border: 3px solid #e9ecef; cursor: pointer;"></div>
                                    <div class="color-option" data-color="gray" style="background-color: #9CA3AF; width: 40px; height: 40px; border-radius: 50%; border: 3px solid #e9ecef; cursor: pointer;"></div>
                                    <div class="color-option" data-color="gold" style="background-color: #FCD34D; width: 40px; height: 40px; border-radius: 50%; border: 3px solid #e9ecef; cursor: pointer;"></div>
                                </div>
                            </div>

                            <!-- Mô tả -->
                            <div class="description-section mb-4">
                                <p class="text-muted">
                                    <?php echo nl2br(htmlspecialchars($product['description'] ?? 'Chưa có mô tả cho sản phẩm này.')); ?>
                                </p>
                            </div>

                            <!-- Nút hành động -->
                            <div class="action-buttons">
                                <a href="cart.php?add=<?php echo $product['id']; ?>" class="btn btn-primary btn-lg me-3">
                                    <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                                </a>
                                <a href="#" class="btn btn-outline-primary btn-lg">
                                    Mua ngay
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">Sản phẩm không tồn tại hoặc đã bị xóa.</div>
            <?php endif; ?>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-light pt-5 pb-3">
        <div class="container">
            <div class="row gy-4">
                <!-- Giới thiệu -->
                <div class="col-12 col-md-6 col-lg-4">
                    <h5 class="mb-3 fw-bold"><i class="bi bi-apple"> AppleStore</i></h5>
                    <p>Chuyên cung cấp các sản phẩm Apple chính hãng</p>
                    <p>Uy tín - Chất lượng - Bảo hành chính hãng</p>
                    <p class="mb-0">Địa chỉ: 256 Nguyễn Văn Cừ, Quận Ninh Kiều, Thành phố Cần Thơ</p>
                </div>

                <!-- Menu -->
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="mb-3">Menu</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-decoration-none text-light">Trang chủ</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Sản phẩm</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Khuyến mãi</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Liên hệ</a></li>
                    </ul>
                </div>

                <!-- More -->
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="mb-3">More</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Giới thiệu</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Tuyển dụng</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="mb-3">Categories</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="product.php?category=iphone" class="text-decoration-none text-light">iPhone</a></li>
                        <li class="mb-2"><a href="product.php?category=ipad" class="text-decoration-none text-light">iPad</a></li>
                        <li class="mb-2"><a href="product.php?category=mac" class="text-decoration-none text-light">Audio</a></li>
                    </ul>
                </div>

                <!-- Social -->
                <div class="col-12 col-md-6 col-lg-2 text-md-start ">
                    <h6 class="mb-3">Kết nối</h6>
                    <div>
                        <a href="https://www.facebook.com/ha.le.minh.354489/" class="text-light me-3 fs-4" target="_blank"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/_lee.minh/" class="text-light me-3 fs-4" target="_blank"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light me-3 fs-4"><i class="bi bi-pinterest"></i></a>
                        <a href="#" class="text-light fs-4"><i class="bi bi-linkedin"></i></a>
                    </div>
                    <h6 class="mt-3">Hotline: 0359442343</h6>
                </div>
            </div>

            <!-- Gạch ngăn -->
            <hr class="border-secondary my-4">

            <!-- Bản quyền -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="mb-2 mb-md-0">© 2025 AppleStore. All rights reserved.</p>
                <div>
                    <a href="#" class="text-decoration-none text-light me-3">Terms of Use</a>
                    <a href="#" class="text-decoration-none text-light">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>