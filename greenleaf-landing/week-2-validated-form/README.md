# Week 2: Validated Lead Capture (GreenLeaf Boutique)

## 🎯 Objective
Build a secure contact form with strict server-side validation using Core PHP, ensuring no invalid data is submitted.

## 🛠️ Tech Stack
- PHP (Server-side validation and file handling)
- HTML5 / CSS3
- JSON (Simulating a database for this phase)

## 🧠 Architecture & Security Decisions
- **Server-Side Validation is Mandatory:** Relying on HTML5 `required` attributes is not secure because attackers can bypass the frontend using tools like Postman or cURL. All validation (`filter_var`, regex, length checks) happens on the server.
- **CSRF Protection:** Implemented a Session-based CSRF token. Every form submission requires a valid token to prevent Cross-Site Request Forgery attacks.
- **XSS Prevention:** All user inputs are wrapped in `htmlspecialchars()` before rendering back to the UI and before saving, to prevent Cross-Site Scripting.
- **JSON Storage (Temporary):** Since Database Architecture is Week 3, the validated leads are appended to `leads.json`. This provides a real, working data flow without needing MySQL right now.

## 🚀 How to Run
1. Ensure you have PHP installed.
2. Open your terminal in this folder and run: `php -S localhost:8000`
3. Open `http://localhost:8000` in your browser.
4. Try submitting an empty form or an invalid email to see the server-side error messages.