<?php
return [
 'db'=>['host'=>'localhost','name'=>'bd_barta_epaper_v2','user'=>'root','pass'=>'','charset'=>'utf8mb4'],
 'app'=>['name'=>'BD BARTA','timezone'=>'Asia/Dhaka','base_url'=>''],
 'media'=>['root'=>__DIR__.'/../uploads','page_width'=>1800,'page_quality'=>86,'max_pdf_mb'=>80],
 'pdf'=>['driver'=>'pdftoppm','binary'=>'pdftoppm','format'=>'webp','webp_quality'=>86]
];
