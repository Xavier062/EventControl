<?php
namespace App\Service;
use App\Repository\LocacaoRepository;
use App\Domain\LocacaoValidator;
use App\Exception\ValidationException;
final class LocacaoService {
 public function __construct(public readonly LocacaoRepository $repo,private readonly LocacaoValidator $validator){}
 public function salvar(string $t,array $dados,?int $id=null):array {
  $d=$this->validator->validar($t,$dados);$pdo=$this->repo->pdo;
  $pdo->exec('BEGIN IMMEDIATE');
  try {
   if($t==='pedidos'){
    $this->repo->buscar('clientes',$d['cliente_id']);$eq=$this->repo->buscar('equipamentos',$d['equipamento_id']);
    if(in_array($d['status'],['Pendente','Confirmado'])){
     $s=$pdo->prepare("SELECT retirada,devolucao,quantidade FROM pedidos WHERE equipamento_id=? AND status IN ('Pendente','Confirmado') AND retirada<=? AND devolucao>=? AND id<>?");$s->execute([$d['equipamento_id'],$d['devolucao'],$d['retirada'],$id??0]);
     $eventos=[];foreach($s->fetchAll() as $r){$a=max($r['retirada'],$d['retirada']);$b=min($r['devolucao'],$d['devolucao']);$fim=(new \DateTimeImmutable($b))->modify('+1 day')->format('Y-m-d');$eventos[$a]=($eventos[$a]??0)+$r['quantidade'];$eventos[$fim]=($eventos[$fim]??0)-$r['quantidade'];}ksort($eventos);$uso=0;$pico=0;foreach($eventos as $n){$uso+=$n;$pico=max($pico,$uso);}if($pico+$d['quantidade']>$eq['estoque'])throw new ValidationException(['quantidade'=>'Estoque indisponível no período.']);
    }
    $dias=(new \DateTimeImmutable($d['retirada']))->diff(new \DateTimeImmutable($d['devolucao']))->days+1;$d['total']=$dias*$d['quantidade']*$eq['diaria'];
   }
   if($t==='equipamentos' && $id!==null){$antigo=$this->repo->buscar($t,$id);if($d['estoque']<$antigo['estoque']){$s=$pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE equipamento_id=? AND status IN ('Pendente','Confirmado')");$s->execute([$id]);if($s->fetchColumn())throw new ValidationException(['estoque'=>'Finalize ou cancele reservas antes de reduzir estoque.']);}}
   $r=$this->repo->salvar($t,$d,$id);$pdo->exec('COMMIT');return $r;
  }catch(\Throwable $e){$pdo->exec('ROLLBACK');throw $e;}
 }
}
