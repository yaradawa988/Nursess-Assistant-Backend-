# 🏥 Healthcare Management System (Backend)

This project is a **backend system and admin dashboard** built using Laravel, designed to support a Flutter-based healthcare mobile application.

It provides RESTful APIs, role-based access control, and real-time notifications using Firebase Cloud Messaging (FCM).

---

## 📌 Overview

The system enables seamless interaction between different user roles in a healthcare environment, allowing efficient management of patient data, communication, and medical workflows.

> ⚠️ Note: This repository includes only the **Backend & Admin Dashboard**. The mobile application is developed separately using Flutter.

---

## ⚙️ Tech Stack

- **Backend:** Laravel  
- **Admin Dashboard:** Bootstrap (Blade Templates)  
- **Mobile App (Client):** Flutter  
- **Notifications:** Firebase Cloud Messaging (FCM)  

---

## 👥 User Roles & Functionalities

### 🔹 Administrator
- Register & Login  
- Manage users (Create, Update, Delete)  
- Manage system processes  
- Full control via admin dashboard  
- Logout  

---

### 🔹 Doctor
- Register & Login  
- Review patient records and medical history  
- Analyze uploaded medical documents  
- Evaluate patient cases  
- Send medical feedback to patients  
- Logout  

---

### 🔹 Nurse
- Register & Login  
- View patient profiles  
- Send messages to patients  
- Send medication reminders via notifications  
- Logout  

---

### 🔹 Patient
- Register & Login  
- Add personal health records  
- Enter medical history  
- Upload medical documents (tests, images, etc.)  
- Receive medication reminders  
- Communicate with doctors:
  - View doctor feedback  
  - Share medical documents  
- Logout  

---

## 🔔 Notifications System

The system integrates with **Firebase Cloud Messaging (FCM)** to deliver real-time notifications such as:
- Medication reminders  
- Alerts from nurses  
- Updates and feedback from doctors  

---

## 🎯 Key Features

- RESTful API for Flutter mobile app  
- Role-based authentication & authorization  
- Secure user management system  
- Medical records & document handling  
- Real-time push notifications  
- Admin dashboard for full system control  

---

## 🚀 Getting Started

### 1. Clone the repository
```bash
git clone https://github.com/yaradawa988/Nursess-Assistant-Backend-.git