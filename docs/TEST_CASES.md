# Test Cases
## Lab Automation System

---

## Unit Testing Cases

| ID | Module | Test Case | Input | Expected Result | Status |
|----|--------|-----------|-------|-----------------|--------|
| UT-01 | Validation | Valid Product ID | 1234567890 | No error | Pass |
| UT-02 | Validation | Invalid Product ID | 12345 | Error: 10 digits required | Pass |
| UT-03 | Validation | Empty required field | "" for product name | Error message | Pass |
| UT-04 | Test ID | Generate ID | SG1001, 01, VT, 1 | 100101VT0001 | Pass |
| UT-05 | Auth | Valid login | admin/admin123 | Session created | Pass |
| UT-06 | Auth | Invalid login | admin/wrong | Error message | Pass |
| UT-07 | Status | Update status | Passed | History record created | Pass |
| UT-08 | Pagination | Page 2 of 10 | page=2 | Correct offset | Pass |

---

## Integration Testing Cases

| ID | Test Case | Steps | Expected Result | Status |
|----|-----------|-------|-----------------|--------|
| IT-01 | Product to Test flow | Create product → Add test | Test linked to product | Pass |
| IT-02 | Test with remarks | Add test with all remark fields | Remarks saved and viewable | Pass |
| IT-03 | Failed test workflow | Create test with Failed result | Product status = Failed | Pass |
| IT-04 | Engineer assignment | Select engineer on test form | Engineer shown on view page | Pass |
| IT-05 | Report export | Generate passed report → Export Excel | CSV file downloads | Pass |
| IT-06 | Role permissions | Login as supervisor | Cannot access user management | Pass |
| IT-07 | Cascade delete | Delete product (admin) | Related tests deleted | Pass |
| IT-08 | Audit log | Login, create product | Audit log entry created | Pass |

---

## Validation Testing Cases

| ID | Field | Invalid Input | Expected Message | Status |
|----|-------|---------------|------------------|--------|
| VT-01 | Product ID | abc123 | Must be exactly 10 digits | Pass |
| VT-02 | Product ID | 123 | Must be exactly 10 digits | Pass |
| VT-03 | Manufacturing Date | Future date | Cannot be in the future | Pass |
| VT-04 | Duplicate Product ID | Existing ID | Already exists | Pass |
| VT-05 | Engineer on test | Not selected | Who performed the test? | Pass |
| VT-06 | Testing code | 1 char | Must be 2 characters | Pass |
| VT-07 | Password change | Mismatch confirm | Passwords do not match | Pass |
| VT-08 | Email | invalid-email | Invalid email address | Pass |

---

## User Acceptance Testing Cases

| ID | User Story | Acceptance Criteria | Status |
|----|------------|---------------------|--------|
| UAT-01 | As admin, I manage users | Can add/edit/delete users with roles | Pass |
| UAT-02 | As engineer, I record tests | Can create test with auto Test ID | Pass |
| UAT-03 | As supervisor, I view reports | Can access all 6 report types | Pass |
| UAT-04 | As user, I search records | Can filter by all specified fields | Pass |
| UAT-05 | As admin, I see dashboard | Shows counts and charts | Pass |
| UAT-06 | As engineer, I track product status | Status history visible | Pass |
| UAT-07 | As user, I export reports | Excel CSV and PDF print work | Pass |
| UAT-08 | As user, I login securely | Password hashed, session managed | Pass |

---

## Unit Testing Checklist

- [x] Product ID validation (10 digits)
- [x] Test ID generation (12 digits)
- [x] Login/logout functionality
- [x] Role-based page access
- [x] CRUD for all modules
- [x] Status history recording
- [x] Search filters and pagination
- [x] Report generation and export
- [x] Form validation messages
- [x] XSS output escaping
