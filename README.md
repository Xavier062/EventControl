# EventControl

Sistema de gerenciamento de locação de equipamentos para eventos, desenvolvido para a disciplina de Programação Web do curso de Engenharia de Software da UNIALFA.

**Aluno:** Marcus Vinicius Silva Ataide Xavier

## Sobre o projeto

O EventControl foi desenvolvido com o objetivo de facilitar o gerenciamento de equipamentos utilizados em eventos, como tendas, mesas, cadeiras, palcos e equipamentos de iluminação e sonorização.

O sistema permite cadastrar clientes, controlar equipamentos disponíveis e registrar pedidos de locação, calculando o valor total de acordo com a quantidade e o período contratado.

## Funcionalidades

- Cadastro, edição e exclusão de clientes;
- Cadastro, edição e exclusão de equipamentos;
- Gerenciamento de pedidos de locação;
- Controle de disponibilidade de equipamentos;
- Cálculo automático do valor das locações;
- Validação dos dados cadastrados;
- Painel com resumo dos registros.

## Tecnologias utilizadas

- HTML;
- CSS;
- JavaScript;
- PHP;
- SQLite;
- Apache;
- Docker.

## Banco de dados

O banco de dados possui três tabelas principais:

- **Clientes:** informações dos clientes cadastrados.
- **Equipamentos:** informações dos produtos, quantidade em estoque e valor da diária.
- **Pedidos:** informações das locações, relacionando clientes e equipamentos.

## Validações

O sistema verifica o preenchimento dos campos obrigatórios, formato de e-mail e telefone, quantidade de equipamentos, valores, datas de locação e disponibilidade em estoque.

## Estrutura do projeto

- `backend`: API, banco de dados, regras de negócio e validações.
- `frontend`: interface e comunicação com a API.
- `scripts`: script de verificação do funcionamento do sistema.
- `docker-compose.yml`: configuração dos serviços.

## Como executar

Com o Docker instalado, execute o seguinte comando no diretório do projeto:

```bash
docker compose up --build -d
```

Após a inicialização dos serviços, acesse:

http://localhost:8080

Para encerrar a execução:

```bash
docker compose down
```

## Testes

Para executar os testes unitários de validação:

```bash
docker compose --profile testes run --rm unidade
```

## Considerações finais

O projeto foi desenvolvido a partir da estrutura disponibilizada na disciplina, com alterações na interface, no banco de dados, nas regras de validação e nas funcionalidades de cadastro, adaptando o sistema para o gerenciamento de locações de equipamentos para eventos.
