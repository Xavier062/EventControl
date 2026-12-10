<?php
namespace App\Controller;
use App\Service\LocacaoService;
use App\Http\{Request,Response};
final class LocacaoController {
 public function __construct(private readonly LocacaoService $service){}
 public function index(string $t):Response{return Response::json(['data'=>$this->service->repo->listar($t)]);}
 public function show(string $t,int $id):Response{return Response::json(['data'=>$this->service->repo->buscar($t,$id)]);}
 public function save(string $t,Request $r,?int $id=null):Response{return Response::json(['data'=>$this->service->salvar($t,$r->json(),$id)],$id===null?201:200);}
 public function delete(string $t,int $id):Response{$this->service->repo->excluir($t,$id);return Response::noContent();}
}
