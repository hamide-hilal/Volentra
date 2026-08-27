# Volentra
Volentra.online - Social Assistance and Volunteering Platform

Volentra.online is a web-based social responsibility and assistance platform designed to bring together volunteers and administrators to strengthen social solidarity. Users can track events, submit applications, or create donation appointments for institutions through the platform.


USER ROLES AND PERMISSIONS

Two distinct user types are defined within the platform: Volunteer and Administrator.

1. Volunteer User:
- Register to the system and log in securely.
- Apply for published social responsibility events.
- Create donation appointments for target institutions.
- Filter and list events based on specific criteria.

2. Administrator User:
- Create new events, update, or delete existing ones.
- List and track users who applied for events.
- Filter and list events based on specific criteria.


TECHNOLOGIES USED

- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP
- Database: MySQL
- Development Environment: XAMPP, phpMyAdmin


DATABASE ARCHITECTURE

System data is stored and managed across 9 main tables within a relational MySQL architecture:

1. gonulluBilgi: Personal and contact details of volunteers
2. gonulluGiris: Volunteer authentication credentials
3. yoneticiBilgi: Personal details of administrators
4. yoneticiGiris: Administrator authentication credentials
5. etkinlikBilgileri: Event details across the platform
6. etkinlikBasvuruBilgi: Matching data between volunteers and event applications
7. bagisBilgi: Donation types and content information
8. bagisRandevuBilgi: Donation appointments created for institutions
9. kurumBilgi: Information on institutions accepting donations


ABOUT THE PROJECT

This project was developed as a group assignment for a web application course within the Software Engineering curriculum.
