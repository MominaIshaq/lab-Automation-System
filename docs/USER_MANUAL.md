# User Manual
## Lab Automation System

---

## 1. Getting Started

### Login
1. Open http://localhost/E-project/
2. Enter username and password
3. Click **Login**

### Roles
| Role | Capabilities |
|------|-------------|
| **Admin** | Full access to all modules |
| **Testing Engineer** | Products, testing, engineers |
| **Supervisor** | Dashboard, reports, search (view only for data entry) |

---

## 2. Dashboard

After login, the dashboard shows:
- Total products, tests, passed/failed/pending counts
- Products sent to CPRI and released counts
- Charts for test results and product status
- Recent testing activity list

---

## 3. Managing Products

### Add Product
1. Go to **Products** → **Add Product**
2. Enter 10-digit Product ID (numbers only)
3. Fill product code, name, revision, manufacturing number
4. Select category and manufacturing date
5. Click **Save Product**

### View Product History
1. Open a product → Click **View History**
2. See all status changes with dates and reasons

---

## 4. Managing Tests

### Add Test Record
1. Go to **Testing Records** → **Add Test Record**
2. Select product, testing type, and department
3. **Select engineer** (Who performed the test?) - required
4. Enter testing date and result
5. Optionally fill detailed remarks
6. Test ID is generated automatically

### Test ID Format
12 characters: `[4 product code][2 revision][2 test type][4 roll number]`

---

## 5. Testing Types (Admin)

1. Go to **Testing Types**
2. Add types like Voltage Testing with 2-character code (e.g., VT)
3. Edit or delete existing types

---

## 6. Engineers

1. Go to **Engineers** → **Add Engineer**
2. Enter name, employee ID, contact info, department
3. Engineers appear in test record dropdown

---

## 7. Advanced Search

1. Go to **Search**
2. Enter any combination of filters
3. Set sort field and direction
4. Click **Search** - results show with pagination

---

## 8. Reports (Supervisor/Admin)

1. Go to **Reports**
2. Select report type:
   - Product Testing History
   - Failed/Passed Products
   - Department/Engineer/Date-wise
3. Click **Export Excel** for CSV download
4. Click **Export PDF** to print/save as PDF

---

## 9. User Management (Admin)

1. Go to **User Management**
2. Add users with username, password, and role
3. Edit or deactivate users as needed

---

## 10. Settings

1. Go to **Settings**
2. View profile information
3. Change password (requires current password)

---

## 11. Logout

Click **Logout** in the sidebar to end your session securely.

---

## Product Status Workflow

```
Manufactured → Under Testing → Passed → Sent To CPRI → Approved By CPRI → Released To Market
                           ↘ Failed → Sent For Re-Manufacturing
```
