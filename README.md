# Laravel Backend Pagination

Este projeto tem como objetivo demonstrar a implementação de paginação no Laravel, utilizando as funcionalidades nativas do framework.

## 📋 Sobre o Projeto

Este é um projeto focado em aprender e implementar paginação usando Laravel. O projeto inclui:

- **API RESTful** para gerenciamento de tarefas (Tasks)
- **Paginação simples** usando `simplePaginate()`
- **Modelo de dados** com relacionamentos (Task ↔ User)
- **Seeders e Factories** para popular o banco de dados
- **Frontend** com Inertia.js e Vue.js

## 🚀 Tecnologias Utilizadas

- **Laravel 12.x** - Framework PHP
- **PHP 8.2+** - Linguagem de programação
- **Inertia.js** - Para SPA (Single Page Application)
- **Vue.js** - Framework JavaScript
- **Laravel Fortify** - Autenticação
- **SQLite** - Banco de dados (configurável)

## 📁 Estrutura do Projeto

```
laravel-backend-pagination/
├── app/
│   ├── Http/Controllers/
│   │   └── TaskController.php      # Controller com paginação
│   └── Models/
│       ├── Task.php               # Modelo Task
│       └── User.php               # Modelo User
├── database/
│   ├── factories/
│   │   ├── TaskFactory.php        # Factory para Task
│   │   └── UserFactory.php        # Factory para User
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   └── create_tasks_table.php
│   └── seeders/
│       └── DatabaseSeeder.php     # Seeder principal
├── routes/
│   └── web.php                    # Rotas da aplicação
└── README.md
```

## 🔧 Instalação

### Pré-requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- SQLite (ou MySQL/PostgreSQL)

### Passos para instalação

1. **Clone o repositório**
   ```bash
   git clone https://github.com/AykoSousa/laravel-backend-pagination.git
   cd laravel-backend-pagination
   ```

2. **Instale as dependências PHP**
   ```bash
   composer install
   ```

3. **Instale as dependências JavaScript**
   ```bash
   npm install
   ```

4. **Configure o ambiente**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure o banco de dados**
   - Para SQLite (padrão): O arquivo `database/database.sqlite` será criado automaticamente
   - Para MySQL/PostgreSQL: Configure as variáveis no arquivo `.env`

6. **Execute as migrações e seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Inicie o servidor de desenvolvimento**
   ```bash
   composer run dev
   ```

## 📊 Funcionalidades de Paginação

### TaskController

O `TaskController` implementa paginação simples usando o método `simplePaginate()`:

```php
public function index()
{
    return DB::table('tasks')->simplePaginate(10);   
}
```

### Características da Paginação

- **10 itens por página** (configurável)
- **Navegação simples** (anterior/próximo)
- **Performance otimizada** para grandes volumes de dados
- **URLs amigáveis** para paginação

### Endpoints da API

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/tasks` | Lista tarefas paginadas |
| POST | `/tasks` | Cria nova tarefa |
| GET | `/tasks/{id}` | Mostra tarefa específica |
| PUT/PATCH | `/tasks/{id}` | Atualiza tarefa |
| DELETE | `/tasks/{id}` | Remove tarefa |

## 🗄️ Modelo de Dados

### Task Model

```php
class Task extends Model
{
    protected $guarded = [];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

### Relacionamentos

- **Task** pertence a **User** (belongsTo)
- **User** tem muitas **Tasks** (hasMany)

## 🌱 Seeders e Factories

O projeto inclui factories para popular o banco de dados com dados de teste:

- **TaskFactory**: Gera tarefas com títulos e descrições aleatórias
- **UserFactory**: Cria usuários com dados fictícios
- **DatabaseSeeder**: Executa todos os seeders

Para popular o banco:
```bash
php artisan db:seed
```

## 🔍 Exemplos de Uso

### Paginação Básica

```php
// Controller
public function index()
{
    $tasks = Task::simplePaginate(10);
    return response()->json($tasks);
}
```

### Paginação com Filtros

```php
// Exemplo de paginação com filtros
public function index(Request $request)
{
    $query = Task::query();
    
    if ($request->has('user_id')) {
        $query->where('user_id', $request->user_id);
    }
    
    $tasks = $query->simplePaginate(10);
    return response()->json($tasks);
}
```

### Resposta da API

```json
{
    "data": [
        {
            "id": 1,
            "title": "Tarefa 1",
            "description": "Descrição da tarefa",
            "user_id": 1,
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        }
    ],
    "links": {
        "first": "http://localhost/tasks?page=1",
        "last": "http://localhost/tasks?page=10",
        "prev": null,
        "next": "http://localhost/tasks?page=2"
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 10,
        "per_page": 10,
        "to": 10,
        "total": 100
    }
}
```

## 🧪 Testando a API

### Usando cURL

```bash
# Listar tarefas (primeira página)
curl -X GET http://localhost:8000/tasks

# Listar tarefas (página específica)
curl -X GET "http://localhost:8000/tasks?page=2"

# Criar nova tarefa
curl -X POST http://localhost:8000/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Nova Tarefa","description":"Descrição da tarefa","user_id":1}'
```

### Usando Postman

1. Importe a coleção de rotas
2. Configure a URL base: `http://localhost:8000`
3. Teste os endpoints de paginação

## 📚 Conceitos Aprendidos

Este projeto demonstra:

1. **Paginação Simples vs Completa**
   - `simplePaginate()`: Apenas anterior/próximo
   - `paginate()`: Números de página completos

2. **Performance**
   - Carregamento eficiente de grandes datasets
   - Redução de uso de memória

3. **API Design**
   - Estrutura de resposta consistente
   - Metadados de paginação

4. **Laravel Eloquent**
   - Relacionamentos entre modelos
   - Queries otimizadas

## 🔧 Personalização

### Alterando itens por página

```php
// No TaskController
public function index(Request $request)
{
    $perPage = $request->get('per_page', 10);
    return Task::simplePaginate($perPage);
}
```

### Adicionando filtros

```php
public function index(Request $request)
{
    $query = Task::query();
    
    // Filtro por usuário
    if ($request->user_id) {
        $query->where('user_id', $request->user_id);
    }
    
    // Filtro por status
    if ($request->status) {
        $query->where('status', $request->status);
    }
    
    return $query->simplePaginate(10);
}
```