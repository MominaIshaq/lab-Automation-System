# Entity-Relationship Diagram
## Lab Automation System

```mermaid
erDiagram
    USERS ||--o{ PRODUCTS : creates
    USERS ||--o{ TESTING_RECORDS : records
    USERS ||--o{ PRODUCT_STATUS_HISTORY : changes
    USERS ||--o{ AUDIT_LOGS : performs

    PRODUCT_CATEGORIES ||--o{ PRODUCTS : contains

    PRODUCTS ||--o{ TESTING_RECORDS : has
    PRODUCTS ||--o{ PRODUCT_STATUS_HISTORY : tracks

    TESTING_TYPES ||--o{ TESTING_RECORDS : defines
    TESTING_DEPARTMENTS ||--o{ TESTING_RECORDS : performs
    TESTING_DEPARTMENTS ||--o{ TEST_ENGINEERS : employs

    TEST_ENGINEERS ||--o{ TESTING_RECORDS : conducts

    TESTING_RECORDS ||--|| TEST_REMARKS : has

    USERS {
        int user_id PK
        string username UK
        string password_hash
        string full_name
        enum role
    }

    PRODUCTS {
        char product_id PK
        string product_code
        string product_name
        string revision_number
        int category_id FK
        enum current_status
    }

    TESTING_RECORDS {
        char test_id PK
        char product_id FK
        int testing_type_id FK
        int department_id FK
        int tested_by_engineer_id FK
        enum result
        int roll_number
    }

    TEST_REMARKS {
        int remark_id PK
        char test_id FK
        text testing_criteria
        text expected_output
        text actual_output
    }

    PRODUCT_STATUS_HISTORY {
        int history_id PK
        char product_id FK
        string old_status
        string new_status
    }
```

## Relationship Summary

| Parent | Child | Cardinality | Description |
|--------|-------|-------------|-------------|
| product_categories | products | 1:N | Each product belongs to one category |
| products | testing_records | 1:N | Product can have many tests |
| products | product_status_history | 1:N | Status changes are logged |
| testing_types | testing_records | 1:N | Each test has one type |
| testing_departments | testing_records | 1:N | Each test in one department |
| test_engineers | testing_records | 1:N | Engineer performs tests |
| testing_records | test_remarks | 1:1 | Each test has optional remarks |
| users | audit_logs | 1:N | User actions are logged |
