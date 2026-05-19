# Recruitment Web Platform (ONP)

## 📌 Project Overview
This project is a web-based recruitment platform developed to digitize and simplify the hiring process for both HR managers and candidates.
It was designed for the Office National des Pêches (ONP) to replace manual application submissions with a fully digital workflow.

The platform provides:
- A centralized interface for managing job offers
- A streamlined application process for candidates
- Automated communication via email

## 🧠 Technical Context
This project is a first full-stack web application built with a monolithic architecture:
- Business logic, views, and SQL queries are combined
- All components are managed in a single codebase

## ⚙️ Tech Stack
- Backend: PHP
- Database: MySQL (via phpMyAdmin)
- Frontend: HTML, CSS, Bootstrap
- Environment: Laragon
- Email Service: Native PHP mail functions

## 🎯 Key Features
### 🔐 Authentication System
- Login portal for HR managers (recruiters) and candidates
- Registration system for new candidates
- Input validation with real-time feedback
- Automatic email sending of credentials upon successful registration

### 👨‍💼 Recruiter Dashboard
The recruiter has access to a dedicated interface with several main functions:
- Create job offers using a form-based posting flow
- Define job criteria, eligibility requirements, and availability dates
- Manage applications by viewing candidates per job offer
- Display candidate information and add observations/notes
- Choose a final decision: accepted or rejected
- Send automated email responses to candidates based on decision
- Delete job offers and remove associated applications after processing

### 👨‍🎓 Candidate Interface
- View available offers: only active job offers are displayed based on validity dates
- Apply to jobs with enforced validations:
  - Age validation to ensure the candidate meets job requirements
  - Duplicate application prevention so a candidate cannot apply more than once to the same offer

## 🖼️ Screenshots
- For everyone:
  - Login page
  - Registration page

- For recruiter:
  - Recruiter dashboard
  - Job creation form
  - Recruiter decision flow

- For candidate:
  - Candidate dashboard
  - Candidate application page

## ⚠️ Project Limitations
This project reflects an early-stage architecture:
- Monolithic structure with limited separation of concerns
- Hardcoded SQL queries
- Tight coupling between backend logic and UI
- No API layer

## ✅ What It Demonstrates
- End-to-end feature implementation
- Real-world workflow modeling
- Full-stack understanding

## 🚀 How to Run the Project
### Prerequisites
- Laragon installed
- PHP >= 7.x
- MySQL

### Setup Steps
1. Clone the repository
2. Move the project to Laragon's `www` directory
3. Import or create the database
4. Configure the database connection with correct credentials
5. Start Laragon and access the app

## 💡 Future Improvements
To evolve this into a production-grade system:

### 🏗️ Architecture
- Refactor into an MVC pattern
- Introduce a REST API layer
- Separate frontend from backend (for example, React + PHP API)

### 🔒 Security
- Hash passwords using bcrypt
- Use prepared statements (PDO / MySQLi)
- Add authentication middleware

### 📦 DevOps
- Dockerize the application
- Add a CI/CD pipeline
- Use environment configuration (`.env`)

### 🧠 Features
- Advanced filtering and search
- Pagination
- Role-based access control (RBAC)

## 📚 What I Learned
- Building a complete web application from scratch
- Designing database schemas for real-world use cases
- Handling authentication and validation
- Managing user roles and workflows
- Understanding the importance of clean architecture

## 🤝 Contribution
This is a personal learning project, and suggestions or improvements are welcome!