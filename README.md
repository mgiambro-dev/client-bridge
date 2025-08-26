# Client Bridge

**Client Bridge** is a **freelancer client portal** built as a portfolio project, showcasing a modern headless architecture:  
- **Laravel API** backend (`/api`)  
- **Vue 3** frontend client (`/frontend`)  

The app provides freelancers with tools to manage clients, projects, invoices, and payments, while giving clients a simple portal to view project progress, pay securely via Stripe, and collaborate.

---

## 🚀 Features

### 🔐 Authentication & Roles
- User registration & login (email + password)
- Role-based access: **Freelancer (admin)** & **Client**
- Password reset & email verification
- Profile management (name, email, password)

### 📊 Project Dashboard
- Freelancers can create and assign projects to clients
- Track project statuses: **Draft, In Progress, Completed**
- Clients can view their assigned projects and key details

### 💳 Invoicing + Payments
- Create invoices with line items, totals, and due dates
- Link invoices to projects & clients
- Clients can view invoices and pay securely with **Stripe Checkout**
- Track payment statuses: **Paid / Pending**

### 💬 Messaging & File Sharing
- Threaded chat per project
- File uploads (restricted types & size, stored securely)
- Messages/files tied to projects

### ✉️ Client Onboarding
- Invite clients via email (unique invite link)
- Client accounts auto-generated upon acceptance
- Simple onboarding flow: set password & complete profile

---

## 📷 Screenshots

![Quote Dashboard](screenshots/dashboard.png)
![Projects List](screenshots/projects-list.png)
![Project Messages](screenshots/project-messages.png)
![Invoice](screenshots/invoice.png)
![Onboarding](screenshots/onboarding-profile-wizard.png)

## 🛠️ Tech Stack

**Backend (API) – `/api`**
- [Laravel](https://laravel.com/) (headless, REST API)
- [Laravel Sail](https://laravel.com/docs/sail) for containerized dev environment
- [Stripe](https://stripe.com/) for payments
- Role-based access control

**Frontend – `/frontend`**
- [Vue 3](https://vuejs.org/) (Composition API)
- [Vite](https://vitejs.dev/) for fast builds
- Axios for API calls
- Clean, minimal UI

**Other**
- Dockerized local dev setup
- Secure file storage & validation
- Error handling & logging for critical flows (auth, payments)

---

## 📦 Getting Started

### Prerequisites
- Docker & Docker Compose (for Laravel Sail)
- Node.js & npm

### Setup

Clone the repository:

```bash
git clone https://github.com/your-username/client-bridge.git
cd client-bridge

### Backend (API)
cd api
cp .env.example .env
# Update environment variables (DB, Stripe keys, etc.)
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed

### Frontend (Vue 3 client)
cd ../frontend
cp .env.example .env
# Update VITE_API_URL to point to backend (e.g. http://localhost/api)
npm install
npm run dev

---

## 📝 License
This project is licensed under the [MIT License](LICENSE).

---

## 👤 Author
Built by **Maurizio Giambrone** – [mauriziodev.com](https://mauriziodev.com/)  

