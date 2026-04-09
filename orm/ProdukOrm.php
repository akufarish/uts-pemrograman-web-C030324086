<?php
require_once __DIR__ . '/config.php';

class ProdukOrm extends Model
{
    public static $_table = 'produk';
    public static $_id_column = 'id_produk';
}