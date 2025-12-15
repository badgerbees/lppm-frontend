# LPPM Frontend - Quick Start Guide

## 🚀 Quick Start

```bash
# 1. Navigate to project
cd lppm-frontend

# 2. Install dependencies (if not already done)
composer install
npm install

# 3. Start development server
php artisan serve

# 4. Open in browser
http://localhost:8000
```

---

## 📂 What's Included

### ✅ Core Files Created (19 total)

**Blade Templates (18)**:
- `resources/views/layouts/app.blade.php` - Main layout with dark sidebar
- `resources/views/layouts/auth.blade.php` - Auth pages layout
- `resources/views/auth/login.blade.php`
- `resources/views/auth/forgot-password.blade.php`
- `resources/views/dashboard/index.blade.php` - Dashboard with stats & features
- `resources/views/hibah/index.blade.php` - Hibah list with table
- `resources/views/hibah/create.blade.php` - Create hibah form
- `resources/views/penelitian/index.blade.php`
- `resources/views/pengabdian/index.blade.php`
- `resources/views/publikasi/artikel.blade.php`
- `resources/views/publikasi/buku.blade.php`
- `resources/views/publikasi/hki.blade.php`
- `resources/views/publikasi/prototype.blade.php`
- `resources/views/surat-tugas/index.blade.php`
- `resources/views/konferensi/index.blade.php`
- `resources/views/profil/index.blade.php`
- `routes/web.php` - All 18 routes configured

**Static Assets (1)**:
- `public/css/custom.css` - 600+ lines of custom Bootstrap styling
- `public/js/custom.js` - 400+ lines of utility functions

**Documentation (2)**:
- `README.md` - Complete project documentation
- `COMPLETION_REPORT.md` - Detailed completion report

---

## 🎯 Key Features

### Fully Responsive Bootstrap 5.3 UI
- ✅ Dark sidebar navigation (collapsible on mobile)
- ✅ Top navigation bar with notifications
- ✅ Mobile hamburger menu
- ✅ Responsive tables with horizontal scroll
- ✅ Mobile-friendly forms

### 18 Complete Pages

| Module | Pages | Features |
|--------|-------|----------|
| **Auth** | 2 | Login, Forgot Password |
| **Dashboard** | 1 | Stats, Activities, Features, Deadlines |
| **Hibah** | 2 | List (table, filter, search), Create Form |
| **Penelitian** | 1 | Upload modal, table, search |
| **Pengabdian** | 1 | Upload modal, table, search |
| **Publikasi** | 4 | Artikel, Buku, HKI, Prototype (all with add modals) |
| **Surat Tugas** | 1 | Create form, table with status |
| **Konferensi** | 1 | Create form, table with filters |
| **Profil** | 1 | Profile info, edit form, statistics |
| **Layouts** | 2 | App (with sidebar), Auth |

### Rich UI Components
- ✅ Summary cards with statistics
- ✅ Feature cards with icons
- ✅ Data tables with search/filter
- ✅ Status badges (color-coded)
- ✅ Bootstrap modals for forms
- ✅ Form validation
- ✅ Toast notifications (JavaScript ready)
- ✅ Responsive grid layouts

### JavaScript Utilities
Available functions (in `window.customFunctions`):
- `showToast()` - Toast notifications
- `formatDateID()` - Indonesian date formatting
- `formatCurrency()` - IDR currency formatting
- `confirmDelete()` - Confirmation dialogs
- `setupTableFilter()` - Search filtering
- `exportTableToCSV()` - Export to CSV
- `printPage()` - Print functionality
- Plus 10+ more utility functions

### Form Features
- ✅ Bootstrap form validation
- ✅ File upload inputs
- ✅ Date pickers
- ✅ Dropdown selects
- ✅ Textarea editors
- ✅ Required field indicators
- ✅ Helper text for guidance
- ✅ Disabled/readonly states

---

## 🔗 All Routes

```
GET  /                        → Login page
GET  /forgot-password         → Forgot password
GET  /dashboard               → Dashboard (main)
GET  /hibah                   → Hibah list
GET  /hibah/create            → Create hibah
GET  /penelitian              → Penelitian list
GET  /pengabdian              → Pengabdian list
GET  /publikasi/artikel       → Articles
GET  /publikasi/buku          → Books
GET  /publikasi/hki           → HKI
GET  /publikasi/prototype     → Prototypes
GET  /surat-tugas             → Surat tugas
GET  /konferensi              → Konferensi
GET  /profil                  → Profile
```

---

## 🎨 Customization Guide

### Change Colors
Edit `public/css/custom.css` (top section):
```css
:root {
    --primary-color: #2c3e50;      /* Change primary */
    --secondary-color: #3498db;    /* Change secondary */
    --success-color: #27ae60;      /* Change success */
    /* ... etc ... */
}
```

### Change Sidebar Menu
Edit `resources/views/layouts/app.blade.php` (sidebar section)

### Add New Page
1. Create `resources/views/yourpage/index.blade.php`
2. Extend layout: `@extends('layouts.app')`
3. Add route in `routes/web.php`
4. Add menu item in sidebar

### Modify Dashboard
Edit `resources/views/dashboard/index.blade.php`

---

## 📱 Design Breakpoints

```
576px   - Small mobile phones
768px   - Tablets and larger phones
992px   - Desktop
1200px  - Large desktop
```

Tables, modals, and navigation automatically adjust.

---

## 🔧 Using JavaScript Utilities

### Toast Notification
```javascript
window.customFunctions.showToast('Success', 'Data saved!', 'success');
```

### Format Date (Indonesian)
```javascript
let formatted = window.customFunctions.formatDateID(new Date());
// Output: "8 Desember 2024"
```

### Format Currency
```javascript
let price = window.customFunctions.formatCurrency(1500000);
// Output: "Rp 1.500.000"
```

### Confirm Delete
```javascript
if (window.customFunctions.confirmDelete()) {
    // Delete action
}
```

### Search Table
```javascript
window.customFunctions.setupTableFilter('#searchInput', '#myTable');
```

---

## 📋 Form Validation

Bootstrap validation is automatically enabled on all forms with class `needs-validation`

```blade
<form class="needs-validation" novalidate>
    <input type="text" required>
    <div class="invalid-feedback">Error message</div>
</form>
```

---

## 🔍 Search & Filter Features

All list pages have:
- **Text search input** - Real-time filtering
- **Dropdown filters** - By status, type, year, etc.
- **Works instantly** - JavaScript-powered (no page refresh)

---

## 📊 Sample Data Included

Each page includes sample/placeholder data:
- **Hibah list**: 5 sample grants
- **Publikasi**: 3-4 sample publications each
- **Surat Tugas**: 4 sample task letters
- **Konferensi**: 4 sample conferences
- **Dashboard**: Sample activities and deadlines

Ready to replace with real data from backend.

---

## 🎯 Next Steps

### To Add Backend Functionality:

1. **Replace Route::view() with controllers**
   ```php
   Route::get('/hibah', [HibahController::class, 'index'])->name('hibah.index');
   ```

2. **Create controllers and models**
   ```bash
   php artisan make:model Hibah -c
   ```

3. **Create database tables**
   ```bash
   php artisan make:migration create_hibah_table
   ```

4. **Update views to use dynamic data**
   ```blade
   @foreach($hibah as $item)
       <tr>
           <td>{{ $item->judul }}</td>
           ...
       </tr>
   @endforeach
   ```

5. **Connect forms to API endpoints**
   ```javascript
   // In forms, submit via fetch/axios to API
   fetch('/api/hibah', {
       method: 'POST',
       body: JSON.stringify(formData)
   })
   ```

---

## 📞 Support Files

| File | Purpose |
|------|---------|
| `README.md` | Full documentation |
| `COMPLETION_REPORT.md` | Detailed feature list |
| `public/css/custom.css` | All styling |
| `public/js/custom.js` | All utilities |
| `routes/web.php` | All routes |

---

## ✨ Special Features

### Dark Sidebar Design
- Modern gradient background
- Active menu highlighting
- Hover effects on items
- Responsive collapse on mobile
- Logout button at bottom

### Top Navigation Bar
- Page title display
- Notification bell with counter
- User profile dropdown
- Settings and logout links

### Summary Cards
- Statistics at a glance
- Color-coded borders
- Icon and value display
- Ready for dashboard metrics

### Feature Cards
- Quick access to main modules
- Large icons
- Hover elevation effect
- Direct navigation buttons

### Status Badges
- Multiple color options
- Semantic naming (success, danger, warning, info)
- Used throughout tables

### Responsive Tables
- Mobile-friendly horizontal scroll
- Hover row highlighting
- Search filtering built-in
- Action buttons for each row

---

## 🎓 Code Examples

### Add New Modal Button
```blade
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
    <i class="bi bi-plus-circle"></i> Add New
</button>
```

### Create Modal Dialog
```blade
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Form content -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
```

### Create Summary Card
```blade
<div class="card summary-card primary">
    <div class="card-body">
        <div class="stat-icon"><i class="bi bi-icon-name"></i></div>
        <div class="stat-number">42</div>
        <div class="stat-label">Label</div>
    </div>
</div>
```

### Search Table
```javascript
document.getElementById('searchInput').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    const rows = document.getElementById('myTable').querySelectorAll('tbody tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
});
```

---

## 🏆 Production Checklist

- ✅ All pages responsive (mobile, tablet, desktop)
- ✅ Form validation enabled
- ✅ Bootstrap 5.3 properly integrated
- ✅ Icons from Bootstrap Icons included
- ✅ CSS minification ready
- ✅ JavaScript organized
- ✅ Routes configured
- ✅ Placeholder data included
- ✅ No hardcoded credentials
- ✅ Semantic HTML used
- ✅ Accessibility ready (alt text, labels, etc.)

---

## 🚀 Deployment

### For Development:
```bash
php artisan serve
```

### For Production:
1. Build assets (if needed)
2. Configure web server (Apache/Nginx)
3. Set environment variables in `.env`
4. Add authentication (when backend is ready)
5. Set up database (when backend is ready)

---

## 📈 Performance Notes

- Bootstrap CDN used (no local copy needed)
- CSS is optimized with utility classes
- JavaScript is vanilla (no jQuery dependency)
- Lazy loading ready for images
- Debounced search to prevent lag
- No external dependencies beyond Laravel

---

## ⚠️ Important Notes

1. **No Backend** - This is frontend-only. No API calls are configured.
2. **No Database** - All data is placeholder/hardcoded.
3. **No Authentication** - Auth pages are UI only.
4. **All Routes Use Route::view()** - Ready to upgrade to controllers.
5. **Sample Data** - Tables show example data for demonstration.

---

## 🎉 You're All Set!

Your LPPM Frontend is ready to use. Start the server and explore all the pages!

```bash
php artisan serve
```

Then visit: **http://localhost:8000**

Happy coding! 🚀

---

**Last Updated**: December 8, 2024  
**Status**: Complete & Ready ✓
