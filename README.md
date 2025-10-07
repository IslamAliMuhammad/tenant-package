# Quick Start Guide - Mock Covac Multi-Tenant

## For Project Manager: Getting Started in 5 Minutes

### 1. Start the Application

```bash
docker compose -f compose.dev.yaml up -d
```

Wait ~30 seconds for containers to start.

### 2. Access the Application

Open browser: **http://localhost**

### 3. Login as Admin

- URL: **http://localhost/login**
- Email: `admin@admin.com`
- Password: `password`

### 4. Create Your First Tenant

1. Go to: **http://localhost/admin/tenants**
2. Click "Create Tenant"
3. Enter:
   - Name: `Demo Company`
   - Domain: `demo.localhost`
4. Click "Create Tenant"

### 5. Configure Tenant Domain

**Linux/Mac/WSL:**
```bash
echo "127.0.0.1 demo.localhost" | sudo tee -a /etc/hosts
```

**Windows:**
1. Open Notepad as Administrator
2. Open: `C:\Windows\System32\drivers\etc\hosts`
3. Add: `127.0.0.1 demo.localhost`
4. Save

### 6. Access Tenant Site

Open: **http://demo.localhost**

You now have a completely isolated tenant with its own database!

---

## Key URLs

| Purpose | URL |
|---------|-----|
| Main App | http://localhost |
| Admin Login | http://localhost/login |
| Tenant Management | http://localhost/admin/tenants |
| Tenant 1 | http://demo.localhost |
| Tenant 2 | http://company2.localhost |

---

## Common Tasks

### Stop Application
```bash
docker compose -f compose.dev.yaml down
```

### View Logs
```bash
docker compose -f compose.dev.yaml logs -f
```

### Access Database
```bash
docker compose -f compose.dev.yaml exec mysql mysql -uroot -proot
```

Then:
```sql
SHOW DATABASES; -- See all tenant databases
USE tenant_demo_*; -- Access specific tenant
SHOW TABLES;
```

### Create Another Admin User
```bash
docker compose -f compose.dev.yaml exec workspace php artisan tinker
```

```php
$user = User::create([
    'name' => 'Manager Name',
    'email' => 'manager@company.com',
    'password' => bcrypt('password123')
]);
$user->assignRole('tenant-manager');
exit
```

### Run Migrations
```bash
docker compose -f compose.dev.yaml exec workspace php artisan migrate
```

### Clear Cache
```bash
docker compose -f compose.dev.yaml exec workspace php artisan optimize:clear
```

---

## Understanding the System

### Architecture
- **Central App**: Manages tenants (localhost)
- **Tenants**: Separate apps with own data (demo.localhost, etc.)
- **Isolation**: Each tenant has completely separate database

### User Types
1. **Super Admin**: Manages all tenants (you)
2. **Tenant Manager**: Can create/view tenants
3. **Tenant Users**: Use individual tenant apps

### What Happens When You Create a Tenant?

1. New record in `tenants` table (central DB)
2. New MySQL database created automatically (e.g., `tenant_demo_1234567890`)
3. All Laravel migrations run on new tenant database
4. Tenant accessible via their domain

---

## Permissions System

### Available Permissions
- `view-tenants` - View tenant list
- `create-tenants` - Create new tenants
- `edit-tenants` - Edit tenant information
- `delete-tenants` - Delete tenants
- `suspend-tenants` - Suspend/activate tenants

### Available Roles
- `super-admin` - All permissions (full access)
- `tenant-manager` - View, create, edit tenants (no delete/suspend)

### Assigning Permissions

```bash
docker compose -f compose.dev.yaml exec workspace php artisan tinker
```

```php
// Assign role
$user = User::find(1);
$user->assignRole('super-admin');

// Assign specific permission
$user->givePermissionTo('view-tenants');

// Check permission
$user->can('create-tenants'); // true/false

exit
```

---

## Testing Multi-Tenancy

### Create Multiple Tenants

1. Login to admin panel
2. Create tenants:
   - Name: `Acme Corp`, Domain: `acme.localhost`
   - Name: `Beta Inc`, Domain: `beta.localhost`
   - Name: `Gamma LLC`, Domain: `gamma.localhost`

3. Add to hosts file:
```
127.0.0.1 acme.localhost
127.0.0.1 beta.localhost
127.0.0.1 gamma.localhost
```

4. Visit each domain - completely separate apps!

### Verify Isolation

```bash
docker compose -f compose.dev.yaml exec mysql mysql -uroot -proot
```

```sql
-- See all databases
SHOW DATABASES;

-- You'll see:
-- app (central database)
-- tenant_acme_1234567890
-- tenant_beta_1234567891
-- tenant_gamma_1234567892

-- Each tenant database is completely isolated
USE tenant_acme_1234567890;
SELECT * FROM users; -- Only Acme users

USE tenant_beta_1234567891;
SELECT * FROM users; -- Only Beta users
```

---

## Project Structure

```
mock-covac/
├── app/                      # Main application
├── bootstrap/
│   └── app.php              # Middleware registration here
├── config/
├── database/
├── packages/
│   └── covac/
│       └── tenant/          # Multi-tenancy package
│           ├── src/
│           ├── database/
│           ├── resources/
│           └── routes/
├── public/
├── resources/
├── routes/
│   └── web.php             # Main app routes
├── storage/
├── docker/                  # Docker configuration
├── compose.dev.yaml         # Docker compose file
├── composer.json
└── .env
```

---

## Troubleshooting

### Can't Access Tenant URL
**Problem**: http://demo.localhost shows error  
**Solution**: 
1. Check hosts file: `127.0.0.1 demo.localhost`
2. Verify tenant exists: Check admin panel
3. Ensure tenant is active (not suspended)

### Permission Denied Errors
**Problem**: Can't access files/folders  
**Solution**:
```bash
sudo chown -R $USER:$USER .
```

### Database Connection Failed
**Problem**: Can't connect to database  
**Solution**:
```bash
# Restart MySQL
docker compose -f compose.dev.yaml restart mysql

# Check .env file
cat .env | grep DB_
```

### Routes Not Found
**Problem**: 404 errors on routes  
**Solution**:
```bash
docker compose -f compose.dev.yaml exec workspace php artisan route:clear
docker compose -f compose.dev.yaml exec workspace php artisan optimize:clear
```

### Livewire Component Errors
**Problem**: Livewire components not working  
**Solution**:
```bash
docker compose -f compose.dev.yaml exec workspace composer dump-autoload
docker compose -f compose.dev.yaml exec workspace php artisan optimize:clear
```

---

## Next Steps

1. **Customize Views**: Edit files in `packages/covac/tenant/resources/views/`
2. **Add Features**: Extend the package in `packages/covac/tenant/src/`
3. **Configure Permissions**: Adjust roles/permissions for your needs
4. **Add Tenant Features**: Build your SaaS features knowing each tenant is isolated
5. **Read Full Docs**: Check README.md for complete documentation

---

## Development Workflow

### Making Changes to Package

1. Edit files in `packages/covac/tenant/`
2. Run composer dump-autoload:
```bash
docker compose -f compose.dev.yaml exec workspace composer dump-autoload
```
3. Clear cache:
```bash
docker compose -f compose.dev.yaml exec workspace php artisan optimize:clear
```
4. Test changes

### Adding New Migrations

**For Central Database:**
```bash
docker compose -f compose.dev.yaml exec workspace php artisan make:migration create_xyz_table
docker compose -f compose.dev.yaml exec workspace php artisan migrate
```

**For Tenant Databases:**
1. Create migration in `packages/covac/tenant/database/migrations/`
2. New tenants will get it automatically
3. For existing tenants, run manually or create a command

---

## Important Notes

- **Always** use docker compose commands with `-f compose.dev.yaml`
- Tenant databases are named: `tenant_{slug}_{timestamp}`
- Central database stores: tenant registry, permissions, admin users
- Tenant databases store: tenant users, tenant data
- Domain format: `{tenant-name}.localhost` for local dev
- Production: Use real domains with DNS configuration

---

## Support & Resources

- **Full Documentation**: See README.md
- **Package API**: See packages/covac/tenant/README.md
- **Laravel Docs**: https://laravel.com/docs
- **Livewire Docs**: https://livewire.laravel.com
- **Spatie Permission**: https://spatie.be/docs/laravel-permission

---

## Checklist for Handover

- [ ] Application starts successfully
- [ ] Can login as admin
- [ ] Can create tenant
- [ ] Can access tenant via subdomain
- [ ] Tenant database is isolated
- [ ] Permissions work correctly
- [ ] All documentation reviewed
- [ ] Docker containers running stable

**Status**: ✅ Ready for handover

**Contact Developer**: [Your Email/Contact]
