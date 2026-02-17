# Bookify - Books Mall Application

## 📚 About

Bookify is a complete multi-vendor book marketplace built with Laravel, Tailwind CSS, and MySQL. The platform connects book sellers with buyers without processing any payments - sellers contact buyers directly after orders are placed.

## ✨ Features

### For Buyers
- Browse and search books by title, author, or seller
- Filter by category and sort by price/date
- Add books to cart
- Place orders (sellers contact you directly for payment)
- View order history
- Manage profile

### For Sellers
- Simple registration process
- Add/edit/delete book listings
- Upload book cover images
- Set unique prices per book
- View incoming orders with buyer contact details
- Dashboard with statistics

### For Admins
- View platform statistics
- Monitor users, sellers, books, and orders

## 🛠️ Tech Stack

- **Backend**: Laravel 12
- **Frontend**: Tailwind CSS + Alpine.js
- **Database**: MySQL
- **Image Storage**: Laravel Storage (public disk)

## 📋 Prerequisites

Make sure you have the following installed:

- PHP >= 8.2
- Composer
- MySQL
- Node.js & npm
- XAMPP (or any PHP/MySQL environment)

## 🚀 Installation & Setup

### 1. Clone or Navigate to the Project

```bash
cd c:\xampp\htdocs\BOOKIFY
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Configure Environment

The `.env` file is already configured. Make sure these settings match your MySQL setup:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookify
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create the Database

Open MySQL (via phpMyAdmin or command line) and create the database:

```sql
CREATE DATABASE bookify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Seed Sample Data

```bash
php artisan db:seed
```

This will create:
- 8 book categories
- 1 admin user
- 2 sample buyers
- 3 sample sellers
- 10+ sample books

### 7. Create Storage Symlink

```bash
php artisan storage:link
```

### 8. Build Frontend Assets

```bash
# Development
npm run dev

# Or for production
npm run build
```

### 9. Start the Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 🔐 Default Login Credentials

After seeding, you can login with these accounts:

| Role   | Email                  | Password  |
|--------|------------------------|-----------|
| Admin  | admin@bookify.com      | password  |
| Buyer  | buyer@example.com      | password  |
| Seller | seller@example.com     | password  |

## 📁 Project Structure

```
BOOKIFY/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/          # Authentication controllers
│   │   │   ├── Seller/        # Seller-specific controllers
│   │   │   ├── Buyer/         # Buyer-specific controllers
│   │   │   ├── Admin/         # Admin controllers
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── HomeController.php
│   │   │   └── MarketplaceController.php
│   │   └── Middleware/
│   │       └── CheckRole.php  # Role-based access control
│   └── Models/                # Eloquent models
│       ├── User.php
│       ├── Seller.php
│       ├── Book.php
│       ├── Category.php
│       ├── Cart.php
│       ├── CartItem.php
│       ├── Order.php
│       └── OrderItem.php
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/
│       └── DatabaseSeeder.php # Sample data seeder
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php  # Main layout
│   │   ├── auth/              # Login & registration views
│   │   ├── marketplace/       # Book browsing views
│   │   ├── cart/              # Shopping cart
│   │   ├── checkout/          # Checkout process
│   │   ├── seller/            # Seller dashboard & management
│   │   ├── buyer/             # Buyer profile
│   │   ├── admin/             # Admin dashboard
│   │   └── home.blade.php     # Homepage
│   └── css/
│       └── app.css            # Tailwind CSS
└── routes/
    └── web.php                # Application routes
```

## 🔄 Order Flow

1. **Buyer browses** books on the marketplace
2. **Adds to cart** with desired quantity
3. **Proceeds to checkout** and places order
4. **Order is saved** in database with buyer info
5. **Seller receives order** with full buyer contact details (email, phone)
6. **Seller contacts buyer** directly to arrange:
   - Payment method
   - Delivery or pickup details
7. **Transaction completes** offline

**⚠️ IMPORTANT**: No payment gateway integration. No online payments. Sellers handle all payments directly.

## 🎨 Design Features

- Clean, modern UI with Tailwind CSS
- Mobile-first responsive design
- Smooth transitions and hover effects
- Alpine.js for interactive components
- Flash messages for user feedback
- Role-based navigation

## 🛡️ Security Features

- Password hashing with bcrypt
- CSRF protection on all forms
- Role-based middleware for access control
- Email uniqueness validation
- File upload validation
- SQL injection protection (Eloquent ORM)

## 📊 Database Schema

The application uses 8 main tables:

1. **users** - All users (buyers, sellers, admins)
2. **sellers** - Seller profile information
3. **categories** - Book categories
4. **books** - Book listings
5. **carts** - Shopping carts
6. **cart_items** - Items in carts
7. **orders** - Completed orders
8. **order_items** - Items in orders

## 🧪 Testing the Application

###Test Seller Flow

1. Register as a seller or login with `seller@example.com`
2. Go to Seller Dashboard
3. Click "Add New Book"
4. Fill in book details and upload cover image
5. View your books list
6. Edit or delete books
7. Check "View Orders" to see incoming orders

### Test Buyer Flow

1. Register as a buyer or login with `buyer@example.com`
2. Browse books on marketplace
3. Use search and filters
4. Click on a book to view details
5. Add to cart
6. Go to cart and update quantities
7. Proceed to checkout
8. Place order
9. View order confirmation with seller contact info
10. Check profile for order history

### Test Admin Flow

1. Login with `admin@bookify.com`
2. View dashboard statistics
3. See recent orders and books

## 🚨 Troubleshooting

### Database Connection Error
- Ensure MySQL is running (Start XAMPP)
- Verify database "bookify" exists
- Check `.env` database credentials

### Storage Link Not Working
- Run `php artisan storage:link` again
- Check if `public/storage` symlink exists

### CSS Not Loading
- Run `npm run build`
- Clear browser cache
- Check console for errors

### Migration Errors
- Drop database and recreate
- Run `php artisan migrate:fresh --seed`

## 📝 Notes

- The platform is designed for LOCAL transactions only
- Sellers must contact buyers directly for payment
- No payment processing or gateway integration
- All transactions and delivery arrangements happen offline

## 👨‍💻 Development

### Starting Development Environment

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Watch and compile assets
npm run dev
```

### Creating New Migrations

```bash
php artisan make:migration create_tablename_table
php artisan migrate
```

### Creating New Controllers

```bash
php artisan make:controller ControllerName
```

## 📄 License

This is a demonstration project built for educational purposes.

## 🙏 Credits

Built with:
- Laravel Framework
- Tailwind CSS
- Alpine.js
- MySQL

---

**Bookify** - Connecting Book Sellers and Readers 📚
