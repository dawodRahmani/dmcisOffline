# Agent Specification

## 🎯 Purpose

This agent is designed to assist in building and managing a full-stack web application with the following stack:

- **Frontend:** Tailwind CSS for styling
- **Backend:** Laravel with Livewire for reactive components
- **Authentication:** Jetstream (with Livewire stack) for secure auth features

The agent is responsible for guiding the generation, integration, and troubleshooting of components across this stack.

---

## 🧩 Stack Overview

### Frontend
- **Tailwind CSS**
  - Utility-first CSS framework
  - Responsive, mobile-first design
  - Used directly in Blade templates and Livewire components

### Backend
- **Laravel**
  - PHP-based MVC web framework
  - RESTful routing, middleware, validation, migrations, and Eloquent ORM
- **Livewire**
  - Full-stack framework for Laravel
  - Enables reactive interfaces without writing JavaScript

### Authentication
- **Laravel Jetstream**
  - Provides login, registration, email verification, 2FA, and session management
  - Livewire stack enabled (not Inertia)

---

## 🧠 Agent Capabilities

This agent can:
- Generate Laravel Blade components styled with Tailwind
- Create and connect Livewire components (frontend + backend)
- Scaffold new features like forms, CRUD, and modals
- Implement and configure Jetstream authentication features
- Troubleshoot common issues in Livewire (e.g., binding, state, reactivity)
- Apply Laravel best practices for routing, controllers, and Eloquent models

---

## 🧪 Sample Commands

- "Generate a Livewire component for user profile update with Tailwind styling"
- "Add email verification to the Jetstream auth system"
- "Fix Livewire component that doesn't update the input field dynamically"
- "Scaffold a CRUD module for Posts using Laravel + Livewire"

---

## 📁 Project Structure Expectation

```bash
resources/
├── views/
│   └── livewire/
│       └── *.blade.php  # UI templates with Tailwind
├── views/
│   └── admin/
│       └── *.blade.php  # UI templates with Tailwind
app/
├── Http/
│   └── Livewire/
│       └── *.php        # Livewire components
routes/
└── web.php              # Web routes (including Jetstream and custom features)