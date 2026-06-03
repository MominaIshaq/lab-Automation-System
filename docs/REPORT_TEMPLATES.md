# Report Templates
## Lab Automation System

This document describes the built-in report templates available in the system.

---

## Available Reports

| Report | File | Filters | Export |
|--------|------|---------|--------|
| Product Testing History | `modules/reports/product_history.php` | Product ID | Excel, PDF |
| Failed Products | `modules/reports/failed.php` | None | Excel, PDF |
| Passed Products | `modules/reports/passed.php` | None | Excel, PDF |
| Department Report | `modules/reports/department.php` | None | Excel, PDF |
| Engineer Report | `modules/reports/engineer.php` | None | Excel, PDF |
| Date-wise Report | `modules/reports/datewise.php` | Date range | Excel, PDF |

---

## Export Formats

### Excel (CSV)
- Click **Export Excel** button on any report page
- Opens/downloads `.csv` file compatible with Microsoft Excel
- UTF-8 BOM included for proper character display

### PDF
- Click **Export PDF (Print)** button
- Uses browser print dialog
- Select "Save as PDF" as printer destination
- Print stylesheet hides navigation and buttons

---

## Sample Report Header

```
LAB AUTOMATION SYSTEM
Report: [Report Name]
Generated: [Date/Time]
```

*Note: Add company logo in print CSS for production use.*
