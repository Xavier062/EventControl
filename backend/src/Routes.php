<?php
namespace App;
use App\Http\{Router,Request,Response};
final class Routes {
 public static function register(Router $router,callable $controller):void {
  $router->get('/health',fn()=>Response::json(['status'=>'ok']));
  foreach(['clientes','equipamentos','pedidos'] as $t){
   $router->get('/'.$t,fn()=>$controller()->index($t));
   $router->post('/'.$t,fn(Request $r)=>$controller()->save($t,$r));
   $router->get('/'.$t.'/{id:int}',fn(Request $r,array $p)=>$controller()->show($t,(int)$p['id']));
   $router->put('/'.$t.'/{id:int}',fn(Request $r,array $p)=>$controller()->save($t,$r,(int)$p['id']));
   $router->delete('/'.$t.'/{id:int}',fn(Request $r,array $p)=>$controller()->delete($t,(int)$p['id']));
  }
 }
}
