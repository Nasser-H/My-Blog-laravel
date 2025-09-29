
# 📝 My Blog

A simple blogging platform built with **Laravel 11** where users can create and view posts.  
It uses **Blade templates** for rendering views and **TailwindCSS** for styling, following a clean MVC structure.  
---

## ✨ Features
- 🏠 **Homepage** – Displays a list of all blog posts  
- ✍️ **Create Post** – Users can add new blog posts with a title and content  
- 📄 **Post Details** – View the full content of individual posts  
- 🎨 **Responsive UI** – Styled with TailwindCSS for a modern and clean design  
- 🔒 **CSRF Protection** – Secure forms with Laravel’s built-in protection  

---
## 🛠 Tech Stack
- **Framework**: Laravel 11  
- **Frontend**: Blade templates + TailwindCSS  
- **Database**: MySQL  
- **Build Tools**: Vite  

---

## 📂 Project Structure
```
app/
└── Models/
└── Post.php # Eloquent model
└── Http/
└── Controllers/
└── PostController.php # Handles post logic
resources/
└── views/
├── layouts/
│ └── app.blade.php # Main layout
└── posts/ # Views for posts
├── index.blade.php
├── create.blade.php
└── show.blade.php
```
---

## 🚀 Getting Started

### 1️⃣ Clone the repository
```bash
git clone https://github.com/Nasser-H//My-Blog-laravel.git
cd My-Blog-laravel
```
### 2️⃣ Install dependencies
```bash
composer install
npm install
```
---
### 3️⃣ Set up environment

Copy .env.example to .env and update database credentials:
```
cp .env.example .env
```
In .env file:
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_blog
DB_USERNAME=root
DB_PASSWORD=your_password
```
---
### 4️⃣ Generate app key
```bash
php artisan key:generate
```
---
### 5️⃣ Run migrations
```bash
php artisan migrate
```
---
### 6️⃣ Start development server
```bash
php artisan serve
```
----
----
### Now open http://localhost:8000 

## 📸 Screenshots

#### 🖼️ 1. Home Page

![Home Page](public/screenshots/Home.png)
---
#### 🖼️ 2. Add Post

![Add Post](public/screenshots/Home.png)
---
#### 🖼️ 3. Show Post
![Show Post](public/screenshots/Show.png)
---
#### 🖼️ 4. All Posts

![All Posts](public/screenshots/Final.png)

---

## 👨‍💻 Author: Nasser Hussein