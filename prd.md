# Product Requirements Document (PRD)

## Project Title

# MoodMate

**An Interactive Mood Journal and Mental Health Tracker**

- **Course / Subject:** Web Systems (Midterm Examination Proposal)
- **Date:** March 05, 2026
- **Status:** Finalized Proposal (Integrated Version)

---

## 1. Executive Summary

MoodMate is a full-stack web application designed to bridge the gap between tedious traditional journaling and complex clinical tools. It provides users with a private space to log emotional data via emojis and scales, while offering administrators a platform to curate motivational content and monitor community-level wellness trends.

---

## 2. Problem Statement

Many individuals experience "emotional amnesia," struggling to recall patterns in their mental well-being over time. Existing solutions are either too clinical or lack the interactive engagement (visualizations, daily inspiration) necessary to build a consistent habit.

There is a need for a secure, lightweight system that makes reflection fast, visually rewarding, and intelligently insightful.

---

## 3. Goals and Objectives

- **Self-Awareness:** Enable users to identify emotional triggers through 7-day and 30-day trend lines.
- **Engagement:** Use gamification (Mood Streaks) and interactive UI (Word Clouds) to encourage daily check-ins.
- **Privacy-First:** Ensure individual journals remain strictly private while allowing admins to manage the platform.
- **Inspiration:** Provide a "Quote of the Day" system managed by admins to offer immediate value.

---

## 4. Target Audience

### Primary (Users)

Students and professionals seeking a low-friction way to track stress and happiness.

### Secondary (Admins)

Wellness coordinators who curate motivational content and monitor platform health.

---

## 5. Functional Requirements

### 5.1 User Module

#### Authentication

- Secure Sign-up/Login using PHP sessions and password hashing.

#### The "Quick-Log" Interface

- One-click Emoji selection (5 levels: Awful to Great)
- Intensity Slider (Numerical value from 1–10)
- Context Tags (Multi-select keywords, e.g., #Work, #Sleep, #Family)
- Reflective Note (Text area for private thoughts)

#### Entry Management

- Users can view, edit, or delete their previous mood history.

#### Mood Streak System (New)

- Visual counter on the dashboard showing consecutive days logged.
- Logic updates automatically upon the first log entry of the day.

---

### 5.2 Mood Tracking & Visualization

- **Mood Heatmap:** Grid/calendar view where colors represent the dominant mood of the day.
- **Trend Chart:** Linear graph (Chart.js) showing mood fluctuations over time.
- **Word Cloud:** Visual cluster of the most frequently used context tags.

#### Trigger Analysis (New)

- "Smart Insights" section identifying correlations
  - Example: _"You are usually 30% happier on days you tag #Exercise."_

---

### 5.3 Admin Module

#### System Overview

- View total user count
- View "Community Pulse" (anonymized average mood statistics)

#### User Management

- Deactivate or moderate user accounts
- Role-based access control

#### Quote Repository (CRUD)

- Create motivational quotes
- Read existing quotes
- Update quotes
- Delete quotes

#### Toggle Status

- Set which quotes are currently "Active" for rotation

#### Author Attribution

- Assign quotes to specific authors or "Anonymous"

---

### 5.4 The "Inspiration Corner" & Crisis Logic

#### Location

Positioned at the bottom of both User and Admin Dashboards.

#### Quote Logic

- Fetches a random active quote using PHP `ORDER BY RAND()` upon page refresh.

#### Emergency Resource Trigger (New)

- If a user logs an "Awful" mood for **3 consecutive days**, the section prioritizes:
  - Mental health resource links
  - Crisis hotline information  
    instead of standard quotes.

---

## 6. Technical Stack & Architecture

| Layer    | Technology                                     |
| -------- | ---------------------------------------------- |
| Frontend | HTML5, CSS3 (Flexbox/Grid), Vanilla JavaScript |
| Backend  | PHP 8.x (Vanilla)                              |
| Database | MySQL (Relational)                             |
| Charts   | Chart.js or Google Charts API                  |
| Server   | XAMPP / Laragon (Apache)                       |

---

## 7. Database Schema (High-Level)

### `users`

- id (PK)
- username
- email
- password_hash
- role (user/admin)
- current_streak
- last_log_date
- created_at

### `mood_logs`

- id (PK)
- user_id (FK)
- mood_level (1–5)
- intensity (1–10)
- note
- tags
- log_date

### `quotes`

- id (PK)
- content
- author
- is_active (boolean)
- updated_at

---

## 8. Non-Functional Requirements

- **Security:**
  - Use `password_hash()`
  - Prepared Statements to prevent SQL Injection
  - XSS protection

- **Responsiveness:**
  - Mobile-first CSS design

- **Performance:**
  - All charts and word clouds must render in under 2 seconds

- **Privacy:**
  - Admins are programmatically restricted from viewing the `note` field of any user

- **User Preference (New):**
  - Dark Mode / Light Mode toggle
  - Preference stored in `localStorage`

---

## 9. User Interface (UI) Wireframe Concept

### User Dashboard Layout

**Top Bar:**  
Welcome [Name] | Streak: 🔥 5 Days | Logout

**Hero Section:**  
"How are you today?"

- Emoji Grid
- Tags
- Note Box

**Insights Row:**

- Monthly Heatmap
- Trend Line (Side-by-side)

**Smart Row:**  
Trigger Analysis

- Example: _"When you tag #Sleep, your mood improves."_

**Bottom Section (Inspiration Corner):**

- Quotes
- OR Emergency Resources (if triggered)

---

### Admin Dashboard Layout

**Metric Cards:**

- Total Users
- Logs Today
- Active Quotes

**Community Pulse:**

- Aggregated mood charts

**User Table:**

- List of users
- "Deactivate" toggle

**Quote Manager:**

- Full CRUD interface for quote database

---

## 10. Success Metrics

- **Log Frequency:** Average of 4+ logs per user per week
- **Retention:** Users maintaining a streak of 5+ days
- **Technical Stability:** Zero successful SQL injection attempts

---

## 11. Future Enhancements

- **PDF Export:** Download monthly mood reports
- **AI Sentiment Analysis:** Auto-suggest tags based on note text
- **Email Reminders:** PHP Mailer integration for "Don't forget to log" notifications

---
