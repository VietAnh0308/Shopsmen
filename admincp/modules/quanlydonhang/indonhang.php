<?php
require('../../../tfpdf.php');
require("../../config/config.php");
function bodau($str){
    $coDau = array("á","à","ạ","ả","ã","â","ấ","ầ","ậ","ẩ","ẫ","ă","ắ","ằ",
        "ặ","ẳ","ẵ","é","è","ẹ","ẻ","ẽ","ê","ế","ề","ệ","ể","ễ",
        "í","ì","ị","ỉ","ĩ","ó","ò","ọ","ỏ","õ","ô","ố","ồ","ộ",
        "ổ","ỗ","ơ","ớ","ờ","ợ","ở","ỡ","ú","ù","ụ","ủ","ũ","ư",
        "ứ","ừ","ự","ử","ữ","ý","ỳ","ỵ","ỷ","ỹ","đ",
        "Á","À","Ạ","Ả","Ã","Â","Ấ","Ầ","Ậ","Ẩ","Ẫ","Ă","Ắ","Ằ",
        "Ặ","Ẳ","Ẵ","É","È","Ẹ","Ẻ","Ẽ","Ê","Ế","Ề","Ệ","Ể","Ễ",
        "Í","Ì","Ị","Ỉ","Ĩ","Ó","Ò","Ọ","Ỏ","Õ","Ô","Ố","Ồ","Ộ",
        "Ổ","Ỗ","Ơ","Ớ","Ờ","Ợ","Ở","Ỡ","Ú","Ù","Ụ","Ủ","Ũ","Ư",
        "Ứ","Ừ","Ự","Ử","Ữ","Ý","Ỳ","Ỵ","Ỷ","Ỹ","Đ");
    $khongDau = array("a","a","a","a","a","a","a","a","a","a","a","a","a","a",
        "a","a","a","e","e","e","e","e","e","e","e","e","e","e",
        "i","i","i","i","i","o","o","o","o","o","o","o","o","o",
        "o","o","o","o","o","o","o","u","u","u","u","u","u","u",
        "u","u","u","u","u","y","y","y","y","y","d",
        "A","A","A","A","A","A","A","A","A","A","A","A","A","A",
        "A","A","A","E","E","E","E","E","E","E","E","E","E","E",
        "I","I","I","I","I","O","O","O","O","O","O","O","O","O",
        "O","O","O","O","O","O","O","U","U","U","U","U","U","U",
        "U","U","U","U","U","Y","Y","Y","Y","Y","D");

    return str_replace($coDau,$khongDau,$str);
}


// Lấy đơn hàng
$sql = "
SELECT * FROM tbl_cart_details
JOIN tbl_sanpham ON tbl_cart_details.id_sanpham = tbl_sanpham.id_sanpham
WHERE tbl_cart_details.code_cart = '$_GET[code]'
ORDER BY id_cart_details DESC
";
$query = mysqli_query($mysqli, $sql);

// PDF
$pdf = new tFPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',12);

// =====================
// HEADER
// =====================
$pdf->SetFont("Arial","B",18);
$pdf->Cell(0,10,"HOA DON BAN HANG",0,1,"C");

$pdf->SetFont("Arial","",12);
$pdf->Cell(0,6,"Website: SHOPSMEN",0,1,"C");
$pdf->Ln(5);

// =====================
// THONG TIN DON
// =====================
$pdf->SetFont("Arial","B",12);
$pdf->Cell(0,7,"Thong tin don hang:",0,1);

$pdf->SetFont("Arial","",12);
$pdf->Cell(40,7,"Ma don hang:",0,0);
$pdf->Cell(40,7,bodau($_GET['code']),0,1);
$pdf->Ln(3);

// =====================
// BANG SAN PHAM
// =====================
$pdf->SetFillColor(230,230,230);
$pdf->SetFont("Arial","B",12);

$pdf->Cell(10,10,"#",1,0,"C",true);
$pdf->Cell(90,10,"Ten san pham",1,0,"C",true);
$pdf->Cell(20,10,"SL",1,0,"C",true);
$pdf->Cell(30,10,"Gia",1,0,"C",true);
$pdf->Cell(40,10,"Thanh tien",1,1,"C",true);

$pdf->SetFont("Arial","",12);

$i = 1;
$tong = 0;

while ($row = mysqli_fetch_array($query)){
    $thanhtien = $row['soluongmua'] * $row['giasp'];
    $tong += $thanhtien;

    $pdf->Cell(10,10,$i++,1,0,"C");
    $pdf->Cell(90,10,bodau($row['tensanpham']),1,0);
    $pdf->Cell(20,10,$row['soluongmua'],1,0,"C");
    $pdf->Cell(30,10,number_format($row['giasp'])." VND",1,0,"R");
    $pdf->Cell(40,10,number_format($thanhtien)." VND",1,1,"R");

}

// =====================
// TONG CONG
// =====================
$pdf->SetFont("Arial","B",12);
$pdf->Cell(150,10,"Tong cong:",1,0,"R");
$pdf->Cell(0,10,number_format($tong)." VND",1,1,"R");
$pdf->Ln(10);

// =====================
// FOOTER
// =====================
$pdf->SetFont("Arial","",11);
$pdf->MultiCell(0,7,bodau("Cam on ban da mua hang tai SHOSMEN!"));
$pdf->Ln(3);
$pdf->SetFont("Arial","I",10);
$pdf->Cell(0,6,"Hoa don duoc tao tu dong - Khong can ky ten",0,1,"C");

$pdf->Output();
?>
