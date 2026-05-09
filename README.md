=============================================
 ETHARA CONSOLE - INTERNAL SPRINT ARCHITECTURE
=============================================
Developed by: Herin Patel
Project: Full-Stack Engineering Assessment (Ethara.AI)
Role: Computer Engineer & Full-Stack Developer

--- PROJECT OVERVIEW ---
This is a custom-built Task Management Engine specifically engineered for the internal operations of Ethara.AI. My primary goal was to automate the daily workflow between Administrators and Engineers while ensuring a high level of data security and operational efficiency.

--- DESIGN PHILOSOPHY ---
I developed this application with an 'Efficiency-First' approach. It is not merely a data entry tool, but a comprehensive workflow solution that allows every task to be tracked, prioritized, and organized based on specific project domains.

--- TECHNICAL INFRASTRUCTURE ---
* Backend: PHP 8.2 (Leveraging procedural architecture for maximum execution speed)
* Database: MySQL (Relational schema designed to maintain strict data integrity)
* UI Engine: Tailwind CSS (Modern, utility-first styling for high-performance interfaces)
* Security Layers: 
  - SQL Injection Protection: Implemented via Prepared Statements (bind_param) across all database interactions.
  - Input Sanitization: A dedicated clean() helper function handles all data filtering to prevent XSS and other vulnerabilities.

--- CORE FEATURES ---
1. Dual-Interface (RBAC):
   - Root Admin: Provides total oversight of global workload, team registration, and project allocation.
   - Standard Agent: A distraction-free personal workspace for engineers to focus on their assigned deliverables.
2. Smart Metrics: Real-time dashboard cards that provide an instant snapshot of pending tasks and team capacity.
3. Project Segregation: Ability to classify tasks into distinct project modules for better organizational clarity.
4. Actionable UI: Intuitive one-click controls for task completion, status updates, and record archiving.

--- SYSTEM STRUCTURE ---
- index.php    : Central Routing & Dynamic Dashboard View
- process.php  : Backend Controller & Core Business Logic
- config.php   : Database Instance & Security Helper functions
- login.php    : Professional Authentication Portal
- logout.php   : Secure Session Termination
- task_db.sql  : Comprehensive Database Schema

--- QUICK START GUIDE ---
1. Move this folder to your Local Server directory (e.g., XAMPP/htdocs).
2. Import the task_db.sql file into your local database via phpMyAdmin.
3. Test Credentials:
   - Admin Access: admin@example.com | Password: 123456
   - User Access: user@example.com | Password: 123456

-----------------------------------------------------------
Authorized Submission - Herin Patel (Computer Engineer)
-----------------------------------------------------------
