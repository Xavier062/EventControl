<?php
namespace App\Domain;
use App\Exception\ValidationException;
final class LocacaoValidator {
 public function validar(string $tipo, array $d): array {
  $campos = match($tipo){'clientes'=>['nome','email','telefone'],'equipamentos'=>['nome','codigo','categoria','estoque','diaria'],'pedidos'=>['cliente_id','equipamento_id','quantidade','retirada','devolucao','local','status']};
  $v=[]; $e=[];
  foreach($campos as $c){$v[$c]=is_scalar($d[$c]??null)?trim((string)$d[$c]):''; if($v[$c]==='' || strlen($v[$c])>200) $e[$c]='Informe um valor válido (até 200 caracteres).';}
  if($tipo==='clientes'){
   if(!filter_var($v['email'],FILTER_VALIDATE_EMAIL)) $e['email']='E-mail inválido.';
   if(!preg_match('/^\d{10,11}$/',preg_replace('/\D/','',$v['telefone']))) $e['telefone']='Informe DDD e telefone.';
  }
  foreach(array_intersect($campos,['estoque','quantidade','cliente_id','equipamento_id','diaria']) as $c){$n=filter_var($v[$c],FILTER_VALIDATE_INT); if($n===false || $n<($c==='estoque'?0:1) || $n>100000000) $e[$c]='Número inteiro fora do limite.'; else $v[$c]=$n;}
  if($tipo==='pedidos'){
   foreach(['retirada','devolucao'] as $c){$dt=\DateTimeImmutable::createFromFormat('!Y-m-d',$v[$c]); if(!$dt || $dt->format('Y-m-d')!==$v[$c]) $e[$c]='Data inválida.';}
   if($v['devolucao']<$v['retirada']) $e['devolucao']='Devolução anterior à retirada.';
   if(!in_array($v['status'],['Pendente','Confirmado','Finalizado','Cancelado'],true)) $e['status']='Status inválido.';
  }
  if($e) throw new ValidationException($e); return $v;
 }
}
