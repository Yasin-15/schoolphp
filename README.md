# 🎓 School Management System - Laravel 11 & MySQL

A comprehensive, production-ready **multi-tenant School ERP** built with Laravel 11 and MySQL. This system provides end-to-end management of students, teachers, classes, attendance, exams, grades, fees, payroll, timetables, and notifications.

## 🌟 Features

### Multi-Tenancy
- ✅ Single Database with Tenant ID isolation
- ✅ Automatic tenant scoping on all queries
- ✅ Subscription management per school
- ✅ Data isolation between schools

### Core Modules

#### 👨‍💼 Admin Dashboard
- Student CRUD + bulk import/export (Excel)
- Teacher management & salary setup
- Class & section management
- Subject assignment
- Attendance monitoring
- Grade & exam management
- Fee structures & payment tracking
- Payroll generation
- Timetable management
- Notifications (email & in-app)
- PDF & Excel reports
- Analytics dashboard

#### 👨‍🏫 Teacher Portal
- Personal dashboard
- Assigned classes & subjects
- Attendance marking
- Grade entry
- Timetable view
- Payslip access
- Messaging & notifications

#### 👨‍🎓 Student Portal
- Attendance tracking
- Grade & exam results
- Fee status & receipts
- Timetable
- Report downloads

#### 🔧 Super Admin
- School (tenant) creation
- Activate/deactivate schools
- System-wide analytics
- Subscription tracking

## 🛠 Technology Stack

### Backend
- **Laravel 11** - PHP Framework
- **PHP 8.3** - Server Language
- **MySQL 8** - Database
- **Laravel Sanctum** - API Authentication
- **Spatie Laravel Permission** - Role-Based Access Control
- **DomPDF** - PDF Generation
- **Maatwebsite Excel** - Excel Import/Export
- **Pusher** - Real-time Notifications

## 📋 Installation

### Prerequisites
- PHP >= 8.3
- Composer
- MySQL >= 8.0
- Node.js & NPM (optional, for frontend)

### Step 1: Install Dependencies
```bash
composer install
```

### Step 2: Environment Configuration
```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 3: Database Setup
```bash
# Run migrations
php artisan migrate

# Publish Spatie permissions
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Seed roles and permissions
php artisan db:seed --class=RolePermissionSeeder

# (Optional) Seed demo data
php artisan db:seed --class=DemoDataSeeder
```

### Step 4: Storage Link
```bash
php artisan storage:link
```

### Step 5: Start Development Server
```bash
php artisan serve
```

The API will be available at: `http://localhost:8000/api`

## 🔐 Authentication

### Register
```http
POST /api/register
Content-Type: application/json

{
  "school_id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password",
  "role": "admin"
}
```

### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@demohighschool.com",
  "password": "password"
}
```

Response:
```json
{
  "message": "Login successful",
  "user": {...},
  "access_token": "your-token-here",
  "token_type": "Bearer"
}
```

### Use Token
Add to all authenticated requests:
```http
Authorization: Bearer your-token-here
```

## 📚 API Endpoints

### Students
- `GET /api/students` - List all students
- `POST /api/students` - Create student
- `GET /api/students/{id}` - Get student details
- `PUT /api/students/{id}` - Update student
- `DELETE /api/students/{id}` - Delete student
- `GET /api/students/statistics` - Get statistics
- `POST /api/students/import` - Bulk import
- `GET /api/students/export` - Export to Excel
- `GET /api/students/{id}/report` - Generate PDF report

### Teachers
- `GET /api/teachers` - List all teachers
- `POST /api/teachers` - Create teacher
- `GET /api/teachers/{id}` - Get teacher details
- `PUT /api/teachers/{id}` - Update teacher
- `DELETE /api/teachers/{id}` - Delete teacher

### Classes
- `GET /api/classes` - List all classes
- `POST /api/classes` - Create class
- `GET /api/classes/{id}` - Get class details
- `PUT /api/classes/{id}` - Update class
- `DELETE /api/classes/{id}` - Delete class

### Attendance
- `GET /api/attendance` - List attendance records
- `POST /api/attendance/mark` - Mark attendance
- `GET /api/attendance/student/{studentId}` - Student attendance
- `GET /api/attendance/class/{classId}` - Class attendance
- `GET /api/attendance/report` - Attendance report

### Exams & Grades
- `GET /api/exams` - List exams
- `POST /api/exams` - Create exam
- `GET /api/grades` - List grades
- `POST /api/grades` - Enter grades
- `GET /api/grades/student/{studentId}` - Student grades
- `GET /api/grades/report-card/{studentId}/{examId}` - Report card

### Fees
- `GET /api/fee-structures` - List fee structures
- `POST /api/fee-structures` - Create fee structure
- `GET /api/fee-payments` - List payments
- `POST /api/fee-payments` - Record payment
- `GET /api/fee-payments/student/{studentId}` - Student payments
- `GET /api/fee-payments/receipt/{id}` - Generate receipt

### Payroll
- `GET /api/payroll` - List payroll records
- `POST /api/payroll/generate` - Generate payroll
- `POST /api/payroll/{id}/process` - Process payment
- `GET /api/payroll/teacher/{teacherId}` - Teacher payroll
- `GET /api/payroll/{id}/payslip` - Generate payslip

### Timetables
- `GET /api/timetables` - List timetables
- `POST /api/timetables` - Create timetable
- `GET /api/timetables/class/{classId}` - Class timetable
- `GET /api/timetables/teacher/{teacherId}` - Teacher timetable

### Notifications
- `GET /api/notifications` - List notifications
- `POST /api/notifications` - Create notification
- `POST /api/notifications/{id}/send` - Send notification
- `GET /api/notifications/my-notifications` - My notifications

### Dashboards
- `GET /api/dashboard/admin` - Admin dashboard
- `GET /api/dashboard/teacher` - Teacher dashboard
- `GET /api/dashboard/student` - Student dashboard

### Super Admin
- `GET /api/super-admin/schools` - List all schools
- `POST /api/super-admin/schools` - Create school
- `POST /api/super-admin/schools/{id}/activate` - Activate school
- `POST /api/super-admin/schools/{id}/deactivate` - Deactivate school
- `GET /api/super-admin/analytics` - System analytics

## 👥 Default Users (Demo Data)

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@schoolsystem.com | password |
| School Admin | admin@demohighschool.com | password |
| Teacher | john.smith@demohighschool.com | password |

## 🔒 Roles & Permissions

### Super Admin
- Full system access
- Manage all schools
- System-wide analytics

### Admin (School Admin)
- Full school management
- Student & teacher CRUD
- Fee & payroll management
- Reports & analytics

### Teacher
- View students & classes
- Mark attendance
- Enter grades
- View timetable
- View own payroll

### Student
- View own attendance
- View own grades
- View timetable
- View fee status

## 📊 Database Schema

### Core Tables
- `schools` - Tenant/School information
- `users` - System users
- `students` - Student records
- `teachers` - Teacher records
- `classes` - Class/Section information
- `subjects` - Subject catalog
- `attendance` - Daily attendance
- `exams` - Examination schedules
- `grades` - Student grades
- `fee_structures` - Fee definitions
- `fee_payments` - Payment records
- `payroll` - Teacher salary records
- `timetables` - Class schedules
- `notifications` - System notifications

## 🚀 Production Deployment

### Optimization
```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Queue Workers
```bash
# Start queue worker
php artisan queue:work --tries=3
```

### Scheduler
Add to crontab:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## 📝 License

This project is open-sourced software licensed under the MIT license.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Support

For support, email support@schoolsystem.com or create an issue in the repository.

---

**Built with ❤️ using Laravel 11**
