CTRL+ALT+REPAIRS WEBSITE - SETUP GUIDE
Slogan: Hit reset on your tech troubles.

REQUIREMENTS
- XAMPP with Apache, MySQL and PHP
- A web browser
- VS Code (recommended)

INSTALLATION
1. Copy the Ctrl+Alt+Repairs project folder into C:\xampp\htdocs\
   (For easiest local URL, rename the folder to CtrlAltRepairs.)
2. Open XAMPP and start Apache and MySQL.
3. Visit http://localhost/phpmyadmin/
4. Import database/techfix.sql.
5. Check includes/db.php. Default XAMPP username is root and password is blank.
6. Visit http://localhost/CtrlAltRepairs/ if you used that folder name.

FIRST USE
1. Register a customer account and log in.
2. Submit a service request from the dashboard.
3. The request is saved in MySQL and a copy is sent to Formspree.
4. Formspree endpoint configured: https://formspree.io/f/mqpqdaob
5. Make sure the Formspree form is verified and the notification recipient email is confirmed in Formspree.

FEATURES
- Ctrl+Alt+Repairs branding and slogan.
- Neon blue responsive design, animated brand name, collapsible icon navigation.
- Site search, time-based welcome, live clock and back-to-top arrow (↟).
- Dark/light appearance, serif/sans font choices and reduced-motion setting.
- Login/register, customer dashboard and customer-owned request CRUD.
- Service requests are stored in MySQL and emailed through Formspree.
- Contact messages continue to be stored in the MySQL messages table.

IMPORTANT
- This is a student project starter, not production-ready commercial software.
- Formspree email delivery requires your Formspree account to be verified and its recipient confirmed.
- Browser-side Formspree integration requires JavaScript and an internet connection. If the email service fails, the request is not submitted to MySQL through this form; the user sees an error and can retry.
- Do not publish database credentials in a public repository.
- GitHub Pages does not execute PHP or MySQL. Use PHP-compatible hosting to publish the functioning website.

NEON OVERDRIVE UPDATE
- Back up your existing project folder and export your database before replacing files.
- Database name is now ctrl+alt+repairs_db in both PHP and SQL. The SQL uses CREATE IF NOT EXISTS and does not delete existing records.
- If connection fails, check XAMPP MySQL is running, the exact database name, root credentials, and Apache error log (xampp/apache/logs/error.log). Default MySQL port is 3306.
- The homepage remains login-protected as in the original project.
- PHP and JavaScript syntax checked; live MySQL, email delivery and browser rendering not verified in this environment. Payments and diagnostics are simulations.

SYSTEM X expansion: import database/systemx.sql into the existing database using phpMyAdmin. No existing tables are dropped. Open SYSTEM X from the signed-in navigation. Appointment requests are stored but require manual confirmation; repair tracking reads the existing service_requests status and polls every 20 seconds while open. Staff can update status in phpMyAdmin for this school project; no staff portal is included. Prices are illustrative, PC compatibility is not checked, terminal is virtual, comparison is illustrated, assistant is rule-based. Sounds and cursor trail are opt-in. Back up your local files before replacing; retain your own includes/db.php if customized.
