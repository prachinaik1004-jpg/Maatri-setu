# 🌸 MaatriSetu - Your Trusted Maternal Health Companion

MaatriSetu is a holistic platform empowering mothers with personalized health guidance, reminders, emotional support, community connection, and access to government maternity benefits. It helps expecting mothers access guidance, reminders, community support, and nearby hospitals in one place. Features include mood tracking, stage-wise care tips, and an AI-powered chatbot assistant.

---

## ⭐ Key Features

* **🔐 OTP Login System** (SMS-based verification)
* **🏠 Dashboard** with mood tracker & quick tips
* **⏰ Health Reminders** for check-ups, medicines & vaccinations
* **🏥 Nearby Hospital Search** using Google Maps
* **💬 Community Forum**
* **📘 Trimester-wise Health Information**
* **🤖 AI Chat Support** (Gemini API)

---

## 🛠️ Requirements & Setup

This project runs on a standard PHP/MySQL stack, typically using **XAMPP**.

### Requirements
* **XAMPP** (Apache & MySQL)
* **Google Maps API Key** (for hospital search)
* **Gemini API Key** (for AI chat support)
* **SMS API** (Twilio/TextLocal/Fast2SMS for OTP)

### Setup Instructions
1.  Import `maatrisetu_db.sql` into **phpMyAdmin**.
2.  Add your necessary **API keys** in the following files:
    * `sms_config.php`
    * `api_config.php`
3.  Start **Apache** and **MySQL** services in your XAMPP control panel.
4.  Run the project by navigating to the following URL in your browser:
    👉 `http://localhost/MaatriSetu/`

---

## 📁 Main Pages

* `index.php` – Dashboard
* `login.html` – Login / Sign Up
* `reminders.php` – Set reminders
* `community.php` – Community board
* `hospital_search.php` – Nearby hospitals
* `guidance.php` – Pregnancy guidance
* `profile.php` – User details

---

## 🔧 Troubleshooting

* **OTP not sending** → Check SMS API keys configuration.
* **Hospitals not loading** → Ensure Google Maps Places & Geocoding APIs are enabled for your key.
* **Database errors** → Ensure MySQL is running and the database was imported correctly into phpMyAdmin.

---

## 📜 License

This project is released under the **MIT License**.