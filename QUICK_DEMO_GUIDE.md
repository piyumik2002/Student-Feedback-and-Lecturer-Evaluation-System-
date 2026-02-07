# Quick Demo Guide - Student Feedback System

## 🚀 Pre-Demo Checklist (2 minutes)

- [ ] XAMPP: Apache ✅ | MySQL ✅
- [ ] Browser: Open `http://localhost/AD_Web`
- [ ] Test Login: admin/admin123 works
- [ ] All 3 roles accessible

---

## 📋 Login Credentials

| Role | Username | Password |
|------|----------|----------|
| **Admin** | `admin` | `admin123` |
| **Lecturer** | `lecturer1` | `lecturer123` |
| **Student** | `student1` | `student123` |

---

## 🎯 Demo Flow (20 minutes total)

### 1. Student Module (5 min)
1. Login: `student1` / `student123`
2. Show Dashboard → Enrolled courses
3. Submit Feedback → Select course → Rate 5 criteria (1-5) → Add comment → Submit
4. View Feedback → Show previous submissions

**Key Points:**
- 5 criteria: Knowledge, Communication, Methodology, Punctuality, Overall
- One feedback per course
- Can review past submissions

---

### 2. Lecturer Module (5 min)
1. Logout → Login: `lecturer1` / `lecturer123`
2. Show Dashboard → Statistics (courses, feedback, avg rating)
3. View Feedback → Detailed list with ratings breakdown
4. Performance Analysis → Charts and visualizations

**Key Points:**
- Real-time performance metrics
- Detailed feedback from each student
- Visual analytics for improvement

---

### 3. Admin Module (8 min)
1. Logout → Login: `admin` / `admin123`
2. Show Dashboard → System statistics
3. Users → Add new user → Delete user
4. Courses → Create course → Assign lecturer → Enroll students
5. Reports → Analytics, charts, comparisons

**Key Points:**
- Complete system management
- User and course administration
- Comprehensive reporting

---

## ⚡ Quick Fixes

**Login not working?**
→ Visit: `http://localhost/AD_Web/fix_passwords.php`

**Database error?**
→ Check XAMPP MySQL is running (green)

**Page not found?**
→ Verify path: `C:\xampp\htdocs\AD_Web\`

---

## 💡 Key Features to Mention

1. ✅ **Multi-role system** (Student/Lecturer/Admin)
2. ✅ **5-criteria feedback** (1-5 rating scale)
3. ✅ **Real-time analytics** (charts & graphs)
4. ✅ **Secure authentication** (password hashing)
5. ✅ **User management** (add/edit/delete)
6. ✅ **Course management** (create/assign/enroll)
7. ✅ **Comprehensive reporting**

---

## 🎤 Talking Points

**Opening:**
"This system streamlines feedback collection with role-based access for students, lecturers, and administrators."

**Student:**
"Students use a 5-criteria evaluation system to provide structured, meaningful feedback."

**Lecturer:**
"Lecturers get detailed insights and visual analytics to track and improve their performance."

**Admin:**
"Administrators have complete control with user management, course administration, and system-wide analytics."

**Security:**
"The system uses industry-standard security: password hashing, SQL injection prevention, and session management."

---

## 📞 Emergency Contacts

**If system fails:**
1. Check XAMPP services
2. Visit fix_passwords.php
3. Restart Apache/MySQL
4. Use backup browser

---

**Good luck! 🍀**
