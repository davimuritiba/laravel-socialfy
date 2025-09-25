# 🎵 Socialfy

Uma rede social simples para compartilhar opiniões sobre músicas, desenvolvida com Laravel seguindo o padrão MVC. O projeto conta com CRUD básico, o usuario pode cria, ler, atualizar e deletar comentarios sobre determinada música.

## 📋 Sobre o Projeto

O **Socialfy** é uma aplicação web que permite aos usuários:
- Visualizar músicas populares
- Comentar e avaliar músicas (1-5 estrelas)
- Gerenciar seu perfil de usuário
- Interagir com outros usuários através de comentários

## 🚀 Tecnologias Utilizadas

- **Laravel 11** - Framework PHP
- **SQLite** - Banco de dados

### **Views:**
- Interface responsiva com tema escuro
- Formulários de login/registro
- Páginas de perfil e detalhes de música

## 📦 Instalação

### **Pré-requisitos:**
- PHP 8.1+
- Composer
- SQLite 

### **Passos:**

1. **Clone o repositório:**
```bash
git clone <url-do-repositorio>
cd laravel-project
```

2. **Instale as dependências:**
```bash
composer install
```

3. **Configure o ambiente:**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Execute as migrações:**
```bash
php artisan migrate
```

5. **Popule o banco com dados de exemplo:**
```bash
php artisan db:seed
```

6. **Inicie o servidor:**
```bash
php artisan serve
```

7. **Acesse a aplicação:**
```
http://localhost:8000
```

