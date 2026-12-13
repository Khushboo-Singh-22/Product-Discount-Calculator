# Product Discount Calculator 💰

A simple and user-friendly Product Discount Calculator built using **HTML, CSS, and PHP**. This project allows users to enter three product names and their prices, apply a coupon code, and calculate the total price, discount amount, and final payable amount.

## 🚀 Features

- Enter details of three products.
- Add individual product prices.
- Apply coupon code (0 or 1).
- Get a 10% discount when coupon code is 1.
- No discount when coupon code is 0.
- Automatically calculate total price.
- Display discount amount and final payable price.
- Simple and user-friendly interface.

## 🛠️ Technologies Used

- HTML5
- CSS3
- PHP
- XAMPP Server

## 📂 Project Structure

```text
Product-Discount-Calculator/
│
├── test1.html
├── text1.php
└── README.md
```

## ⚙️ How to Run the Project

1. Install XAMPP on your computer.
2. Copy the project folder into the `htdocs` directory.
3. Start Apache from XAMPP Control Panel.
4. Open your browser.
5. Enter the following URL:

```text
http://localhost/Product-Discount-Calculator/test1.html
```

6. Enter three product names and their prices.
7. Enter coupon code:
   - `1` = Apply 10% discount.
   - `0` = No discount.
8. Click on **Calculate Discount** to view the result.

## 🧮 Discount Calculation

**Formula:**

```text
Total Price = Price1 + Price2 + Price3

Discount = Total Price × 10 / 100

Final Price = Total Price - Discount
```

If coupon code is 0, the discount amount will be zero.

## 📌 Example

| Description | Amount |
|---|---:|
| Laptop | ₹30,000 |
| Mobile | ₹15,000 |
| Keyboard | ₹5,000 |
| Total Price | ₹50,000 |
| Discount (10%) | ₹5,000 |
| Final Price | ₹45,000 |

## 🎯 Learning Outcomes

Through this project, I learned:

- HTML forms and input fields.
- CSS styling and page layout.
- PHP form handling using POST method.
- PHP variables and conditional statements.
- Basic mathematical calculations in PHP.
- Displaying dynamic results using PHP.

## 👩‍💻 Author

**Khushboo Singh**

GitHub: [Khushboo-Singh-22](https://github.com/Khushboo-Singh-22)
