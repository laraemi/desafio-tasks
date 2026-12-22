# 📋 Sistema de Gerenciamento de Tarefas

Um sistema para gerenciamento de tarefas, construído com Laravel 10 e Vue.js 3.

## 🚀 Funcionalidades

- ✨ Interface responsiva
- 🔐 Autenticação por token com Laravel Sanctum
- 📱 CRUD completo de tarefas
- 🎯 Gestão de status das tarefas
- 👥 Multi-usuário com isolamento de dados
- 🎨 Estilo com Tailwind CSS

## 🛠️ Tecnologias Utilizadas

### Backend
- Laravel 10
- PHP 8.2
- MySQL 8.0
- Laravel Sanctum
- RESTful API

### Frontend
- Vue.js 3
- Tailwind CSS
- Axios

### DevOps
- Docker
- Docker Compose
- Nginx
- Git

## 📦 Pré-requisitos

- Docker
- Docker Compose
- Git

## 🚀 Instalação com Docker

### Pré-requisitos
- Docker (versão 20.10 ou superior)
- Docker Compose (versão 2.0 ou superior)
- Git

### Passo a passo

1. Clone o repositório:
```bash
git clone https://github.com/laraemi/desafio-tasks.git
cd desafio-tasks
```

2. Configure as variáveis de ambiente:
```bash
cp backend/.env.example backend/.env
```

3. Inicie os containers:
```bash
docker-compose up -d
```

4. Execute as configurações iniciais:
```bash
# Instalar dependências do backend
docker-compose exec app composer install

# Executar migrations
docker-compose exec app php artisan migrate

# Gerar chave da aplicação
docker-compose exec app php artisan key:generate

# Instalar dependências do frontend
docker-compose exec frontend npm install
```

5. Acesse a aplicação:
- Frontend: http://localhost:3000
- Backend: http://localhost:8000
- API: http://localhost:8000/api

## 📚 Estrutura da API

### Autenticação
- POST `/api/register` - Registro de novo usuário
- POST `/api/login` - Login de usuário
- POST `/api/logout` - Logout de usuário

### Tarefas
- GET `/api/tasks` - Lista todas as tarefas do usuário
- POST `/api/tasks` - Cria uma nova tarefa
- PUT `/api/tasks/{id}` - Atualiza uma tarefa existente
- DELETE `/api/tasks/{id}` - Remove uma tarefa

### Formato das Tarefas
```json
{
    "title": "Título da Tarefa",
    "description": "Descrição detalhada",
    "status": "pendente|em andamento|concluída",
    "due_date": "2024-02-25"
}
```

## 🔐 Autenticação

O sistema usa tokens do Laravel Sanctum, devolvidos no cadastro e no login. Para fazer requisições autenticadas, inclua o token no header:

```
Authorization: Bearer <insira o token aqui>
```

## 🎨 Interface

### Telas Principais
- Login/Registro
- Dashboard de Tarefas
- Formulário de Criação/Edição

### Recursos da Interface
- Status das tarefas identificado por cores
- Edição na própria lista
- Layout responsivo

## 🖼️ Imagens do Projeto

### 1. Tela de Login
![Login](docs/imagens/login.png)

### 2. Lista de Tarefas
![Lista de Tarefas](docs/imagens/lista.png)

### 3. Edição de Tarefas
![Editar Tarefas](docs/imagens/editar.png)

### 4. Deletar Tarefas
![Deletar Tarefas](docs/imagens/deletar.png)

## 📁 Estrutura do Projeto
```
desafio-tasks/
├── backend/               # API Laravel
│   ├── app/
│   ├── config/
│   ├── database/
│   ├── routes/
│   └── tests/
├── frontend/              # Aplicação Vue.js
│   ├── src/
│   └── public/
├── docker/                # Configurações Docker
│   ├── nginx/
│   └── php/
├── docs/                  # Documentação e Imagens
│   └── imagens/           
└── docker-compose.yml
```

## 🔧 Configuração de Desenvolvimento

### Backend
```bash
# Instalar dependências
docker compose exec app composer install

# Rodar migrations
docker compose exec app php artisan migrate

# Gerar chave da aplicação
docker compose exec app php artisan key:generate
```

### Frontend
```bash
# Instalar dependências
docker compose exec frontend npm install

# Rodar em modo desenvolvimento
docker compose exec frontend npm run dev
```

## 🧪 Testes

### Backend
```bash
docker compose exec app php artisan test
```

## 🔒 Segurança

- Cada usuário só acessa as próprias tarefas
- Senhas armazenadas com hash
- Validação de dados na API
- Rate limiting nas rotas da API

## 📝 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.



