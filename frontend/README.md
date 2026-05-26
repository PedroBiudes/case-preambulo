# CPJ Cobrança

Sistema de importação e gerenciamento de cobranças desenvolvido como case técnico.

## Tecnologias utilizadas

### Frontend
- Vue 2
- Axios

### Backend
- PHP 5.6
- Apache

### Banco de dados
- MySQL 5.7

### Infraestrutura
- Docker
- Docker Compose

---

# Funcionalidades

- Importação de CSV
- Listagem de registros
- Busca dinâmica
- Edição de registros
- Exclusão de registros
- API REST em PHP
- Persistência em MySQL
- Ambiente dockerizado

---

# Estrutura do projeto

```bash
.
├── backend
│   ├── api
│   │   └── registros
│   ├── config
│   └── Dockerfile
│
├── frontend
│   ├── src
│   ├── public
│   └── Dockerfile
│
├── docker-compose.yml
└── README.md
```

---

# Como executar o projeto

## Pré-requisitos

Instalar:
- Docker Desktop
- Git

---

# Clonar projeto

```bash
git clone URL_DO_REPOSITORIO
```

Entrar na pasta:

```bash
cd projeto-cpj
```

---

# Subir containers

```bash
docker compose up --build
```

---

# Acessos

## Frontend

```txt
http://localhost:8080
```

## Backend

```txt
http://localhost:8000
```

---

# Banco de dados

## Host

```txt
localhost
```

## Porta

```txt
3307
```

## Database

```txt
case_cpj
```

## Usuário

```txt
root
```

## Senha

```txt
root
```

---

# Estrutura CSV esperada

O arquivo CSV deve possuir:

```csv
nome;cpf;email;telefone;endereco;valor
```

Exemplo:

```csv
Pedro;12345678900;pedro@email.com;14999999999;Rua Teste;1500,50
```

---

# Endpoints API

## Listar registros

```http
GET /api/registros/list.php
```

---

## Importar CSV

```http
POST /api/registros/import.php
```

---

## Atualizar registro

```http
POST /api/registros/update.php
```

---

## Excluir registro

```http
DELETE /api/registros/delete.php?id=1
```

---

# Funcionalidades implementadas

## CRUD
- [x] Criar
- [x] Listar
- [x] Atualizar
- [x] Excluir

## CSV
- [x] Upload
- [x] Importação
- [x] Persistência em banco

## Interface
- [x] Busca dinâmica
- [x] Responsividade
- [x] Estilização

---

# Melhorias futuras

- Paginação
- Autenticação
- Validação de CPF
- Upload múltiplo
- Testes automatizados
- Tratamento avançado de erros
---