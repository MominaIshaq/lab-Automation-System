# Algorithms
## Lab Automation System

---

## 1. Product Creation Algorithm

```
BEGIN Product Creation
    INPUT product_id, product_code, product_name, revision, mfg_number, category, date, status

    IF product_id is empty THEN
        RETURN error "Product ID is required"
    END IF

    IF product_id is NOT exactly 10 digits THEN
        RETURN error "Product ID must be exactly 10 digits"
    END IF

    IF product_id already exists in database THEN
        RETURN error "Duplicate Product ID"
    END IF

    IF any required field is empty THEN
        RETURN error "Required fields missing"
    END IF

    IF manufacturing_date > today THEN
        RETURN error "Invalid date"
    END IF

    INSERT product into products table
    INSERT status history (NULL -> initial status)
    LOG audit "Product Created"

    RETURN success
END
```

---

## 2. Test ID Generation Algorithm

```
BEGIN Generate Test ID
    INPUT product_code, revision_number, testing_code, roll_number

    code_part = last 4 alphanumeric chars of product_code, padded to 4
    rev_part = revision_number padded to 2 digits
    test_part = testing_code padded to 2 characters
    roll_part = roll_number padded to 4 digits

    test_id = code_part + rev_part + test_part + roll_part

    IF test_id length != 12 THEN
        PAD or TRUNCATE to ensure 12 characters
    END IF

    IF test_id exists in database THEN
        INCREMENT roll_number and REGENERATE
    END IF

    RETURN test_id
END
```

**Example:** Product SG1001, Rev 01, Type VT, Roll 1 → `100101VT0001`

---

## 3. Testing Workflow Algorithm

```
BEGIN Testing Workflow
    INPUT product_id, testing_type, department, engineer, date, result, remarks

    VALIDATE all required fields
    VALIDATE engineer is selected ("Who performed the test?")

    GET product_code and revision from products table
    GET testing_code from testing_types table

    roll_number = MAX(roll_number) + 1 for this product + test type
    test_id = GenerateTestId(product_code, revision, testing_code, roll_number)

    BEGIN TRANSACTION
        INSERT testing_record
        IF remarks provided THEN
            INSERT test_remarks
        END IF

        UPDATE product status to "Under Testing"

        IF result = "Passed" THEN
            UPDATE product status to "Passed"
        ELSE IF result = "Failed" THEN
            UPDATE product status to "Failed"
        END IF
    COMMIT TRANSACTION

    LOG audit "Test Record Created"
    RETURN test_id
END
```

---

## 4. Status Tracking Algorithm

```
BEGIN Update Product Status
    INPUT product_id, new_status, reason, user_id

    SELECT current_status FROM products WHERE product_id = product_id

    IF current_status == new_status THEN
        RETURN (no change needed)
    END IF

    old_status = current_status

    UPDATE products SET current_status = new_status

    INSERT INTO product_status_history (
        product_id, old_status, new_status, changed_by, change_reason
    )

    LOG audit "Status Changed: old -> new"

    RETURN success
END
```

---

## 5. Search Process Algorithm

```
BEGIN Advanced Search
    INPUT filters (product_id, test_id, name, code, type, engineer, dept, result, status, date_range)
    INPUT sort_field, sort_direction, page_number

    BUILD dynamic WHERE clause:
        FOR each non-empty filter:
            ADD condition with prepared statement parameter

    COUNT total matching records

    CALCULATE offset = (page - 1) * page_size
    VALIDATE sort_field against whitelist

    EXECUTE query with ORDER BY sort_field sort_direction
                     LIMIT page_size OFFSET offset

    RETURN results, total_count, pagination_info
END
```
