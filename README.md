# Fullstack Developer Assessment - PHP Submission Guide

This repository contains the completed PHP Developer Assessment implemented using **CodeIgniter 4**. It includes database setup scripts, a batch-loaded Orders History API endpoint, and a premium interactive dining menu cart with inclusive tax calculations.

---

## 📋 Table of Contents
1. [Overview of Tasks](#-overview-of-tasks)
2. [Data Understanding & Top Findings (Task 1)](#-data-understanding--top-findings-task-1)
3. [Setup & Installation](#-setup--installation)
4. [Orders API Endpoint (Task 2)](#-orders-api-endpoint-task-2)
5. [Interactive Dining Cart UI (Task 3)](#-interactive-dining-cart-ui-task-3)
6. [Design & Performance Optimizations](#-design--performance-optimizations)

---

## 🔍 Overview of Tasks

* **Task 1: Data Findings** – Analysis of Menu, Order History, and Payment datasets to identify groupings, anomalies, price drift, and schema normalization opportunities.
* **Task 2: Orders History API** – A secure, high-performance `/api/orders` JSON endpoint grouping order items, prices, and split payment transactions.
* **Task 3: Interactive Cart UI** – A premium, responsive single-page web application featuring custom visual assets, size variants, search, real-time quantity adjustments, and a **12.5% inclusive VAT** computation engine.

---

## 📊 Data Understanding & Top Findings (Task 1)

1. **Size-Price Normalization**: In the raw sheets, some menu items listed variants as comma-separated values (e.g. Item 1 size `Small, Large`, price `1.50, 2.50`). We normalized this by decoupling items into a separate `item_variants` table.
2. **Historical Price Drift**: Unit prices in the order history do not match the current menu table (e.g. Item 2 menu price is £3.00, but was sold historically for £2.50 in Order 10). To maintain financial integrity, the system persists the purchased unit price at checkout in the `order_items` table instead of relying on live menu queries.
3. **Split Payment Transactions**: Multiple transactions can belong to a single order (e.g. Order 11 total of £21.25 is split into Payment 101 [£10.00 Cash] and Payment 102 [£11.25 Card]).
4. **Data Discrepancies**: Category 4 (Desserts) is mapped to Menu ID 2 (Drinks) in the Category table. Additionally, Item 5 belongs to Category 2 (Soft Drinks) but lists Menu ID 1 (Food). We maintained these relations as specified for consistency.

---

## 💻 Setup & Installation

### Prerequisites
A self-contained portable PHP environment is configured in this repository. 
* **OS**: Windows
* **PHP Binary Location**: `d:\Codignator4-Cart\php-bin\php.exe`
* **Local Database Host**: `localhost:3306`
* **Default Database Config** (`.env`):
  * **Database Name**: `restaurant_cart`
  * **Username**: `username`
  * **Password**: `password`

### Running the Application

1. **Start the PHP Development Server:**
   Execute the following command in the workspace root directory:
   ```powershell
   .\php-bin\php.exe spark serve --port 8080
   ```
2. **Access URL Routes:**
   * **Cart UI**: [http://localhost:8080/cart](http://localhost:8080/cart)
   * **Orders API**: [http://localhost:8080/api/orders](http://localhost:8080/api/orders)

---

## ⚡ Orders API Endpoint (Task 2)

### Endpoint Details
* **Route**: `GET http://localhost:8080/api/orders`
* **Method**: `GET`
* **Response Format**: `application/json`

### Performance Design (Anti-N+1 Query)
To ensure production-grade performance, the controller fetches orders, aggregates related order items, joins item descriptions, and queries transaction payments using **batch pre-loading** (using `whereIn` queries) rather than making separate queries per loop iteration. This reduces database overhead from dozens of queries down to exactly **3 clean operations**.

---

## 🛒 Interactive Dining Cart UI (Task 3)

### Assessment Items
The cart is populated by default with the 5 core assessment items at their exact required unit prices:
* **Item 1:** £10.00 (Incl. 12.5% Tax)
* **Item 2:** £7.50 (Incl. 12.5% Tax)
* **Item 3:** £5.00 (Incl. 12.5% Tax)
* **Item 4:** £2.50 (Incl. 12.5% Tax)
* **Item 5:** £3.00 (Incl. 12.5% Tax)

*Note: You can switch between this assessment set and the database-seeded menu items by clicking the category tabs on the left sidebar.*

### VAT Calculations (12.5% Inclusive Tax)
The math for computing the 12.5% inclusive tax follows this relation:
$$\text{Tax Amount} = \text{Total Incl. Tax} \times \left( \frac{12.5}{112.5} \right) = \frac{\text{Total Incl. Tax}}{9}$$
$$\text{Base Price} = \text{Total Incl. Tax} - \text{Tax Amount}$$

#### Verification Test Case:
Adding **1 x Item 1** (£10.00), **2 x Item 2** (£15.00), and **2 x Item 4** (£5.00):
* **Total (Incl. VAT):** £30.00
* **VAT (12.5% Inclusive):** `£30.00 / 9 = £3.33`
* **Base Price (Excl. VAT):** `£30.00 - £3.33 = £26.67`

---

## 🛡️ Design & Performance Optimizations

* **Security (XSS Prevention)**: All dynamic strings rendered in PHP are escaped using CodeIgniter's `esc()` helper. Dynamic text inputs injected via JS use standard `escapeHtml()` utilities before insertion into the DOM.
* **Modern CSS Aesthetics**: Uses Outfit & Playfair Display Google Typography, dark slate slate glassmorphism gradients, glow states on hover elements, responsive columns layout, and micro-interactions for buttons.
* **Portable Scripting**: Development execution utilizes local binaries, avoiding composer lock delays or external requirements.
