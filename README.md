# 🚀 Laravel REST API CRUD – Professional Sample Project

## 📌 Project Overview

This repository contains a ***professional RESTful API*** built with **Laravel**, created as a **portfolio sample** and designed to follow **real-world production standards**.

The project demonstrates how to build a secure and scalable API with:
- **CRUD operations**
- **Token-based authentication**
- **Authorization using Policies**
- Clean and maintainable architecture

---

## ✨ Key Features

- **RESTful API** architecture
- **Token-based Authentication**
- Authorization using **Policies**
- Input validation with **Form Requests**
- Response formatting with **API Resources & Resource Collections**
- Model relationships (**Eloquent Relations**)
- Paginated API responses
- Ready for **React / Next.js / Vue / Flutter / Mobile Apps**

> **This project is _extremely_ suitable for real-world applications and backend portfolios.**

---

## 🧱 Architecture & Structure

The project follows **Clean Code** principles and **Single Responsibility** design:

- **Controllers** → Handle incoming API requests
- **Models** → Database logic & relations
- **Requests** → Input validation layer
- **Policies** → Authorization & access control
- **Resources & Collections** → Standard API responses
- **Migrations & Seeders** → Database versioning
- **Factories** → Test data generation

---

## 🔐 Authentication

- **Token-based authentication**
- Protected routes using middleware
- Secure access to API endpoints
- Designed for **SPA & Mobile Applications**

<ins>All sensitive routes require a valid authentication token.</ins>

---

## 📝 Post API Endpoints

Available features for `Post` resource:

- **Create** a new post
- **Update** an existing post
- **Delete** a post
- **List** posts with pagination
- **Show** single post details

Authorization is enforced using **Laravel Policies**.

---

## 🧪 API Testing with Postman (Desktop)

A **step-by-step tutorial** explaining how to use and test this API with **Postman (Desktop version)** is published on **LinkedIn**.

### What the tutorial covers:
- Obtaining the authentication token
- Sending authorized CRUD requests
- Setting `Authorization` headers
- Testing protected endpoints
- Understanding standardized API responses

📌 This tutorial can be used as a **practical guide** for testing and learning how the API works.

🔗 **LinkedIn Tutorial:**  
_www.linkedin.com/in/reza-ramezani-685669395_

> ~~Using browser-based tools is recommended~~  
> **Postman Desktop is strongly recommended for accurate testing.**

---

## ⚙️ Tech Stack

- **PHP 8+**
- **Laravel 12**
- **MySQL**
- **RESTful API**
- **Token Authentication**

---

## 📦 Installation & Setup

```bash
git clone https://github.com/rezadigitalwealth-ops/Laravel-REST-API-CURD-.git
cd Laravel-REST-API-CURD-
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
