# Data Dictionary
## Lab Automation System

---

## users

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| user_id | INT | PK, AUTO_INCREMENT | Unique user identifier |
| username | VARCHAR(50) | UNIQUE, NOT NULL | Login username |
| password_hash | VARCHAR(255) | NOT NULL | Bcrypt hashed password |
| full_name | VARCHAR(100) | NOT NULL | Display name |
| email | VARCHAR(100) | | Email address |
| role | ENUM | admin, engineer, supervisor | User role |
| is_active | TINYINT(1) | DEFAULT 1 | Account active flag |

---

## product_categories

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| category_id | INT | PK, AUTO_INCREMENT | Category ID |
| category_name | VARCHAR(100) | UNIQUE, NOT NULL | Category name |
| description | TEXT | | Category description |

---

## products

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| product_id | CHAR(10) | PK | 10-digit unique product ID |
| product_code | VARCHAR(20) | NOT NULL | Product code |
| product_name | VARCHAR(150) | NOT NULL | Product name |
| revision_number | VARCHAR(10) | NOT NULL | Revision number |
| manufacturing_number | VARCHAR(50) | NOT NULL | Manufacturing batch number |
| category_id | INT | FK | Product category |
| manufacturing_date | DATE | NOT NULL | Date manufactured |
| current_status | ENUM | NOT NULL | Current workflow status |
| created_by | INT | FK users | User who created record |

---

## testing_departments

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| department_id | INT | PK | Department ID |
| department_name | VARCHAR(100) | UNIQUE | Department name |
| department_code | CHAR(2) | UNIQUE | 2-char code for IDs |
| description | TEXT | | Description |

---

## testing_types

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| testing_type_id | INT | PK | Type ID |
| type_name | VARCHAR(100) | UNIQUE | e.g. Voltage Testing |
| testing_code | CHAR(2) | UNIQUE | Code used in Test ID |
| description | TEXT | | Type description |
| is_active | TINYINT(1) | | Active flag |

---

## test_engineers

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| engineer_id | INT | PK | Engineer ID |
| engineer_name | VARCHAR(100) | NOT NULL | Full name |
| employee_id | VARCHAR(20) | UNIQUE | Employee ID |
| contact_phone | VARCHAR(20) | | Phone number |
| contact_email | VARCHAR(100) | | Email |
| department_id | INT | FK | Assigned department |

---

## testing_records

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| test_id | CHAR(12) | PK | Auto-generated 12-digit ID |
| product_id | CHAR(10) | FK | Related product |
| testing_type_id | INT | FK | Type of test |
| department_id | INT | FK | Testing department |
| testing_date | DATE | NOT NULL | Date of test |
| result | ENUM | Passed/Failed/Pending | Test result |
| tested_by_engineer_id | INT | FK | Engineer who performed test |
| tested_by_user_id | INT | FK | User who entered record |
| roll_number | INT | NOT NULL | Sequential roll for ID gen |
| status | VARCHAR(50) | | Record status |

---

## test_remarks

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| remark_id | INT | PK | Remark ID |
| test_id | CHAR(12) | FK, UNIQUE | Related test |
| testing_criteria | TEXT | | What is being tested |
| expected_output | TEXT | | Expected result |
| actual_output | TEXT | | Actual measured result |
| result_analysis | TEXT | | Analysis of results |
| engineer_remarks | TEXT | | Engineer comments |
| additional_notes | TEXT | | Extra notes |

---

## product_status_history

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| history_id | INT | PK | History record ID |
| product_id | CHAR(10) | FK | Product |
| old_status | VARCHAR(50) | | Previous status |
| new_status | VARCHAR(50) | NOT NULL | New status |
| changed_by | INT | FK users | Who made the change |
| change_reason | TEXT | | Reason for change |
| changed_at | TIMESTAMP | | When changed |

---

## audit_logs

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| log_id | INT | PK | Log ID |
| user_id | INT | FK | User who performed action |
| action | VARCHAR(100) | NOT NULL | Action description |
| table_name | VARCHAR(50) | | Affected table |
| record_id | VARCHAR(50) | | Affected record ID |
| details | TEXT | | Additional details |
| ip_address | VARCHAR(45) | | Client IP |
| created_at | TIMESTAMP | | Log timestamp |
