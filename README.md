# Integrated Student Services and Queue Management System (QueueEase)
### Cebu Technological University – Daanbantayan Campus

A modern, responsive web-based queue and student services management system built for **CTU Daanbantayan Campus**. This system allows students to access campus offices online, generate digital queue tickets, track live serving progress without standing in physical lines, submit online document requests, and print queue slips. Campus administrative staff operate a digital calling desk with voice announcements and public lobby monitors.

---

## 📌 System Highlights & Main Features

### 1. Student Portal (`/student/`)
- **Student Dashboard (`dashboard.php`):** Displays student information, active queue number, current counter serving number, estimated students ahead in line, campus offices catalog, and recent service requests.
- **Digital Queue Ticketing (`queue.php`):** Select an office and service to generate a unique sequential ticket (e.g., `REG-001`, `CSH-002`). Includes duplicate ticket prevention per department and cancellation options.
- **Printable Queue Slip (`ticket_slip.php`):** High-resolution printable ticket receipt complete with school seal, barcode visual, student details, date/time, and queue instructions.
- **Service Request Tracking (`requests.php`):** Apply for documents (TOR, Certifications, Clearances) online with auto-generated tracking numbers (`REQ-YYYY-XXXX`). Monitor status (*Pending*, *Processing*, *Approved*, *Rejected*) and view administrative remarks.
- **In-App Notifications (`notifications.php`):** Real-time alerts when your queue number is called, tickets are completed, or when document request statuses are updated.
- **Real-Time Serving Popup (`layout_footer.php`):** Live modal alert with audio chime and synthesized voice notification that pops up on the student's screen when their number is called.

### 2. Administrator & Staff Calling Desk (`/admin/`)
- **Executive Dashboard (`dashboard.php`):** Live statistics on today's queue traffic, students waiting in line, tickets currently serving, completed transactions, and pending service requests.
- **Department Queue Calling Desk (`queue_caller.php`):**
  - High-visibility "NOW SERVING" box showing student details and ticket number.
  - **Call Next Ticket:** Advances the waiting line, stamps calling timestamp, and automatically notifies the student.
  - **Complete & No-Show / Cancel:** Mark transaction outcomes with automatic student notifications.
  - **Re-announce Call (Voice):** Web SpeechSynthesis synthesizer calls out the ticket number and department.
  - **Live Waiting Queue:** View all students waiting in line with a direct "Call This" button.
- **Service Requests Desk (`requests.php`):** Review applications, update statuses (*Pending*, *Processing*, *Approved*, *Rejected*), and write custom instructions or remarks for the student.
- **Offices & Services Management (`services.php`):** Full CRUD interface for administrators to add/edit campus departments, locations, counter prefixes, service catalog, requirements, and estimated transaction minutes.

### 3. Public Lobby TV Queue Display (`display.php`)
- Large-screen responsive board designed for campus monitors and kiosks.
- Displays live digital clock and date.
- Real-time display of all 6 campus office counters (**SAO, REGISTRAR, CLINIC, MIS, CASHIER, SSG**) showing currently serving numbers and waiting counts.
- **Audio Chime & Speech Synthesis:** Synthesized chime and voice announcer: *"Now serving ticket [Number] at [Office] counter."*
- Auto-polls status every 4 seconds without reloading the page.

---

## 💻 Tech Stack & Requirements

- **Backend:** Native PHP 8.0+ (Secure PDO with Prepared Statements)
- **Database:** MySQL / MariaDB (XAMPP)
- **Frontend:** HTML5, Modern CSS / Tailwind CSS (via CDN), FontAwesome 6 Icons
- **Real-time APIs:** JavaScript Fetch API, HTML5 Web Audio API, Web SpeechSynthesis API

---

## 🚀 Quick Setup Instructions

1. **Start XAMPP:**
   - Open the **XAMPP Control Panel**.
   - Start **Apache** and **MySQL**.

2. **Verify Database:**
   - The system database is **`ctu_queue_system`**.
   - If not already imported, open phpMyAdmin (`http://localhost/phpmyadmin/`), create a database named `ctu_queue_system`, and import:
     `c:\xampp\htdocs\CTU QueueEase\database\schema.sql`

3. **Access the System:**
   - Open your web browser and navigate to:
     👉 **`http://localhost/CTU%20QueueEase/`** or **`http://localhost/CTU%20QueueEase/login.php`**

---

## 🔑 Demo User Accounts

All demo accounts use the default password: **`password123`**  
*(You can also use the 1-Click Demo Buttons on the login screen for instant sign-in)*

| Role | Username / ID | Password | Department / Description |
| :--- | :--- | :--- | :--- |
| **Student 1** | `2024-00101` | `password123` | Najib Dimaronsing (BSIT 3rd Year) |
| **Student 2** | `2024-00202` | `password123` | Arianne Mae Cortes (BSED 2nd Year) |
| **Student 3** | `2024-00303` | `password123` | John Mark Tan (BIT 1st Year) |
| **SAO Staff** | `STAFF-SAO` | `password123` | Liza Morales (Student Affairs Desk) |
| **Registrar Staff** | `STAFF-REG` | `password123` | Maria Santos (Registrar Desk) |
| **Clinic Staff** | `STAFF-CLN` | `password123` | Dr. Grace Tan (Campus Health Clinic) |
| **MIS Staff** | `STAFF-MIS` | `password123` | Engr. Kevin Reyes (MIS / IT Desk) |
| **Cashier Staff** | `STAFF-CSH` | `password123` | Juan Dela Cruz (Cashier Desk) |
| **SSG Staff** | `STAFF-SSG` | `password123` | Mark Lester Yap (Supreme Student Gov Desk) |
| **Administrator** | `admin@ctu.edu.ph` | `password123` | Campus Administrator (Full Access) |

---

## 📂 Project Directory Structure

```
c:\xampp\htdocs\CTU QueueEase\
├── config/
│   ├── database.php          # PDO connection & database configuration
│   └── helpers.php           # Security, session, roles & helper functions
├── assets/
│   └── css/style.css         # CTU Blue (#003366) & Gold theme styling
├── database/
│   └── schema.sql            # MySQL schema & pre-seeded campus data
├── student/
│   ├── dashboard.php         # Student home & active ticket card
│   ├── queue.php             # Digital queue ticket generator & status
│   ├── ticket_slip.php       # Printable ticket slip / receipt
│   ├── requests.php          # Online service request tracker
│   ├── notifications.php     # In-app notifications center
│   ├── layout_header.php     # Student navigation topbar & sidebar
│   └── layout_footer.php     # Student layout scripts & live alert modal
├── admin/
│   ├── dashboard.php         # Admin analytics & campus department metrics
│   ├── queue_caller.php      # Digital Queue Calling Desk
│   ├── requests.php          # Service request approval & remarks desk
│   ├── services.php          # Offices & Services Catalog CRUD manager
│   ├── layout_header.php     # Admin sidebar & office indicator
│   └── layout_footer.php     # Admin layout closing scripts
├── api/
│   └── queue_status.php      # JSON endpoint for real-time queue status
├── display.php               # Public TV display board with chime & TTS voice
├── index.php                 # Campus landing portal
├── login.php                 # Universal login with 1-click demo fillers
├── register.php              # Student account registration portal
├── logout.php                # Session destruction & sign-out
└── README.md                 # System documentation & setup guide
```
