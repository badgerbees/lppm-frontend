# LPPM Frontend - Laravel Blade + Bootstrap 5.3

A complete frontend-only UI for the **Lembaga Penelitian & Pengabdian Masyarakat (LPPM)** system using Laravel Blade templates and Bootstrap 5.3.

## Project Overview

This is a frontend-only application with **no backend logic, no database queries, and no controllers**. It provides a complete UI for managing:

- **Hibah Internal** - Grant management and proposals
- **Penelitian & Pengabdian** - Research and community service reports
- **Publikasi** - Articles, books, HKI, and prototypes
- **Surat Tugas** - Task assignment letters
- **Konferensi** - Conference and seminar participation
- **Profil** - User profile management

## Project Structure

```
lppm-frontend/
├── public/
│   ├── css/
│   │   └── custom.css          # Custom Bootstrap 5.3 overrides
│   ├── js/
│   │   └── custom.js           # Custom JavaScript utilities
│   └── images/                 # Logos, icons, banners
│
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php       # Main dashboard layout (dark sidebar + topbar)
│   │   └── auth.blade.php      # Auth pages layout (centered card)
│   │
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── forgot-password.blade.php
│   │
│   ├── dashboard/
│   │   └── index.blade.php
│   │
│   ├── hibah/
│   │   ├── index.blade.php     # Daftar hibah + table
│   │   └── create.blade.php    # Form ajukan hibah
│   │
│   ├── penelitian/
│   │   └── index.blade.php
│   │
│   ├── pengabdian/
│   │   └── index.blade.php
│   │
│   ├── publikasi/
│   │   ├── artikel.blade.php
│   │   ├── buku.blade.php
│   │   ├── hki.blade.php
│   │   └── prototype.blade.php
│   │
│   ├── surat-tugas/
│   │   └── index.blade.php
│   │
│   ├── konferensi/
│   │   └── index.blade.php
│   │
│   └── profil/
│       └── index.blade.php
│
├── routes/
│   └── web.php                 # Static Route::view() routes
│
├── package.json
├── composer.json
└── README.md
```

## Features

### 📱 Responsive Design
- Mobile-first Bootstrap 5.3 framework
- Collapsible sidebar on mobile devices
- Fully responsive tables and forms

### 🎨 UI Components
- Dark sidebar with active menu highlighting
- Top navigation bar with notifications and user profile
- Summary cards with statistics
- Feature cards for main sections
- Bootstrap modals for forms
- Status badges with colors
- Responsive tables with search/filter functionality

### 📋 Page Features

#### Dashboard
- 4 summary cards (Total Hibah, Penelitian Aktif, Publikasi, Pending Tasks)
- Recent activities table
- Upcoming deadlines card
- 6 main feature cards with links

#### Hibah (Grants)
- List view with status filters
- Table with pagination
- Create form with file upload
- Status badges (Draft, Pending, Approved, Rejected)

#### Penelitian & Pengabdian
- Upload modals for reports
- Search and filter functionality
- Action buttons (View, Download, Edit, Delete)

#### Publikasi (4 sections)
- **Artikel** - Journal articles with DOI
- **Buku** - Books and monographs with ISBN
- **HKI** - Patents, copyrights, trademarks, designs
- **Prototype** - Developed prototypes and products

#### Surat Tugas & Konferensi
- Full forms with modals
- Status tracking
- Date range selection

#### Profil
- Profile card with statistics
- Editable user information
- Photo upload
- CV viewing

### 🛠️ JavaScript Utilities

Custom JavaScript functions available globally:

```javascript
// Toast notifications
showToast('Title', 'Message', 'success|info|warning|danger');

// Date & Currency formatting
formatDateID(date);           // Indonesian date format
formatCurrency(amount);       // IDR currency format

// Form validation
setupFormValidation();        // Bootstrap form validation

// Table operations
setupTableFilter(inputId, tableId);   // Search filter
setupTableRowClick(tableId, callback); // Row click handler
exportTableToCSV(tableId, filename);   // Export to CSV
printPage(elementSelector);            // Print page

// Utilities
confirmDelete(message);       // Confirmation dialog
setupFilePreview(input, preview); // Image preview
setupCountdown(element, endDate); // Countdown timer
```

## Color Scheme

- **Primary**: #3498db (Blue)
- **Dark**: #2c3e50 (Dark gray-blue)
- **Success**: #27ae60 (Green)
- **Warning**: #f39c12 (Orange)
- **Danger**: #e74c3c (Red)
- **Info**: #3498db (Blue)

## Bootstrap 5.3 Features Used

- Grid system (rows, columns)
- Flexbox utilities
- Responsive breakpoints
- Modals and dropdowns
- Forms and validation
- Badges and alerts
- Tables
- Pagination
- Navbar with responsive toggle
- Cards and panels
- Buttons and button groups

## Routes

All routes use `Route::view()` for frontend-only access:

```php
GET  /                         → login page
GET  /forgot-password          → forgot password page
GET  /dashboard                → dashboard
GET  /hibah                    → hibah list
GET  /hibah/create             → create hibah form
GET  /penelitian               → penelitian reports
GET  /pengabdian               → pengabdian reports
GET  /publikasi/artikel        → articles
GET  /publikasi/buku           → books
GET  /publikasi/hki            → HKI
GET  /publikasi/prototype      → prototypes
GET  /surat-tugas              → surat tugas
GET  /konferensi               → konferensi
GET  /profil                   → user profile
```

## Installation & Setup

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd lppm-frontend
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Create .env file**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run the development server**
   ```bash
   php artisan serve
   ```

   The application will be available at `http://localhost:8000`

## File Organization

### CSS
- **custom.css** - All custom styling including:
  - Sidebar styling
  - Card designs
  - Table styling
  - Form controls
  - Responsive breakpoints
  - Utility classes

### JavaScript
- **custom.js** - Global utilities and helper functions:
  - Bootstrap component initialization
  - Form validation
  - Table filtering
  - Toast notifications
  - Date/currency formatting
  - Export/print functionality

### Views
- **Layouts** - Base templates for app and auth pages
- **Auth** - Login and password recovery
- **Dashboard** - Main dashboard with statistics
- **Module pages** - Each feature has its own section

## Key Features by Page

| Page | Features |
|------|----------|
| Login | Email/NIDN, Password, Remember me, Forgot password link |
| Dashboard | 4 stats cards, 6 feature cards, Recent activities, Upcoming deadlines |
| Hibah | List with status, search, filter, pagination, create form |
| Penelitian | Upload modal, table with download/delete, search |
| Publikasi | Tabs for artikel/buku/HKI/prototype, modals for adding |
| Surat Tugas | Form to create, table with status, filter |
| Konferensi | Participation form, status tracking, registration |
| Profil | Profile info, statistics, edit form, photo upload |

## Customization

### Adding New Pages
1. Create a new Blade file in `resources/views/`
2. Extend `layouts.app` or `layouts.auth`
3. Add a new route in `routes/web.php`
4. Add menu item in `layouts/app.blade.php` sidebar

### Modifying Styles
- Edit `public/css/custom.css`
- CSS variables are defined at the top
- Use Bootstrap utility classes where possible

### Adding JavaScript
- Add functions to `public/js/custom.js`
- Access via `window.customFunctions.functionName()`
- Or add directly in `@push('scripts')` sections

## Browser Support

- Chrome/Chromium (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Notes

- **No Backend**: This is purely frontend. No API calls are configured.
- **Placeholder Data**: All tables use hardcoded placeholder data.
- **No Authentication**: Auth pages are UI only. No actual authentication logic.
- **No Database**: No database connections or migrations.
- **Responsive**: Works on desktop, tablet, and mobile devices.

## Future Enhancements

When connecting to a backend:
1. Replace placeholder data with API calls using Axios or Fetch
2. Implement authentication with Laravel's built-in auth
3. Add form submissions to backend endpoints
4. Implement file uploads with validation
5. Add dynamic table pagination
6. Integrate with a real database

## License

This project is part of the LPPM System initiative.

---

**Created**: December 2024  
**Version**: 1.0.0
