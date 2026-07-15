# PizzaBug - Modern Dine-In Pizza Ordering System

PizzaBug is a high-performance, responsive dine-in ordering platform designed to enhance restaurant floor efficiency. It bridges the gap between digital convenience and physical table service by allowing customers to browse a real-time digital menu, manage a persistent shopping cart, and place orders directly from their assigned tables. It also provides an executive administrative dashboard for live order tracking and menu lifecycle management.

## 🚀 Key Features
* **Dine-In Workflow:** Instant order processing mapped directly to restaurant table numbers.
* **Stateful Session Cart:** Associative session arrays with structured unique keys (`pizza_id-size`) for dynamic cart management.
* **Asynchronous UX:** Smooth, non-blocking asynchronous add-to-cart operations using JavaScript Fetch API and `json_encode`.
* **Secure Administration:** Role-isolated access controls featuring BCRYPT password hashing and strict route redirect guards.
* **Fulfillment Tracking:** Live kitchen state machine (Pending ➔ Preparing ➔ Served ➔ Completed).
* **Full Inventory CRUD:** Direct administration portal for multi-tier item pricing (Small, Medium, Large) and image media uploads.

## 🛠️ Tech Stack
* **Backend Engine:** PHP 8.1+ (Procedural structure with Object-Oriented Database Layer)
* **Database Tier:** MySQL utilizing PHP Data Objects (PDO)
* **Frontend UI:** Bootstrap 5, Material Symbols, and Vanilla JavaScript

## 📂 Project Architecture
```text
├── admin/                  # Administrative Control Portal
│   ├── dashboard.php       # Live metrics & business health tracker
│   ├── login.php           # Admin secure authentication entry
│   ├── logout.php          # Session destruction agent
│   ├── manage_orders.php   # Kitchen queue & status toggle flow
│   └── manage_pizza.php    # Menu inventory CRUD management
├── uploads/                # Appended menu image storage assets
├── add_to_cart_ajax.php    # Async backend cart engine
├── cart.php                # Customer order summary & table check
├── db.php                  # Centralized PDO handler & session init
├── footer.php              # Global page footer element
├── header.php              # Global navigation bar & access controller
├── login.php               # Customer login portal
├── place_order.php         # ACID transaction processing checkout
└── signup.php              # New user account registration
