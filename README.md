# Expense Tracker

A modern Expense Tracker application built with Laravel, Vue 3, Inertia.js, and Tailwind CSS.

## Screenshots

| Dashboard | Expense Management | Additional View |
| :---: | :---: | :---: |
| ![Dashboard Viewer](screenshots/01.png) | ![Expense List](screenshots/02.png) | ![Additional Feature](screenshots/04.png) |

## Features

- **Modern & Fast UI:** Powered by Vue 3 and Inertia.js to provide a single-page application experience.
- **Robust Backend:** Uses the latest Laravel framework running on PHP 8.3.
- **Beautiful Styling:** Designed using Tailwind CSS.
- **Expense Tracking:** Add, view, and manage expenses.

## Getting Started

### Prerequisites

- PHP >= 8.3
- Node.js & npm
- Composer
- SQLite (default)

### Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd expense-tracker
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install NPM dependencies:**
   ```bash
   npm install
   ```

4. **Environment Setup:**
   Copy the `.env.example` file to create your local `.env`, and generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup:**
   Run the database migrations (and optionally seed the database if seeders are present):
   ```bash
   php artisan migrate
   ```

6. **Serve the Application:**
   Start the local development server (this project runs Vite, Laravel Server, Queue, and Logs concurrently using `npm run dev`):
   ```bash
   npm run dev
   ```
   Open your browser at [http://localhost:8000](http://localhost:8000).

## Tech Stack Overview
- **Backend:** Laravel / PHP
- **Frontend:** Vue 3 via Inertia.js
- **Styling:** Tailwind CSS
- **Testing:** Pest (PHP)
