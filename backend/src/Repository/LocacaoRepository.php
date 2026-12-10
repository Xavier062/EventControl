<?php
namespace App\Repository;
use PDO;
use App\Exception\HttpException;
final class LocacaoRepository {
 public function __construct(public readonly PDO $pdo){}
 public function listar(string $t): array {return $this->pdo->query("SELECT * FROM $t ORDER BY id DESC")->fetchAll();}
 public function buscar(string $t,int $id): array {$s=$this->pdo->prepare("SELECT * FROM $t WHERE id=?");$s->execute([$id]);return $s->fetch()?:throw new HttpException(404,'not_found','Registro não encontrado.');}
 public function salvar(string $t,array $d,?int $id): array {
  $keys=array_keys($d); if($id===null){$s=$this->pdo->prepare("INSERT INTO $t (".implode(',',$keys).") VALUES (".implode(',',array_fill(0,count($keys),'?')).")");$s->execute(array_values($d));$id=(int)$this->pdo->lastInsertId();}else{$this->buscar($t,$id);$s=$this->pdo->prepare("UPDATE $t SET ".implode(',',array_map(fn($k)=>"$k=?",$keys))." WHERE id=?");$s->execute([...array_values($d),$id]);}return $this->buscar($t,$id);
 }
 public function excluir(string $t,int $id):void {$this->buscar($t,$id);$s=$this->pdo->prepare("DELETE FROM $t WHERE id=?");$s->execute([$id]);}
}
