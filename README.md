# Todo Project (PHP - Mini MVC)

## Quick start
1. Place this project in your webroot (e.g., htdocs for XAMPP).
2. Create a database named `todolist_db`.
3. Create table `todos` with columns:
   - id INT AUTO_INCREMENT PRIMARY KEY
   - task VARCHAR(255)
   - is_completed TINYINT(1) DEFAULT 0
   - created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   - updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
4. Adjust DB credentials in `config/Database.php` if needed.
5. Open `http://localhost/todo_project/index.php`
