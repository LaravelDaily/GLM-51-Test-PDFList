# Demo Project: Interactive Checklist Web App (Laravel + Livewire)

## Overview
Build a simple cloud-based web application that allows users to complete an interactive checklist and generate a PDF report.

This is a **demo project** intended to evaluate AI coding capabilities, so the scope is intentionally reduced to focus on core functionality.

Laravel 13 with Livewire starter kit is already installed.

---

# Goal
Create a minimal but functional app where a user can:

1. Log in
2. Complete a checklist
3. Save progress
4. Finish and generate a PDF report

---

# Core Features

## 1. Authentication
- Use existing Laravel + Livewire auth
- Simple email/password login
- No MFA

## 2. Checklist Display
Checklist is **predefined (seeded data)** — no admin panel required.

Structure:
- 2–3 sections
- Each section has 3–5 items

Each item contains:
- Title
- Short explanation
- Example (text only)

## 3. Answering Checklist Items

For each item the user can:

- Select one answer:
  - Yes
  - Partially
  - No
- Add an optional note

## 4. Save Progress

- Answers saved to database
- User can leave and return later
- Resume checklist where they left off

## 5. Completion Flow

User can mark checklist as completed.

After completion:
- Answers become read-only
- User can generate a PDF report

## 6. PDF Report

Generate a downloadable PDF containing:

- Checklist sections
- Checklist items
- Selected answers
- User notes

Simple layout is sufficient.

## 7. Basic UI

- Simple Livewire + Blade UI
- Focus on usability, not design polish

---

# Suggested Data Model

Tables:

- users
- checklists
- sections
- items
- answers

Relationships:

users → answers  
checklists → sections  
sections → items  
items → answers  

---

# Example Seed Data

Checklist: **Website Readiness Assessment**

## Section: Business Information

### Item 1
Title: Clear Business Description  
Description: You clearly describe what your business does and who it serves.  
Example: A one-paragraph explanation of your services, target audience, and value proposition.

### Item 2
Title: Defined Target Audience  
Description: You know who your ideal customers are.  
Example: Small business owners in the retail sector looking to improve online sales.

### Item 3
Title: Unique Value Proposition  
Description: You can explain what makes your business different from competitors.  
Example: We deliver custom solutions within 48 hours.

---

## Section: Content Readiness

### Item 1
Title: Service or Product Descriptions  
Description: You have written descriptions of your services or products.

### Item 2
Title: Images or Visual Assets  
Description: You have relevant images for your business.

### Item 3
Title: Contact Information  
Description: Your contact details are ready to publish.

---

## Section: Trust & Credibility

### Item 1
Title: Customer Testimonials  
Description: You have testimonials from previous clients.

### Item 2
Title: Legal Pages  
Description: Privacy policy and terms of service are prepared.

### Item 3
Title: Social Proof  
Description: Links to social profiles, portfolio, or case studies.

---

# Seeder Example (Laravel)

```php
Checklist::create([
    'title' => 'Website Readiness Assessment',
    'description' => 'Evaluate whether your business is ready to launch or improve a professional website.'
]);
```

---

# Deliverable

A working Laravel + Livewire application where a user can:

1. Log in
2. Complete a checklist
3. Save progress
4. Generate a PDF report