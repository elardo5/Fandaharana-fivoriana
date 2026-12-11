<?php
namespace App\Controller;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\{Request,JsonResponse};
class StateController {
#[Route('/api/state',methods:['GET','PUT'])]
public function state(Request $r): JsonResponse {
$key=$_ENV['SYNC_KEY']??''; if(strlen($key)<24 || !hash_equals('Bearer '.$key,$r->headers->get('Authorization',''))) return new JsonResponse(['error'=>'Unauthorized'],401);
$db=new \PDO($_ENV['DB_DSN'],$_ENV['DB_USER'],$_ENV['DB_PASSWORD'],[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION]);
if($r->isMethod('PUT')){ $raw=$r->getContent();$d=json_decode($raw,true);if(strlen($raw)>2000000||!is_array($d['weeks']??null)||!is_array($d['members']??null))return new JsonResponse(['error'=>'Invalid data'],400);$db->prepare('INSERT INTO app_state(id,payload) VALUES(1,?) ON DUPLICATE KEY UPDATE payload=VALUES(payload)')->execute([$raw]);return new JsonResponse(['ok'=>true]);}
return new JsonResponse(json_decode($db->query('SELECT payload FROM app_state WHERE id=1')->fetchColumn()?:'{"weeks":[],"members":[]}',true));}}
