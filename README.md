🌸 MaatriSetu
MaatriSetu is a simplified pregnancy support platform that helps expecting mothers access guidance, reminders, community support, and nearby hospitals in one place.
________________________________________
⭐ Key Features
•	🔐 OTP Login System (SMS-based verification)
•	🏠 Dashboard with mood tracker & quick tips
•	⏰ Health Reminders for check-ups, medicines & vaccinations
•	🏥 Nearby Hospital Search using Google Maps
•	💬 Community Forum
•	📘 Trimester-wise Health Information
•	🤖 AI Chat Support (Gemini API)
________________________________________
🛠️ Requirements
•	XAMPP (Apache & MySQL)
•	Google Maps API Key
•	Gemini API Key
•	SMS API (Twilio/TextLocal/Fast2SMS)
________________________________________
⚡ Setup Instructions
1.	Import maatrisetu_db.sql into phpMyAdmin.
2.	Add your API keys in:
o	sms_config.php
o	api_config.php
3.	Start Apache and MySQL in XAMPP.
4.	Run the project at:
👉 http://localhost/MaatriSetu/
________________________________________
📁 Main Pages
•	index.php – Dashboard
•	login.html – Login / Sign Up
•	reminders.php – Set reminders
•	community.php – Community board
•	hospital_search.php – Nearby hospitals
•	guidance.php – Pregnancy guidance
•	profile.php – User details
________________________________________
🔧 Troubleshooting
•	OTP not sending → check SMS API keys
•	Hospitals not loading → enable Google Maps Places & Geocoding APIs
•	Database errors → ensure MySQL is running and DB imported correctly
________________________________________
📜 License
MIT License

