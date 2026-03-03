<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan."]);
    exit;
}

include_once '../config/Database.php';
include_once '../models/Produk.php';

$database = new Database();
$db = $database->getConnection();
$produk = new Produk($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->kode_barang) && !empty($data->nama_barang) && !empty($data->harga) && isset($data->stok)) {
    $produk->kode_barang = $data->kode_barang;
    $produk->nama_barang = $data->nama_barang;
    $produk->harga = $data->harga;
    $produk->stok = $data->stok; 

    if($produk->create()) {
        http_response_code(201);
        echo json_encode(array("message" => "Produk berhasil ditambahkan."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Gagal menambahkan produk."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Data tidak lengkap."));
}
?>