<?php
require __DIR__.'/../src/autoload.php';
$v=new App\Domain\LocacaoValidator();
$ok=$v->validar('equipamentos',['nome'=>'Tenda','codigo'=>'T1','categoria'=>'Estrutura','estoque'=>5,'diaria'=>85000]);
if($ok['diaria']!==85000)throw new RuntimeException('Falha normalização');
foreach([['clientes',['nome'=>'A','email'=>'errado','telefone'=>'1']],['equipamentos',['nome'=>'Tenda','codigo'=>'T1','categoria'=>'Estrutura','estoque'=>-1,'diaria'=>0]],['pedidos',['cliente_id'=>1,'equipamento_id'=>1,'quantidade'=>1,'retirada'=>'2027-01-02','devolucao'=>'2027-01-01','local'=>'A','status'=>'Pendente']]] as [$t,$d]){try{$v->validar($t,$d);throw new RuntimeException('Deveria rejeitar');}catch(App\Exception\ValidationException $e){}}
echo "4 casos de validação passaram.\n";
