# Accommosem

Accommosem is a professional PHP accommodation booking platform with a guest booking flow, administrative dashboard, PDF invoice generation, Razorpay payment support, and SendGrid email notifications. Built for XAMPP/Apache + MySQL, it is suitable for small hotels, B&Bs, and guesthouses.

## Features
- Guest-facing pages: room listing, room details, booking, profile, contact
- Administrative dashboard: bookings, users, rooms, carousel, features/facilities, reports
- PDF invoice generation (dompdf)
- Payment integrations: PayTM, Razorpay
- Email notifications (SendGrid)
- AJAX-powered admin CRUD for responsive operations

## Tech stack
- PHP
- MySQL / MariaDB
- Apache (XAMPP recommended on Windows)
- dompdf for PDF generation
- SendGrid for emails
- Razorpay for payments

## Prerequisites
- XAMPP (Apache + MySQL) or another PHP/Apache + MySQL setup
- PHP 7.4 or later (extensions: mysqli, gd, mbstring, openssl, curl)
- Composer (only if `vendor/` is not included or to update dependencies)
- Git (for source control)

## Screenshots

![Home - Rooms listing]
<img width="2022" height="1668" alt="localhost_accommo_Accommosem-4_tusharwork_index php (1)" src="https://github.com/user-attachments/assets/e902dfbc-2113-40d9-8c93-207c8f80e57a" />

![Room details](docs/screenshots/room-details.png)
![Booking flow](docs/screenshots/booking-flow.png)
![Admin dashboard](docs/screenshots/admin-dashboard.png)
