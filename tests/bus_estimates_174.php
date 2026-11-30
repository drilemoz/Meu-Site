<?php
require_once __DIR__.'/../app/bus_estimates.php';
function check174($ok){if(!$ok)throw new RuntimeException('Estimativa incorreta');}
$t=['origin_city'=>'Iguatama','destination_city'=>'Arcos','company'=>'Teixeira','departs_at'=>new DateTimeImmutable('2026-11-30 23:50:00'),'arrives_at'=>null];
$r=$t+['route_id'=>1,'origin_minutes'=>0,'destination_minutes'=>40];
check174(bus_estimate_minutes($t,[$r])===40);
check174(bus_estimate_minutes($t,[array_replace($r,['company'=>'Outra'])])===null);
check174(bus_estimate_minutes($t,[array_replace($r,['destination_minutes'=>null])])===null);
check174(bus_estimate_minutes($t,[])===null);
check174(bus_estimate_minutes($t,[$r,array_replace($r,['route_id'=>2,'destination_minutes'=>50])])===45);
$t['estimated_arrival']=$t['departs_at']->modify('+40 minutes');
check174(bus_display_arrival($t)->format('d H:i')==='01 00:30');
check174(bus_display_duration($t)==='Duração estimada: 40 min');
$t['arrives_at']=$t['departs_at']->modify('+30 minutes');
check174(bus_display_duration($t)==='Duração: 30 min');
echo "8 verificações de estimativas aprovadas.\n";
