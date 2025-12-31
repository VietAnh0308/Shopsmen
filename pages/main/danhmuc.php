<?php
// Lấy id danh mục, ép kiểu để tránh SQL Injection
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Lấy thông tin danh mục
$sql_cate = "SELECT * FROM tbl_danhmuc WHERE id_danhmuc=$id LIMIT 1";
$query_cate = mysqli_query($mysqli, $sql_cate);
$row_title = mysqli_fetch_array($query_cate);

// Xử lý lọc & sắp xếp
if (isset($_GET['sapxep']) && $_GET['sapxep'] == 0) {
    $sql_pro = "SELECT * FROM tbl_sanpham WHERE id_danhmuc=$id ORDER BY giasp ASC";
} elseif (isset($_GET['sapxep']) && $_GET['sapxep'] == 1) {
    $sql_pro = "SELECT * FROM tbl_sanpham WHERE id_danhmuc=$id ORDER BY giasp DESC";
} elseif (isset($_GET['tinhtrang'])) {
    $tinhtrang = (int)$_GET['tinhtrang'];
    $sql_pro = "SELECT * FROM tbl_sanpham WHERE id_danhmuc=$id AND loaihang=$tinhtrang ORDER BY id_sanpham DESC";
} elseif (isset($_GET['uudai'])) {
    $uudai = (int)$_GET['uudai'];
    $sql_pro = "SELECT * FROM tbl_sanpham WHERE id_danhmuc=$id AND giamgia=$uudai ORDER BY id_sanpham DESC";
} else {
    $sql_pro = "SELECT * FROM tbl_sanpham WHERE id_danhmuc=$id ORDER BY id_sanpham DESC";
}

$query_pro = mysqli_query($mysqli, $sql_pro);
?>

<style>
  .loc {
    display: flex; 
    gap: 10px;
    margin-bottom: 20px;
  }

  .price_goc {
    text-align: center;
    text-decoration: line-through;
    /* Gạch ngang giá gốc */
    color: #999;
    /* Màu chữ của giá gốc */
    font-size: 16px;
    /* Kích thước chữ của giá gốc */
    margin-top: 5px;
  }

  .product_list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
    list-style: none;
    padding: 0;
  }

  .product_list li {
    list-style: none;
  }

  .card {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 10px;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    transition: transform .2s;
  }

  .card:hover {
    transform: translateY(-5px);
  }

  .title_product {
    font-weight: bold;
    text-align: center;
    margin-top: 10px;
  }

  .price_product {
    color: red;
    font-weight: bold;
    text-align: center;
  }
</style>

<h3>Sản phẩm: <?php echo $row_title['tendanhmuc'] ?></h3>

<?php $t = isset($_SESSION['trang']) ? $_SESSION['trang'] : 1; ?>

<div class="loc">
  <!-- Dropdown Giá -->
  <div class="dropdown">
    <button class="btn btn-secondary bg-white dropdown-toggle text-dark" type="button" data-bs-toggle="dropdown">
      Giá
    </button>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="?quanly=danhmucsanpham&id=<?php echo $id ?>&sapxep=0&trang=<?php echo $t ?>">Tăng dần</a></li>
      <li><a class="dropdown-item" href="?quanly=danhmucsanpham&id=<?php echo $id ?>&sapxep=1&trang=<?php echo $t ?>">Giảm dần</a></li>
      <li><a class="dropdown-item" href="?quanly=danhmucsanpham&id=<?php echo $id ?>">Bỏ sắp xếp</a></li>
    </ul>
  </div>

  <!-- Dropdown Tình trạng -->
  <div class="dropdown">
    <button class="btn btn-secondary bg-white dropdown-toggle text-dark" type="button" data-bs-toggle="dropdown">
      Tình trạng
    </button>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="?quanly=danhmucsanpham&id=<?php echo $id ?>&tinhtrang=1&trang=<?php echo $t ?>">Mới</a></li>
      <li><a class="dropdown-item" href="?quanly=danhmucsanpham&id=<?php echo $id ?>&tinhtrang=0&trang=<?php echo $t ?>">Giảm giá</a></li>
      <li><a class="dropdown-item" href="?quanly=danhmucsanpham&id=<?php echo $id ?>">Tất cả</a></li>
    </ul>
  </div>

  <!-- Dropdown Ưu đãi -->
  <div class="dropdown">
    <button class="btn btn-secondary bg-white dropdown-toggle text-dark" type="button" data-bs-toggle="dropdown">
      Ưu đãi
    </button>
    <ul class="dropdown-menu">
      <?php
      for ($discount = 10; $discount <= 90; $discount += 10) {
          echo '<li><a class="dropdown-item" href="?quanly=danhmucsanpham&id=' . $id . '&uudai=' . $discount . '&trang=' . $t . '">' . $discount . '%</a></li>';
      }
      ?>
      <li><a class="dropdown-item" href="?quanly=danhmucsanpham&id=<?php echo $id ?>">Tất cả</a></li>
    </ul>
  </div>
</div>


<div class="sp">
  <ul class="product_list">
    <?php while ($row = mysqli_fetch_array($query_pro)) {
      $goc = $row['giasp'] / (1 - $row['giamgia'] / 100);
    ?>
      <li>
        <div class="card" style="position: relative;">
          <a href="index.php?quanly=sanpham&id=<?php echo $row['id_sanpham'] ?>">
            <img class="img img-responsive rounded-1" width="100%" src="admincp/modules/quanlysp/uploads/<?php echo $row['hinhanh'] ?>">
            <p class="title_product"><?php echo $row['tensanpham'] ?></p>
            <p class="price_product">Giá: <?php echo number_format($row['giasp'], 0, ',', '.') . ' VND' ?> </p>
            <?php if ($row['giamgia'] != 0) { ?>
              <p class="price_goc">Giá gốc: <?php echo number_format($goc, 0, ',', '.') . ' VND' ?> </p>
            <?php } ?>
          </a>
          <!-- Icon Mới hoặc Giảm giá -->
          <div class="sale" style="position: absolute;top: -7%;left: -7%;width: 125px;">
            <?php if ($row['loaihang'] == 1) { ?>
              <img width="100%" src="images/new.png" alt="New">
            <?php } else { ?>
              <img width="100%" src="images/sell.png" alt="Sale">
            <?php } ?>
          </div>
          <div class="buy" style="position: absolute;bottom: 5%;right: 5%;">
            <i class="fa-solid fa-cart-shopping fa-beat-fade"></i>
          </div>
         
        </div>
      </li>
    <?php } ?>
  </ul>
</div>
