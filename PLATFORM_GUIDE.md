# Wedding Invitation SaaS Platform - Setup & Features

## 🎉 Platform Overview

A modern, premium Wedding Invitation SaaS platform built with:
- **Backend**: Laravel 12
- **Frontend**: Bootstrap 5, Chart.js, Swiper.js
- **Database**: MySQL
- **Real-time Features**: Analytics, RSVP tracking, Guest wishes

## ✨ Key Features Implemented

### 1. **Authentication System**
- User Registration & Login
- Profile Management
- Secure password hashing
- Session management

### 2. **Invitation Management (CRUD)**
- Create/Edit/Delete wedding invitations
- Multiple template selection (Classic, Luxury, Floral, Minimal, Khmer)
- Auto-generated unique slugs
- Cover image & background music upload
- Event details: Date, Time, Venue, Google Maps link
- Customizable colors and themes

### 3. **Dashboard**
- Overview statistics
- Recent invitations display
- Quick action buttons
- Premium gradient cards
- Responsive grid layout

### 4. **Public Wedding Pages**
Routes: `/invitation/{slug}`

**Premium Features:**
- Responsive hero section with cover image
- Countdown timer to wedding
- Couple information section
- Love story display
- Interactive gallery with Swiper.js
- Event details card
- RSVP confirmation form
- Guest wishes wall
- Social sharing buttons (WhatsApp, Facebook, Copy Link)
- Background music toggle

**Available Templates:**
1. **Classic** - Elegant traditional design
2. **Luxury** - Premium gold & dark theme
3. **Floral** - Romantic garden aesthetic
4. **Minimal** - Clean modern look
5. **Khmer** - Traditional Khmer design

### 5. **Gallery Management**
- Drag-and-drop image upload
- Multiple image support
- Image deletion with confirmation
- Hover overlay interface
- Responsive grid layout

### 6. **RSVP System**
- Guest name & contact collection
- Attendance confirmation (Yes/No)
- Number of guests tracking
- Message/wishes input
- RSVP statistics dashboard
- Export to CSV functionality
- Attendance pie chart visualization

### 7. **Guest Wishes**
- Guests can leave wishes/messages
- Display on public page
- Manage from dashboard
- Beautiful card display

### 8. **Analytics Dashboard**
- Real-time statistics
- Monthly trend charts (Chart.js)
- RSVP response tracking
- Page view analytics
- Guest wishes count
- Top performing invitation
- Recent RSVP list
- Multiple chart types: Line, Bar, Doughnut

### 9. **Sharing System**
- Direct invitation link copy
- WhatsApp share integration
- Facebook share integration
- URL-based sharing

### 10. **Admin-Level UI Quality**
✅ Bootstrap 5 components
✅ Bootstrap Icons
✅ Poppins font
✅ Gradient buttons
✅ Soft shadows
✅ Rounded cards
✅ Responsive layouts
✅ Smooth animations
✅ Color-coded statistics
✅ Professional styling

## 📁 Database Structure

### Tables:
1. **users** - User accounts
2. **invitations** - Wedding invitations
3. **galleries** - Invitation gallery images
4. **rsvps** - Guest responses
5. **wishes** - Guest messages
6. **invitation_views** - Page view tracking

### Fields Added:
- `event_time` - Wedding time
- `google_map_link` - Venue location
- `number_of_guests` - RSVP guest count

## 🔗 Route Structure

### Public Routes
```
GET  /                           - Welcome page
GET  /invitation/{slug}          - Public wedding page
POST /rsvp/{id}                  - Submit RSVP
POST /wishes/{id}                - Submit guest wish
```

### Authentication Routes
```
POST   /register                 - User registration
POST   /login                    - User login
POST   /logout                   - User logout
GET/PUT /profile                 - Profile management
```

### Dashboard Routes (Protected)
```
GET    /dashboard                - Dashboard home
GET    /dashboard/analytics      - Analytics page
GET    /dashboard/invitations    - All invitations
POST   /dashboard/invitations    - Create invitation
GET    /dashboard/invitations/{id}/edit - Edit invitation
PUT    /dashboard/invitations/{id} - Update invitation
DELETE /dashboard/invitations/{id} - Delete invitation

GET    /dashboard/gallery/{id}   - Gallery manager
POST   /dashboard/gallery/{id}   - Upload images
DELETE /dashboard/gallery/{id}   - Delete image

GET    /dashboard/rsvps/{id}     - RSVP list
```

## 🎯 Controller Architecture

### Dashboard Controllers:
- `DashboardController` - Main dashboard
- `InvitationController` - Full CRUD operations
- `GalleryController` - Image management
- `AnalyticsController` - Charts & statistics
- `RSVPDashboardController` - RSVP management

### Public Controllers:
- `WeddingController` - Public page display
- `RSVPController` - Form submissions

## 📊 Analytics Features

Real-time tracking of:
- Total invitations created
- Total RSVP responses
- Guest wishes received
- Page views
- Monthly invitation trends
- Monthly RSVP trends
- Monthly page view trends
- Attendance statistics (Yes/No)
- Top performing invitation
- Recent RSVP responses

## 🛠 Technologies Stack

**Frontend:**
- Bootstrap 5.3.3
- Bootstrap Icons 1.11.3
- Chart.js (Analytics)
- Swiper.js (Gallery)
- AOS (Animations)
- CSS3 Gradients & Animations

**Backend:**
- Laravel 12
- Eloquent ORM
- MySQL Database
- Blade Templating
- Carbon DateTime

**Development:**
- Vite bundler
- Tailwind CSS
- Font: Poppins (Primary), Great Vibes/Bodoni Moda (Decorative)

## 📱 Responsive Design

✅ Mobile-first approach
✅ Breakpoints: XS, SM, MD, LG, XL
✅ Touch-friendly buttons
✅ Optimized gallery on mobile
✅ Readable fonts & spacing
✅ Flexible layouts

## 🔐 Security Features

- CSRF protection
- Password hashing (bcrypt)
- Authorization checks
- Input validation
- File upload validation
- Prepared SQL statements (Eloquent)

## 🚀 Setup Instructions

### 1. Install Dependencies
```bash
composer install
npm install
npm run build
```

### 2. Database Setup
```bash
php artisan migrate
```

### 3. Create Upload Directory
```bash
mkdir -p public/uploads
chmod 777 public/uploads
```

### 4. Start Development Server
```bash
php artisan serve
npm run dev
```

## 📝 Environment Variables
```env
APP_URL=http://localhost:8000
DB_DATABASE=wedding_saas
DB_USERNAME=root
DB_PASSWORD=password
```

## 🎨 Customization

### Colors & Branding
- Edit primary color in invitation settings
- Customize theme in template files
- Bootstrap variables in CSS

### Template Additions
Create new template in `resources/views/templates/` and add to dropdown

### Feature Extensions
- Add more templates
- Implement email notifications
- Add payment gateway
- Guest list management
- Multiple language support

## 💡 Pro Features Ready for Addition

- Email invitations
- SMS notifications
- Payment processing
- Seating arrangements
- Gift registry
- Timeline customization
- Budget tracker
- Vendor management
- Guest communication
- Real-time collaboration

## 📄 File Structure

```
app/
  ├── Http/Controllers/
  │   ├── Dashboard/
  │   └── WeddingController.php
  ├── Models/
  │   ├── Invitation.php
  │   ├── RSVP.php
  │   ├── Gallery.php
  │   ├── Wish.php
  │   └── InvitationView.php
  └── Providers/

resources/
  ├── views/
  │   ├── dashboard/
  │   ├── templates/
  │   └── layouts/
  └── css/

database/
  ├── migrations/
  └── seeders/

routes/
  ├── web.php
  └── auth.php
```

## 🤝 Relationships

```
User → Invitations (1:Many)
Invitation → RSVPs (1:Many)
Invitation → Galleries (1:Many)
Invitation → Wishes (1:Many)
Invitation → InvitationViews (1:Many)
```

## ⚡ Performance Optimizations

- Lazy loading on gallery images
- Query optimization with eager loading
- CSS/JS minification via Vite
- Image optimization recommendations
- Database indexing on foreign keys

## 🎓 Usage Examples

### Create Invitation
1. Go to Dashboard
2. Click "Create New Invitation"
3. Fill couple details & venue info
4. Select template & customize colors
5. Upload cover image & music
6. Save invitation

### Share Wedding
1. Go to "My Invitations"
2. Click invitation card
3. Copy link or share on WhatsApp/Facebook
4. Guests receive unique invitation URL

### Track RSVPs
1. Go to Dashboard → Analytics
2. View real-time statistics
3. See attendance chart
4. Check recent responses
5. Export data to CSV

---

**Version**: 1.0
**Last Updated**: May 11, 2026
**License**: MIT
