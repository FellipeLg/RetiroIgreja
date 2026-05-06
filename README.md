# ChurchFlow - SaaS Multi-tenant para Gestão de Igrejas

## 📋 Sobre

ChurchFlow é uma plataforma SaaS moderna para igrejas gerenciarem eventos, inscrições de membros e retiros de forma eficiente. Com suporte multi-tenant, cada igreja tem seu próprio ambiente isolado e seguro.

**Status**: MVP (Minimum Viable Product)  
**Versão**: 1.0.0-beta  
**Stack**: Laravel 11 + MySQL + Vue.js (Frontend)

---

## ✨ Funcionalidades MVP

- ✅ Cadastro de igrejas (multi-tenant)
- ✅ Autenticação JWT (login/logout)
- ✅ Gestão de eventos (criar, editar, listar, deletar)
- ✅ Inscrições em eventos (formulário público)
- ✅ Gestão de membros (básico)
- ✅ Planos freemium (Free, Basic, Pro)
- ✅ Sistema de pagamento Stripe (placeholder)
- ✅ API RESTful completa
- ✅ Controle de acesso por role (admin/staff)
- ✅ Export de inscrições (CSV)

---

## 🚀 Instalação & Setup

### Pré-requisitos

- **PHP 8.3+**
- **Composer**
- **MySQL 8.0+** (ou MariaDB 10.4+)
- **Node.js 18+** (para frontend)

### 1. Clonar repositório

```bash
git clone https://github.com/FellipeLg/RetiroIgreja.git
cd RetiroIgreja
```

### 2. Setup Backend (Laravel)

```bash
cd backend

# Instalar dependências
composer install

# Copiar arquivo de ambiente
cp .env.example .env

# Gerar chave de aplicação
php artisan key:generate

# Gerar secret JWT
php artisan jwt:secret

# Criar banco de dados
mysql -u root -p -e "CREATE DATABASE churchflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Executar migrations
php artisan migrate

# Seed com dados de teste (opcional)
php artisan db:seed

# Iniciar servidor de desenvolvimento
php artisan serve
```

O backend estará disponível em: `http://localhost:8000/api`

### 3. Setup Frontend

```bash
cd frontend

# Instalar dependências
npm install

# Iniciar servidor de desenvolvimento
npm run dev
```

O frontend estará disponível em: `http://localhost:3000`

---

## 📚 Estrutura do Projeto

```
ChurchFlow/
├── backend/               # Laravel 11 API
│   ├── app/
│   │   ├── Models/        # Database models
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   ├── Middleware/
│   │   │   └── Requests/
│   │   ├── Services/      # Business logic
│   │   └── Jobs/          # Queued jobs
│   ├── database/
│   │   ├── migrations/
│   │   ├── seeders/
│   │   └── factories/
│   ├── routes/            # API routes
│   ├── tests/
│   └── docker/            # Docker config
│
├── frontend/              # Frontend (HTML/CSS/JS)
│   ├── public/
│   │   ├── index.html     # Landing page
│   │   ├── login.html
│   │   ├── dashboard.html # Admin panel
│   │   └── assets/
│   └── package.json
│
└── docs/                  # Documentação
```

---

## 🔌 API Endpoints

### Autenticação

```bash
# Registrar nova igreja
POST /api/auth/register
Body: {
  "church_name": "Igreja da Salvação",
  "email": "admin@igreja.com",
  "password": "senha123",
  "password_confirmation": "senha123",
  "admin_name": "Pastor João",
  "phone": "(11) 98765-4321"
}

# Login
POST /api/auth/login
Body: { "email": "admin@igreja.com", "password": "senha123" }

# Refresh token
POST /api/auth/refresh
Headers: { "Authorization": "Bearer {token}" }

# Logout
POST /api/auth/logout
Headers: { "Authorization": "Bearer {token}" }
```

### Eventos

```bash
# Listar eventos
GET /api/events
Headers: { "Authorization": "Bearer {token}" }

# Criar evento
POST /api/events
Headers: { "Authorization": "Bearer {token}" }
Body: {
  "name": "Retiro Espiritual",
  "date": "2024-05-20",
  "location": "Sítio Verde",
  "max_registrations": 50,
  "status": "published"
}

# Editar evento
PUT /api/events/{id}
Headers: { "Authorization": "Bearer {token}" }

# Deletar evento
DELETE /api/events/{id}
Headers: { "Authorization": "Bearer {token}" }
```

### Inscrições

```bash
# Submeter inscrição (PÚBLICO - sem auth)
POST /api/events/{id}/register
Body: {
  "name": "João Silva",
  "age": 35,
  "phone": "(11) 99999-9999",
  "email": "joao@email.com",
  "observations": "Observações adicionais"
}

# Listar inscrições (admin)
GET /api/events/{event}/registrations
Headers: { "Authorization": "Bearer {token}" }

# Atualizar status (admin)
PUT /api/registrations/{id}/status
Headers: { "Authorization": "Bearer {token}" }
Body: { "status": "confirmed" }

# Export CSV (admin)
GET /api/events/{event}/registrations/export/csv
Headers: { "Authorization": "Bearer {token}" }
```

### Membros

```bash
# Listar membros
GET /api/members
Headers: { "Authorization": "Bearer {token}" }

# Criar membro
POST /api/members
Headers: { "Authorization": "Bearer {token}" }

# Editar membro
PUT /api/members/{id}
Headers: { "Authorization": "Bearer {token}" }

# Deletar membro
DELETE /api/members/{id}
Headers: { "Authorization": "Bearer {token}" }
```

### Planos

```bash
# Listar planos (público)
GET /api/plans

# Detalhe do plano
GET /api/plans/{id}
```

---

## 🔐 Segurança

- ✅ Autenticação JWT com tokens de curta duração (15min access, 7d refresh)
- ✅ Password hashing com bcrypt (cost factor 12)
- ✅ SQL Injection prevention (Eloquent ORM prepared statements)
- ✅ XSS protection (input validation + output escaping)
- ✅ CSRF protection (Laravel middleware)
- ✅ Multi-tenant isolation (row-level security)
- ✅ Rate limiting (60 req/min por IP)
- ✅ Audit logging (todas as ações críticas)
- ✅ CORS configuration

### Variáveis de Ambiente Críticas

```
JWT_SECRET=your-secret-key-here
JWT_ALGORITHM=HS256
JWT_EXPIRES_IN=900              # 15 minutos
JWT_REFRESH_EXPIRES_IN=604800   # 7 dias

DB_PASSWORD=sua-senha-mysql

STRIPE_SECRET_KEY=sk_live_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx
```

---

## 🧪 Testes

```bash
# Testes unitários
php artisan test --testsuite=Unit

# Testes de feature
php artisan test --testsuite=Feature

# Todos os testes
php artisan test
```

---

## 📦 Docker & Deploy

### Build Docker

```bash
docker-compose build
docker-compose up -d
```

### Deploy em DigitalOcean

```bash
# 1. Criar App no DigitalOcean App Platform
# 2. Conectar repositório GitHub
# 3. Configurar variáveis de ambiente (.env)
# 4. Deploy automático a cada push
```

---

## 📋 Variáveis de Ambiente

Copie `.env.example` para `.env` e configure:

```bash
# Aplicação
APP_NAME="ChurchFlow"
APP_ENV=production  # ou 'local' em desenvolvimento
APP_DEBUG=false     # sempre false em produção
APP_URL=https://api.churchflow.com

# Banco de dados
DB_HOST=localhost
DB_DATABASE=churchflow
DB_USERNAME=root
DB_PASSWORD=sua-senha

# JWT
JWT_SECRET=your-generated-secret
JWT_ALGORITHM=HS256

# Stripe
STRIPE_PUBLIC_KEY=pk_live_xxx
STRIPE_SECRET_KEY=sk_live_xxx

# Email (SendGrid)
SENDGRID_API_KEY=your-api-key
MAIL_FROM_ADDRESS=noreply@churchflow.com

# Frontend
FRONTEND_URL=https://churchflow.com
```

---

## 🤝 Contribuindo

1. Crie uma branch feature: `git checkout -b feature/minha-feature`
2. Commit suas mudanças: `git commit -am 'Add new feature'`
3. Push para a branch: `git push origin feature/minha-feature`
4. Abra um Pull Request

---

## 📝 License

MIT License - veja LICENSE.md para detalhes

---

## 📞 Suporte

- Documentação: [docs](./docs/)
- Issues: GitHub Issues
- Email: support@churchflow.com

---

## 🚀 Roadmap (Pós-MVP)

- [ ] Customização de campos de inscrição por igreja
- [ ] Webhooks públicos (integração Zapier)
- [ ] WhatsApp API integration
- [ ] SMS notifications
- [ ] Mobile app (React Native)
- [ ] Dashboard avançado com charts
- [ ] Integração com Google Calendar
- [ ] Sistema de roles/permissions customizáveis
- [ ] Two-factor authentication (2FA)
- [ ] Relatórios e analytics

---

**Desenvolvido com ❤️ para as igrejas**
