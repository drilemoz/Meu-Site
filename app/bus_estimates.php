<?php
declare(strict_types=1);
require_once __DIR__.'/bus.php';
/** Estimate only from registered comparable schedules, never from invented distances. */
function bus_estimate_minutes(array $trip,array $routes): ?int {
    $company=trim((string)($trip['company']??''));
    if($company==='')return null;
    $samples=[];
    foreach($routes as $r){
        if(($r['origin_city']??null)!==($trip['origin_city']??null)||($r['destination_city']??null)!==($trip['destination_city']??null)||strcasecmp(trim((string)($r['company']??'')),$company)!==0)continue;
        if(($r['origin_minutes']??null)===null||($r['destination_minutes']??null)===null)continue;
        $n=(int)$r['destination_minutes']-(int)$r['origin_minutes'];
        if($n>0&&$n<=10080)$samples[(int)$r['route_id']]=$n;
    }
    if(!$samples)return null;
    sort($samples,SORT_NUMERIC);$count=count($samples);
    return (int)round(($samples[intdiv($count-1,2)]+$samples[intdiv($count,2)])/2);
}
function bus_attach_estimates(PDO $db,array $trips): array {
    $cache=[];
    foreach($trips as &$trip){
        if($trip['arrives_at']!==null)continue;
        $key=json_encode([$trip['origin_city'],$trip['destination_city']]);
        if(!array_key_exists($key,$cache)){
            try{$cache[$key]=bus_matching_routes($db,$trip['origin_city'],$trip['destination_city']);}catch(PDOException){$cache[$key]=[];}
        }
        $minutes=bus_estimate_minutes($trip,$cache[$key]);
        if($minutes!==null)$trip['estimated_arrival']=$trip['departs_at']->modify('+'.$minutes.' minutes');
    }
    unset($trip);return $trips;
}
function bus_display_arrival(array $trip): ?DateTimeImmutable {return $trip['arrives_at']??$trip['estimated_arrival']??null;}
function bus_display_duration(array $trip): string {
    $label=bus_duration_label($trip['departs_at'],bus_display_arrival($trip));
    return !isset($trip['arrives_at'])&&isset($trip['estimated_arrival'])?str_replace('Duração:','Duração estimada:',$label):$label;
}
