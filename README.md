Ticket Platform API - Secure Edition (Laravel)
Studi Kasus II: "Secure the Crowd!" Backend sistem tiket event yang aman, terintegrasi dengan Authentication (Sanctum), Authorization (Role Admin), dan proteksi transaksi (Race Condition Protection) menggunakan Database Locking.

Identitas Pengembang
Nama: Deza Arlian

Dokumentasi API Endpoint
Alat pengujian: Postman

A. Authentication
1. Register (Daftar Akun)
URL: /api/register Method: POST Body (JSON):

JSON

{
    "name": "Deza Admin",
    "email": "admin@test.com",
    "password": "password123",
    "role": "admin"  // Opsi: 'admin' atau 'user'
}
Response: Menyertakan 201 Created dan berhasil.

2. Login (Masuk)
URL: /api/login Method: POST Body (JSON):

JSON

{
    "email": "admin@test.com",
    "password": "password123"
}
Response (Access Token):

JSON

{
    "message": "Success",
    "access_token": "2|xNiYZFlL9fdA1...... ",
    "role": "admin"
}
B. Event (Admin Only)
3. Create Event
Hanya bisa diakses oleh Token milik Admin.

URL: /api/events Method: POST Header: Authorization: Bearer <token_admin> Body (JSON):

JSON

{
    "title": "Konser Besar 2025",
    "event_date": "2025-12-31 19:00:00",
    "capacity": 100,
    "price": 150000
}
Response: Menyertakan 201 Created artinya berhasil.

4. Get Events (Public)
URL: /api/events Method: GET Response: Menyertakan 200 OK artinya berhasil.

C. Transaksi (Gatekeeper)
5. Booking Ticket
Endpoint ini dilindungi Atomic Locking. Jika stok habis, sistem akan menolak transaksi (Error 409).

URL: /api/book Method: POST Header: Authorization: Bearer <token_user> Body (JSON):

JSON

{
    "event_id": 1,
    "quantity": 2
}
Response: Menyertakan 201 Created artinya berhasil.