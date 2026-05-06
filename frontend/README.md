# ChurchFlow - Frontend

Frontend em HTML5/CSS3/JavaScript vanilla para o ChurchFlow - Sistema de Gestão de Eventos para Igrejas.

## Características

- ✅ Zero dependências de build (desenvolvimento imediato)
- ✅ Tailwind CSS via CDN para estilização rápida
- ✅ API client centralizado (api.js)
- ✅ Componentes UI reutilizáveis (notificações, loader, confirmações)
- ✅ Autenticação JWT integrada
- ✅ Multi-tenant pronto
- ✅ Responsivo (mobile-first)
- ✅ Sem bundler (desenvolvimento simples)

## Estrutura

```
frontend/
├── public/
│   ├── index.html              # Landing page pública
│   ├── login.html              # Login e registro de igrejas
│   ├── dashboard.html          # Painel admin
│   ├── register-event.html     # Formulário público de inscrição
│   ├── assets/
│   │   ├── css/
│   │   │   ├── input.css       # Entrada para Tailwind (produção)
│   │   │   └── custom.css      # Animações customizadas
│   │   └── js/
│   │       ├── api.js          # Cliente API centralizado
│   │       └── ui.js           # Utilitários de UI
│   └── PAGES_TODO.md           # Páginas ainda não implementadas
├── package.json                # Dependências npm (Tailwind, http-server)
└── README.md                   # Este arquivo
```

## Instalação

### Desenvolvimento Rápido (sem build)

```bash
# 1. Instalar dependências
npm install

# 2. Servir com http-server (porta 3000)
npm run serve

# 3. Abrir no navegador
# http://localhost:3000
```

### Desenvolvimento com Tailwind Watch

```bash
# Em outro terminal
npm run dev

# Isto compila CSS em tempo real
```

### Produção

```bash
# Build Tailwind CSS otimizado
npm run build

# Output: public/assets/css/output.css
```

## API Client (api.js)

Classe centralizada para todas as chamadas ao backend.

### Uso Básico

```javascript
// Autenticação
const response = await api.register({
    church_name: "Igreja da Salvação",
    admin_name: "João",
    email: "joao@example.com",
    phone: "(11) 98765-4321",
    password: "senha123",
    password_confirmation: "senha123"
});

// Login
const login = await api.login({
    email: "joao@example.com",
    password: "senha123"
});
api.setToken(login.data.token);
api.setChurchId(login.data.user.church_id);

// Eventos
const events = await api.getEvents();
const event = await api.getEvent(1);
const newEvent = await api.createEvent({ name: "Retiro" });
await api.updateEvent(1, { name: "Retiro Atualizado" });
await api.deleteEvent(1);

// Inscrições
await api.submitRegistration(eventId, {
    name: "Maria Silva",
    age: 25,
    email: "maria@example.com",
    phone: "(11) 98765-4321"
});
const registrations = await api.getRegistrations(eventId);
await api.updateRegistrationStatus(regId, 'confirmed');
await api.exportRegistrations(eventId);

// Membros
const members = await api.getMembers();
await api.createMember({ name: "Carlos" });
await api.updateMember(1, { name: "Carlos Silva" });
await api.deleteMember(1);

// Planos e Assinaturas
const plans = await api.getPlans();
const subscription = await api.getCurrentSubscription();
```

### Token Management

```javascript
// Salvar token
api.setToken('seu.jwt.token');

// Salvar church_id para multi-tenancy
api.setChurchId(1);

// Recuperar token
const token = localStorage.getItem('token');

// Token é automaticamente incluído em Authorization header
```

## UI Utilities (ui.js)

Componentes reutilizáveis para notificações, loading, confirmações.

### Notificações

```javascript
UI.notify.success('Sucesso!');
UI.notify.error('Erro!');
UI.notify.warning('Atenção!');
UI.notify.info('Informação');

// Com duração customizada (ms)
UI.notify.success('Mensagem', 3000);
```

### Loading

```javascript
UI.loader.show();    // Mostra overlay com spinner
UI.loader.hide();    // Esconde loader
```

### Confirmações

```javascript
UI.confirm.show('Deseja deletar?', 
    () => {
        console.log('Confirmado');
    },
    () => {
        console.log('Cancelado');
    }
);
```

## Páginas Implementadas

### index.html - Landing Page
- Hero section com CTA
- Feature cards (6 funcionalidades)
- Pricing tiers (Free/Basic/Pro)
- Call-to-action final
- Responsivo

### login.html - Login & Registro
- Tabs para alternar entre Login e Cadastro
- Validação client-side
- Integração API completa
- Salva token em localStorage
- Redireciona para dashboard após login

### dashboard.html - Painel Admin
- Sidebar com navegação
- Métricas (eventos, inscrições, membros, plano)
- Tabelas listando eventos e membros
- Placeholders para modais (TODO)
- Seção de configurações

### register-event.html - Formulário Público
- Formulário de inscrição pública (sem autenticação)
- Carrega dados do evento dinamicamente
- Suporta observações customizadas
- Mensagem de sucesso após inscrição
- Responsivo para mobile

## Páginas TODO

As seguintes páginas precisam ser implementadas:

- [ ] events.html - Gestão completa de eventos
- [ ] registrations.html - Listagem e filtro de inscrições
- [ ] members.html - CRUD de membros
- [ ] settings.html - Configurações da igreja
- [ ] pricing.html - Página de planos (upgrade)
- [ ] event-form.html - Modal de criar/editar eventos
- [ ] member-form.html - Modal de criar/editar membros

## Variáveis de Ambiente

Criar arquivo `.env` na raiz do projeto:

```
API_URL=http://localhost:8000/api
FRONTEND_URL=http://localhost:3000
GOOGLE_CLIENT_ID=seu.client.id
```

## Estilos Customizados

Arquivo `assets/css/custom.css` inclui:

- **Scrollbars**: Estilo customizado
- **Animações**: fade-in, slide-up
- **Loading spinner**: Animação de carregamento

## Segurança

- ✅ JWT em localStorage
- ✅ Validação client-side de formulários
- ✅ XSS protection via innerText (não innerHTML)
- ✅ CORS configurado no backend
- ✅ Tokens refresh automático (TODO)

## Deployment

### Opção 1: DigitalOcean App Platform

```bash
# Criar app.yaml
kind: http
name: churchflow-frontend
github:
  repo: seu-usuario/churchflow
  branch: main
http_routes:
  - path: /
    source:
      source_type: github
      github:
        repo: seu-usuario/churchflow
        branch: main
build_command: npm install
run_command: npm run serve
```

### Opção 2: Vercel

```bash
vercel deploy
```

### Opção 3: Docker

```bash
# Dockerfile.frontend
FROM node:18-alpine
WORKDIR /app
COPY frontend .
RUN npm install
EXPOSE 3000
CMD ["npm", "run", "serve"]

# Build
docker build -f Dockerfile.frontend -t churchflow-frontend .

# Run
docker run -p 3000:3000 churchflow-frontend
```

## Desenvolvimento Local com Docker

```bash
# Levantar todos os serviços
docker-compose up

# Frontend estará em http://localhost:3000
# API estará em http://localhost:8000
# Admin MySQL estará em http://localhost:8081 (se incluído)
```

## Testing

Frontend não possui testes automatizados no MVP. Planejar para Fase 2:

- [ ] Jest para testes unitários de api.js
- [ ] Playwright para testes E2E
- [ ] Percy para visual regression

## Performance

- Tailwind CSS via CDN (não otimizado para produção)
- Em produção: Usar build do Tailwind para minificação
- Cache-busting via versioning em deployment

## Troubleshooting

**"TypeError: api is not defined"**
- Verificar se `api.js` está carregado antes do script
- Ordem: `<script src="assets/js/api.js"></script>` ANTES de scripts que usam `api`

**CORS errors**
- Verificar `FRONTEND_URL` no backend `.env`
- Verificar `API_URL` no frontend `.env` ou api.js

**Token expirou**
- Usar POST `/auth/refresh` para renovar token
- Implementar auto-refresh (TODO)

**Formulários não enviam**
- Checar se email da church já existe
- Checar validação no backend (status 422)

## Roadmap

- ✅ Landing page
- ✅ Login/Registro
- ✅ Dashboard
- ✅ Formulário de inscrição pública
- 🟠 Modais de CRUD (eventos, membros)
- 🟠 Tabelas com paginação avançada
- 🟠 Filtros e busca
- 🟠 Export de dados
- 🟠 Autenticação social (Google/Facebook)
- 🟠 Relatórios em PDF
- 🟠 Integração Stripe para pagamentos

## Licença

ChurchFlow © 2024. Todos os direitos reservados.
