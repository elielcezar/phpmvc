# 🐘 PHP MySQL VPS - Conexão Segura via SSH Tunnel

## 📋 Resumo do Projeto

Este projeto demonstra como conectar uma aplicação PHP local a um banco MySQL remoto de forma **segura** usando SSH Tunnel, evitando expor a porta 3306 publicamente.

## 🔧 Configuração do Servidor VPS

### Informações do Servidor
- **Host**: `82.29.59.125`
- **MySQL**: Porta 3306 (interna)
- **Usuário MySQL**: `phpmvc`
- **Banco de Dados**: `phpmvc`

### Configuração MySQL Necessária

1. **Acessar MySQL no VPS:**
```bash
mysql -h localhost -u phpmvc -p phpmvc
```

2. **Configurar autenticação compatível com PHP:**
```sql
-- Alterar método de autenticação para compatibilidade com PHP
ALTER USER 'phpmvc'@'%' IDENTIFIED WITH mysql_native_password BY 'ykdWk]61G3_ux(]d';
FLUSH PRIVILEGES;

-- Verificar configuração
SELECT User, Host, plugin FROM mysql.user WHERE User='phpmvc';
```

3. **Verificar privilégios:**
```sql
SHOW GRANTS FOR 'phpmvc'@'%';
```

## 🔒 Conexão Segura via SSH Tunnel

### Por que SSH Tunnel?

**❌ Problemas de expor MySQL publicamente:**
- Ataques de força bruta
- Varreduras automatizadas
- Exploração de vulnerabilidades
- Risco de exposição de dados

**✅ Vantagens do SSH Tunnel:**
- MySQL nunca exposto publicamente
- Criptografia SSH end-to-end
- Autenticação por chave SSH
- Zero risco de ataques diretos

### Como Configurar

1. **Criar SSH Tunnel:**
```bash
start ssh -L 3307:localhost:3306 root@82.29.59.125 -N
```

**Explicação:**
- `-L 3307:localhost:3306`: Mapeia porta local 3307 → MySQL remoto 3306
- `-N`: Não executa comandos remotos (apenas tunnel)
- **Importante**: Este comando bloqueia o terminal (isso é normal!)

2. **Verificar se o tunnel está ativo:**

Abra um **novo terminal** e execute:
```bash
netstat -an | findstr 3307
```

**Resultado esperado:**
```
TCP    127.0.0.1:3307         0.0.0.0:0              LISTENING
TCP    [::1]:3307             [::]:0                 LISTENING
```

## 🐘 Configuração PHP

### Parâmetros de Conexão

```php
$host = 'localhost';        // Via SSH Tunnel
$port = 3307;              // Porta local do tunnel
$dbname = 'phpmvc';
$user = 'phpmvc';
$password = 'ykdWk]61G3_ux(]d';

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_TIMEOUT => 30,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
    echo "✅ Conexão estabelecida com sucesso!";
} catch (PDOException $e) {
    echo "❌ Erro: " . $e->getMessage();
}
```

## 🚀 Passo a Passo para Uso

### 1. Iniciar SSH Tunnel
```bash
ssh -L 3307:localhost:3306 root@82.29.59.125 -N
```
- Digite a senha do VPS
- **Deixe este terminal aberto** (tunnel ativo)

### 2. Verificar Tunnel (novo terminal)
```bash
netstat -an | findstr 3307
```

### 3. Executar Aplicação PHP
- Acesse: `http://localhost/phpmvc/index.php`
- A conexão deve funcionar via localhost:3307

## 🔧 Troubleshooting

### Problema: "Address already in use"
**Causa**: MySQL local rodando na porta 3306
**Solução**: Use porta alternativa (3307) no tunnel

### Problema: "Connection refused"
**Causa**: SSH tunnel não está ativo
**Soluções**:
1. Verificar se o tunnel está rodando
2. Recriar o tunnel
3. Verificar se a porta está sendo escutada

### Problema: "Access denied"
**Causa**: Método de autenticação incompatível
**Solução**: Usar `mysql_native_password` (veja configuração MySQL)

## 📁 Estrutura do Projeto

```
phpmvc/
├── index.php          # Aplicação principal com testes de conectividade
├── README.md          # Este arquivo
└── ...                # Outros arquivos do projeto
```

## 🛡️ Boas Práticas de Segurança

1. **✅ Sempre use SSH Tunnel** para conexões MySQL remotas
2. **✅ Nunca exponha** MySQL publicamente na porta 3306
3. **✅ Use senhas fortes** e autenticação por chave SSH
4. **✅ Mantenha MySQL atualizado** no servidor
5. **✅ Configure firewall** adequadamente no VPS

## 📚 Comandos de Referência

### Gerenciar SSH Tunnel
```bash
# Criar tunnel
ssh -L 3307:localhost:3306 root@82.29.59.125 -N

# Criar tunnel em background (Windows)
start ssh -L 3307:localhost:3306 root@82.29.59.125 -N

# Verificar portas ativas
netstat -an | findstr 3307

# Finalizar tunnel
taskkill /f /im ssh.exe
```

### MySQL no VPS
```bash
# Acessar MySQL
mysql -h localhost -u phpmvc -p phpmvc

# Verificar status do MySQL
sudo systemctl status mysql

# Verificar portas MySQL
sudo netstat -tlnp | grep mysql
```

---

## 🎯 Resumo

Este setup garante:
- **Segurança máxima**: MySQL nunca exposto
- **Facilidade de uso**: Conexão via localhost
- **Compatibilidade**: Funciona com qualquer aplicação PHP
- **Flexibilidade**: Pode ser usado para outros projetos

**Lembre-se**: Sempre mantenha o SSH tunnel ativo durante o desenvolvimento! 🚀
