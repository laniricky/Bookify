# Bookify Setup & Testing Guide

## Quick Start

### 1. Database Setup
```bash
# Create the database in MySQL
CREATE DATABASE bookify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Run Migrations & Seed Data
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 4. Build Assets & Start Server
```bash
npm run build
php artisan serve
```

### 5. Access the Application
Visit: `http://localhost:8000`

## Testing Credentials

| Role   | Email                  | Password  |
|--------|------------------------|-----------|
| Admin  | admin@bookify.com      | password  |
| Buyer  | buyer@example.com      | password  |
| Seller | seller@example.com     | password  |

## Feature Testing Checklist

### ✅ Authentication
- [ ] Register new buyer account
- [ ] Register new seller account
- [ ] Login with buyer credentials
- [ ] Login with seller credentials
- [ ] Login with admin credentials
- [ ] Logout functionality

### ✅ Marketplace (Public Access)
- [ ] View homepage with featured books
- [ ] Browse all books in marketplace
- [ ] Search for books by title/author/seller
- [ ] Filter books by category
- [ ] Sort books by price/date/title
- [ ] View individual book details
- [ ] See related books on book detail page

### ✅ Shopping Cart (Buyer)
- [ ] Add book to cart (logged in)
- [ ] See cart counter update in navigation
- [ ] View cart page
- [ ] Update item quantity
- [ ] Remove item from cart
- [ ] See cart total calculation

### ✅ Checkout (Buyer)
- [ ] Proceed to checkout from cart
- [ ] View order summary
- [ ] See buyer information
- [ ] Add optional notes
- [ ] Place order
- [ ] View success page with seller contact info
- [ ] Verify cart is cleared after order

### ✅ Buyer Profile
- [ ] View profile page
- [ ] Update name and phone
- [ ] Change password  
- [ ] View order history
- [ ] See order details in history

### ✅ Seller Dashboard
- [ ] View dashboard with statistics
- [ ] See total books count
- [ ] See total orders count
- [ ] View recent orders with buyer contact info

### ✅ Book Management (Seller)
- [ ] View all books list
- [ ] Add new book with all details
- [ ] Upload book cover image
- [ ] Edit existing book
- [ ] Update book cover image
- [ ] Change book status (active/inactive)
- [ ] Delete book
- [ ] See stock levels

### ✅ Order Management (Seller)
- [ ] View all incoming orders
- [ ] See buyer contact details (email, phone)
- [ ] See order items and quantities
- [ ] See buyer notes if any
- [ ] Calculate total for each order

### ✅ Admin Dashboard
- [ ] View admin dashboard
- [ ] See total users count
- [ ] See total sellers count
- [ ] See total books count
- [ ] See total orders count
- [ ] View recent orders
- [ ] View recently added books

### ✅ UI/UX
- [ ] Responsive design on mobile
- [ ] Responsive design on tablet
- [ ] Responsive design on desktop
- [ ] Navigation menu works on mobile
- [ ] Flash messages display correctly
- [ ] Forms show validation errors
- [ ] Hover effects on buttons/cards
- [ ] Smooth transitions

## Known Features

### No Payment Processing
✅ **This is intentional!** The platform:
- Does NOT process any payments online
- Does NOT integrate with payment gateways
- Shows clear messages that sellers contact buyers directly
- Provides seller contact info to buyers after checkout

### Order Flow
1. Buyer places order
2. Order saved in database
3. Success page shows seller contact details
4. Seller sees order in dashboard with buyer contact info
5. Seller calls/emails buyer to arrange payment & delivery

## Database Schema Verification

Run this query to verify tables exist:
```sql
SHOW TABLES FROM bookify;
```

You should see these tables:
- cache
- cache_locks
- cart_items
- carts
- categories
- failed_jobs
- job_batches
- jobs
- books
- migrations
- order_items
- orders
- password_reset_tokens
- sellers
- sessions
- users

## Common Issues & Solutions

### Issue: "Database doesn't exist"
**Solution:**
```bash
# In MySQL/phpMyAdmin
CREATE DATABASE bookify;
php artisan migrate
php artisan db:seed
```

### Issue: "Images not displaying"
**Solution:**
```bash
php artisan storage:link
# Then re-upload book covers
```

### Issue: "CSS not loading"
**Solution:**
```bash
npm run build
# Clear browser cache (Ctrl+Shift+R)
```

### Issue: "Route not found"
**Solution:**
```bash
php artisan route:clear
php artisan cache:clear
php artisan config:clear
```

## Sample Data Included

After seeding, you'll have:
- **8 Categories**: Fiction, Non-Fiction, Science & Technology, Business & Economics, Self-Help, Biography & Memoir, History, Childrens Books
- **1 Admin**: Full platform access
- **2 Buyers**: For testing purchases
- **3 Sellers**: "BookWorld Store", "Classic Books Co", "Tech Books Hub"
- **10+ Books**: Including classics like "1984", "The Great Gatsby", "Sapiens", tech books like "Clean Code", etc.

## API Endpoints (Web Routes)

### Public Routes
- `GET /` - Homepage
- `GET /books` - Marketplace listing
- `GET /books/{book}` - Book details
- `GET /login` - Login page
- `GET /register` - Buyer registration
- `GET /seller/register` - Seller registration

### Authenticated Routes
- `GET /cart` - Shopping cart
- `POST /cart/{book}` - Add to cart
- `GET /checkout` - Checkout page
- `POST /checkout` - Place order
- `GET /profile` - Buyer profile

### Seller Routes (Role: seller)
- `GET /seller/dashboard` - Dashboard
- `GET /seller/books` - My books
- `GET /seller/books/create` - Add book
- `POST /seller/books` - Store book
- `GET /seller/books/{book}/edit` - Edit book
- `PUT /seller/books/{book}` - Update book
- `DELETE /seller/books/{book}` - Delete book
- `GET /seller/orders` - Incoming orders

### Admin Routes (Role: admin)
- `GET /admin/dashboard` - Admin panel

## Performance Tips

### Optimize for Production
```bash
# Cache config
php artisan config:cache

# Cache routes
php artisan route:cache

# Build optimized assets
npm run build
```

### Clear All Caches
```bash
php artisan optimize:clear
```

## Next Steps for Production

1. **Configure proper email system** for notifications
2. **Add admin user management** features
3. **Implement book reviews/ratings**
4. **Add seller verification** process
5. **Create advanced search** with filters
6. **Add wishlist** feature
7. **Implement messaging** system between buyers and sellers
8. **Add analytics** for sellers
9. **Create mobile app** version
10. **Set up proper backups** and disaster recovery

---

**Happy Testing! 🎉**
