# EventControl — Gestão de locações

Projeto de Programação Web — Marcus Vinicius Silva Ataide Xavier.

Sistema acadêmico para cadastrar clientes, equipamentos e pedidos de locação. Adaptado do CRUD de pessoas fornecido pelo professor, mantendo PHP, SQLite, Apache, Docker e a separação entre frontend e backend.

## Executar no Windows
1. Instale Docker Desktop e inicie o programa.
2. Extraia o ZIP e abra a pasta EventControl no VS Code.
3. Abra Terminal > Novo Terminal e execute `docker compose up --build -d`.
4. Acesse http://localhost:8080. API: http://localhost:8081/health.
5. Cadastre um cliente, um equipamento e depois um pedido.
6. Para parar: `docker compose down`. O volume preserva os registros.

## Alterações
- Interface responsiva azul-marinho, branco e laranja.
- Banco SQLite novo com tabelas clientes, equipamentos e pedidos, chaves estrangeiras e códigos únicos. O motor SQLite original foi mantido; o esquema e arquivo do banco foram alterados.
- Validação de e-mail, telefone, estoque, valores, datas e disponibilidade por período.
- CRUD de clientes, equipamentos e pedidos, painel de resumo e cálculo de diárias (datas inclusivas).
- Pedidos pendentes e confirmados reservam estoque; cancelados e finalizados não reservam. Cada pedido contém um equipamento e sua quantidade. Valores monetários são armazenados em centavos.

## Arquitetura
`frontend/public` contém HTML, CSS e JavaScript. `backend/src` mantém o roteador, tratamento HTTP e composição de dependências do original, com novos Controller, Service, Repository e Validator de locação. `backend/database/schema.sql` define o banco. A API oferece GET/POST em /clientes, /equipamentos e /pedidos e GET/PUT/DELETE em cada recurso por ID.

## Testes
`docker compose --profile testes run --rm unidade` executa testes de validação. Teste manual: cadastre equipamento com estoque 5 e diária 100, cliente válido, pedido de 3 unidades por dois dias (R$ 600). Tente outro pedido de 3 unidades no mesmo período: deve ser rejeitado. Cancele o primeiro e tente novamente. Teste edição e exclusão; registros referenciados não podem ser excluídos.

## Publicação no GitHub
Crie um repositório vazio chamado EventControl. Na pasta extraída, execute:

```sh
git init
git add .
git commit -m "Implementa EventControl a partir do projeto base"
git branch -M main
git remote add origin https://github.com/SEU-USUARIO/EventControl.git
git push -u origin main
```

Substitua SEU-USUARIO pelo seu usuário. Se necessário, configure nome e e-mail do Git. Autorize o acesso do professor ou use repositório público. Envie o link do repositório, não o endereço localhost. O GitHub armazena o código, não executa PHP automaticamente.

## Limitações
Projeto acadêmico local, sem autenticação ou hospedagem pública. Não inserir dados pessoais reais em demonstrações. A suíte original de pessoas foi substituída por testes de validação do novo domínio.
