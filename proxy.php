<?php
header('Content-Type: application/json; charset=UTF-8');
$url='http://lab.vntu.org/api-server/lab7.php';$res=false;
if(function_exists('curl_init')){$ch=curl_init($url);curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);curl_setopt($ch,CURLOPT_TIMEOUT,8);curl_setopt($ch,CURLOPT_FOLLOWLOCATION,true);$res=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);if($res!==false&&$code>=200&&$code<300){echo $res;exit;}}
$res=@file_get_contents($url,false,stream_context_create(['http'=>['timeout'=>8,'method'=>'GET']]));
if($res!==false){echo $res;exit;}
http_response_code(502);echo json_encode(['error'=>'Не вдалося отримати дані з API'],JSON_UNESCAPED_UNICODE);