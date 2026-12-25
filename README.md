# Banking App

A PHP and MySQL banking site: register, log in, and transfer money between accounts. Built as a CS331 term project.

The PDF describes the original, fully normalized database design. The PHP code uses the simpler set of tables in `database/setup.sql`.

## Run it on your computer

You need PHP 7.4 or later with `mysqli`, and MySQL or MariaDB.

1. Create the database and tables:

   ```bash
   mysql -u root -p < database/setup.sql
   ```

2. Open MySQL as an administrator (`mysql -u root -p`) and create a login for the app, with your own password:

   ```sql
   CREATE USER 'banking_app'@'localhost' IDENTIFIED BY 'your-password';
   GRANT SELECT, INSERT, UPDATE ON Banking_app.* TO 'banking_app'@'localhost';
   ```

3. Create your settings file, then put that password in `AbelBank_app/config.php`. Git ignores this file.

   ```bash
   cp AbelBank_app/config.example.php AbelBank_app/config.php
   ```

4. Start the site and open <http://localhost:8000>:

   ```bash
   php -S localhost:8000 -t AbelBank_app
   ```

New accounts start at $0 and there is no deposit page. To try a transfer, register two users and give one some money:

```sql
UPDATE Banking_app.holders_detail SET current_balance = 1000 WHERE account_number = 90001;
```

## Not built yet

- The Bank Details, Profile, Account Details and "Forgot your password?" links
- A limit on repeated failed logins

This is a learning project. Don't use it with real money or real personal data.
