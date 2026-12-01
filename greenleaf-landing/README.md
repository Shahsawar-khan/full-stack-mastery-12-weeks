# Week 1: GreenLeaf Boutique - E-commerce Landing Page

## 🎯 Objective
Build a production-ready, fully responsive landing page for a boutique brand using Vanilla HTML, CSS, and JavaScript. The page includes a functional shopping cart to demonstrate client-side state management.

## 🛠️ Tech Stack
- HTML5 (Semantic structure)
- Vanilla CSS (Custom properties, Flexbox, Grid)
- Vanilla JavaScript (DOM manipulation, array methods)

## 🧠 Architecture & Design Decisions
- **Separation of Concerns:** Separated HTML, CSS, and JS into dedicated folders (`css/`, `js/`) for maintainability.
- **Data-Driven Products:** Used `data-*` attributes (`data-name`, `data-price`) on the "Add to Cart" buttons. This means a developer can add a new product by simply copying a `<div class="product-card">` block, without touching the JavaScript logic.
- **State Management:** Used a simple JavaScript array (`let cart = []`) to track cart items. When an item is added, the UI is dynamically re-rendered based on the array state.

## 🚀 How to Run
Open `index.html` directly in any modern browser. No build steps or local server required.