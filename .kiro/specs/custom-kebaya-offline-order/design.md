# Design Document: Custom Kebaya Offline Order

## Overview

Dokumen ini menjelaskan desain untuk mengubah alur pesanan custom kebaya offline dari sistem berbasis WhatsApp menjadi sistem terintegrasi dengan database. Pesanan akan disimpan langsung ke database dan ditampilkan di halaman detail pesanan, tanpa melalui proses pembayaran online.

## Architecture

### High-Level Flow

```
User fills offline form → Submit to server → Validate data → Save to database → 
Create OrderGroup → Redirect to order details page
```

### Component Interaction

```mermaid
sequenceDiagram
    participant User
    participant KoleksiView
    participant ProductController
    participant Order
    participant OrderGroup
    participant Storage
    
    User->>KoleksiView: Click "Custom Offline"
    KoleksiView->>User: Show offline form modal
    User->>KoleksiView: Fill form & upload photo
    KoleksiView->>ProductController: POST /koleksi/order-offline
    ProductController->>Storage: Store design photo
    Storage-->>ProductController: Return file path
    ProductController->>Order: Create order record
    ProductController->>OrderGroup: Create group with offline flag
    OrderGroup-->>ProductController: Return group ID
    ProductController-->>User: Redirect to order details
