# ChurchFlow - Guia de Deployment

Instruções completas para deploy da plataforma ChurchFlow em produção.

## Opções de Deployment

### 1. DigitalOcean App Platform (Recomendado para MVP)

**Vantagens:**
- Fácil de configurar
- Suporta Docker
- Inclui PostgreSQL managed
- Domínio customizado
- SSL automático

**Steps:**

1. **Criar conta DigitalOcean**
   - https://cloud.digitalocean.com
   - Ativar App Platform

2. **Preparar repositório GitHub**
   ```bash
   git init
   git remote add origin https://github.com/seu-usuario/churchflow.git
   git add .
   git commit -m "Initial commit"
   git push -u origin main
   ```

3. **Conectar DigitalOcean ao GitHub**
   - App Platform → Create App
   - Selecionar repository
   - Autorizar DigitalOcean no GitHub

4. **Configurar aplicação**
   - Backend (PHP/Laravel):
     - Build Command: `composer install && php artisan migrate --force`
     - Run Command: `php-fpm`
   - Frontend (Node.js):
     - Build Command: `npm install`
     - Run Command: `npm run serve`
   - Database (PostgreSQL managed): Criar instância

5. **Variáveis de ambiente**
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://seu-dominio.com
   DB_HOST=seu-db-host
   DB_DATABASE=churchflow
   DB_USERNAME=churchflow
   DB_PASSWORD=senha-segura-aleatorio
   JWT_SECRET=gerar-com-openssl-rand-hex-32
   STRIPE_PUBLIC_KEY=pk_live_xxx
   STRIPE_SECRET_KEY=sk_live_xxx
   SENDGRID_API_KEY=SG.xxx
   FRONTEND_URL=https://seu-dominio.com
   ```

6. **Deploy**
   - DigitalOcean detecta mudanças no GitHub
   - Deploy automático via Actions

---

### 2. AWS ECS + RDS + CloudFront

**Componentes:**
- ECS (Elastic Container Service) - Container orchestration
- RDS (Relational Database Service) - MySQL managed
- CloudFront - CDN
- ALB (Application Load Balancer)
- Route53 - DNS

**Setup:**

```bash
# 1. Build Docker images
docker build -f docker/Dockerfile -t churchflow-backend:latest .
docker build -f Dockerfile.frontend -t churchflow-frontend:latest .

# 2. Push para ECR
aws ecr get-login-password --region us-east-1 | docker login --username AWS --password-stdin xxxx.dkr.ecr.us-east-1.amazonaws.com
docker tag churchflow-backend:latest xxxx.dkr.ecr.us-east-1.amazonaws.com/churchflow-backend:latest
docker push xxxx.dkr.ecr.us-east-1.amazonaws.com/churchflow-backend:latest

# 3. Criar RDS MySQL
# Via AWS Console: RDS → Create DB Instance → MySQL 8.0

# 4. Deploy com CloudFormation (ou Terraform)
# Templates em: infra/cloudformation/ ou infra/terraform/
```

---

### 3. Heroku (Rápido, menos controle)

```bash
# 1. Instalar Heroku CLI
brew install heroku

# 2. Login
heroku login

# 3. Criar aplicações
heroku create churchflow-backend
heroku create churchflow-frontend

# 4. Adicionar PostgreSQL
heroku addons:create heroku-postgresql:standard-0 --app churchflow-backend

# 5. Configurar variáveis
heroku config:set APP_ENV=production --app churchflow-backend
heroku config:set JWT_SECRET=... --app churchflow-backend

# 6. Deploy
git push heroku main
```

---

### 4. Próprio Servidor (VPS) - Máximo controle

**Opções de VPS:**
- Linode ($5/mês)
- Vultr ($2.50/mês)
- DigitalOcean Droplets ($4/mês)
- OVH ($2/mês)

**Setup com Ubuntu 22.04:**

```bash
# 1. SSH no servidor
ssh root@seu-ip

# 2. Atualizar sistema
apt update && apt upgrade -y

# 3. Instalar Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sh get-docker.sh

# 4. Instalar Docker Compose
curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
chmod +x /usr/local/bin/docker-compose

# 5. Clone repositório
git clone https://github.com/seu-usuario/churchflow.git
cd churchflow

# 6. Configurar .env
nano backend/.env
# Preencher variáveis de produção

# 7. Instalar SSL (Let's Encrypt)
apt install -y certbot python3-certbot-nginx
certbot certonly --standalone -d seu-dominio.com

# 8. Levantar containers
docker-compose -f docker-compose.prod.yml up -d

# 9. Executar migrations
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan db:seed --force

# 10. Setup Nginx reverse proxy
# Ver: docker/nginx-prod.conf

# 11. Backup automático
# Cron job para backup diário
```

---

## CI/CD Pipeline (GitHub Actions)

O projeto inclui `.github/workflows/deploy.yml` com:

1. **Test Job**
   - Run PHPUnit tests
   - Validação database
   - Lint PHP

2. **Build Job**
   - Build Docker images
   - Push para registry (DockerHub/ECR)

3. **Deploy Job**
   - Atualizar containers em produção
   - Run migrations
   - Health checks

**Configurar secrets no GitHub:**
```
DOCKER_USERNAME
DOCKER_PASSWORD
AWS_ACCESS_KEY_ID
AWS_SECRET_ACCESS_KEY
DIGITALOCEAN_TOKEN
PRODUCTION_SSH_KEY
```

---

## Database Migrations em Produção

```bash
# Via Docker
docker-compose exec app php artisan migrate --force

# Via SSH direto
ssh user@server "cd /app && php artisan migrate --force"

# Com rollback automático em caso de erro
php artisan migrate --force
# Se falhar:
php artisan migrate:rollback --force
```

---

## Backup & Recovery

```bash
# Backup automático via cron (diário às 02:00)
0 2 * * * /home/churchflow/backup.sh

# Conteúdo do backup.sh
#!/bin/bash
BACKUP_DIR="/backups/churchflow"
DATE=$(date +%Y%m%d_%H%M%S)

# Backup database
docker-compose exec -T db mysqldump -u$DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_$DATE.sql

# Backup storage
tar -czf $BACKUP_DIR/storage_$DATE.tar.gz /app/storage

# Upload para S3 (opcional)
aws s3 cp $BACKUP_DIR s3://churchflow-backups/ --recursive

# Cleanup antigos (manter últimos 30 dias)
find $BACKUP_DIR -mtime +30 -delete
```

**Restaurar backup:**
```bash
# Restore database
mysql -u$DB_USER -p$DB_PASS $DB_NAME < backup_db.sql

# Restore storage
tar -xzf backup_storage.tar.gz
```

---

## Monitoramento & Logging

```bash
# Ver logs em tempo real
docker-compose logs -f app

# Logs específicos
docker-compose logs app --tail 100
docker-compose logs app --since 2h

# Health checks
curl -s http://localhost:8000/health | jq .

# Métricas
docker stats

# Log centralization (opcional)
# Usar: ELK Stack, Datadog, New Relic, etc.
```

---

## Performance em Produção

1. **Cache**
   ```bash
   php artisan cache:clear
   php artisan config:cache
   php artisan route:cache
   ```

2. **Optimize**
   ```bash
   php artisan optimize
   composer dump-autoload --optimize
   ```

3. **Frontend**
   - Build Tailwind CSS
   - Minificar JavaScript
   - Gzip compression (ativado no nginx)

4. **Database**
   - Adicionar índices no .env (QUERY_LOG_CHANNEL=single)
   - Usar SELECT N+1 query detection
   - Implementar caching de queries

---

## Security Checklist

- ✅ APP_DEBUG=false em produção
- ✅ JWT_SECRET gerado aleatoriamente
- ✅ HTTPS/SSL configurado
- ✅ CORS apenas para frontend_url
- ✅ Rate limiting ativado
- ✅ Passwords bcrypt com cost=12
- ✅ SQL prepared statements (Eloquent)
- ✅ CSRF protection ativado
- ✅ XSS protection headers
- ✅ Backups diários automatizados
- ✅ Monitoramento de erros (Sentry)
- ✅ 2FA para admin (TODO)

---

## Troubleshooting

**Database connection error**
```
# Verificar credenciais
docker-compose logs db

# Reiniciar database
docker-compose restart db

# Check disk space
docker exec churchflow-db df -h
```

**Out of memory**
```
# Aumentar resources no docker-compose
# services.app.deploy.resources.limits.memory: 2G
```

**Slow API responses**
```
# Enable query logging
APP_DEBUG=true
QUERY_LOG_CHANNEL=single

# Check logs
tail -f storage/logs/laravel.log | grep "SLOW QUERY"
```

---

## Rollback Strategy

```bash
# Tag de versão
git tag v1.0.0
git push origin v1.0.0

# Rollback para versão anterior
git reset --hard v0.9.9
git push --force origin main
docker-compose up -d --build
```

---

## Maintenance Mode

```bash
# Ativar modo manutenção
php artisan down --message="Manutenção em andamento" --retry=60

# Desativar
php artisan up
```

---

## Scaling para Milhares de Usuários

1. **Database Replication**
   - Master-Slave MySQL replication
   - Read replicas para relatórios

2. **Caching Layer**
   - Redis clustering
   - Memcached distributed

3. **Load Balancing**
   - Múltiplas instâncias de API
   - HAProxy ou AWS ALB

4. **Static CDN**
   - CloudFlare ou CloudFront
   - Assets estáticos em S3

5. **Message Queues**
   - RabbitMQ para jobs async
   - Notifications em background

---

## Contatos de Suporte

- **DigitalOcean**: support@digitalocean.com
- **AWS**: console.aws.amazon.com/support
- **GitHub Actions**: docs.github.com/actions
- **Laravel Forge**: forge.laravel.com (gerenciado alternativa)

---

**Próximo passo**: Escolher opção de deploy e executar setup conforme instruções acima.
