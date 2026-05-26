# 🎓 Campus Portfolio Manager (Full-Stack PBL)

## 🌟 Overview
The **Campus Portfolio Manager** is a comprehensive, full-stack web application designed to bridge the gap between student skills and campus opportunities. Built with a React frontend and a PHP/MongoDB backend, this platform empowers students to build dynamic digital portfolios while enabling faculty and admins to intelligently match students with internships, hackathons, and placement drives. 

The system features real-time skill gap analysis, Role-Based Access Control (RBAC), and an automated Twilio WhatsApp notification engine for instant opportunity alerts.

---

## 🛠 Project Breakdown (100% Completion)

### 1️⃣ Phase 1: User Authentication & Security Layer
**Implemented By:** Team Member 1
- **Role-Based Access Control (RBAC)**: Secure multi-tier routing architecture that distinctly separates Students, Faculty, and Admins.
- **Dynamic Registration & Login**: Full-stack authentication flow utilizing PHP session management and secure password hashing.
- **API Security**: CORS-enabled, session-validated backend endpoints preventing unauthorized data mutation.
- **UI/UX Design**: Built highly responsive and accessible login/registration forms using Bootstrap and custom CSS glassmorphism.

### 2️⃣ Phase 2: Opportunity Lifecycle Management
**Implemented By:** Team Member 2
- **CRUD Architecture**: End-to-end infrastructure allowing Faculty to seamlessly Post, Read, Update, and Delete opportunities (Internships, Placements, Hackathons).
- **Dynamic Filtering Engine**: Real-time frontend sorting and categorization based on opportunity types and deadlines.
- **Data Integrity**: MongoDB schema validation ensuring required skills, descriptions, and deadlines are correctly formatted before database insertion.
- **RESTful API**: Structured PHP backend routes strictly enforcing HTTP method validation (GET/POST) and user authorization.

### 3️⃣ Phase 3: Student Portfolio & Skill Tracking
**Implemented By:** Team Member 3
- **Digital Portfolio Engine**: A robust interface for students to incrementally add and manage technical skills, certifications, and academic projects.
- **State Management**: Optimized React context and state hooks to render portfolio updates instantly without page reloads.
- **Scalable Data Models**: Designed a flexible NoSQL document structure in MongoDB, handling variable-length arrays of skills and nested project objects.
- **Visual Feedback**: Clean, interactive UI for removing or adding skills utilizing badge layouts and smooth transitions.

### 4️⃣ Phase 4: Intelligence, Matching & Notification System
**Implemented By:** Team Member 4
- **Skill-Matching Algorithm**: A backend computational engine that intersects a student's declared skills with an opportunity's required skills to calculate a precise **Readiness Percentage**.
- **Analytical Dashboard**: A unified data visualization hub highlighting exactly which skills a student matches and immediately identifying critical **Skill Gaps**.
- **Automated Trigger System**: Event-driven architecture that listens for the creation of new opportunities and automatically evaluates the entire student database.
- **Twilio WhatsApp Integration**: Seamlessly dispatches custom WhatsApp alerts (`>= 75% match`) directly to eligible students' mobile phones, completely bypassing manual intervention.

---

## 🚀 Tech Stack
- **Frontend**: React.js, Vite, Bootstrap, React Router DOM
- **Backend**: PHP 8+, Composer
- **Database**: MongoDB (NoSQL)
- **3rd Party APIs**: Twilio WhatsApp SDK

---

## ⚙️ How to Run Locally

### 1. Backend Setup
```bash
cd backend
# Install PHP dependencies (including Twilio SDK and MongoDB driver)
composer install

# Start the PHP development server
php -S localhost:8000
```

### 2. Frontend Setup
```bash
cd frontend
# Install Node modules
npm install

# Start the Vite development server
npm run dev
```

### 3. Environment Config
Ensure you have your MongoDB server running locally and that `backend/api/twilio_config.php` has been updated with your valid Twilio Account SID and Auth Token to enable WhatsApp notifications.
