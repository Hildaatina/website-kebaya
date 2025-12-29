# Requirements Document

## Introduction

Sistem saat ini untuk custom kebaya offline mengarahkan pengguna ke WhatsApp. Perubahan ini akan mengubah alur agar pesanan custom offline disimpan langsung ke database dan ditampilkan di halaman detail pesanan admin, tanpa melalui proses pembayaran online.

## Glossary

- **Custom_Offline_Order**: Pesanan kebaya custom yang dibuat untuk konsultasi dan pengukuran langsung di toko
- **Order_System**: Sistem pemesanan yang mengelola pesanan kebaya
- **Admin_Dashboard**: Dashboard admin untuk mengelola pesanan
- **Order_Details_Page**: Halaman detail pesanan yang menampilkan informasi lengkap pesanan

## Requirements

### Requirement 1: Simpan Pesanan Custom Offline

**User Story:** As a customer, I want to submit my custom offline kebaya order through the website, so that the admin can see my order details without needing WhatsApp.

#### Acceptance Criteria

1. WHEN a user submits the custom offline form with required data (nama, phone, foto desain), THEN the Order_System SHALL create a new order record in the database
2. WHEN creating the offline order, THEN the Order_System SHALL store the uploaded design photo in the storage system
3. WHEN the order is created, THEN the Order_System SHALL set the order type as "custom offline" with appropriate status
4. WHEN the order is saved, THEN the Order_System SHALL associate it with the authenticated user
5. WHEN optional fields (email, waktu kunjungan, catatan) are provided, THEN the Order_System SHALL store them in the order record

### Requirement 2: Redirect ke Detail Pesanan

**User Story:** As a customer, I want to be redirected to my order details page after submitting, so that I can see my order has been recorded.

#### Acceptance Criteria

1. WHEN the custom offline order is successfully saved, THEN the Order_System SHALL redirect the user to the order details page
2. WHEN displaying the order details, THEN the Order_Details_Page SHALL show all submitted information including design photo
3. WHEN viewing the order, THEN the Order_Details_Page SHALL indicate that this is a custom offline order
4. WHEN the order status is "menunggu harga", THEN the Order_Details_Page SHALL display appropriate messaging about waiting for admin pricing

### Requirement 3: Admin Dapat Melihat Pesanan Offline

**User Story:** As an admin, I want to see custom offline orders in my dashboard, so that I can process them and set pricing.

#### Acceptance Criteria

1. WHEN admin views the orders list, THEN the Admin_Dashboard SHALL display custom offline orders alongside other orders
2. WHEN displaying offline orders, THEN the Admin_Dashboard SHALL clearly indicate the order type as "Custom Offline"
3. WHEN admin opens an offline order detail, THEN the Admin_Dashboard SHALL display all customer information including design photo, contact details, and visit preferences
4. WHEN admin views the order, THEN the Admin_Dashboard SHALL provide options to set pricing and update order status

### Requirement 4: Tidak Melalui Proses Pembayaran Online

**User Story:** As a customer with a custom offline order, I want my order to skip online payment, so that I can pay directly at the store.

#### Acceptance Criteria

1. WHEN a custom offline order is created, THEN the Order_System SHALL mark it with a flag indicating offline payment
2. WHEN the order status is updated by admin, THEN the Order_System SHALL not require payment proof upload for offline orders
3. WHEN displaying the order to the customer, THEN the Order_Details_Page SHALL show that payment will be handled at the store
4. WHEN admin confirms the order, THEN the Order_System SHALL allow direct status updates without payment verification

### Requirement 5: Validasi Data Form Offline

**User Story:** As a system, I want to validate offline order submissions, so that all required information is captured correctly.

#### Acceptance Criteria

1. WHEN a user submits the form without required fields (nama, phone, foto), THEN the Order_System SHALL reject the submission and display error messages
2. WHEN a user uploads a design photo larger than 5MB, THEN the Order_System SHALL reject the file and display an appropriate error message
3. WHEN a user provides an invalid phone number format, THEN the Order_System SHALL validate and display an error message
4. WHEN all validations pass, THEN the Order_System SHALL proceed with order creation
