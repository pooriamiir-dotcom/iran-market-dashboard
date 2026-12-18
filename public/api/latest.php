<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=45');

$cacheDir = __DIR__ . '/cache';
$cacheFile = $cacheDir . '/latest.json';
$cacheTtl = 45;
$staleGrace = 86400;
$sourceUrl = 'https://nerkhara.com/api/v1/latest.json';

if (!is_dir($cacheDir)) { @mkdir($cacheDir, 0755, true); }

function read_cache(string $file): ?array {
    if (!is_file($file)) return null;
    $raw = @file_get_contents($file);
    if (!is_string($raw) || $raw === '') return null;
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? ['raw'=>$raw, 'data'=>$decoded, 'mtime'=>(int) @filemtime($file)] : null;
}

function fetch_source(string $url): array {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER=>true, CURLOPT_FOLLOWLOCATION=>true,
            CURLOPT_CONNECTTIMEOUT=>5, CURLOPT_TIMEOUT=>12,
            CURLOPT_SSL_VERIFYPEER=>true, CURLOPT_SSL_VERIFYHOST=>2,
            CURLOPT_USERAGENT=>'MarketViewDashboard/1.0'
        ]);
        $body=curl_exec($ch); $status=(int) curl_getinfo($ch,CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ['body'=>is_string($body)?$body:'', 'status'=>$status];
    }
    $context=stream_context_create([
        'http'=>['timeout'=>12,'follow_location'=>1,'header'=>"User-Agent: MarketViewDashboard/1.0\r\n"],
        'ssl'=>['verify_peer'=>true,'verify_peer_name'=>true]
    ]);
    $body=@file_get_contents($url,false,$context); $status=0;
    if(isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/',$http_response_header[0],$m)) $status=(int)$m[1];
    return ['body'=>is_string($body)?$body:'','status'=>$status];
}

$cached=read_cache($cacheFile);
if($cached!==null && (time()-$cached['mtime'])<=$cacheTtl) {
    header('X-Feed-Cache: HIT'); echo $cached['raw']; exit;
}
$remote=fetch_source($sourceUrl); $parsed=json_decode($remote['body'],true);
if($remote['status']===200 && is_array($parsed) && isset($parsed['items']) && is_array($parsed['items'])) {
    @file_put_contents($cacheFile.'.tmp',$remote['body'],LOCK_EX);
    @rename($cacheFile.'.tmp',$cacheFile);
    header('X-Feed-Cache: MISS'); echo $remote['body']; exit;
}
if($cached!==null && (time()-$cached['mtime'])<=$staleGrace) {
    $cached['data']['stale']=true;
    header('X-Feed-Cache: STALE');
    echo json_encode($cached['data'],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); exit;
}
http_response_code(502);
echo json_encode(['ok'=>false,'error'=>'منبع قیمت موقتاً در دسترس نیست.','source_status'=>$remote['status']],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
