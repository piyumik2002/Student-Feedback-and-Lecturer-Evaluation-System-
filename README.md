# Student Feedback & Lecturer Evaluation System

A comprehensive web-based system for collecting, managing, and analyzing student feedback and lecturer evaluations.

## Features

### Student Module
- **Dashboard**: View enrolled courses and feedback status
- **Submit Feedback**: Submit feedback for lecturers with 5 rating criteria
- **View Feedback**: Review previously submitted feedback

### Lecturer Module
- **Dashboard**: View courses and overall statistics
- **View Feedback**: See all feedback received with detailed breakdown
- **Performance Analysis**: Track performance across all courses with charts and statistics

### Admin Module
- **Dashboard**: System-wide statistics and recent activity
- **User Management**: Add, delete, and manage users (students, lecturers, admins)
- **Course Management**: Create courses, assign lecturers, and enroll students
- **Reports & Analytics**: Comprehensive reports with charts and performance metrics

## Technologies Used

- **Frontend**: HTML, CSS, JavaScript, Bootstrap 5
- **Backend**: PHP
- **Database**: MySQL
- **Charts**: Chart.js
- **Icons**: Font Awesome

## Installation

### Prerequisites
- XAMPP (or any PHP/MySQL server)
- Web browser

### Setup Steps

1. **Clone or download the project** to your XAMPP `htdocs` folder:
   ```
   C:\xampp\htdocs\AD_Web
   ```

2. **Create the database**:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the SQL file: `database/schema.sql`
   - Or run the SQL commands manually

3. **Configure database connection** (if needed):
   - Edit `config/database.php` if your MySQL credentials differ
   - Default: host='localhost', user='root', password='', database='feedback_system'

4. **Start XAMPP**:
   - Start Apache and MySQL services

5. **Access the application**:
   - Open browser and navigate to: `http://localhost/AD_Web`

## Default Login Credentials

### Admin
- **Username**: `admin`
- **Password**: `admin123`

### Lecturer
- **Username**: `lecturer1`
- **Password**: `lecturer123`

### Student
- **Username**: `student1`
- **Password**: `student123`

**Note**: All default passwords are hashed using PHP's `password_hash()` function. The sample data includes hashed passwords. For production, change all default passwords immediately.

## Database Schema

The system uses the following main tables:
- `users`: Stores all users (students, lecturers, admins)
- `courses`: Course information
- `enrollments`: Student-course enrollment relationships
- `feedback`: Student feedback submissions

## Security Features

- Password hashing using PHP `password_hash()`
- Session-based authentication
- User type-based access control
- SQL injection prevention using prepared statements
- Input validation and sanitization

## Project Structure

```
AD_Web/
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── courses.php
│   └── reports.php
├── student/
│   ├── dashboard.php
│   ├── submit_feedback.php
│   └── view_feedback.php
├── lecturer/
│   ├── dashboard.php
│   ├── view_feedback.php
│   └── performance.php
├── config/
│   ├── database.php
│   └── session.php
├── includes/
│   ├── navbar.php
│   └── sidebar.php
├── assets/
│   └── css/
│       └── style.css
├── database/
│   └── schema.sql
├── index.php
├── logout.php
└── README.md
```

## Features in Detail

### Feedback Criteria
1. Subject Knowledge and Expertise
2. Communication and Clarity
3. Teaching Methodology
4. Punctuality and Regularity
5. Overall Performance

Each criterion is rated on a scale of 1-5 (Poor to Excellent).

### Analytics & Reports
- Overall system statistics
- Lecturer performance comparison
- Course performance analysis
- Rating distribution charts
- Average ratings by criteria

## Development Team

- HETTIARACHCHI R.P.R. (2021/ICTS/12)
- WADUWATHTHA W.A.M. (2021/ICTS/50)
- RANASINGHA K.M.A.G.P.K. (2021/ICTS/89)
- THUSHANTH T (2021/ICTS/124)
- Mr.H.M.C.BHINDAGODA (2020/ICTS/103)

## License

This project is developed for academic purposes.

## Support

For issues or questions, please contact the development team.
