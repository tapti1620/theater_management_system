# Theater Management System

A real-time theater management system built with HTML, CSS, JavaScript, Tailwind CSS, PHP, and MySQL. This system provides a complete solution for managing theater shows, bookings, and user interactions in real-time.

## Features

### 🎭 Real-Time Features
- **Live Show Updates**: All show information updates instantly across all user interfaces
- **Real-Time Seat Availability**: Seat availability updates immediately when bookings are made
- **Live Booking Management**: Customers can book, cancel, and manage tickets in real-time
- **Instant Notifications**: Real-time feedback for all user actions

### 👥 Multi-Role System
- **Public Users**: Browse shows, search, and filter without registration
- **Customers**: Register, login, book tickets, manage bookings, and cancel tickets
- **Receptionists**: Manage walk-in bookings, view reports, and handle customer service
- **Administrators**: Full system management, analytics, and show administration

### 🎫 Booking System
- **Interactive Seat Selection**: Visual seat map with real-time availability
- **Smart Validation**: Prevents double bookings and validates seat availability
- **Flexible Cancellation**: Advanced cancellation policy with automatic refund calculation
  - **Before 48 hours**: 100% refund
  - **Before 24 hours**: 75% refund
  - **Less than 24 hours**: No refund
- **Booking History**: Complete booking history with status tracking
- **Payment Integration**: Secure payment processing with multiple payment methods
- **Cancellation Policy Display**: Clear policy information with refund estimates

### 💳 Payment System
- **Multiple Payment Methods**: Support for bKash, Nagad, and bank transfer
- **Secure Transaction Processing**: Encrypted payment data and transaction validation
- **Payment Status Tracking**: Real-time payment status updates
- **Transaction History**: Complete payment history with reference numbers
- **Payment Instructions**: Step-by-step guidance for each payment method

### 📊 Analytics & Reporting
- **Real-Time Statistics**: Live dashboard with current system metrics
- **Revenue Tracking**: Comprehensive revenue analytics and reporting
- **Popular Shows**: Track most booked shows and performance metrics
- **Customer Insights**: User behavior and booking patterns

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+), Tailwind CSS
- **Backend**: PHP 7.4+, MySQL 5.7+
- **Real-Time Updates**: AJAX with JSON APIs
- **Database**: MySQL with optimized queries and indexing
- **Security**: Session-based authentication, SQL injection prevention
- **Multi-Role System**: Customer, Receptionist, and Administrator roles with role-based access control

## Installation & Setup

### Prerequisites
- XAMPP, WAMP, or similar local server environment
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser

### Step 1: Database Setup
1. Start your local server (XAMPP/WAMP)
2. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
3. Create a new database named `theater_management`
4. Import the `database.sql` file to create all tables and sample data

### Step 2: File Setup
1. Copy all project files to your web server directory (e.g., `htdocs` for XAMPP)
2. Ensure the file structure matches the project layout
3. Verify that the `config/database.php` file has correct database credentials

### Step 3: Database Configuration
1. Open `config/database.php`
2. Update the database connection details if needed:

**Default Database Settings:**
```php
define('DB_HOST', 'localhost');     // Database host
define('DB_NAME', 'theater_management');  // Database name
define('DB_USER', 'root');         // Database username
define('DB_PASS', '');             // Database password (empty for XAMPP default)
```

**For XAMPP (Default):**
- **Host**: localhost
- **Database Name**: theater_management
- **Username**: root
- **Password**: (leave empty)

**For WAMP (Default):**
- **Host**: localhost
- **Database Name**: theater_management
- **Username**: root
- **Password**: (leave empty)

**For Custom MySQL Setup:**
- Update the credentials according to your MySQL configuration
- Ensure the database user has full privileges on the `theater_management` database

### Step 4: Access the System
1. Start your web server
2. Navigate to `http://localhost/your-project-folder`
3. The system should be ready to use!

## Default Login Credentials

### Admin Account
- **Username**: admin
- **Password**: password
- **Role**: Administrator

### Receptionist Account
- **Username**: receptionist
- **Password**: password
- **Role**: Receptionist

### Customer Accounts
- **Username**: john_doe, jane_smith, mike_wilson, sarah_jones, david_brown
- **Password**: password (for all customer accounts)
- **Role**: Customer

### Customer Registration
- Customers can also register new accounts through the registration page
- All new registrations default to 'customer' role

## System Architecture

### Real-Time Data Flow
```
Frontend (HTML/JS) → AJAX Requests → PHP APIs → MySQL Database
                    ← JSON Responses ←
```

### Customer Workflow
1. **Registration/Login**: Create account or sign in
2. **Browse Shows**: View available shows with filtering and search
3. **Select Seats**: Interactive seat selection with real-time availability
4. **Create Booking**: Book seats (creates pending booking)
5. **Payment**: Choose payment method (bKash/Nagad/Bank) and complete payment
6. **Confirmation**: Booking confirmed and seats reserved
7. **Management**: View booking history, cancel bookings, track payments

### Admin Workflow
1. **Login**: Access admin dashboard with admin credentials
2. **Overview**: Monitor system statistics, revenue, and recent activity
3. **User Management**: Add, edit, or delete users across all roles
4. **Booking Management**: View all bookings, filter by status, cancel bookings as needed
5. **Revenue Tracking**: Monitor total revenue and revenue by payment method
6. **Show Management**: Manage shows, add new shows, edit existing shows

### Key Components

#### 1. Public Interface (`index.html`)
- Show browsing with real-time filtering
- Search functionality
- Responsive design with Tailwind CSS

#### 2. Authentication System
- User registration with real-time validation
- Secure login/logout functionality
- Role-based access control

#### 3. Customer Dashboard (`customer/dashboard.html`)
- Personal booking management
- Real-time booking status updates
- Booking cancellation with validation

### 4. Admin Dashboard (`admin/dashboard.html`)
- **User Management**: View all users, add new users, edit user details, delete users
- **Booking Management**: View all bookings across the system, filter by status, cancel bookings
- **Revenue Analytics**: Track total revenue, revenue by payment method, recent activity
- **Real-time Monitoring**: Live statistics with auto-refresh every 30 seconds
- **Tabbed Interface**: Organized sections for Overview, Users, Bookings, and Shows

#### 5. Booking System (`booking.html`)
- Interactive seat selection
- Real-time availability checking
- Booking confirmation and validation

### API Endpoints

#### Authentication
- `api/login.php` - User authentication
- `api/register.php` - User registration
- `api/logout.php` - Session termination
- `api/checkAuth.php` - Authentication status

#### Shows Management
- `api/getShows.php` - Fetch all shows with filtering
- `api/getShowDetails.php` - Get specific show details

#### Admin Management
- `api/getAdminStats.php` - Admin dashboard statistics
- `api/getAllUsers.php` - Get all users (Admin only)
- `api/addUser.php` - Add new user (Admin only)
- `api/updateUser.php` - Update user information (Admin only)
- `api/deleteUser.php` - Delete user (Admin only)
- `api/getAllBookings.php` - Get all bookings (Admin only)
- `api/adminCancelBooking.php` - Cancel booking as admin with refund processing (Admin only)
- `api/getAllPayments.php` - Get all payments with customer and show details (Admin only)

#### Booking System
- `api/bookShow.php` - Process new bookings
- `api/getUserBookings.php` - Fetch user bookings
- `api/cancelBooking.php` - Cancel existing bookings
- `api/customerCancelBooking.php` - Customer cancel booking with automatic refund calculation
- `api/getUserStats.php` - User statistics

#### Payment System
- `api/processPayment.php` - Process payment transactions
- `api/getPaymentMethods.php` - Get available payment methods

#### Validation
- `api/checkUsername.php` - Username availability
- `api/checkEmail.php` - Email availability

## Real-Time Features Explained

### 1. Live Show Updates
- Shows automatically refresh every 30 seconds
- All users see updated availability immediately
- No page reloads required for updates

### 2. Seat Availability
- Real-time seat map with visual indicators
- Prevents double bookings through database transactions
- Instant feedback on seat selection

### 3. Booking Management
- Live booking status updates
- Real-time cancellation with seat release
- Immediate confirmation messages

### 4. Payment Processing
- Real-time payment method selection
- Secure transaction processing
- Payment status tracking and updates
- Automatic booking confirmation after payment

### 4. Admin Monitoring
- Live statistics dashboard
- Real-time show management
- Instant system updates

## Security Features

- **SQL Injection Prevention**: Prepared statements throughout
- **XSS Protection**: Input sanitization and output encoding
- **Session Security**: Secure session management
- **Role-Based Access**: Proper authorization checks
- **Input Validation**: Comprehensive form validation

## Performance Optimizations

- **Database Indexing**: Optimized queries for fast performance
- **AJAX Loading**: Asynchronous data loading
- **Caching**: Efficient data retrieval patterns
- **Responsive Design**: Mobile-friendly interface

## Customization

### Adding New Features
1. Create new API endpoints in the `api/` directory
2. Add corresponding frontend functionality
3. Update database schema if needed
4. Test thoroughly before deployment

### Styling Changes
- Modify Tailwind CSS classes in HTML files
- Update color schemes in the navigation and components
- Customize responsive breakpoints as needed

### Database Modifications
- Add new tables or columns as required
- Update API endpoints to handle new data
- Ensure proper indexing for performance

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify database credentials in `config/database.php`
   - Ensure MySQL service is running
   - Check database name and permissions

2. **AJAX Requests Failing**
   - Check browser console for errors
   - Verify API endpoint URLs
   - Ensure proper CORS headers

3. **Session Issues**
   - Check PHP session configuration
   - Verify session storage permissions
   - Clear browser cookies if needed

4. **Real-Time Updates Not Working**
   - Check JavaScript console for errors
   - Verify API responses are valid JSON
   - Ensure proper error handling

### Debug Mode
To enable debug mode, add this to your PHP files:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Browser Compatibility

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## License

This project is open source and available under the MIT License.

## Support

For support or questions:
1. Check the troubleshooting section above
2. Review the code comments for implementation details
3. Test with the provided sample data
4. Ensure all prerequisites are met

## Future Enhancements

- Email notifications for bookings
- Payment gateway integration
- Advanced analytics and reporting
- Mobile app development
- Multi-language support
- Advanced seat management features

---

**Note**: This is a demonstration system. For production use, implement additional security measures, error handling, and performance optimizations.
