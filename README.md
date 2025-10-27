# Rede Social Adventista Angola

Aplicação MVC simples em PHP 8.x e MySQL para comunidades adventistas em Angola.

## Requisitos
- PHP 8.0+
- MySQL 8.0+
- Extensões: pdo_mysql, intl, gd
- Servidor Apache/Nginx apontando *Document Root* para `public/`

## Instalação
1. Faça upload de todos os ficheiros para o servidor (Hostinger).
2. Garanta permissões de escrita para `public/uploads`, `logs` e `install` durante o processo.
3. Aceda a `https://seu-dominio/install/index.php` e siga o assistente:
   - Verifique requisitos
   - Configure credenciais MySQL
   - Execute instalação (gera `.env.php`, cria schema e insere seeds)
4. Após a conclusão defina `APP_INSTALLED` como `true` em `.env.php` (o instalador já actualiza automaticamente). Opcionalmente, remova ou proteja a pasta `install/`.
5. Inicie sessão com o utilizador `admin@iasd.ao` (senha padrão `password` — altere imediatamente).

## Estrutura
- `public/` – Front controller, assets e uploads
- `app/` – Controladores, modelos, views e políticas
- `core/` – Núcleo (Router, Auth, Database, Validator, Security, Response, Mail)
- `helpers/` – Funções utilitárias (strings, datas, dinheiro, upload)
- `install/` – Assistente automático de configuração
- `sql/` – Schema e seeds para referência
- `actions/` – Endpoints AJAX/POST com protecções CSRF e RBAC
- `admin/` – Painel administrativo protegido

## Deploy na Hostinger
1. Crie uma conta MySQL via painel e anote host, utilizador e senha.
2. No Gerenciador de ficheiros envie o projecto completo para a pasta desejada.
3. Configure o *Document Root* do domínio/subdomínio para apontar para `public/`.
4. Ajuste permissões (`755` para directorias, `644` para ficheiros; `public/uploads` e `logs` devem permitir escrita).
5. Execute o instalador conforme descrito acima.
6. Após instalar, recomenda-se definir `installer_enabled` como `false` em `config/app.php`.

## Tarefas agendadas
A aplicação expõe um endpoint (pode ser protegido via cron interna) em `actions/admin.php?action=export_audit` para exportar auditorias e permite fácil extensão para métricas diárias.

## Dados Seed
- 1 administrador, 2 líderes, 10 membros, 2 visitantes.
- Distritos, igrejas, grupos, posts, stories, reels, doações, carteira, cursos e transacções conforme especificado.

## Segurança
- Tokens CSRF em todos os formulários.
- Rate limit básico em login.
- Hash de senha com `password_hash`.
- Sanitização de conteúdo via `Core\Security::sanitizeHtml`.
- RBAC simples (`role_user` e `App\Policies\RolePolicy`).
- Logs em `logs/app.log` e `audit_logs` na base de dados.

## Localização
- Locale `pt_AO`
- Fuso horário `Africa/Luanda`
- Formatação monetária em Kwanzas (`format_kz`).
